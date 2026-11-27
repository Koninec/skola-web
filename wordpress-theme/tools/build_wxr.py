#!/usr/bin/env python3
"""
Vygeneruje importní soubor WordPress (WXR 1.2) z VYGENEROVANÉHO webu Eleventy (cms-static).

Postup (z kořene projektu skola-web):
    cd cms-static
    npx @11ty/eleventy --quiet --output=../wordpress-theme/.wp_ref      # nebo jiná složka
    cd ..
    python -I wordpress-theme/tools/build_wxr.py --ref wordpress-theme/.wp_ref

Parametry:
    --ref DIR    složka s vygenerovaným webem Eleventy (výchozí cms-static/_site = výstup npm run build)
    --src DIR    zdroj webu Eleventy (výchozí cms-static/src) – čte se jen _data/navigation.json
                 a front matter článků (perex a texty karet na úvodní stránce)
    --base /web  WordPress neběží v kořeni domény, ale v podsložce
    --site URL   adresa webu do hlavičky WXR

Výstup: wordpress-theme/podbelohorska-obsah.xml

Co soubor obsahuje:
  * stránky (page) se STEJNÝMI ADRESAMI jako web Eleventy – všechny na nejvyšší úrovni
    (/kontakty/, /skolni-rok/, /povinne-zverejnovane-informace/ …). Obsah = vnitřní HTML prvku
    .prose vygenerované stránky (zápisy {{ site.* }} a {{ infz.* }} jsou už nahrazené hodnotami).
    Sekce (O škole, Zaměstnanci, Info pro rodiče) nejsou stránky – šablona je skládá z hlavního menu
    (drobečková navigace a boční podmenu podle toho, ve kterém podmenu stránka je);
  * stránku "Úvod" (statická úvodní stránka), "Aktuality" (stránka pro příspěvky)
    a "Archiv aktualit" (/aktuality/archiv-aktualit/ – starší aktuality z archiv.json);
  * všechny články z /aktuality/<slug>/ jako příspěvky v rubrice "Aktuality" (adresa /<slug>/);
    testovací článek "test" se vynechá;
  * menu "Hlavní menu" a "Patička" podle navigation.json (umístění se přiřadí ručně v Vzhled → Menu).

Interní odkazy se přepisují na trvalé odkazy ve tvaru /%postname%/. Odkazy na dokumenty
/ke-stazeni/… a obrázky /pic/… zůstávají – tyto složky musí být v kořeni webu WordPressu
(Docker je připojí, na hostingu se nahrají přes FTP – viz README-WORDPRESS.md).

Obsah se ukládá jako bloky: jednoduché odstavce jako blok "Odstavec", vše ostatní
(tabulky, seznamy dokumentů, rozbalovací FAQ, karty…) jako blok "Vlastní HTML",
aby WordPress neměnil značkování a styly šablony fungovaly beze změn.
"""

from __future__ import annotations

import argparse
import datetime as dt
import html
import json
import re
import sys
import xml.dom.minidom
from email.utils import format_datetime
from pathlib import Path

HERE = Path(__file__).resolve().parent
THEME_ROOT = HERE.parent                      # .../wordpress-theme
PROJECT = THEME_ROOT.parent                   # .../skola-web
CMS = PROJECT / "cms-static"
OUTPUT = THEME_ROOT / "podbelohorska-obsah.xml"

# Články, které se neimportují (testovací obsah z CMS).
EXCLUDE_POSTS = {"test"}
# Složky vygenerovaného webu, které nejsou stránkami.
NOT_PAGES = {"aktuality", "admin", "assets", "ke-stazeni", "pic"}

ARCHIVE_SLUG = "archiv-aktualit"
ARCHIVE_TITLE = "Archiv aktualit"

VOID = {"area", "base", "br", "col", "embed", "hr", "img", "input", "link", "meta", "source", "track", "wbr"}
PARA_INLINE_OK = {"a", "strong", "em", "b", "i", "br"}

warnings: list[str] = []


# ---------------------------------------------------------------------------
# Pomocné funkce pro HTML
# ---------------------------------------------------------------------------
def text_of(fragment: str) -> str:
    """Prostý text z HTML fragmentu (bez značek, entit a nadbytečných mezer)."""
    no_tags = re.sub(r"<[^>]+>", "", fragment)
    return re.sub(r"\s+", " ", html.unescape(no_tags)).strip()


