// Rychlá kontrola čtení tabulek: `npm test`
import assert from "node:assert";
import { parseTable, cellMarkdown, safeUrl, decodeEntities, inlineHtml, embedUrl, renderBlocks, htmlSlot, fillSlots } from "../lib/blocks.js";

// řádek rozdělený Enterem uprostřed odkazu nebo textu se spojí zpět
assert.deepStrictEqual(
  parseTable("Jméno | E-mail\n\nLaubová | [a@b.cz]\n\n(mailto:a@b.cz)\nX | dlouhý\ntext"),
  [["Jméno", "E-mail"], ["Laubová", "[a@b.cz](mailto:a@b.cz)"], ["X", "dlouhý text"]]);
// tabulka o jednom sloupci se nespojuje
assert.deepStrictEqual(parseTable("jen\njeden sloupec"), [["jen"], ["jeden sloupec"]]);
// vložení z Excelu (tabulátory) a Markdown tabulka
assert.deepStrictEqual(parseTable("a\tb\n1\t2"), [["a", "b"], ["1", "2"]]);
assert.deepStrictEqual(parseTable("| a | b |\n|---|---|\n| 1 | 2 |"), [["a", "b"], ["1", "2"]]);
// úplně prázdný řádek z mřížky administrace se vynechá
assert.deepStrictEqual(parseTable("| a | b |\n|  |  |\n| 1 |  |"), [["a", "b"], ["1", ""]]);
// „|“ ve {{ … }} nerozdělí buňku
assert.deepStrictEqual(parseTable("Kontakt | Telefon\nŘeditel | {{ site.phoneDirector | odkaz }}\n| a | {{ x | y }} |"),
  [["Kontakt", "Telefon"], ["Ředitel", "{{ site.phoneDirector | odkaz }}"], ["a", "{{ x | y }}"]]);
// samotný e-mail v buňce = odkaz, ostatní text beze změny
assert.strictEqual(cellMarkdown("a.b@skola.cz"), "[a.b@skola.cz](mailto:a.b@skola.cz)");
assert.strictEqual(cellMarkdown("[a@b.cz](mailto:a@b.cz)"), "[a@b.cz](mailto:a@b.cz)");
assert.strictEqual(cellMarkdown("Aj 5. ročníky"), "Aj 5. ročníky");
console.log("parseTable: ok");

// Bezpečnost obsahu: adresy, HTML pole, Mapa / video
assert.strictEqual(safeUrl("https://a.cz/x"), "https://a.cz/x");
assert.strictEqual(safeUrl("/kontakty/#mapa"), "/kontakty/#mapa");
assert.strictEqual(safeUrl("mailto:a@b.cz"), "mailto:a@b.cz");
for (const bad of ["javascript:alert(1)", " JaVa\tScRiPt:x", "data:text/html,x", "vbscript:x"]) assert.strictEqual(safeUrl(bad), "", bad);
assert.strictEqual(safeUrl(decodeEntities("javascript&colon;x")), "");
assert.strictEqual(inlineHtml('© Škola · <a href="https://unsplash.com" target="_blank" rel="noopener">Unsplash</a>'),
  '© Škola · <a href="https://unsplash.com" target="_blank" rel="noopener">Unsplash</a>');
assert.strictEqual(inlineHtml("<strong>a</strong> <em>b</em><br/>"), "<strong>a</strong> <em>b</em><br>");
assert.strictEqual(inlineHtml('<a href="/x.pdf?a=1&amp;b=2">x</a>'), '<a href="/x.pdf?a=1&amp;b=2">x</a>');
assert.strictEqual(inlineHtml("<script>alert(1)</script>"), "&lt;script&gt;alert(1)&lt;/script&gt;");
assert.strictEqual(inlineHtml('<img src=x onerror="alert(1)">'), "&lt;img src=x onerror=&quot;alert(1)&quot;&gt;");
assert.strictEqual(inlineHtml('<a href="javascript:alert(1)" onclick="x">x</a>'), '<a href="#">x</a>');
assert.strictEqual(inlineHtml('<a href="java&#115;cript:x">x</a>'), '<a href="#">x</a>');
assert.strictEqual(inlineHtml("<strong onmouseover=x>a"), "<strong>a");
assert.strictEqual(embedUrl("https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=1"), "https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ");
assert.strictEqual(embedUrl("https://youtu.be/dQw4w9WgXcQ"), "https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ");
assert.strictEqual(embedUrl("https://mapy.cz/s/abc123"), "https://frame.mapy.cz/s/abc123");
assert.strictEqual(embedUrl("https://vimeo.com/76979871"), "https://player.vimeo.com/video/76979871");
assert.ok(embedUrl("https://www.openstreetmap.org/export/embed.html?bbox=1&layer=mapnik").startsWith("https://www.openstreetmap.org/"));
for (const bad of ["https://evil.cz/export/embed.html", "javascript:alert(1)", "http://www.youtube.com/watch?v=dQw4w9WgXcQ",
  "https://www.youtube.com/watch?v=x%22onload", "https://www.google.com/search?q=x"]) assert.strictEqual(embedUrl(bad), "", bad);
const md = { render: (t) => `<p>${t}</p>`, renderInline: (t) => t };
assert.strictEqual(renderBlocks([{ type: "embed", url: "https://evil.cz/", title: "x" }], md), "");
assert.strictEqual(renderBlocks([{ type: "html", code: "<script>alert(1)</script>" }], md), "");
assert.ok(!renderBlocks([{ type: "button", text: "x", url: "javascript:alert(1)" }], md).includes("javascript"));
assert.strictEqual(fillSlots(`<p>${htmlSlot("<ul><li>1</li></ul>")}</p> a ${htmlSlot("<b>x</b>")}`), "<ul><li>1</li></ul> a <b>x</b>");
console.log("bezpečnost obsahu: ok");
// bloky „z Nastavení“ → zápis {{ … }}, který nahradí pre (na webu replaceSitePlaceholders / replaceInfz)
const codes = (blocks) => { const seen = []; renderBlocks(blocks, md, (s) => (seen.push(s), s)); return seen; };
assert.deepStrictEqual(codes([{ type: "zvoneni" }, { type: "zvoneni", format: "seznam" }]), ["{{ site.zvoneni | radky }}", "{{ site.zvoneni | seznam }}"]);
assert.deepStrictEqual(codes([{ type: "infz", list: "poskytnuteInformace" }, { type: "infz", list: "<x>" }]), ["{{ infz.poskytnuteInformace }}", "{{ infz.vyrocniZpravy }}"]);
console.log("bloky z Nastavení: ok");
