// Eleventy (11ty v3) – konfigurace statického webu ZŠ Podbělohorská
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

export default function (eleventyConfig) {
  // Statické soubory a administrace CMS se jen kopírují
  eleventyConfig.addPassthroughCopy({ "src/assets": "assets" });
  eleventyConfig.addPassthroughCopy({ "src/admin": "admin" });
  eleventyConfig.ignores.add("src/admin/**");
  eleventyConfig.ignores.add("src/assets/**");


  // Markdown: povolit HTML, vypnout „odsazený kód“ (obsah stránek je odsazené HTML)
  eleventyConfig.amendLibrary("md", (md) => {
    md.set({ html: true, linkify: false, typographer: false });
    md.disable("code");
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

  // Nejbližší termíny: seřadit podle data a skrýt proběhlé (rozhoduje „Do“, jinak „Datum“).
  // Vyhodnocuje se při sestavení webu – proto denní automatické sestavení (viz README-CMS.md).
  eleventyConfig.addFilter("upcoming", (list) => {
    const today = todayIso();
    return (list || [])
      .filter((t) => t && toDate(t.date))
      .filter((t) => (isoDay(t.until) || isoDay(t.date)) >= today)
      .sort((a, b) => toDate(a.date) - toDate(b.date));
  });

  // Údaje z „Nastavení → Kontakty a údaje školy“ lze vložit do textu stránky zápisem
  // {{ site.ico }} nebo {{ site.phoneOffice | tel }} (jen tyto dva tvary, nic jiného se nespouští).
  eleventyConfig.addPreprocessor("site-placeholders", "md", (data, content) => {
    if (!content || !content.includes("{{")) return content;
    return content.replace(/\{\{\s*site\.([A-Za-z0-9_]+)\s*(\|\s*tel\s*)?\}\}/g, (match, key, tel) => {
      const value = data.site && data.site[key];
      if (value === undefined || value === null || typeof value === "object") return match;
      return escapeHtml(tel ? telHref(value) : value);
    });
  });

  // Krátký výtah z HTML obsahu (pro karty aktualit bez vlastního perexu)
  eleventyConfig.addFilter("excerpt", (html, length = 200) => {
    const text = String(html || "").replace(/<[^>]+>/g, " ").replace(/\s+/g, " ").trim();
    if (text.length <= length) return text;
    return text.slice(0, text.lastIndexOf(" ", length)) + "…";
  });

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
