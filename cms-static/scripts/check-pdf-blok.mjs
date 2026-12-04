// Kontrola bloku „PDF jako obrázek“ (lib/blocks.js → pdf): node scripts/check-pdf-blok.mjs
import assert from "node:assert/strict";
import { renderBlocks } from "../lib/blocks.js";

const md = { render: (t) => t, renderInline: (t) => t };
const r = (b) => renderBlocks([{ type: "pdf", ...b }], md);

const pdf = { file: "/assets/uploads/pozvanka 1.pdf", pages: [
  { src: "/assets/uploads/pozvanka-1.jpg", width: 1600, height: 2263 }, { src: "/assets/uploads/pozvanka-2.jpg" }] };
const two = r({ pdf, alt: 'Pozvánka "Vánoce"' });
assert.match(two, /alt="Pozvánka &quot;Vánoce&quot; – strana 1" width="1600" height="2263" loading="lazy"/);
assert.match(two, /pozvanka-2\.jpg" alt="[^"]+ – strana 2" loading="lazy"/);   // bez rozměrů → bez width/height
assert.match(two, /href="\/assets\/uploads\/pozvanka%201\.pdf"><span class="doc-badge">PDF<\/span>Stáhnout PDF/);

const one = r({ pdf: { file: "/a.pdf", pages: [{ src: "/a-1.jpg" }] } });
assert.match(one, /alt="Dokument PDF" loading/);                                 // prázdný popis → náhradní text, bez „strana 1“
assert.equal(r({ pdf: { file: "/a.pdf" } }).includes("<img"), false);           // převod selhal → jen odkaz
assert.equal(r({ pdf: null }), "");                                             // PDF odebrané → nic
assert.equal(r({}), "");
console.log("OK – blok PDF jako obrázek");
