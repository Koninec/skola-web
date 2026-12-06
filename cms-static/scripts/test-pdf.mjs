// Kontrola zmenšování PDF: `npm test`
import assert from "node:assert";
import { PDFDocument, StandardFonts } from "pdf-lib";
import sharp from "sharp";
import { compressPdf } from "../lib/pdf-compress.js";

// fotka 4000×3000 se šumem (jako z mobilu), aby JPEG byl velký
const raw = Buffer.alloc(4000 * 3000 * 3);
for (let i = 0; i < raw.length; i++) raw[i] = (i * 2654435761) >>> 24;
const photo = await sharp(raw, { raw: { width: 4000, height: 3000, channels: 3 } }).jpeg({ quality: 95 }).toBuffer();

async function makePdf(withPhoto) {
  const doc = await PDFDocument.create();
  const page = doc.addPage([595, 842]);
  page.drawText("Vyrocni zprava", { x: 50, y: 800, font: await doc.embedFont(StandardFonts.Helvetica) });
  if (withPhoto) page.drawImage(await doc.embedJpg(photo), { x: 50, y: 300, width: 495, height: 371 });
  doc.addPage();
  return Buffer.from(await doc.save());
}

const input = await makePdf(true);
const result = await compressPdf(input);
assert.ok(result, "PDF s velkou fotkou se má zmenšit");
assert.ok(result.output.length < input.length / 2, "zmenšení aspoň na polovinu");
assert.strictEqual(result.images, 1);
const out = await PDFDocument.load(result.output);
assert.strictEqual(out.getPageCount(), 2, "počet stránek beze změny");

// PDF bez fotek, poškozené PDF → originál zůstane
assert.strictEqual(await compressPdf(await makePdf(false)), null);
assert.strictEqual(await compressPdf(Buffer.from("není pdf")), null);
console.log("compressPdf: ok");