def extract_div(src: str, opening: str) -> str:
    """Vrátí vnitřní HTML prvního <div …> začínajícího řetězcem `opening` (vyvážené divy)."""
    start = src.find(opening)
    if start < 0:
        raise ValueError(f"Nenalezeno: {opening}")
    pos = start + len(opening)
    depth = 1
    for m in re.finditer(r"<(/?)div\b[^>]*>", src[pos:], flags=re.I):
        depth += -1 if m.group(1) else 1
        if depth == 0:
            return src[pos:pos + m.start()]
    raise ValueError(f"Neuzavřený div: {opening}")


TOKEN_RE = re.compile(r"<!--.*?-->|<(/?)([a-zA-Z][a-zA-Z0-9]*)\b[^>]*?(/?)>", re.S)


def split_top_level(fragment: str, context: str) -> list[str]:
    """Rozdělí HTML fragment na prvky nejvyšší úrovně (s odsazením zarovnaným vlevo)."""
    chunks: list[str] = []
    depth = 0
    start = None
    last_end = 0
    for m in TOKEN_RE.finditer(fragment):
        token = m.group(0)
        if token.startswith("<!--"):
            continue
        closing, tag = m.group(1) == "/", m.group(2).lower()
        self_closing = tag in VOID or m.group(3) == "/"
        if depth == 0 and not closing:
            between = fragment[last_end:m.start()]
            if between.strip():
                warnings.append(f"{context}: text mimo prvek na nejvyšší úrovni: {between.strip()[:60]!r}")
            start = m.start()
            if self_closing:
                chunks.append(_dedent_chunk(fragment, start, m.end()))
                last_end = m.end()
                continue
        if self_closing:
            continue
        depth += -1 if closing else 1
        if depth == 0 and closing:
            chunks.append(_dedent_chunk(fragment, start, m.end()))
            last_end = m.end()
        if depth < 0:
            raise ValueError(f"{context}: nevyvážené HTML")
    if depth != 0:
        raise ValueError(f"{context}: neuzavřený prvek")
    if fragment[last_end:].strip():
        warnings.append(f"{context}: text za posledním prvkem: {fragment[last_end:].strip()[:60]!r}")
    return chunks


def _dedent_chunk(fragment: str, start: int, end: int) -> str:
    line_start = fragment.rfind("\n", 0, start) + 1
    indent = start - line_start
    lines = fragment[start:end].split("\n")
    out = [lines[0]]
    for line in lines[1:]:
        lead = len(line) - len(line.lstrip(" "))
        out.append(line[min(lead, indent):])
    return "\n".join(out).rstrip()


def is_simple_paragraph(chunk: str) -> bool:
    if not chunk.startswith("<p>") or not chunk.endswith("</p>"):
        return False
    inner = chunk[3:-4]
    tags = {t.lower() for t in re.findall(r"</?([a-zA-Z][a-zA-Z0-9]*)", inner)}
    if not tags <= PARA_INLINE_OK:
        return False
    # Odkazy s třídou apod. (např. a.btn) ponecháme v HTML bloku, editor by třídu zahodil.
    for attrs in re.findall(r"<a\s+([^>]*)>", inner):
        names = set(re.findall(r'([a-zA-Z-]+)\s*=', attrs))
        if not names <= {"href", "target", "rel"}:
            return False
    return True


def to_blocks(fragment: str, context: str) -> str:
    """Převede HTML na blokové značkování editoru (Odstavec / Vlastní HTML)."""
    blocks: list[str] = []
    html_group: list[str] = []

    def flush() -> None:
        if html_group:
            blocks.append("<!-- wp:html -->\n" + "\n".join(html_group) + "\n<!-- /wp:html -->")
            html_group.clear()

    for chunk in split_top_level(fragment, context):
        if is_simple_paragraph(chunk):
            flush()
            para = re.sub(r"<br>\s+", "<br>", re.sub(r"\s*\n\s*", " ", chunk))
            blocks.append("<!-- wp:paragraph -->\n" + para + "\n<!-- /wp:paragraph -->")
        else:
            html_group.append(chunk)
    flush()
    return "\n\n".join(blocks)


# ---------------------------------------------------------------------------
# Načtení vygenerovaného webu
# ---------------------------------------------------------------------------
def read(path: Path) -> str:
    return path.read_text(encoding="utf-8")


def meta_description(src: str) -> str:
    m = re.search(r'<meta name="description" content="([^"]*)"', src)
    return html.unescape(m.group(1)).strip() if m else ""


