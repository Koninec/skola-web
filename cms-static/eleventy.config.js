// Eleventy (11ty v3) – konfigurace statického webu ZŠ Podbělohorská
import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";
import { HtmlBasePlugin } from "@11ty/eleventy";
import { renderBlocks, headingAnchors, coverFit, htmlSlot, fillSlots, inlineHtml, safeUrl, decodeEntities, stripComments } from "./lib/blocks.js";
import { mergeTerminy } from "./lib/terminy.js";
import { shrinkPdfs } from "./lib/pdf-compress.js";
const MONTHS = ["leden", "únor", "březen", "duben", "květen", "červen",
  "červenec", "srpen", "září", "říjen", "listopad", "prosinec"];
const MONTHS_GEN = ["ledna", "února", "března", "dubna", "května", "června",
  "července", "srpna", "září", "října", "listopadu", "prosince"];
const WEEKDAYS = ["neděle", "pondělí", "úterý", "středa", "čtvrtek", "pátek", "sobota"];

function toDate(value) {
  if (value instanceof Date) return value;
  if (value === undefined || value === null || value === "") return null;
  const d = new Date(value);
  return Number.isNaN(d.getTime()) ? null : d;
}

// Všechna data se vyhodnocují v pražském čase. Data bez času (2026-09-01 – tak je ukládá CMS)
// jsou půlnoc UTC, tj. v Praze stále týž den; datum s časem a posunem (…T00:00+02:00) se tak
// nezařadí omylem o den dřív.
const TZ = "Europe/Prague";
const partsFormat = new Intl.DateTimeFormat("en-US", {
  timeZone: TZ, year: "numeric", month: "numeric", day: "numeric", weekday: "short",
});
const WEEKDAY_INDEX = { Sun: 0, Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6 };
function dateParts(d) {
  const p = Object.fromEntries(partsFormat.formatToParts(d).map((x) => [x.type, x.value]));
  return { y: Number(p.year), m: Number(p.month) - 1, day: Number(p.day), wd: WEEKDAY_INDEX[p.weekday] };
}
const pad = (n) => String(n).padStart(2, "0");
function isoDay(value) {
  const d = toDate(value);
  if (!d) return "";
  const { y, m, day } = dateParts(d);
  return `${y}-${pad(m + 1)}-${pad(day)}`;
}

// Dnešní datum v Praze (v době sestavení webu). Pro testy lze přepsat proměnnou BUILD_DATE=RRRR-MM-DD.
function todayIso() {
  return /^\d{4}-\d{2}-\d{2}$/.test(process.env.BUILD_DATE || "")
    ? process.env.BUILD_DATE
    : isoDay(new Date());
}

// Školní rok: září–srpen (např. 15. 10. 2026 → 2026/2027, 1. 9. 2026 → 2026/2027)
function schoolYear(value) {
  const { y, m } = dateParts(toDate(value));
  const start = m >= 8 ? y : y - 1;
  return { id: `rok-${start}-${start + 1}`, title: `${start}/${start + 1}` };
}

const escapeHtml = (value) => String(value ?? "")
  .replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");

function telHref(value) {
  const digits = String(value || "").replace(/[^\d+]/g, "");
  if (digits.startsWith("+")) return digits;
  if (digits.startsWith("00")) return "+" + digits.slice(2);
  return "+420" + digits;
}

// Krátký výtah z HTML obsahu (pro karty aktualit bez vlastního perexu)
function excerptText(html, length = 200) {
  const text = String(html || "").replace(/<[^>]+>/g, " ").replace(/\s+/g, " ").trim();
  if (text.length <= length) return text;
  return text.slice(0, text.lastIndexOf(" ", length)) + "…";
}

// Nejbližší termíny: seřadit podle data a skrýt proběhlé (rozhoduje „Do“, jinak „Datum“).
// `posts` = collections.aktuality – přidá termíny z článků (lib/terminy.js).
function upcomingDates(list, posts) {
  const today = todayIso();
  return mergeTerminy(list, posts)
    .filter((t) => t && toDate(t.date))
    .filter((t) => (isoDay(t.until) || isoDay(t.date)) >= today)
    .sort((a, b) => toDate(a.date) - toDate(b.date));
}

// Kontrola záhlaví obsahu z administrace (volá ji čtení front matter, viz setFrontMatterParsingOptions)
const FM_DENY = new Set(["templateEngineOverride", "pagination", "dynamicPermalink", "permalinkBypassOutputDir"]);
function checkContentFrontMatter(data, filePath) {
  const file = String(filePath || "").split("\\").join("/");
  const m = /\/src\/(aktuality\/)?([^/]+)\.md$/i.exec(file);
  if (!m || !data || typeof data !== "object") return data;
  const isPost = Boolean(m[1]);
  for (const key of Object.keys(data)) {
    const bad = /^eleventy/i.test(key) || FM_DENY.has(key)
      || (key === "permalink" && (isPost || data.permalink !== `/${m[2]}/`))
      || (key === "layout" && data.layout !== (isPost ? "article.njk" : "page.njk"));
    if (bad) throw new Error(`${file}: pole „${key}“ v záhlaví obsahu není povolené (bezpečnost obsahu z administrace).`);
  }
  return data;
}

