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

// Školní rok: září–srpen (např. 15. 10. 2026 → 2026/2027)
function schoolYear(value) {
  const d = toDate(value);
  const y = d.getUTCFullYear();
  const start = d.getUTCMonth() >= 8 ? y : y - 1;
  return { id: `rok-${start}-${start + 1}`, title: `${start}/${start + 1}` };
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
    const day = d.getUTCDate();
    const m = d.getUTCMonth();
    const y = d.getUTCFullYear();
    switch (format) {
      case "iso": return d.toISOString().slice(0, 10);
      case "weekday": return `${WEEKDAYS[d.getUTCDay()]} ${day}. ${m + 1}. ${y}`;
      case "month": return `${MONTHS[m]} ${y}`;
      case "day": return `${day}.`;
      case "monthGen": return MONTHS_GEN[m];
      case "year": return String(y);
      default: return `${day}. ${m + 1}. ${y}`;
    }
  });

  // "774 115 292" → "+420774115292" (pro odkazy tel:)
  eleventyConfig.addFilter("tel", (value) => {
    const digits = String(value || "").replace(/[^\d+]/g, "");
    if (digits.startsWith("+")) return digits;
    if (digits.startsWith("00")) return "+" + digits.slice(2);
    return "+420" + digits;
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

  // Najde sekci menu podle názvu (front matter `section`)
  eleventyConfig.addFilter("navSection", (menu, title) =>
    (menu || []).find((item) => item.title === title));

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