def parse_page(path: Path) -> dict:
    src = read(path)
    head = re.search(r'<section class="page-head"(.*?)</section>', src, re.S)
    if not head:
        raise ValueError(f"{path}: chybí .page-head")
    title = text_of(re.search(r"<h1>(.*?)</h1>", head.group(1), re.S).group(1))
    lead_m = re.search(r'<p class="lead">(.*?)</p>', head.group(1), re.S)
    img_m = re.search(r"--page-img:\s*url\('([^']+)'\)", head.group(0))
    return {
        "title": title,
        "lead": text_of(lead_m.group(1)) if lead_m else "",
        "img": html.unescape(img_m.group(1)) if img_m else "",
        "description": meta_description(src),
        "prose": extract_div(src, '<div class="prose">'),
    }


def parse_article(path: Path, slug: str) -> dict:
    page = parse_page(path)
    m = re.search(rf'<article class="article" id="{re.escape(slug)}">(.*)</article>', page["prose"], re.S)
    if not m:
        raise ValueError(f"Článek {slug}: chybí <article>")
    body = m.group(1)
    date_p = re.search(r'<p class="article-date"><time datetime="([^"]+)">(.*?)</time></p>', body, re.S)
    if not date_p:
        raise ValueError(f"Článek {slug}: chybí datum")
    return {
        "slug": slug,
        "title": page["title"],
        "date_iso": date_p.group(1),
        "date_label": text_of(date_p.group(2)),
        "content": body[date_p.end():],
    }


def front_matter(path: Path) -> dict[str, str]:
    """Jednoduché čtení front matter (ploché klíče `klíč: hodnota`)."""
    if not path.is_file():
        return {}
    src = read(path)
    m = re.match(r"---\r?\n(.*?)\r?\n---", src, re.S)
    if not m:
        return {}
    out: dict[str, str] = {}
    for line in m.group(1).splitlines():
        lm = re.match(r"^([A-Za-z0-9_]+):\s*(.*)$", line)
        if not lm:
            continue
        key, value = lm.group(1), lm.group(2).strip()
        if value.startswith('"') and value.endswith('"') and len(value) >= 2:
            try:
                value = json.loads(value)
            except json.JSONDecodeError:
                value = value[1:-1]
        elif value.startswith("'") and value.endswith("'") and len(value) >= 2:
            value = value[1:-1].replace("''", "'")
        out[key] = str(value)
    return out


# ---------------------------------------------------------------------------
# Přepis odkazů
# ---------------------------------------------------------------------------
class LinkMap:
    def __init__(self, base: str, pages: set[str], posts: set[str], news_ids: set[str], archive_ids: set[str]):
        self.base = base.rstrip("/")
        self.pages = pages
        self.posts = posts
        self.news_ids = news_ids
        self.archive_ids = archive_ids

    def page_path(self, slug: str) -> str:
        if slug == ARCHIVE_SLUG:
            return f"{self.base}/aktuality/{ARCHIVE_SLUG}/"
        return f"{self.base}/{slug}/"

    def post_path(self, slug: str) -> str:
        return f"{self.base}/{slug}/"

    def news_anchor(self, frag: str, context: str) -> str:
        if frag == "":
            return self.page_path("aktuality")
        if frag in self.posts:
            return self.post_path(frag)
        if frag in self.news_ids:
            return self.page_path("aktuality") + "#" + frag
        if frag == "archiv":
            return self.page_path(ARCHIVE_SLUG)
        if frag in self.archive_ids:
            return self.page_path(ARCHIVE_SLUG) + "#" + frag
        warnings.append(f"{context}: neznámá kotva v aktualitách: #{frag}")
        return self.page_path("aktuality")

    def rewrite(self, href: str, context: str) -> str:
        if re.match(r"^([a-z][a-z0-9+.-]*:|//)", href, re.I) or href.startswith("#") or href == "":
            return href
        if not href.startswith("/"):
            warnings.append(f"{context}: relativní odkaz: {href}")
            return href
        path, _, frag = href.partition("#")
        path, _, query = path.partition("?")
        suffix = (f"?{query}" if query else "") + (f"#{frag}" if frag else "")
        if path.startswith(("/ke-stazeni/", "/pic/", "/assets/")):
            return self.base + href
        if path == "/":
            return f"{self.base}/" + suffix
        if path == "/aktuality/":
            return self.news_anchor(frag, context)
        m = re.match(r"^/aktuality/([^/]+)/$", path)
        if m:
            if m.group(1) in self.posts:
                return self.post_path(m.group(1)) + suffix
            warnings.append(f"{context}: odkaz na neimportovaný článek: {href}")
            return href
        m = re.match(r"^/([a-z0-9-]+)/$", path)
        if m and m.group(1) in self.pages:
            return self.page_path(m.group(1)) + suffix
        warnings.append(f"{context}: nepřepsaný odkaz: {href}")
        return href

    def rewrite_all(self, fragment: str, context: str) -> str:
        def repl(m: re.Match) -> str:
            value = html.unescape(m.group(2))
            new = self.rewrite(value, context)
            if new == value:
                return m.group(0)
            return f'{m.group(1)}="{html.escape(new, quote=True)}"'
        return re.sub(r'\b(href|src)="([^"]*)"', repl, fragment)


