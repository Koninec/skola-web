#!/usr/bin/env python3
"""
Vygeneruje importní soubor WordPress (WXR 1.2) ze statického webu ZŠ Podbělohorská.

Spuštění (z libovolné složky):
    python -I wordpress-theme/tools/build_wxr.py [--base /podslozka] [--site https://www.podbelohorska.cz]

Vstup:  statické stránky *.html v kořeni projektu (o dvě složky výš než tento skript).
Výstup: wordpress-theme/podbelohorska-obsah.xml

Co soubor obsahuje:
  * stránky (page) se stejnými slugy jako statické soubory; sekce "O škole",
    "Zaměstnanci" a "Info pro rodiče" jsou rodičovské stránky (o-skole, zamestnanci,
    info-pro-rodice), takže adresy jsou např. /o-skole/kontakty/,
  * stránku "Úvod" (statická úvodní stránka), "Aktuality" (stránka pro příspěvky)
    a "Archiv aktualit" (/aktuality/archiv-aktualit/),
  * všechny plné články z aktuality.html jako příspěvky v rubrice "Aktuality",
  * menu "Hlavní menu" a "Patička" (umístění se přiřadí ručně v Vzhled → Menu).

Interní odkazy se přepisují na trvalé odkazy ve tvaru /%postname%/
(stránky: /<cesta-rodičů>/<slug>/, články: /<slug>/). Pokud WordPress neběží
v kořeni domény, použijte --base (např. --base /web).

Obsah se ukládá jako bloky: jednoduché odstavce jako blok "Odstavec", vše ostatní
(tabulky, seznamy dokumentů, rozbalovací FAQ, karty…) jako blok "Vlastní HTML",
aby WordPress neměnil značkování (wpautop) a styly šablony fungovaly beze změn.
"""

from __future__ import annotations

import argparse
import datetime as dt
import html
import re
import sys
import xml.dom.minidom
from email.utils import format_datetime
from pathlib import Path

HERE = Path(__file__).resolve().parent
THEME_ROOT = HERE.parent                      # .../wordpress-theme
SOURCE = THEME_ROOT.parent                    # .../skola-web
OUTPUT = THEME_ROOT / "podbelohorska-obsah.xml"

# ---------------------------------------------------------------------------
# Struktura stránek: slug -> (rodič, pořadí)
# Pořadí uvnitř sekcí odpovídá bočnímu podmenu statického webu.
# ---------------------------------------------------------------------------
SECTIONS = {
    "o-skole": {
        "title": "O škole",
        "lead": "Základní informace o škole, kontakty, ochrana osobních údajů a vyřizování stížností.",
        "img_from": "zakladni-informace",
        "order": 2,
    },
    "zamestnanci": {
        "title": "Zaměstnanci",
        "lead": "Vedení školy a pedagogický sbor Základní školy Podbělohorská.",
        "img_from": "vedeni-skoly",
        "order": 3,
    },
    "info-pro-rodice": {
        "title": "Info pro rodiče",
        "lead": "Školní rok, školní družina, zájmové kroužky, školní jídelna a odpovědi na časté dotazy.",
        "img_from": "skolni-rok",
        "order": 4,
    },
}

# slug: (parent, menu_order)
STATIC_PAGES = {
    "kontakty": ("o-skole", 1),
    "zakladni-informace": ("o-skole", 2),
    "gdpr": ("o-skole", 3),
    "stiznosti": ("o-skole", 4),
    "vedeni-skoly": ("zamestnanci", 1),
    "pedagogicky-sbor": ("zamestnanci", 2),
    "skolni-rok": ("info-pro-rodice", 1),
    "druzina": ("info-pro-rodice", 2),
    "krouzky": ("info-pro-rodice", 3),
    "jidelna": ("info-pro-rodice", 4),
    "caste-dotazy": ("info-pro-rodice", 5),
    "dokumenty": (None, 5),
    "fotogalerie": (None, 6),
}

