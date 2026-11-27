// Výpis /aktuality/ – nadpis, popis a záhlaví z „Nastavení → Stránka Aktuality“ (src/_data/aktualityPage.json).
export default {
  eleventyComputed: {
    title: (data) => data.aktualityPage.title,
    description: (data) => data.aktualityPage.description,
  },
};
