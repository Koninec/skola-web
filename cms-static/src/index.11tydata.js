// Úvodní stránka – titulek a popis z „Nastavení → Úvodní stránka – texty“ (src/_data/home.json).
// Funkce (ne řetězce s {{ }}) – text se tak escapuje jen jednou (znaky & " v CMS nevadí).
export default {
  eleventyComputed: {
    fullTitle: (data) => data.home.title,
    description: (data) => data.home.description,
  },
};