PARENTS = {slug: parent for slug, (parent, _o) in STATIC_PAGES.items()}
PARENTS.update({s: None for s in SECTIONS})
PARENTS.update({"uvod": None, "aktuality": None, "archiv-aktualit": "aktuality"})

# Články bez strojového data (<time datetime>) – náhradní datum publikace.
FALLBACK_DATES = {
    "nove-logo-skoly": "2026-06-01",  # „Představeno ke Dni dětí 2026“
}

# Menu: (titulek, slug stránky, [potomci])
MAIN_MENU = [
    ("Aktuálně", "aktuality", []),
    ("O škole", "o-skole", [
        ("Kontakty", "kontakty"),
        ("Základní informace", "zakladni-informace"),
        ("GDPR", "gdpr"),
        ("Stížnosti", "stiznosti"),
    ]),
    ("Zaměstnanci", "zamestnanci", [
        ("Vedení školy", "vedeni-skoly"),
        ("Pedagogický sbor", "pedagogicky-sbor"),
    ]),
    ("Info pro rodiče", "info-pro-rodice", [
        ("Školní rok", "skolni-rok"),
        ("Školní družina", "druzina"),
        ("Zájmové kroužky", "krouzky"),
        ("Školní jídelna", "jidelna"),
        ("Časté dotazy", "caste-dotazy"),
    ]),
    ("Dokumenty ke stažení", "dokumenty", []),
    ("Fotogalerie", "fotogalerie", []),
]

FOOTER_MENU = [
    ("Aktuálně", "aktuality"),
    ("O škole", "o-skole"),
    ("Kontakty", "kontakty"),
    ("Zaměstnanci", "zamestnanci"),
    ("Info pro rodiče", "info-pro-rodice"),
    ("Dokumenty ke stažení", "dokumenty"),
    ("Fotogalerie", "fotogalerie"),
    ("GDPR", "gdpr"),
]

VOID = {"area", "base", "br", "col", "embed", "hr", "img", "input", "link", "meta", "source", "track", "wbr"}
PARA_INLINE_OK = {"a", "strong", "em", "b", "i", "br"}

warnings: list[str] = []


# ---------------------------------------------------------------------------
# Pomocné funkce pro HTML
# ---------------------------------------------------------------------------
def read(name: str) -> str:
    return (SOURCE / name).read_text(encoding="utf-8")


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


def split_top_level(fragment: str) -> list[str]:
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
                warnings.append(f"Text mimo prvek na nejvyšší úrovni: {between.strip()[:60]!r}")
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
            raise ValueError("Nevyvážené HTML ve fragmentu")
    if fragment[last_end:].strip():
        warnings.append(f"Text za posledním prvkem: {fragment[last_end:].strip()[:60]!r}")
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


def to_blocks(fragment: str) -> str:
    """Převede HTML na blokové značkování editoru (Odstavec / Vlastní HTML)."""
    blocks: list[str] = []
    html_group: list[str] = []

    def flush() -> None:
        if html_group:
            blocks.append("<!-- wp:html -->\n" + "\n".join(html_group) + "\n<!-- /wp:html -->")
            html_group.clear()

    for chunk in split_top_level(fragment):
        if is_simple_paragraph(chunk):
            flush()
            para = re.sub(r"<br>\s+", "<br>", re.sub(r"\s*\n\s*", " ", chunk))
            blocks.append("<!-- wp:paragraph -->\n" + para + "\n<!-- /wp:paragraph -->")
        else:
            html_group.append(chunk)
    flush()
    return "\n\n".join(blocks)