// Počet karet aktualit na úvodní stránce
const HOME_NEWS_COUNT = 3;

// Zástupná fotka karty aktuality (ph-a … ph-e) – podle adresy článku (náhled v administraci počítá totéž)
function phFor(slug) {
  let h = 0;
  for (const ch of String(slug || "")) h = (h * 31 + ch.codePointAt(0)) >>> 0;
  return "ph-" + "abcde"[h % 5];
}

// {{ site.zvoneni | radky }} → celá tabulka, | seznam → celý seznam; na jednom řádku, aby z něj
// Markdown udělal blok HTML – v textu pak stačí samotný zápis (redaktor nepíše <ul>, <table>)
function siteRows(rows, filter, e) {
  return filter === "radky"
    ? '<div class="table-wrap"><table class="data-table"><caption class="visually-hidden">Zvonění</caption>'
      + '<thead><tr><th scope="col">Hodina</th><th scope="col">Čas</th></tr></thead><tbody>'
      + rows.map((r) => `<tr><th scope="row">${e(r.hodina)}</th><td>${e(r.cas)}</td></tr>`).join("") + "</tbody></table></div>"
    : `<ul>${rows.map((r) => `<li>${e(r.hodina)} ${e(r.cas)}</li>`).join("")}</ul>`;
}

// Nahradí zápisy {{ site.klic }} /{{ site.klic | tel|odkaz|radky|seznam }} hodnotami ze site.json
function replaceSitePlaceholders(content, site) {
  if (!content || !content.includes("{{")) return content;
  const inline = /\{\{\s*site\.([A-Za-z0-9_]+)\s*(?:\|\s*(tel|odkaz|radky|seznam)\s*)?\}\}/g;
  return content.replace(inline, (match, key, filter, offset, whole) => {
    // „Další kontakty“ z administrace (site.extraContacts) fungují stejně jako pevné údaje
    const value = site && (site[key] ?? (site.extraContacts || []).find((x) => x && x.key === key)?.value);
    if (value === undefined || value === null) return match;
    if (filter === "radky" || filter === "seznam") {
      if (!Array.isArray(value)) return match;
      return htmlSlot(siteRows(value, filter, escapeHtml)); // HTML webu projde Markdownem bez HTML (lib/blocks.js)
    }
    if (typeof value === "object") return match;
    if (filter === "tel") return escapeHtml(telHref(value));
    if (filter === "odkaz") {
      const href = String(value).includes("@") ? `mailto:${value}` : `tel:${telHref(value)}`;
      return htmlSlot(`<a href="${escapeHtml(safeUrl(href))}">${escapeHtml(value)}</a>`);
    }
    return escapeHtml(value);
  });
}

// ---------------------------------------------------------------------------------------------
// Rozměry obrázků (width/height) a líné načítání – doplňuje transform „img-attrs“ níže.
// Rozměry v HTML rezervují místo ještě před stažením obrázku, takže se stránka při načítání
// neposouvá (CLS). Vzhled se nemění: styl `img { max-width: 100%; height: auto }` zůstává.
const SRC_DIR = path.join(path.dirname(fileURLToPath(import.meta.url)), "src");
// Adresa obrázku → soubor ve src/ (/pic/… → src/pic/…, /assets/… i /assets/uploads/… → src/assets/…)
const LOCAL_IMG_DIRS = ["pic", "assets"];

function readBytes(fd, position, length) {
  const buf = Buffer.alloc(length);
  return buf.subarray(0, fs.readSync(fd, buf, 0, length, position));
}

// Orientace z EXIF (APP1) – u hodnot 5–8 (otočení o 90°) prohlížeč zobrazí šířku a výšku prohozené
function exifRotated(seg) {
  if (seg.length < 14 || seg.toString("latin1", 0, 6) !== "Exif\0\0") return false;
  const t = seg.subarray(6);
  const le = t.toString("latin1", 0, 2) === "II";
  if (!le && t.toString("latin1", 0, 2) !== "MM") return false;
  const u16 = (o) => (le ? t.readUInt16LE(o) : t.readUInt16BE(o));
  const ifd = le ? t.readUInt32LE(4) : t.readUInt32BE(4);
  if (ifd + 2 > t.length) return false;
  for (let i = 0, n = u16(ifd); i < n; i++) {
    const entry = ifd + 2 + i * 12;
    if (entry + 10 > t.length) break;
    if (u16(entry) === 0x0112) return u16(entry + 8) >= 5 && u16(entry + 8) <= 8;
  }
  return false;
}

