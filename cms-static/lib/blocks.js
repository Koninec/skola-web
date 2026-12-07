// Bloky obsahu stránek (Stránky v administraci → pole „Obsah stránky“).
//
// Každá stránka má v front matter seznam `blocks`; každý blok má `type` a vlastní pole.
// Tady se z nich skládá HTML se stejnými třídami jako dřív ručně psané HTML (style.css se nemění).
// Náhled v administraci (src/admin/index.html → BLOCK_PREVIEW) vykresluje totéž – při přidání
// nového typu bloku upravte obě místa a src/admin/config.yml (kolekce „stranky“, pole blocks).
//
// Texty jsou Markdown. Kotva nadpisu (pro odkazy typu /jidelna/#platby) se píše za nadpis:
//   ## Placení obědů {#platby}

const esc = (value) => String(value ?? "")
  .replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");

// ---------------------------------------------------------------------------------------------
// Bezpečnost obsahu z administrace: redaktor nesmí na web ani do administrace dostat vlastní HTML
// nebo skript (skript na stejné adrese jako administrace by přečetl přihlášení správce).
// Markdown proto HTML neprouští; HTML, které vytváří web sám (zápisy {{ site.x | odkaz }}, tabulky
// zvonění, štítky v administraci), se do textu vloží jako značka \uE000n\uE001 a po převodu
// Markdownu se nahradí zpět (htmlSlot → fillSlots). Stejné HTML = stejná značka, seznam neroste.
const slots = [];
const slotIndex = new Map();
export function htmlSlot(html) {
  let i = slotIndex.get(html);
  if (i === undefined) slotIndex.set(html, (i = slots.push(html) - 1));
  return `\uE000${i}\uE001`;
}
export const fillSlots = (out) => String(out ?? "")
  .replace(/<p>\s*\uE000(\d+)\uE001\s*<\/p>/g, (m, i) => slots[i] ?? "") // blok (tabulka) nemá být v <p>
  .replace(/\uE000(\d+)\uE001/g, (m, i) => slots[i] ?? "");

// Poznámky pro redaktory v textu <!-- … --> se nevykreslují (Markdown bez HTML by je ukázal jako text)
export const stripComments = (text) => String(text ?? "").replace(/<!--[\s\S]*?(?:-->|$)/g, "");

// Adresa odkazu: http(s), mailto, tel nebo adresa na webu; jinak "" (javascript:, data: …).
// Prohlížeč v názvu schématu ignoruje mezery a řídicí znaky – stejně se to tu i kontroluje.
export function safeUrl(value) {
  const s = String(value ?? "").trim();
  const scheme = /^([a-z][a-z0-9+.-]*):/i.exec(s.replace(/[\u0000- \u007f-\u009f]/g, ""));
  return !scheme || ["http", "https", "mailto", "tel"].includes(scheme[1].toLowerCase()) ? s : "";
}

