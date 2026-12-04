// Kontrola bloku „PDF jako obrázek“ (lib/blocks.js → pdf): node scripts/check-pdf-blok.mjs
import assert from "node:assert/strict";
import { renderBlocks, coverFit } from "../lib/blocks.js";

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

// výřez náhledu článku ze strany PDF
assert.equal(coverFit("/vlastni.jpg", { cover: "/a.jpg" }), null);               // vlastní Obrázek má přednost
assert.equal(coverFit("", null), null);
assert.deepEqual(coverFit("", { cover: "/a.jpg" }), { pos: "50% 50%", zoom: 1, posM: "50% 50%", zoomM: 1 });  // bez posunu → střed
assert.deepEqual(coverFit("", { cover: "/a.jpg", cover_x: 150, cover_y: -3, cover_zoom: 9 }),  // mimo rozsah → ořez; mobil jako PC
  { pos: "100% 0%", zoom: 4, posM: "100% 0%", zoomM: 4 });
assert.deepEqual(coverFit("", { cover: "/a.jpg", cover_x: "12.34", cover_y: "x;}", cover_zoom: 1.5 }),
  { pos: "12.3% 50%", zoom: 1.5, posM: "12.3% 50%", zoomM: 1.5 });
assert.deepEqual(coverFit("", { cover: "/a.jpg", cover_x: 10, cover_mx: 80, cover_my: 20, cover_mzoom: 2 }),  // vlastní výřez pro mobil
  { pos: "10% 50%", zoom: 1, posM: "80% 20%", zoomM: 2 });
console.log("OK – blok PDF jako obrázek");