# ---------------------------------------------------------------------------
# Přepis odkazů
# ---------------------------------------------------------------------------
class LinkMap:
    def __init__(self, base: str, article_slugs: set[str]):
        self.base = base.rstrip("/")
        self.articles = article_slugs

    def page_path(self, slug: str) -> str:
        parts = [slug]
        parent = PARENTS.get(slug)
        while parent:
            parts.insert(0, parent)
            parent = PARENTS.get(parent)
        return f"{self.base}/{'/'.join(parts)}/"

    def post_path(self, slug: str) -> str:
        return f"{self.base}/{slug}/"

    def aktuality_anchor(self, frag: str) -> str:
        if frag in self.articles:
            return self.post_path(frag)
        if frag in ("rok-2026-2027", "rok-2025-2026", ""):
            return self.page_path("aktuality")
        if frag == "archiv":
            return self.page_path("archiv-aktualit")
        if frag.startswith("rok-") or frag.startswith("dokumenty-"):
            return self.page_path("archiv-aktualit") + "#" + frag
        warnings.append(f"Neznámá kotva v aktualitách: #{frag}")
        return self.page_path("aktuality")

    def rewrite(self, href: str, context: str) -> str:
        if re.match(r"^(https?:|mailto:|tel:|//)", href):
            return href
        if href.startswith("#"):
            frag = href[1:]
            if context == "aktuality" and frag in self.articles:
                return self.post_path(frag)
            return href
        m = re.match(r"^([a-z0-9-]+)\.html(?:#(.*))?$", href)
        if not m:
            warnings.append(f"Nepřepsaný odkaz: {href} ({context})")
            return href
        name, frag = m.group(1), m.group(2) or ""
        if name == "index":
            return f"{self.base}/" + (f"#{frag}" if frag else "")
        if name == "aktuality":
            return self.aktuality_anchor(frag)
        if name not in PARENTS:
            warnings.append(f"Odkaz na neznámou stránku: {href} ({context})")
            return href
        return self.page_path(name) + (f"#{frag}" if frag else "")

    def rewrite_all(self, fragment: str, context: str) -> str:
        return re.sub(
            r'href="([^"]*)"',
            lambda m: 'href="' + self.rewrite(html.unescape(m.group(1)), context).replace("&", "&amp;") + '"'
            if not re.match(r"^(https?:|mailto:|tel:)", m.group(1)) else m.group(0),
            fragment,
        )


# ---------------------------------------------------------------------------
# Načtení zdrojů
# ---------------------------------------------------------------------------
def parse_page(slug: str) -> dict:
    src = read(f"{slug}.html")
    head = re.search(r'<section class="page-head"(.*?)</section>', src, re.S)
    if not head:
        raise ValueError(f"{slug}: chybí .page-head")
    title = text_of(re.search(r"<h1>(.*?)</h1>", head.group(1), re.S).group(1))
    lead_m = re.search(r'<p class="lead">(.*?)</p>', head.group(1), re.S)
    img_m = re.search(r"--page-img:\s*url\('([^']+)'\)", head.group(0))
    prose = extract_div(src, '<div class="prose">')
    return {
        "slug": slug,
        "title": title,
        "lead": text_of(lead_m.group(1)) if lead_m else "",
        "img": html.unescape(img_m.group(1)) if img_m else "",
        "prose": prose,
    }


def parse_articles(src: str) -> list[dict]:
    prose = extract_div(src, '<div class="prose">')
    archive_at = prose.find('<h2 class="year-heading" id="archiv">')
    if archive_at < 0:
        raise ValueError("aktuality.html: chybí sekce archivu")
    articles = []
    for m in re.finditer(r'<article class="article" id="([^"]+)">(.*?)</article>', prose[:archive_at], re.S):
        slug, body = m.group(1), m.group(2)
        h2 = re.search(r"<h2>(.*?)</h2>", body, re.S)
        date_p = re.search(r'<p class="article-date">(.*?)</p>', body, re.S)
        if not h2 or not date_p:
            raise ValueError(f"Článek {slug}: chybí nadpis nebo datum")
        iso_m = re.search(r'<time datetime="([^"]+)"', date_p.group(1))
        content = body[date_p.end():]
        articles.append({
            "slug": slug,
            "title": text_of(h2.group(1)),
            "date_label": text_of(date_p.group(1)),
            "date_iso": iso_m.group(1) if iso_m else "",
            "content": content,
        })
    archive_html = prose[archive_at:]
    return articles, archive_html


