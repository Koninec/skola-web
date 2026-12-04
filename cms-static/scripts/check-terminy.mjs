// Kontrola slučování Nejbližších termínů s termíny z aktualit (lib/terminy.js): node scripts/check-terminy.mjs
import assert from "node:assert/strict";
import { mergeTerminy } from "../lib/terminy.js";

const post = (slug, termin, title = "Článek " + slug) => ({ url: `/aktuality/${slug}/`, data: { title, termin } });
const posts = [
  post("a", { date: "2027-01-10", meta: "úterý" }),                 // přidá se, název = nadpis článku
  post("b", { date: "2027-02-01", title: "Krátce" }),               // přidá se s vlastním názvem
  post("c", { date: "2027-03-01" }),                                // už odkazovaný přes Odkaz → nepřidá se
  post("d", { date: "2027-04-01" }),                                // už odkazovaný přes výběr článku → nepřidá se
  post("e", { date: "", until: "", meta: "", title: "" }),          // prázdný termín z CMS → nic
  post("f", undefined),                                             // článek bez termínu → nic
];
const manual = [
  { date: "2027-03-01", title: "Ruční C", url: "/aktuality/c/#program" },
  { date: "2027-04-01", title: "Ruční D", url: "", article: "d" },
  { date: "2027-05-01", title: "Bez odkazu" },
];

const merged = mergeTerminy(manual, posts);
assert.deepEqual(merged.map((t) => t.title), ["Ruční C", "Ruční D", "Bez odkazu", "Článek a", "Krátce"]);
assert.equal(merged[1].url, "/aktuality/d/");                         // výběr článku → odkaz
assert.deepEqual(merged[3], { date: "2027-01-10", until: "", meta: "úterý", title: "Článek a", url: "/aktuality/a/" });
assert.deepEqual(mergeTerminy(manual, undefined), manual.map((t) => (t.article ? { ...t, url: "/aktuality/d/" } : t)));
assert.deepEqual(mergeTerminy(undefined, undefined), []);
console.log("check-terminy: OK");
