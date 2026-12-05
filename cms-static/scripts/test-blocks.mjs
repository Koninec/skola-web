// Rychlá kontrola čtení tabulek: `npm test`
import assert from "node:assert";
import { parseTable } from "../lib/blocks.js";

// řádek rozdělený Enterem uprostřed odkazu nebo textu se spojí zpět
assert.deepStrictEqual(
  parseTable("Jméno | E-mail\n\nLaubová | [a@b.cz]\n\n(mailto:a@b.cz)\nX | dlouhý\ntext"),
  [["Jméno", "E-mail"], ["Laubová", "[a@b.cz](mailto:a@b.cz)"], ["X", "dlouhý text"]]);
// tabulka o jednom sloupci se nespojuje
assert.deepStrictEqual(parseTable("jen\njeden sloupec"), [["jen"], ["jeden sloupec"]]);
// vložení z Excelu (tabulátory) a Markdown tabulka
assert.deepStrictEqual(parseTable("a\tb\n1\t2"), [["a", "b"], ["1", "2"]]);
assert.deepStrictEqual(parseTable("| a | b |\n|---|---|\n| 1 | 2 |"), [["a", "b"], ["1", "2"]]);
console.log("parseTable: ok");