def parse_card_excerpts(index_src: str) -> dict[str, str]:
    out = {}
    for m in re.finditer(r'<article class="card[^"]*">(.*?)</article>', index_src, re.S):
        link = re.search(r'href="aktuality\.html#([^"]+)"', m.group(1))
        text = re.search(r'<p class="card-text">(.*?)</p>', m.group(1), re.S)
        if link and text:
            out[link.group(1)] = text_of(text.group(1))
    return out


# ---------------------------------------------------------------------------
# Data článků
# ---------------------------------------------------------------------------
def post_datetime(article: dict, cap: dt.date) -> tuple[dt.datetime, str, str]:
    iso = article["date_iso"]
    if iso:
        parts = [int(p) for p in iso.split("-")]
        while len(parts) < 3:
            parts.append(1)
        event = dt.date(*parts)
    elif article["slug"] in FALLBACK_DATES:
        event = dt.date.fromisoformat(FALLBACK_DATES[article["slug"]])
    else:
        raise ValueError(f"Článek {article['slug']} nemá datum – doplňte FALLBACK_DATES")
    # Budoucí datum by z článku udělalo „naplánovaný“ příspěvek – datum publikace omezíme.
    pub = min(event, cap)
    standard = f"{pub.day}. {pub.month}. {pub.year}"
    label = article["date_label"]
    if label == standard:
        return dt.datetime.combine(pub, dt.time(8, 0)), "", ""
    return dt.datetime.combine(pub, dt.time(8, 0)), label, iso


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

    def new_id(self, kind: str) -> int:
        value = self.next_id[kind]
        self.next_id[kind] += 1
        return value

    def item(self, *, post_id: int, post_type: str, title: str, slug: str, content: str = "",
             excerpt: str = "", date: dt.datetime, parent: int = 0, order: int = 0,
             meta: dict | None = None, categories: list[tuple[str, str, str]] | None = None) -> None:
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
<!-- Importní soubor obsahu pro šablonu Podbělohorská. Vygenerováno skriptem tools/build_wxr.py. -->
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


