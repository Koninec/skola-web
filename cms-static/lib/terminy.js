// Nejbližší termíny = ruční termíny (src/_data/terminy.json) + články aktualit s vyplněným
// „Termínem akce“ (front matter `termin: { date, until, meta, title }`).
// Ruční termín může místo „Odkazu“ vybrat článek (`article` = adresa článku, např. vanocni-dilny-2026).
// Článek, na který už ruční termín odkazuje, se nepřidá podruhé.
// Stejné pravidlo počítá náhled v administraci (src/admin/index.html → TerminyPreview).
export const articleUrl = (slug) => (slug ? `/aktuality/${slug}/` : "");
const samePage = (url) => String(url || "").replace(/[?#].*$/, "").replace(/\/?$/, "/");

export function mergeTerminy(list, posts) {
  const manual = (list || []).filter(Boolean)
    .map((t) => (t.url || !t.article ? t : { ...t, url: articleUrl(t.article) }));
  const linked = new Set(manual.filter((t) => t.url).map((t) => samePage(t.url)));
  const fromPosts = (posts || [])
    .filter((p) => p && p.data && p.data.termin && p.data.termin.date && !linked.has(samePage(p.url)))
    .map((p) => {
      const t = p.data.termin;
      return { date: t.date, until: t.until || "", meta: t.meta || "", title: t.title || p.data.title, url: p.url };
    });
  return [...manual, ...fromPosts];
}