// Rozměry PNG, GIF, WebP a JPEG přímo z hlavičky souboru (bez další závislosti); jinak null
function readImageSize(file) {
  const fd = fs.openSync(file, "r");
  try {
    const h = readBytes(fd, 0, 32);
    if (h.length >= 24 && h.readUInt32BE(0) === 0x89504e47 && h.toString("latin1", 12, 16) === "IHDR") {
      return { width: h.readUInt32BE(16), height: h.readUInt32BE(20) };
    }
    if (h.length >= 10 && /^GIF8[79]a$/.test(h.toString("latin1", 0, 6))) {
      return { width: h.readUInt16LE(6), height: h.readUInt16LE(8) };
    }
    if (h.length >= 30 && h.toString("latin1", 0, 4) === "RIFF" && h.toString("latin1", 8, 12) === "WEBP") {
      const chunk = h.toString("latin1", 12, 16);
      if (chunk === "VP8X") return { width: 1 + h.readUIntLE(24, 3), height: 1 + h.readUIntLE(27, 3) };
      if (chunk === "VP8 ") return { width: h.readUInt16LE(26) & 0x3fff, height: h.readUInt16LE(28) & 0x3fff };
      if (chunk === "VP8L") {
        const bits = h.readUInt32LE(21);
        return { width: 1 + (bits & 0x3fff), height: 1 + ((bits >>> 14) & 0x3fff) };
      }
      return null;
    }
    if (h.length >= 4 && h[0] === 0xff && h[1] === 0xd8) {
      // Projde segmenty JPEG až k SOF (rámec s rozměry); po cestě přečte orientaci z EXIF
      let pos = 2;
      let rotated = false;
      for (;;) {
        const m = readBytes(fd, pos, 9);
        if (m.length < 2 || m[0] !== 0xff) return null;
        const marker = m[1];
        if (marker === 0xff) { pos += 1; continue; }
        if (marker === 0x01 || (marker >= 0xd0 && marker <= 0xd8)) { pos += 2; continue; }
        if (marker === 0xd9 || marker === 0xda || m.length < 4) return null;
        const len = m.readUInt16BE(2);
        if (marker >= 0xc0 && marker <= 0xcf && ![0xc4, 0xc8, 0xcc].includes(marker)) {
          if (m.length < 9) return null;
          const size = { width: m.readUInt16BE(7), height: m.readUInt16BE(5) };
          return rotated ? { width: size.height, height: size.width } : size;
        }
        if (marker === 0xe1 && !rotated) rotated = exifRotated(readBytes(fd, pos + 4, len - 2));
        pos += 2 + len;
      }
    }
    return null;
  } finally {
    fs.closeSync(fd);
  }
}