// Entity v hodnotě atributu (&amp; &#58; &colon; …) – kvůli kontrole adresy jako prohlížeč
export const decodeEntities = (s) => String(s ?? "").replace(/&(#x[0-9a-f]+|#\d+|amp|quot|apos|lt|gt|colon|tab|newline);?/gi,
  (m, e) => {
    const k = e.toLowerCase();
    if (k[0] === "#") {
      const n = k[1] === "x" ? parseInt(k.slice(2), 16) : Number(k.slice(1));
      return n > 0 && n < 0x110000 ? String.fromCodePoint(n) : "";
    }
    return { amp: "&", quot: '"', apos: "'", lt: "<", gt: ">", colon: ":", tab: "\t", newline: "\n" }[k];
  });

// Pole ukládaná jako HTML (patička, položky archivu): projde jen <strong> <em> <b> <i> <small> <br>
// a <a href> s bezpečnou adresou (případně target="_blank"); ostatní značky se zobrazí jako text.
const INLINE_TAGS = new Set(["strong", "em", "b", "i", "small", "br"]);
export function inlineHtml(value) {
  return String(value ?? "").split(/(<[^<>]*>)/).map((part, i) => {
    if (i % 2 === 0) return part.replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const m = /^<(\/?)([a-z]+)(\s[^>]*?)?\s*\/?>$/i.exec(part);
    const tag = m && m[2].toLowerCase();
    if (m && INLINE_TAGS.has(tag)) return tag === "br" ? "<br>" : `<${m[1]}${tag}>`;
    if (m && tag === "a") {
      if (m[1]) return "</a>";
      const href = /\shref\s*=\s*(?:"([^"]*)"|'([^']*)')/i.exec(m[3] || "");
      const url = href ? safeUrl(decodeEntities(href[1] ?? href[2])) : "";
      const blank = /\starget\s*=\s*["']?_blank\b/i.test(m[3] || "");
      return `<a href="${esc(url || "#")}"${blank ? ' target="_blank" rel="noopener"' : ""}>`;
    }
    return esc(part);
  }).join("");
}

// Blok „Mapa / video“: jen adresy z několika známých služeb, z odkazu se sestaví adresa pro <iframe>
export function embedUrl(value) {
  let u;
  try { u = new URL(String(value ?? "").trim()); } catch { return ""; }
  if (u.protocol !== "https:") return "";
  const host = u.hostname.replace(/^www\./, "");
  if (["youtube.com", "youtube-nocookie.com", "youtu.be", "m.youtube.com"].includes(host)) {
    const id = host === "youtu.be" ? u.pathname.slice(1)
      : u.searchParams.get("v") || (/^\/(?:embed|shorts|live)\/([^/]+)/.exec(u.pathname) || [])[1];
    return /^[\w-]{6,20}$/.test(id || "") ? `https://www.youtube-nocookie.com/embed/${id}` : "";
  }
  if (host === "vimeo.com" || host === "player.vimeo.com") {
    const id = (/^\/(?:video\/)?(\d+)/.exec(u.pathname) || [])[1];
    return id ? `https://player.vimeo.com/video/${id}` : "";
  }
  if (host === "openstreetmap.org" && u.pathname === "/export/embed.html") return u.href;
  if (host === "google.com" && u.pathname.startsWith("/maps/embed")) return u.href;
  if ((host === "mapy.cz" || host === "frame.mapy.cz") && /^\/s\/[\w-]+$/.test(u.pathname)) return `https://frame.mapy.cz${u.pathname}`;
  return "";
}

// Kotva musí být bezpečná pro atribut id a pro odkaz #…
const cleanId = (value) => String(value || "").trim().replace(/^#/, "").replace(/[^A-Za-z0-9_-]/g, "");

// Markdown-it plugin: "## Nadpis {#kotva}" → <h2 id="kotva">Nadpis</h2>
// Rich-text editor administrace může složené závorky uložit escapované (\{#kotva\}) – projde obojí.
export function headingAnchors(md) {
  md.core.ruler.push("heading_anchors", (state) => {
    const tokens = state.tokens;
    for (let i = 0; i < tokens.length; i++) {
      if (tokens[i].type !== "heading_open") continue;
      const inline = tokens[i + 1];
      if (!inline || inline.type !== "inline") continue;
      const m = /\s*\\?\{#([A-Za-z0-9_-]+)\\?\}\s*$/.exec(inline.content);
      if (!m) continue;
      tokens[i].attrSet("id", m[1]);
      inline.content = inline.content.slice(0, m.index);
      // poslední textový token uvnitř nadpisu
      const children = inline.children || [];
      for (let j = children.length - 1; j >= 0; j--) {
        if (children[j].type === "text") {
          children[j].content = children[j].content.replace(/\s*\\?\{#[A-Za-z0-9_-]+\\?\}\s*$/, "");
          break;
        }
      }
    }
  });
}

// Tabulka zapsaná jako text: řádek = řádek tabulky, buňky oddělené tabulátorem (vložení z Excelu/Wordu)
// nebo svislou čarou „|“. První řádek je záhlaví (lze vypnout).
// Řádek bez | a tabulátoru (když je první řádek má) je pokračování předchozího řádku – redaktor
// omylem odentroval dlouhý řádek, typicky uprostřed odkazu „[e-mail]⏎(mailto:…)“.
export function joinTableLines(text) {
  const lines = String(text || "")
    .split(/\r?\n/)
    .map((line) => line.trim())
    .filter((line) => line && !/^\|?\s*:?-{3,}/.test(line)); // oddělovač z Markdown tabulky přeskočit
  const hasSep = (line) => /[|\t]/.test(line);
  if (!lines.length || !hasSep(lines[0])) return lines;
  return lines.reduce((out, line) => {
    if (out.length && !hasSep(line)) {
      // „[text]“ + „(adresa)“ spojit bez mezery, aby z toho zase byl odkaz
      out[out.length - 1] += (/\]$/.test(out[out.length - 1]) && line.startsWith("(") ? "" : " ") + line;
    } else out.push(line);
    return out;
  }, []);
}

// svislá čára, za kterou nenásleduje konec „}}“ bez „{“ mezi nimi (tj. není uvnitř {{ … }})
export const PIPE = /\|(?![^{]*\}\})/g;

export function parseTable(text) {
  return joinTableLines(text)
    .map((line) => {
      const sep = line.includes("\t") ? "\t" : "|";
      // „|“ uvnitř {{ site.x | odkaz }} je filtr šablony, ne hranice buňky
      let cells = line.split(sep === "|" ? PIPE : sep).map((c) => c.trim());
      // zápis ve stylu Markdownu „| a | b |“ – krajní svislé čáry nejsou prázdné buňky
      if (sep === "|" && line.startsWith("|") && line.endsWith("|") && cells.length > 2) {
        cells = cells.slice(1, -1);
      }
      return cells;
    })
    .filter((cells) => cells.some((c) => c)); // úplně prázdný řádek (mřížka v administraci) vynechat
}

// Buňka, která je jen e-mailová adresa, se zobrazí jako odkaz (redaktor nemusí psát [..](mailto:..))
const EMAIL = /^[^\s@()[\]|]+@[^\s@()[\]|]+\.[a-z]{2,}$/i;
export const cellMarkdown = (value) => (EMAIL.test(value) ? `[${value}](mailto:${value})` : value);

// "2026-09-01" (nebo Date) → "2026-09-01" / "1. 9. 2026"
const isoDate = (value) => {
  if (value instanceof Date) return value.toISOString().slice(0, 10);
  const m = /^(\d{4})-(\d{2})-(\d{2})/.exec(String(value || ""));
  return m ? m[0] : "";
};
const czDate = (iso) => {
  const [y, m, d] = iso.split("-").map(Number);
  return `${d}. ${m}. ${y}`;
};

const docBadge =(href) => (/\.(pdf)($|[?#])/i.test(href) ? "PDF"
  : /\.(docx?|odt|rtf)($|[?#])/i.test(href) ? "DOC"
  : /\.(xlsx?|ods)($|[?#])/i.test(href) ? "XLS" : "Web");
const hrefOf = (value) => safeUrl(String(value || "").trim().replace(/ /g, "%20"));

const RENDER = {
  text: (b, md) => md.render(b.body || ""),

  notice: (b, md) => `<div class="notice">\n${md.render(b.body || "")}</div>`,

  panel: (b, md) => `<div class="panel">\n${md.render(b.body || "")}</div>`,

  two_col: (b, md) => `<div class="two-col">\n`
    + `  <div class="panel">\n${md.render(b.left || "")}</div>\n`
    + `  <div class="panel">\n${md.render(b.right || "")}</div>\n</div>`,

  checklist: (b, md) => `<ul class="check-list">\n${(b.items || [])
    .map((item) => `  <li>${md.renderInline(String(item ?? ""))}</li>`).join("\n")}\n</ul>`,

  table: (b, md) => {
    const rows = parseTable(b.data);
    if (!rows.length) return "";
    const header = b.header === false ? null : rows.shift();
    const width = Math.max(header ? header.length : 0, ...rows.map((r) => r.length));
    const cell = (tag, value, attrs = "") => `<${tag}${attrs}>${md.renderInline(cellMarkdown(value ?? ""))}</${tag}>`;
    const pad = (r) => Array.from({ length: width }, (_, i) => r[i] ?? "");
    const caption = b.caption
      ? `<caption${b.caption_visible ? "" : ' class="visually-hidden"'}>${esc(b.caption)}</caption>` : "";
    const thead = header
      ? `<thead><tr>${pad(header).map((c) => cell("th", c, ' scope="col"')).join("")}</tr></thead>` : "";
    // row_headers: číslo sloupce (1 = první), jehož buňky jsou nadpisy řádků; true = první sloupec
    const rh = b.row_headers === true ? 1 : Number(b.row_headers) || 0;
    const tbody = `<tbody>${rows.map((r) => `<tr>${pad(r).map((c, i) => (i === rh - 1
      ? cell("th", c, ' scope="row"') : cell("td", c))).join("")}</tr>`).join("\n")}</tbody>`;
    return `<div class="table-wrap">\n<table class="data-table">${caption}${thead}${tbody}</table>\n</div>`;
  },

  links: (b, md) => `<div class="link-cards">\n${(b.items || []).map((l) =>
    `  <a class="link-card" href="${esc(hrefOf(l.url))}"><strong>${esc(l.title)}</strong>`
    + `${l.text ? `<span>${esc(l.text)}</span>` : ""}</a>`).join("\n")}\n</div>`,

  contacts: (b, md) => `<div class="contact-grid">\n${(b.items || []).map((c) =>
    `  <div class="contact-card${c.wide ? " contact-card-wide" : ""}">\n`
    + `${c.role ? `    <p class="contact-role">${esc(c.role)}</p>\n` : ""}`
    + `${c.name ? `    <h3>${esc(c.name)}</h3>\n` : ""}`
    + `${md.render(c.body || "")}  </div>`).join("\n")}\n</div>`,

  faq: (b, md) => `<div class="faq">\n${(b.items || []).map((q) => {
    const id = cleanId(q.anchor);
    return `  <details${id ? ` id="${id}"` : ""}${q.open ? " open" : ""}>\n`
      + `    <summary>${esc(q.question)}</summary>\n`
      + `    <div class="faq-body">\n${md.render(q.answer || "")}    </div>\n  </details>`;
  }).join("\n")}\n</div>`,

  docs: (b, md) => `<ul class="doc-list">\n${(b.items || []).map((d) => {
    const href = hrefOf(d.file || d.url);
    const badge = d.badge || docBadge(href);
    return `  <li><a href="${esc(href)}"><span class="doc-badge">${esc(badge)}</span>${esc(d.title)}`
      + `${d.meta ? ` <span class="doc-meta">${esc(d.meta)}</span>` : ""}</a></li>`;
  }).join("\n")}\n</ul>`,

  // Seznam termínů (např. třídní schůzky): datum + text, seřazené podle data
  dates: (b) => `<ul class="archive-list">\n${(b.items || [])
    .filter((d) => d && (d.date || d.text))
    .map((d) => ({ ...d, iso: isoDate(d.date) }))
    .sort((x, y) => (x.iso || "9999").localeCompare(y.iso || "9999"))
    .map((d) => `  <li>${d.iso ? `<time datetime="${d.iso}">${czDate(d.iso)}</time> ` : ""}${esc(d.text)}</li>`)
    .join("\n")}\n</ul>`,

  button: (b) => `<p><a class="btn" href="${esc(hrefOf(b.url))}">${esc(b.text)}</a></p>`,

  image: (b) => {
    const src = hrefOf(b.src);
    if (!src) return "";
    const img = `<img src="${esc(src)}" alt="${esc(b.alt)}" loading="lazy">`;
    return b.caption
      ? `<figure>${img}<figcaption>${esc(b.caption)}</figcaption></figure>`
      : `<p>${img}</p>`;
  },

  // PDF jako obrázek: stránky PDF převedla administrace na JPEG (widget „pdf_obrazky“ v admin/index.html),
  // `pdf` = { file: "/assets/uploads/x.pdf", pages: [{ src, width, height }] }. Bez obrázků zbude jen odkaz.
  pdf: (b) => {
    const p = b.pdf || {};
    const href = hrefOf(p.file);
    if (!href) return "";
    const alt = String(b.alt || "").trim() || "Dokument PDF";
    const pages = (p.pages || []).filter((pg) => pg && pg.src);
    const imgs = pages.map((pg, i) => {
      const size = pg.width > 0 && pg.height > 0 ? ` width="${Math.round(pg.width)}" height="${Math.round(pg.height)}"` : "";
      const text = pages.length > 1 ? `${alt} – strana ${i + 1}` : alt;
      return `<p><img src="${esc(hrefOf(pg.src))}" alt="${esc(text)}"${size} loading="lazy"></p>`;
    });
    return `${imgs.join("\n")}${imgs.length ? "\n" : ""}<ul class="doc-list">\n`
      + `  <li><a href="${esc(href)}"><span class="doc-badge">PDF</span>Stáhnout PDF</a></li>\n</ul>`;
  },

  // Mapa nebo video (YouTube, Vimeo, Mapy.cz, OpenStreetMap, Google Mapy) – jen ze známých služeb, viz embedUrl
  embed: (b) => {
    const src = embedUrl(b.url);
    return src ? `<iframe class="embed" title="${esc(b.title || "Mapa nebo video")}" loading="lazy" src="${esc(src)}" allowfullscreen></iframe>` : "";
  },
};

// Bloky se seznamem z Nastavení: redaktor vidí blok s popisem, ne kód. Na webu (i v náhledu) se
// vykreslí jako text se zápisem {{ … }} – ten nahradí `pre` (eleventy.config.js / admin siteVars).
const FROM_SETTINGS = {
  zvoneni: (b) => `{{ site.zvoneni | ${b.format === "seznam" ? "seznam" : "radky"} }}`,
  infz: (b) => `{{ infz.${b.list === "poskytnuteInformace" ? "poskytnuteInformace" : "vyrocniZpravy"} }}`,
};

export function renderBlocks(blocks, md, pre = (s) => s) {
  if (!Array.isArray(blocks)) return "";
  return blocks
    .map((b) => (b && FROM_SETTINGS[b.type] ? { type: "text", body: FROM_SETTINGS[b.type](b) } : b))
    .filter((b) => b && RENDER[b.type])
    .map((b) => RENDER[b.type](mapStrings(b, pre), md))
    .join("\n")
    // poznámka „[DOPLNÍ ŠKOLA: …]“ se na webu zvýrazní – redaktor nepíše <mark>
    .replace(/(?<!<mark>)\\?\[DOPLNÍ ŠKOLA:[^\]]*\]/g, (m) => `<mark>${m.replace(/^\\/, "")}</mark>`);
}

// Projde všechny textové hodnoty bloku (i v seznamech) funkcí `pre` – zápisy {{ site.… }} se tak
// nahradí dřív, než se text převede na HTML (fungují pak i v adrese odkazu a v buňce tabulky).
function mapStrings(value, pre) {
  if (typeof value === "string") return pre(value);
  if (Array.isArray(value)) return value.map((v) => mapStrings(v, pre));
  if (value && typeof value === "object") {
    return Object.fromEntries(Object.entries(value).map(([k, v]) => [k, k === "type" ? v : mapStrings(v, pre)]));
  }
  return value;
}

export const BLOCK_TYPES = [...Object.keys(RENDER), ...Object.keys(FROM_SETTINGS)];

// Výřez náhledu článku ze strany PDF (pdf.cover): posun a přiblížení z editoru v administraci.
// Vrací { pos, zoom } pro počítač a { posM, zoomM } pro mobil/tablet (bez cover_m* = jako počítač),
// nebo null (vlastní Obrázek má přednost a ořezává se na střed).
// Čísla z CMS se ořežou do rozsahu – jdou do atributu style.
export function coverFit(image, pdf) {
  if (image || !pdf || !pdf.cover) return null;
  const num = (v, min, max, def) => (Number.isFinite(Number(v)) && v !== "" && v !== null ? Math.min(max, Math.max(min, Number(v))) : def);
  const x = num(pdf.cover_x, 0, 100, 50), y = num(pdf.cover_y, 0, 100, 50), zoom = num(pdf.cover_zoom, 1, 4, 1);
  const mx = num(pdf.cover_mx, 0, 100, x), my = num(pdf.cover_my, 0, 100, y), mzoom = num(pdf.cover_mzoom, 1, 4, zoom);
  const pos = (a, b) => `${Math.round(a * 10) / 10}% ${Math.round(b * 10) / 10}%`;
  return { pos: pos(x, y), zoom: Math.round(zoom * 100) / 100, posM: pos(mx, my), zoomM: Math.round(mzoom * 100) / 100 };
}