# ---------------------------------------------------------------------------
# Zápis WXR
# ---------------------------------------------------------------------------
def cdata(value: str) -> str:
    return "<![CDATA[" + value.replace("]]>", "]]]]><![CDATA[>") + "]]>"


def esc(value: str) -> str:
    return html.escape(value, quote=True)


class Wxr:
    def __init__(self, site: str):
        self.site = site.rstrip("/")
        self.items: list[str] = []
        self.next_id = {"page": 10, "post": 200, "nav_menu_item": 600}
        self.counts = {"page": 0, "post": 0, "nav_menu_item": 0}

    def new_id(self, kind: str) -> int:
        value = self.next_id[kind]
        self.next_id[kind] += 1
        return value

    def item(self, *, post_id: int, post_type: str, title: str, slug: str, content: str = "",
             excerpt: str = "", date: dt.datetime, parent: int = 0, order: int = 0,
             meta: dict | None = None, categories: list[tuple[str, str, str]] | None = None) -> None:
        self.counts[post_type] += 1
        stamp = date.strftime("%Y-%m-%d %H:%M:%S")
        guid_q = "page_id" if post_type == "page" else "p"
        lines = [
            "\t<item>",
            f"\t\t<title>{cdata(title)}</title>",
            f"\t\t<link>{esc(self.site)}/?{guid_q}={post_id}</link>",
            f"\t\t<pubDate>{format_datetime(date.replace(tzinfo=dt.timezone.utc))}</pubDate>",
            f"\t\t<dc:creator>{cdata('skola')}</dc:creator>",
            f'\t\t<guid isPermaLink="false">{esc(self.site)}/?{guid_q}={post_id}</guid>',
            "\t\t<description></description>",
            f"\t\t<content:encoded>{cdata(content)}</content:encoded>",
            f"\t\t<excerpt:encoded>{cdata(excerpt)}</excerpt:encoded>",
            f"\t\t<wp:post_id>{post_id}</wp:post_id>",
            f"\t\t<wp:post_date>{cdata(stamp)}</wp:post_date>",
            f"\t\t<wp:post_date_gmt>{cdata('0000-00-00 00:00:00')}</wp:post_date_gmt>",
            f"\t\t<wp:post_modified>{cdata(stamp)}</wp:post_modified>",
            f"\t\t<wp:post_modified_gmt>{cdata('0000-00-00 00:00:00')}</wp:post_modified_gmt>",
            f"\t\t<wp:comment_status>{cdata('closed')}</wp:comment_status>",
            f"\t\t<wp:ping_status>{cdata('closed')}</wp:ping_status>",
            f"\t\t<wp:post_name>{cdata(slug)}</wp:post_name>",
            f"\t\t<wp:status>{cdata('publish')}</wp:status>",
            f"\t\t<wp:post_parent>{parent}</wp:post_parent>",
            f"\t\t<wp:menu_order>{order}</wp:menu_order>",
            f"\t\t<wp:post_type>{cdata(post_type)}</wp:post_type>",
            f"\t\t<wp:post_password>{cdata('')}</wp:post_password>",
            "\t\t<wp:is_sticky>0</wp:is_sticky>",
        ]
        for domain, nicename, name in categories or []:
            lines.append(f'\t\t<category domain="{esc(domain)}" nicename="{esc(nicename)}">{cdata(name)}</category>')
        for key, value in (meta or {}).items():
            lines += [
                "\t\t<wp:postmeta>",
                f"\t\t\t<wp:meta_key>{cdata(key)}</wp:meta_key>",
                f"\t\t\t<wp:meta_value>{cdata(str(value))}</wp:meta_value>",
                "\t\t</wp:postmeta>",
            ]
        lines.append("\t</item>")
        self.items.append("\n".join(lines))

    def render(self, now: dt.datetime) -> str:
        head = f"""<?xml version="1.0" encoding="UTF-8" ?>
<!-- Importní soubor obsahu pro šablonu Podbělohorská. Vygenerováno skriptem tools/build_wxr.py z webu Eleventy (cms-static). -->
<!-- Import: Nástroje → Import → WordPress. Trvalé odkazy: /%postname%/ -->
<rss version="2.0"
	xmlns:excerpt="http://wordpress.org/export/1.2/excerpt/"
	xmlns:content="http://purl.org/rss/1.0/modules/content/"
	xmlns:wfw="http://wellformedweb.org/CommentAPI/"
	xmlns:dc="http://purl.org/dc/elements/1.1/"
	xmlns:wp="http://wordpress.org/export/1.2/"
>
<channel>
	<title>ZŠ Podbělohorská</title>
	<link>{esc(self.site)}</link>
	<description>Základní škola Praha 5 - Smíchov</description>
	<pubDate>{format_datetime(now.replace(tzinfo=dt.timezone.utc))}</pubDate>
	<language>cs-CZ</language>
	<wp:wxr_version>1.2</wp:wxr_version>
	<wp:base_site_url>{esc(self.site)}</wp:base_site_url>
	<wp:base_blog_url>{esc(self.site)}</wp:base_blog_url>

	<wp:author>
		<wp:author_id>1</wp:author_id>
		<wp:author_login>{cdata('skola')}</wp:author_login>
		<wp:author_email>{cdata('')}</wp:author_email>
		<wp:author_display_name>{cdata('ZŠ Podbělohorská')}</wp:author_display_name>
		<wp:author_first_name>{cdata('')}</wp:author_first_name>
		<wp:author_last_name>{cdata('')}</wp:author_last_name>
	</wp:author>

	<wp:category>
		<wp:term_id>2</wp:term_id>
		<wp:category_nicename>{cdata('aktuality')}</wp:category_nicename>
		<wp:category_parent>{cdata('')}</wp:category_parent>
		<wp:cat_name>{cdata('Aktuality')}</wp:cat_name>
	</wp:category>
	<wp:term>
		<wp:term_id>3</wp:term_id>
		<wp:term_taxonomy>{cdata('nav_menu')}</wp:term_taxonomy>
		<wp:term_slug>{cdata('hlavni-menu')}</wp:term_slug>
		<wp:term_parent>{cdata('')}</wp:term_parent>
		<wp:term_name>{cdata('Hlavní menu')}</wp:term_name>
	</wp:term>
	<wp:term>
		<wp:term_id>4</wp:term_id>
		<wp:term_taxonomy>{cdata('nav_menu')}</wp:term_taxonomy>
		<wp:term_slug>{cdata('paticka')}</wp:term_slug>
		<wp:term_parent>{cdata('')}</wp:term_parent>
		<wp:term_name>{cdata('Patička')}</wp:term_name>
	</wp:term>

	<generator>tools/build_wxr.py</generator>
"""
        return head + "\n".join(self.items) + "\n</channel>\n</rss>\n"