def main() -> int:
    ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument("--base", default="", help="cesta, kde běží WordPress (např. /web); výchozí je kořen domény")
    ap.add_argument("--site", default="https://www.podbelohorska.cz", help="adresa webu do hlavičky WXR")
    ap.add_argument("--output", default=str(OUTPUT))
    args = ap.parse_args()
    for stream in (sys.stdout, sys.stderr):
        if hasattr(stream, "reconfigure"):
            stream.reconfigure(encoding="utf-8", errors="replace")

    base =args.base.rstrip("/")
    if base and not base.startswith("/"):
        base = "/" + base

    aktuality_src = read("aktuality.html")
    articles, archive_html = parse_articles(aktuality_src)
    akt_head = parse_page("aktuality")
    excerpts = parse_card_excerpts(read("index.html"))
    links = LinkMap(base, {a["slug"] for a in articles})
    pages = {slug: parse_page(slug) for slug in STATIC_PAGES}

    now = dt.datetime.now().replace(microsecond=0)
    cap = dt.date.today() - dt.timedelta(days=1)
    page_date = dt.datetime.combine(cap, dt.time(7, 0))
    wxr = Wxr(args.site)
    ids: dict[str, int] = {}

    def add_page(slug: str, title: str, content: str, lead: str, img: str, order: int) -> None:
        ids[slug] = wxr.new_id("page")
        parent = PARENTS.get(slug)
        meta = {"obrazek_hlavicky": img} if img else {}
        wxr.item(post_id=ids[slug], post_type="page", title=title, slug=slug, content=content,
                 excerpt=lead, date=page_date, parent=ids[parent] if parent else 0, order=order, meta=meta)

    # Pořadí v souboru: rodiče vždy před potomky.
    add_page("uvod", "Úvod", "", "", "", 0)
    add_page("aktuality", akt_head["title"], "", akt_head["lead"], akt_head["img"], 1)

    archive_body = links.rewrite_all(archive_html, "aktuality")
    archive_body = re.sub(r'^\s*<h2 class="year-heading" id="archiv">.*?</h2>\s*', "", archive_body, flags=re.S)
    intro = re.match(r"\s*<p>(.*?)</p>", archive_body, re.S)
    archive_lead = text_of(intro.group(1)) if intro else ""
    if intro:
        archive_body = archive_body[intro.end():]
    add_page("archiv-aktualit", "Archiv aktualit", to_blocks(archive_body), archive_lead, akt_head["img"], 1)

    for slug, sec in SECTIONS.items():
        add_page(slug, sec["title"], "", sec["lead"], pages[sec["img_from"]]["img"], sec["order"])

    for slug, (_parent, order) in STATIC_PAGES.items():
        page = pages[slug]
        body = to_blocks(links.rewrite_all(page["prose"], slug))
        add_page(slug, page["title"], body, page["lead"], page["img"], order)

    # Příspěvky (nejnovější první, stejně jako ve zdroji).
    for art in articles:
        date, label, iso = post_datetime(art, cap)
        meta = {}
        if label:
            meta["datum_text"] = label
            if iso:
                meta["datum_iso"] = iso
        body = to_blocks(links.rewrite_all(art["content"], "aktuality"))
        wxr.item(post_id=wxr.new_id("post"), post_type="post", title=art["title"], slug=art["slug"],
                 content=body, excerpt=excerpts.get(art["slug"], ""), date=date, meta=meta,
                 categories=[("category", "aktuality", "Aktuality")])

    # Menu.
    def add_menu_item(menu_slug: str, menu_name: str, title: str, page_slug: str, parent_item: int, position: int) -> int:
        item_id = wxr.new_id("nav_menu_item")
        meta = {
            "_menu_item_type": "post_type",
            "_menu_item_menu_item_parent": str(parent_item),
            "_menu_item_object_id": str(ids[page_slug]),
            "_menu_item_object": "page",
            "_menu_item_target": "",
            "_menu_item_classes": 'a:1:{i:0;s:0:"";}',
            "_menu_item_xfn": "",
            "_menu_item_url": "",
        }
        wxr.item(post_id=item_id, post_type="nav_menu_item", title=title, slug=f"menu-{item_id}",
                 date=page_date, order=position, meta=meta, categories=[("nav_menu", menu_slug, menu_name)])
        return item_id

    position = 0
    for title, slug, children in MAIN_MENU:
        position += 1
        top = add_menu_item("hlavni-menu", "Hlavní menu", title, slug, 0, position)
        for child_title, child_slug in children:
            position += 1
            add_menu_item("hlavni-menu", "Hlavní menu", child_title, child_slug, top, position)
    for position, (title, slug) in enumerate(FOOTER_MENU, start=1):
        add_menu_item("paticka", "Patička", title, slug, 0, position)

    out = wxr.render(now)
    Path(args.output).write_text(out, encoding="utf-8", newline="\n")

    # Kontrola: XML musí jít načíst.
    xml.dom.minidom.parseString(out.encode("utf-8"))

    # Kontrola: v obsahu nezůstaly odkazy na .html soubory.
    leftovers = sorted(set(re.findall(r'href="([a-z0-9-]+\.html[^"]*)"', out)))
    if leftovers:
        warnings.append("Nepřepsané odkazy: " + ", ".join(leftovers))

    print(f"Zapsáno: {args.output}")
    print(f"  stránky: {len(ids)}, příspěvky: {len(articles)}, položky menu: {wxr.next_id['nav_menu_item'] - 600}")
    for w in warnings:
        print("  VAROVÁNÍ:", w, file=sys.stderr)
    return 1 if warnings else 0


if __name__ == "__main__":
    sys.exit(main())
