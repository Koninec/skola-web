// Zmenšení velkých PDF při sestavení webu: přepočítá jen fotky (JPEG) uvnitř PDF na rozumné
// rozlišení. Text, písma, tabulky, odkazy ani počet stránek se nemění – každý jiný objekt PDF
// se po uložení porovná s originálem bajt po bajtu. Když kontrola neprojde, zůstane originál.
// Originál v repozitáři (src/) se nikdy nepřepisuje, mění se jen kopie v _site/.
import fs from "node:fs/promises";
import path from "node:path";
import { PDFDocument, PDFName, PDFNumber, PDFRawStream } from "pdf-lib";
import sharp from "sharp";

const MAX_SIDE = 2000; // px – na stránce A4 zhruba 240 dpi, pro tisk i obrazovku dost
const QUALITY = 82;
const MIN_PDF = 5 * 1024 * 1024; // menší PDF se neřeší
const HOST_LIMIT = 25 * 1024 * 1024; // Cloudflare Pages: největší povolený soubor

const name = (dict, key) => dict.get(PDFName.of(key))?.toString();

// Jen obyčejné RGB / šedé JPEG fotky bez masek a zvláštního dekódování – u ostatních by
// přepočet mohl změnit barvy nebo průhlednost, takže zůstanou beze změny.
function isPlainJpeg(dict) {
  if (name(dict, "Subtype") !== "/Image" || name(dict, "Filter") !== "/DCTDecode") return false;
  if (name(dict, "BitsPerComponent") !== "8") return false;
  if (!["/DeviceRGB", "/DeviceGray"].includes(name(dict, "ColorSpace"))) return false;
  return !["Decode", "DecodeParms", "Mask", "ImageMask"].some((k) => dict.has(PDFName.of(k)));
}

function fingerprint(obj) {
  return obj instanceof PDFRawStream ? `${obj.dict}\n${Buffer.from(obj.contents).toString("base64")}` : String(obj);
}

async function shrinkJpeg(bytes, gray) {
  const out = await sharp(bytes)
    .resize({ width: MAX_SIDE, height: MAX_SIDE, fit: "inside", withoutEnlargement: true })
    .jpeg({ quality: QUALITY, mozjpeg: true })
    .toBuffer({ resolveWithObject: true });
  if (out.info.channels !== (gray ? 1 : 3)) return null; // jiný počet barevných kanálů → nechat originál
  return out;
}

// Vrátí zmenšené PDF, nebo null, když zmenšit nejde nebo by se cokoli kromě fotek změnilo.
export async function compressPdf(input) {
  let doc;
  try {
    doc = await PDFDocument.load(input, { updateMetadata: false });
  } catch {
    return null; // šifrované nebo poškozené PDF se nechá být
  }
  const before = new Map();
  const changed = new Set();
  for (const [ref, obj] of doc.context.enumerateIndirectObjects()) {
    if (obj instanceof PDFRawStream && isPlainJpeg(obj.dict)) {
      const out = await shrinkJpeg(obj.contents, name(obj.dict, "ColorSpace") === "/DeviceGray").catch(() => null);
      if (out && out.data.length < obj.contents.length * 0.9) {
        const dict = obj.dict.clone(doc.context);
        dict.set(PDFName.of("Width"), PDFNumber.of(out.info.width));
        dict.set(PDFName.of("Height"), PDFNumber.of(out.info.height));
        doc.context.assign(ref, PDFRawStream.of(dict, out.data));
        changed.add(ref.toString());
        continue;
      }
    }
    before.set(ref.toString(), fingerprint(obj));
  }
  if (!changed.size) return null;
  const output = Buffer.from(await doc.save({ useObjectStreams: false, updateFieldAppearances: false }));
  if (output.length >= input.length) return null;

  // Kontrola: stejný počet stránek a všechny objekty kromě přepočítaných fotek beze změny.
  const check = await PDFDocument.load(output, { updateMetadata: false });
  if (check.getPageCount() !== doc.getPageCount()) return null;
  let same = 0;
  for (const [ref, obj] of check.context.enumerateIndirectObjects()) {
    const key = ref.toString();
    if (changed.has(key)) continue;
    if (before.get(key) !== fingerprint(obj)) return null;
    same++;
  }
  if (same !== before.size) return null;
  return { output, images: changed.size };
}

async function* pdfFiles(dir) {
  for (const entry of await fs.readdir(dir, { withFileTypes: true })) {
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) yield* pdfFiles(full);
    else if (entry.name.toLowerCase().endsWith(".pdf")) yield full;
  }
}

const mb = (n) => `${(n / 1024 / 1024).toFixed(1)} MB`;

// Projde publikovanou složku (_site) a velká PDF nahradí zmenšenou kopií.
export async function shrinkPdfs(outputDir) {
  for await (const file of pdfFiles(outputDir)) {
    const input = await fs.readFile(file);
    if (input.length < MIN_PDF) continue;
    const result = await compressPdf(input);
    const rel = path.relative(outputDir, file);
    if (result) {
      await fs.writeFile(file, result.output);
      console.log(`[pdf] ${rel}: ${mb(input.length)} → ${mb(result.output.length)} (${result.images} fotek)`);
    }
    const size = result ? result.output.length : input.length;
    if (size > HOST_LIMIT) console.warn(`[pdf] POZOR: ${rel} má ${mb(size)}, víc než hosting dovolí (25 MB). Zmenšete ho ručně nebo rozdělte.`);
  }
}
