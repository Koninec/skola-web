// Společná data pro všechny články v src/aktuality/*.md
import { coverFit } from "../../lib/blocks.js";

// Popis pro vyhledávače a náhled při sdílení: nejvýš 160 znaků (Google delší text zkrátí)
const shorten = (text, max = 160) => {
  const t = String(text || "").replace(/<[^>]+>/g, " ").replace(/\s+/g, " ").trim();
  if (t.length <= max) return t;
  return t.slice(0, t.lastIndexOf(" ", max - 1)).replace(/[\s.,;:–-]+$/, "") + "…";
};

// Fotka vybraná v administraci (pole „fotka“): jen id ze seznamu _data/fotky.json, jinak nic
const stockUrl = (data) => (data.fotky?.fotky || []).includes(data.fotka)
  ? `https://images.unsplash.com/${data.fotka}?auto=format&fit=crop&w=1200&q=70` : "";

export default {
  layout: "article.njk",
  permalink: (data) => `/aktuality/${data.page.fileSlug}/`,
  eleventyComputed: {
    // náhledový obrázek (karta, sdílení): Obrázek → strana PDF zaškrtnutá jako „Náhled článku“
    thumb: (data) => data.image || (data.pdf && data.pdf.cover) || stockUrl(data),
    // obrázek v článku: vlastní Obrázek → vybraná fotka
    articleImage: (data) => data.image || stockUrl(data),
    // „Bez fotky“: karta bez náhodné zástupné fotky
    bezFotky: (data) => data.fotka === "bez",
    // výřez strany PDF na kartě (posun, přiblížení) – null u vlastního Obrázku
    thumbFit: (data) => coverFit(data.image, data.pdf),
    // vlastní popis → perex → začátek textu článku (bez značek Markdownu) → nadpis
    description: (data) => {
      const own = data.description || data.perex;
      if (own) return shorten(own);
      const body = String(data.page?.rawInput || "")
        .replace(/<[^>]+>/g, " ")                          // HTML značky
        .replace(/!\[[^\]]*\]\([^)]*\)/g, " ")            // obrázky
        .replace(/\[([^\]]*)\]\([^)]*\)/g, "$1")           // odkazy → jen text
        .replace(/\{#[^}]*\}|[#*_>`|\\]/g, " ");           // nadpisy, kotvy, zvýraznění
      const text = shorten(body);
      return text.length >= 60 ? text : `${data.title} – aktuality ZŠ Podbělohorská`;
    },
  },
};