// Mezipaměť podle cesty, času změny a velikosti souboru – při sledování změn se nahrazený obrázek přečte znovu
const imageSizeCache = new Map();
function localImageSize(src) {
  let url = String(src || "").trim()
    .replace(/&amp;/g, "&").replace(/&quot;/g, '"').replace(/&#0*39;|&#x0*27;/gi, "'")
    .split(/[?#]/)[0];
  if (!LOCAL_IMG_DIRS.some((dir) => url.startsWith(`/${dir}/`))) return null;
  try { url = decodeURIComponent(url); } catch { return null; }
  if (/\.svgz?$/i.test(url)) return null;
  const file = path.join(SRC_DIR, url);
  if (!LOCAL_IMG_DIRS.some((dir) => file.startsWith(path.join(SRC_DIR, dir) + path.sep))) return null;
  let stat;
  try { stat = fs.statSync(file); } catch { return null; }
  if (!stat.isFile()) return null;
  const key = `${file}|${stat.mtimeMs}|${stat.size}`;
  if (!imageSizeCache.has(key)) {
    let size = null;
    try { size = readImageSize(file); } catch { size = null; }
    imageSizeCache.set(key, size && size.width > 0 && size.height > 0 ? size : null);
  }
  return imageSizeCache.get(key);
}

const IMG_ATTR = /\s([^\s"'=<>\/`]+)(?:\s*=\s*(?:"([^"]*)"|'([^']*)'|([^\s"'=<>`]+)))?/g;

// Doplní do značky <img> chybějící width/height (skutečné rozměry lokálního souboru) a uvnitř
// <main> i loading="lazy" + decoding="async". Existující atributy se nikdy nepřepisují.
function imgWithAttrs(tag, inMain) {
  const attrs = new Map();
  for (const [, name, dq, sq, bare] of tag.slice(4).matchAll(IMG_ATTR)) {
    const key = name.toLowerCase();
    if (!attrs.has(key)) attrs.set(key, dq ?? sq ?? bare ?? "");
  }
  const add = [];
  if (!attrs.has("width") || !attrs.has("height")) {
    const size = localImageSize(attrs.get("src"));
    const num = (v) => (/^\s*\d+\s*$/.test(v ?? "") ? Number(v) : null);
    if (size && !attrs.has("width") && !attrs.has("height")) {
      add.push(`width="${size.width}"`, `height="${size.height}"`);
    } else if (size && num(attrs.get("width"))) {
      add.push(`height="${Math.round(num(attrs.get("width")) * size.height / size.width)}"`);
    } else if (size && num(attrs.get("height"))) {
      add.push(`width="${Math.round(num(attrs.get("height")) * size.width / size.height)}"`);
    }
  }
  if (inMain) {
    if (!attrs.has("loading")) add.push('loading="lazy"');
    const lazy = !attrs.has("loading") || attrs.get("loading").trim().toLowerCase() === "lazy";
    if (lazy && !attrs.has("decoding")) add.push('decoding="async"');
  }
  if (!add.length) return tag;
  return tag.replace(/\s*(\/?)>$/, (end, slash) => ` ${add.join(" ")}${slash ? " /" : ""}>`);
}

// Skripty a komentáře se přeskočí celé – <img> v nich není obrázek stránky
const IMG_SCAN = /<script\b[\s\S]*?<\/script\s*>|<!--[\s\S]*?-->|<img\b(?:"[^"]*"|'[^']*'|[^"'>])*>/gi;
function addImageAttrs(html) {
  if (!html || !/<img\b/i.test(html)) return html;
  const mainStart = html.search(/<main\b/i);
  const mainEnd = mainStart < 0 ? -1 : html.indexOf("</main>", mainStart);
  return html.replace(IMG_SCAN, (match, offset) => {
    if (!/^<img/i.test(match)) return match;
    return imgWithAttrs(match, mainStart >= 0 && offset > mainStart && (mainEnd < 0 || offset < mainEnd));
  });
}

export default function (eleventyConfig) {
  // Odkazy začínající „/“ doplní o --pathprefix (GitHub Pages bez vlastní domény: /skola-web/); bez něj nic nemění
  eleventyConfig.addPlugin(HtmlBasePlugin);
  // Statické soubory a administrace CMS se jen kopírují
  eleventyConfig.addPassthroughCopy({ "src/assets": "assets" });
  eleventyConfig.addPassthroughCopy({ "src/admin": "admin" });
  // Náhled v administraci vykresluje bloky stránek stejným kódem jako web
  eleventyConfig.addPassthroughCopy({ "lib/blocks.js": "admin/blocks.js" });
  eleventyConfig.ignores.add("src/admin/**");
  eleventyConfig.ignores.add("src/assets/**");

  // Dokumenty (PDF) a obrázky převzaté ze starého webu – stejné adresy /ke-stazeni/… a /pic/…
  // jako dřív, takže staré odkazy na dokumenty fungují i na novém webu (viz README-CMS.md)
  eleventyConfig.addPassthroughCopy({ "src/ke-stazeni": "ke-stazeni" });
  eleventyConfig.addPassthroughCopy({ "src/pic": "pic" });
  // Přílohy z ještě staršího webu (Drupal, 2007–2012) – stejné adresy /files/…
  eleventyConfig.addPassthroughCopy({ "src/files": "files" });
  eleventyConfig.ignores.add("src/ke-stazeni/**");
  eleventyConfig.ignores.add("src/pic/**");
  eleventyConfig.ignores.add("src/files/**");
  // Velká PDF (fotky z mobilu) se v _site zmenší – text a stránky zůstanou, viz lib/pdf-compress.js
  if (!process.env.DEV) eleventyConfig.on("eleventy.after", ({ dir }) => shrinkPdfs(dir.output));

  // Přesměrování starých adres (*.php) – Cloudflare čte soubor _redirects z publikované složky
  eleventyConfig.addPassthroughCopy({ "src/_redirects": "_redirects" });
  // Hlavičky HTTP (kódování UTF-8 pro llms.txt a robots.txt) – Cloudflare čte soubor _headers
  eleventyConfig.addPassthroughCopy({ "src/_headers": "_headers" });

  // Ikona webu v záložce prohlížeče (lvíček z loga školy; zdroj: src/pic/logo_2026.png)
  eleventyConfig.addPassthroughCopy({ "src/favicon.ico": "favicon.ico" });

  // Obrázky v hotových stránkách (z šablon, bloků i článků): chybějící width/height podle
  // skutečného souboru a v <main> loading="lazy" + decoding="async" – viz addImageAttrs výše
  eleventyConfig.addTransform("img-attrs", function (content) {
    const out = this.page && this.page.outputPath;
    return typeof out === "string" && out.endsWith(".html") ? addImageAttrs(content) : content;
  });

  // Markdown: bez HTML redaktora (zobrazí se jako text – bezpečnost, viz lib/blocks.js), HTML webu
  // ze zápisů {{ site.… }} se vrátí přes fillSlots; vypnout „odsazený kód“ (odsazené bloky textu)
  let mdLib;
  eleventyConfig.amendLibrary("md", (md) => {
    md.set({ html: false, linkify: false, typographer: false });
    md.disable("code");
    headingAnchors(md);
    const render = md.render.bind(md);
    const renderInline = md.renderInline.bind(md);
    // poznámky pro redaktory <!-- … --> se na web nedostanou (dřív je skrylo HTML, teď by byly vidět)
    md.render = (src, env) => fillSlots(render(stripComments(src), env));
    md.renderInline = (src, env) => fillSlots(renderInline(stripComments(src), env));
    mdLib = md;
  });

  // Pole ukládaná jako HTML (patička, položky archivu): jen bezpečné značky – {{ x | inlineHtml | safe }}
  eleventyConfig.addFilter("inlineHtml", inlineHtml);

  // Pojistka pro všechny šablony: odkaz nebo zdroj s adresou javascript:/data:/… → "#"
  // (adresy z Nastavení, navigace, úvodní stránky… vkládají šablony přímo do href/src)
  eleventyConfig.addTransform("safe-urls", function (content) {
    const out = this.page && this.page.outputPath;
    if (typeof out !== "string" || !out.endsWith(".html")) return content;
    return content.replace(/(\s(?:href|src|action|formaction|poster|xlink:href)\s*=\s*)(?:"([^"]*)"|'([^']*)')/gi,
      (m, attr, dq, sq) => { const v = dq ?? sq; return v.trim() && !safeUrl(decodeEntities(v)) ? attr + '"#"' : m; });
  });

  // Záhlaví (front matter) obsahu z administrace (src/*.md, src/aktuality/*.md) nesmí řídit sestavení
  // webu: jiný šablonovací jazyk (templateEngineOverride: njk = spuštění kódu), jiná adresa výstupu
  // (permalink na /admin/…), eleventyComputed, pagination… Záhlaví v JavaScriptu je zakázané úplně.
  const fm = eleventyConfig.frontMatterParsingOptions.engines;
  const yamlLoad = fm.yaml;
  const denyJs = () => { throw new Error("Záhlaví (front matter) v JavaScriptu není povolené."); };
  eleventyConfig.setFrontMatterParsingOptions({
    engines: {
      yaml: (str, opts) => checkContentFrontMatter(yamlLoad(str), opts && opts.filePath),
      json: (str, opts) => checkContentFrontMatter(JSON.parse(str), opts && opts.filePath),
      javascript: denyJs,
      js: denyJs,
      jsLegacy: denyJs,
    },
  });

  // Český formát data: {{ datum | date }} → 15. 12. 2026
  // formáty: "iso" (2026-12-15), "weekday" (úterý 15. 12. 2026), "month" (prosinec 2026),
  //          "day" (15.), "monthGen" (prosince), "year" (2026)
  eleventyConfig.addFilter("date", (value, format = "default") => {
    const d = toDate(value);
    if (!d) return "";
    const { y, m, day, wd } = dateParts(d);
    switch (format) {
      case "iso": return `${y}-${pad(m + 1)}-${pad(day)}`;
      case "weekday": return `${WEEKDAYS[wd]} ${day}. ${m + 1}. ${y}`;
      case "month": return `${MONTHS[m]} ${y}`;
      case "day": return `${day}.`;
      case "monthGen": return MONTHS_GEN[m];
      case "year": return String(y);
      default: return `${day}. ${m + 1}. ${y}`;
    }
  });

  // "774 115 292" → "+420774115292" (pro odkazy tel:)
  eleventyConfig.addFilter("tel", telHref);

  // Absolutní adresa pro mapu webu a robots.txt: {{ site.url | absUrl("/kontakty/") }}
  eleventyConfig.addFilter("absUrl", (base, urlPath = "/") => new URL(urlPath, String(base || "").replace(/\/*$/, "/")).href);

  // Nejbližší termíny: seřadit podle data a skrýt proběhlé (rozhoduje „Do“, jinak „Datum“).
  // Vyhodnocuje se při sestavení webu – proto denní automatické sestavení (viz README-CMS.md).
  eleventyConfig.addFilter("upcoming", upcomingDates);

  // Údaje z „Nastavení → Kontakty a údaje školy“ lze vložit do textu stránky zápisem:
  //   {{ site.ico }}                  → hodnota (69781885)
  //   {{ site.phoneOffice | tel }}    → číslo pro odkaz (+420774115292)
  //   {{ site.phoneOffice | odkaz }}  → celý odkaz: <a href="tel:+420774115292">774 115 292</a>
  //   {{ site.email | odkaz }}        → celý odkaz: <a href="mailto:…">…</a>
  //   {{ site.zvoneni | radky }}      → celá tabulka zvonění
  //   {{ site.zvoneni | seznam }}     → celý seznam zvonění (<ul><li>1. hodina 8:00–8:45</li>…</ul>)
  // Jiné zápisy se nespouštějí a zůstanou v textu beze změny.
  eleventyConfig.addPreprocessor("site-placeholders", "md", (data, content) =>
    replaceSitePlaceholders(content, data.site));

  // Seznamy z „Nastavení → Povinné informace – žádosti (InfZ)“ (src/_data/infz.json) – zápis
  // na samostatném řádku textu stránky:
  //   {{ infz.vyrocniZpravy }}        → seznam výročních zpráv podle § 18 zákona č. 106/1999 Sb.
  //   {{ infz.poskytnuteInformace }}  → tabulka informací poskytnutých na žádost (§ 5 odst. 3)
  // Prázdný seznam zobrazí text pro prázdný stav.
  const infzHref = (item) => {
    const href = String((item && (item.soubor || item.url)) || "").trim();
    return href ? escapeHtml(href.replace(/ /g, "%20")) : "";
  };
  const infzBadge = (href) => (/\.pdf($|[?#])/i.test(href) ? "PDF" : "Web");
  const INFZ_RENDER = {
    vyrocniZpravy(list) {
      const items = list
        .filter((z) => z && (z.rok || z.nazev))
        .sort((a, b) => String(b.rok || "").localeCompare(String(a.rok || ""), "cs", { numeric: true }));
      if (!items.length) {
        return '<p><mark>[DOPLNÍ ŠKOLA: výroční zprávy o činnosti v oblasti poskytování informací za roky 2023–2025 (i nulové, např. „0 žádostí“) – vložte je v administraci: Nastavení → Povinné informace – žádosti (InfZ)]</mark></p>';
      }
      return '<ul class="doc-list">' + items.map((z) => {
        const label = `${escapeHtml(z.nazev || "Výroční zpráva o činnosti v oblasti poskytování informací")}${z.rok ? ` za rok ${escapeHtml(z.rok)}` : ""}`;
        const href = infzHref(z);
        return href
          ? `<li><a href="${href}"><span class="doc-badge">${infzBadge(href)}</span> ${label}</a></li>`
          : `<li>${label} <mark>[DOPLNÍ ŠKOLA: soubor nebo odkaz]</mark></li>`;
      }).join("") + "</ul>";
    },
    poskytnuteInformace(list) {
      const items = list
        .filter((i) => i && (i.predmet || i.datum))
        .sort((a, b) => (toDate(b.datum) || 0) - (toDate(a.datum) || 0));
      if (!items.length) {
        return "<p>Zatím zde nejsou zveřejněny žádné informace poskytnuté na žádost.</p>";
      }
      const rows = items.map((i) => {
        const d = toDate(i.datum);
        const date = d ? (({ y, m, day }) => `${day}. ${m + 1}. ${y}`)(dateParts(d)) : "";
        const href = infzHref(i);
        const parts = [];
        if (i.text) parts.push(escapeHtml(i.text).replace(/\r?\n/g, "<br>"));
        if (href) parts.push(`<a href="${href}">${infzBadge(href) === "PDF" ? "Odpověď (PDF)" : "Odpověď"}</a>`);
        return `<tr><td>${d ? `<time datetime="${isoDay(d)}">${date}</time>` : ""}</td>`
          + `<th scope="row">${escapeHtml(i.predmet || "")}</th><td>${parts.join("<br>")}</td></tr>`;
      }).join("");
      return '<div class="table-wrap"><table class="data-table">'
        + '<caption class="visually-hidden">Informace poskytnuté na žádost</caption>'
        + '<thead><tr><th scope="col">Datum poskytnutí</th><th scope="col">Předmět žádosti</th><th scope="col">Poskytnutá informace</th></tr></thead>'
        + `<tbody>${rows}</tbody></table></div>`;
    },
  };
  const replaceInfz = (content, infz) => {
    if (!content || !content.includes("{{")) return content;
    return content.replace(/\{\{\s*infz\.(vyrocniZpravy|poskytnuteInformace)\s*\}\}/g, (match, key) => {
      const list = infz && infz[key];
      return htmlSlot(Array.isArray(list) ? INFZ_RENDER[key](list) : INFZ_RENDER[key]([]));
    });
  };
  eleventyConfig.addPreprocessor("infz-placeholders", "md", (data, content) => replaceInfz(content, data.infz));

  // Obsah stránek poskládaný z bloků v administraci (front matter `blocks`, viz lib/blocks.js).
  // Zápisy {{ site.… }} a {{ infz.… }} fungují v blocích stejně jako dřív v textu stránky.
  eleventyConfig.addFilter("renderBlocks", (blocks, site, infz) =>
    renderBlocks(blocks, mdLib, (text) => replaceInfz(replaceSitePlaceholders(text, site), infz)));

  // Strukturovaná data schema.org (JSON-LD) – podle nich vyhledávače a AI asistenti (Google, Bing/Copilot,
  // ChatGPT, Perplexity…) poznají školu, její kontakty, akce, články a odpovědi na časté dotazy.
  // Volá se v base.njk pro každou stránku: {{ { … údaje stránky … } | jsonLd(site, infz, terminy, collections.aktuality) }}
  eleventyConfig.addFilter("jsonLd", (p, site, infz, terminy, posts) => {
    const abs = (u) => new URL(u || "/", String(site.url).replace(/\/*$/, "/")).href;
    const text = (md) => excerptText(mdLib.render(replaceInfz(replaceSitePlaceholders(String(md || ""), site), infz)), 2000)
      .replace(/&quot;/g, '"').replace(/&#39;/g, "'").replace(/&lt;/g, "<").replace(/&gt;/g, ">").replace(/&amp;/g, "&")
      .replace(/\s+([.,;:!?])/g, "$1"); // mezera po odstraněné značce před tečkou („2027 .“)
    const postal = String(site.city || "").match(/^\d{3}\s?\d{2}/);
    const address = {
      "@type": "PostalAddress",
      streetAddress: site.street,
      postalCode: postal ? postal[0] : "",
      addressLocality: String(site.city || "").replace(/^\d{3}\s?\d{2}\s*/, ""),
      addressCountry: "CZ",
    };
    const schoolId = abs("/") + "#skola";
    const school = { "@id": schoolId };
    const graph = [];

    if (p.url === "/") {
      graph.push({
        "@type": "ElementarySchool",
        "@id": schoolId,
        name: site.fullName,
        alternateName: site.name,
        description: p.description,
        url: abs("/"),
        logo: abs(site.logo),
        image: abs("/assets/og-default.png"),
        email: site.email,
        telephone: telHref(site.phoneOffice),
        identifier: "IČO " + site.ico,
        address,
        geo: { "@type": "GeoCoordinates", latitude: 50.0732, longitude: 14.3782 },
        sameAs: [site.facebookUrl].filter(Boolean),
        contactPoint: (site.quickContacts || [])
          .map((c) => ({ c, phone: c.phoneKey ? site[c.phoneKey] : c.phone }))
          .filter(({ phone }) => phone)
          .map(({ c, phone }) => ({ "@type": "ContactPoint", contactType: c.role, telephone: telHref(phone) })),
        event: upcomingDates(terminy && terminy.terminy, posts).map((t) => ({
          "@type": "Event",
          name: t.title,
          startDate: isoDay(t.date),
          endDate: isoDay(t.until) || isoDay(t.date),
          ...(t.meta ? { description: t.meta } : {}),
          url: abs(t.url || "/skolni-rok/"),
          eventStatus: "https://schema.org/EventScheduled",
          eventAttendanceMode: "https://schema.org/OfflineEventAttendanceMode",
          location: { "@type": "Place", name: site.name, address },
          organizer: school,
        })),
      });
    } else {
      // Drobečková navigace – stejná jako viditelná na stránce (page.njk / article.njk)
      const crumbs = [{ name: "Úvod", url: "/" }];
      if (p.isArticle) crumbs.push({ name: p.newsTitle || "Aktuality", url: "/aktuality/" });
      else if (p.sec && p.sec.url) crumbs.push({ name: p.sec.title, url: p.sec.url });
      crumbs.push({ name: p.title, url: p.url });
      graph.push({
        "@type": "BreadcrumbList",
        itemListElement: crumbs.map((c, i) => ({ "@type": "ListItem", position: i + 1, name: c.name, item: abs(c.url) })),
      });
    }

    if (p.isArticle) {
      graph.push({
        "@type": "NewsArticle",
        headline: p.title,
        description: p.description,
        datePublished: isoDay(p.date),
        image: abs(p.image || "/assets/og-default.png"),
        url: abs(p.url),
        mainEntityOfPage: abs(p.url),
        inLanguage: "cs",
        author: { "@type": "Organization", "@id": schoolId, name: site.fullName, url: abs("/") },
        publisher: { "@type": "Organization", "@id": schoolId, name: site.fullName, logo: { "@type": "ImageObject", url: abs(site.logo) } },
      });
    }

    // Časté dotazy (bloky „faq“) → FAQPage; odpověď jako prostý text (Markdown a {{ site.… }} vyhodnocené)
    const questions = (p.blocks || []).filter((b) => b && b.type === "faq").flatMap((b) => b.items || [])
      .filter((q) => q && q.question && q.answer);
    if (questions.length) {
      graph.push({
        "@type": "FAQPage",
        url: abs(p.url),
        mainEntity: questions.map((q) => ({
          "@type": "Question",
          name: q.question,
          acceptedAnswer: { "@type": "Answer", text: text(q.answer) },
        })),
      });
    }

    // „<“ jako < – text z CMS nesmí ukončit <script>
    return JSON.stringify({ "@context": "https://schema.org", "@graph": graph }).replace(/</g, "\\u003c");
  });

  // Zástupná fotka karty aktuality (ph-a … ph-e) – vybírá se podle adresy článku, ne podle pořadí,
  // takže se po přidání nového článku u starších nemění.
  eleventyConfig.addFilter("phFor", phFor);

  // Krátký výtah z HTML obsahu (pro karty aktualit bez vlastního perexu)
  eleventyConfig.addFilter("excerpt", excerptText);

  // Je položka menu (nebo některá její podpoložka) aktuální stránkou?
  eleventyConfig.addFilter("navActive", (item, url) => {
    if (!item || !url) return false;
    if (item.url === url) return true;
    if ((item.children || []).some((c) => c.url === url)) return true;
    return item.url !== "/" && url.startsWith(item.url);
  });

  // Najde sekci menu pro stránku: přednostně tu, jejíž podmenu obsahuje adresu stránky
  // (funguje i po přejmenování nebo přesunu položek v CMS), jinak podle názvu z front matter `section`.
  eleventyConfig.addFilter("navSection", (menu, url, title) => {
    const items = menu || [];
    return items.find((item) => (item.children || []).some((c) => c.url === url))
      || (title ? items.find((item) => item.title === title) : undefined);
  });

  eleventyConfig.addFilter("schoolYear", schoolYear);

  // Kotva roku v archivu – pokud stejný školní rok má i články, dostane archiv příponu "-archiv"
  eleventyConfig.addFilter("archiveAnchor", (id, groups) =>
    (groups || []).some((g) => g.id === id) ? `${id}-archiv` : id);

  // Aktuality – nejnovější první
  eleventyConfig.addCollection("aktuality", (api) =>
    api.getFilteredByGlob("src/aktuality/*.md").sort((a, b) => b.date - a.date));

  // Aktuality na úvodní stránce (3 karty): nejdřív připnuté (homepage: "pin"), pak nejnovější;
  // články s homepage: "hide" se na úvodní stránce nezobrazí (jsou jen ve výpisu /aktuality/).
  // Stejné pravidlo používá náhled v administraci (src/admin/index.html → homeNewsOrder).
  eleventyConfig.addCollection("homeNews", (api) => {
    const posts = api.getFilteredByGlob("src/aktuality/*.md").sort((a, b) => b.date - a.date);
    const pinned = posts.filter((p) => p.data.homepage === "pin");
    const auto = posts.filter((p) => p.data.homepage !== "pin" && p.data.homepage !== "hide");
    return [...pinned, ...auto].slice(0, HOME_NEWS_COUNT);
  });

  // Data pro náhledy v administraci (/admin/preview-data.json): seznam aktualit tak, jak je vidí
  // web, aby náhled ukázal, které články budou na úvodní stránce a v jakém pořadí.
  eleventyConfig.addGlobalData("homeNewsCount", HOME_NEWS_COUNT);
  eleventyConfig.addFilter("previewPosts", (posts) => (posts || []).map((p) => ({
    slug: p.page.fileSlug,
    url: p.url,
    date: isoDay(p.date),
    title: p.data.title || "",
    card_title: p.data.card_title || "",
    card_date: p.data.card_date || "",
    card_meta: p.data.card_meta || "",
    date_label: p.data.date_label || "",
    perex: p.data.perex || "",
    excerpt: (() => { try { return excerptText(p.content, 200); } catch { return ""; } })(),
    image: p.data.thumb || "",
    thumbFit: coverFit(p.data.image, p.data.pdf),
    homepage: p.data.homepage || "auto",
    termin: p.data.termin && p.data.termin.date ? p.data.termin : null,
    ph: p.data.bezFotky ? "" : phFor(p.page.fileSlug),
  })));
  eleventyConfig.addFilter("json", (value) => JSON.stringify(value));
  eleventyConfig.addFilter("todayIso", () => todayIso());
  eleventyConfig.addFilter("upcomingAll", (list, posts) => mergeTerminy(list, posts)
    .filter((t) => t && toDate(t.date))
    .map((t) => ({ ...t, past: (isoDay(t.until) || isoDay(t.date)) < todayIso() }))
    .sort((a, b) => toDate(a.date) - toDate(b.date)));

  // Aktuality seskupené podle školního roku
  eleventyConfig.addCollection("aktualityByYear", (api) => {
    const groups = [];
    const posts = api.getFilteredByGlob("src/aktuality/*.md").sort((a, b) => b.date - a.date);
    for (const post of posts) {
      const sy = schoolYear(post.date);
      let group = groups.find((g) => g.id === sy.id);
      if (!group) {
        group = { ...sy, items: [] };
        groups.push(group);
      }
      group.items.push(post);
    }
    return groups;
  });

  return {
    dir: { input: "src", output: "_site", includes: "_includes", data: "_data" },
    templateFormats: ["md", "njk"],
    markdownTemplateEngine: false,
    htmlTemplateEngine: "njk",
  };
}
