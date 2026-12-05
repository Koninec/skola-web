// Rychlá kontrola čtení tabulek: `npm test`
import assert from "node:assert";
import { parseTable, cellMarkdown } from "../lib/blocks.js";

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