def fmt_date(d: dt.date) -> str:
    return f"{d.day}. {d.month}. {d.year}"


def main() -> int:
    ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument("--ref", default=str(CMS / "_site"), help="vygenerovaný web Eleventy")
    ap.add_argument("--src", default=str(CMS / "src"), help="zdroj webu Eleventy (cms-static/src)")
    ap.add_argument("--base", default="", help="cesta, kde běží WordPress (např. /web); výchozí je kořen domény")
    ap.add_argument("--site", default="https://www.podbelohorska.cz", help="adresa webu do hlavičky WXR")
    ap.add_argument("--output", default=str(OUTPUT))
    args = ap.parse_args()
    for stream in (sys.stdout, sys.stderr):
        if hasattr(stream, "reconfigure"):
            stream.reconfigure(encoding="utf-8", errors="replace")

    ref = Path(args.ref)
    src = Path(args.src)
    if not (ref / "index.html").is_file() or not (ref / "aktuality" / "index.html").is_file():
        print(f"Ve složce {ref} není vygenerovaný web Eleventy (index.html, aktuality/index.html).", file=sys.stderr)
        return 1
    base = args.base.rstrip("/")
    if base and not base.startswith("/"):
        base = "/" + base

    navigation = json.loads(read(src / "_data" / "navigation.json"))

    # --- Stránky (adresáře <slug>/index.html na nejvyšší úrovni) ---
    page_slugs = sorted(
        p.parent.name for p in ref.glob("*/index.html")
        if p.parent.name not in NOT_PAGES
    )
    pages = {slug: parse_page(ref / slug / "index.html") for slug in page_slugs}

    # Pořadí stránek (menu_order) podle pozice v hlavním menu a v patičce.
    order: dict[str, int] = {}
    for item in navigation["menu"] + navigation.get("footer", []):
        for entry in [item] + item.get("children", []):
            m = re.match(r"^/([a-z0-9-]+)/$", entry["url"])
            if m and m.group(1) not in order:
                order[m.group(1)] = len(order) + 1

    # --- Aktuality: výpis, archiv, články ---
    akt = parse_page(ref / "aktuality" / "index.html")
    archive_at = akt["prose"].find('<h2 class="year-heading" id="archiv">')
    if archive_at < 0:
        raise ValueError("aktuality/index.html: chybí sekce archivu")
    listing_html, archive_html = akt["prose"][:archive_at], akt["prose"][archive_at:]
    news_ids = set(re.findall(r'<h2 class="year-heading" id="([^"]+)"', listing_html))
    archive_ids = set(re.findall(r'<h3 id="([^"]+)"', archive_html))

    post_slugs = [m for m in re.findall(r'<article class="article" id="([^"]+)">', listing_html)]
    articles = []
    for slug in post_slugs:
        if slug in EXCLUDE_POSTS:
            continue
        art = parse_article(ref / "aktuality" / slug / "index.html", slug)
        art["fm"] = front_matter(src / "aktuality" / f"{slug}.md")
        articles.append(art)

    links = LinkMap(base, set(pages) | {"aktuality"}, {a["slug"] for a in articles}, news_ids, archive_ids)

    now = dt.datetime.now().replace(microsecond=0)
    cap = dt.date.today() - dt.timedelta(days=1)
    page_date = dt.datetime.combine(cap, dt.time(7, 0))
    wxr = Wxr(args.site)
    ids: dict[str, int] = {}

    def add_page(slug: str, title: str, content: str, lead: str, img: str, description: str,
                 menu_order: int, parent: str = "") -> None:
        ids[slug] = wxr.new_id("page")
        meta = {}
        if img:
            meta["obrazek_hlavicky"] = img
        if description:
            meta["popis"] = description
        wxr.item(post_id=ids[slug], post_type="page", title=title, slug=slug, content=content,
                 excerpt=lead, date=page_date, parent=ids[parent] if parent else 0, order=menu_order, meta=meta)

    # Pořadí v souboru: rodiče vždy před potomky.
    home_desc = meta_description(read(ref / "index.html"))
    add_page("uvod", "Úvod", "", "", "", home_desc, 0)
    add_page("aktuality", akt["title"], "", akt["lead"], akt["img"], akt["description"], order.get("aktuality", 1))

    archive_body = re.sub(r'^\s*<h2 class="year-heading" id="archiv">.*?</h2>\s*', "", archive_html, flags=re.S)
    intro = re.match(r"\s*<p>(.*?)</p>", archive_body, re.S)
    archive_lead = text_of(intro.group(1)) if intro else ""
    if intro:
        archive_body = archive_body[intro.end():]
    archive_body = to_blocks(links.rewrite_all(archive_body, ARCHIVE_SLUG), ARCHIVE_SLUG)
    add_page(ARCHIVE_SLUG, ARCHIVE_TITLE, archive_body, archive_lead, akt["img"],
             f"{ARCHIVE_TITLE} ZŠ Podbělohorská – {archive_lead}" if archive_lead else "", 1, parent="aktuality")

    for slug in sorted(page_slugs, key=lambda s: (order.get(s, 999), s)):
        page = pages[slug]
        body = to_blocks(links.rewrite_all(page["prose"], slug), slug)
        add_page(slug, page["title"], body, page["lead"], page["img"], page["description"], order.get(slug, 50))

    # --- Příspěvky (nejnovější první, stejně jako ve výpisu) ---
    for art in articles:
        fm = art["fm"]
        iso = art["date_iso"]
        try:
            event = dt.date.fromisoformat(iso[:10])
        except ValueError:
            raise ValueError(f"Článek {art['slug']}: neplatné datum {iso}")
        # Budoucí datum by z článku udělalo „naplánovaný“ příspěvek – datum publikace omezíme
        # a skutečné datum akce uložíme do vlastního pole datum_iso.
        pub = min(event, cap)
        meta: dict[str, str] = {}
        if pub != event:
            meta["datum_iso"] = event.isoformat()
        if art["date_label"] != fmt_date(event):
            meta["datum_text"] = art["date_label"]
        for key, meta_key in (("card_title", "karta_nadpis"), ("card_date", "karta_datum"), ("card_meta", "karta_doplnek")):
            if fm.get(key):
                meta[meta_key] = fm[key]
        if fm.get("description"):
            meta["popis"] = fm["description"]
        body = to_blocks(links.rewrite_all(art["content"], art["slug"]), art["slug"])
        wxr.item(post_id=wxr.new_id("post"), post_type="post", title=art["title"], slug=art["slug"],
                 content=body, excerpt=fm.get("perex", ""), date=dt.datetime.combine(pub, dt.time(8, 0)),
                 meta=meta, categories=[("category", "aktuality", "Aktuality")])

    # --- Menu podle navigation.json ---
    def add_menu_item(menu_slug: str, menu_name: str, title: str, url: str, parent_item: int, position: int) -> int:
        item_id = wxr.new_id("nav_menu_item")
        m = re.match(r"^/([a-z0-9-]+)/$", url)
        slug = m.group(1) if m else ""
        if slug in ids:
            meta = {
                "_menu_item_type": "post_type",
                "_menu_item_menu_item_parent": str(parent_item),
                "_menu_item_object_id": str(ids[slug]),
                "_menu_item_object": "page",
                "_menu_item_target": "",
                "_menu_item_classes": 'a:1:{i:0;s:0:"";}',
                "_menu_item_xfn": "",
                "_menu_item_url": "",
            }
        else:
            if url.startswith("/"):
                warnings.append(f"Menu: odkaz {url} nevede na importovanou stránku – uložen jako vlastní odkaz")
            meta = {
                "_menu_item_type": "custom",
                "_menu_item_menu_item_parent": str(parent_item),
                "_menu_item_object_id": str(item_id),
                "_menu_item_object": "custom",
                "_menu_item_target": "",
                "_menu_item_classes": 'a:1:{i:0;s:0:"";}',
                "_menu_item_xfn": "",
                "_menu_item_url": links.rewrite(url, "menu"),
            }
        wxr.item(post_id=item_id, post_type="nav_menu_item", title=title, slug=f"menu-{item_id}",
                 date=page_date, order=position, meta=meta, categories=[("nav_menu", menu_slug, menu_name)])
        return item_id

    position = 0
    for item in navigation["menu"]:
        position += 1
        top = add_menu_item("hlavni-menu", "Hlavní menu", item["title"], item["url"], 0, position)
        for child in item.get("children", []):
            position += 1
            add_menu_item("hlavni-menu", "Hlavní menu", child["title"], child["url"], top, position)
    main_items = position
    for position, item in enumerate(navigation.get("footer", []), start=1):
        add_menu_item("paticka", "Patička", item["title"], item["url"], 0, position)

    out = wxr.render(now)
    Path(args.output).write_text(out, encoding="utf-8", newline="\n")

    # Kontroly: XML jde načíst, nezůstaly zápisy {{ … }} ani odkazy na adresy Eleventy.
    xml.dom.minidom.parseString(out.encode("utf-8"))
    if "{{" in out:
        warnings.append("V obsahu zůstal zápis {{ … }}")
    leftovers = sorted(set(re.findall(r'href="(/aktuality/(?!archiv-aktualit/)[^"#]+)"', out)))
    if leftovers:
        warnings.append("Nepřepsané odkazy na články: " + ", ".join(leftovers))

    print(f"Zapsáno: {args.output}")
    print(f"  stránky: {wxr.counts['page']}, příspěvky: {wxr.counts['post']}, "
          f"položky menu: {wxr.counts['nav_menu_item']} (hlavní {main_items}, patička {len(navigation.get('footer', []))})")
    for w in warnings:
        print("  VAROVÁNÍ:", w, file=sys.stderr)
    return 1 if warnings else 0


if __name__ == "__main__":
    sys.exit(main())
