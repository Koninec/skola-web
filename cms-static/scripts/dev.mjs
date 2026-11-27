// Lokální vývoj / náhled pro redaktory: `npm start`
//
// Proč vlastní skript místo `eleventy --serve`: na Windows vestavěný watcher Eleventy 3
// nespolehlivě zachytí soubory, které zapíše decap-server (nový článek, smazání, někdy i úpravu).
// Tady sledujeme celou složku src/ přes fs.watch, při každé změně web sestavíme NAČISTO
// (takže zmizí i stránky smazaných článků) a prohlížeč se sám obnoví.
//
// Produkce (Netlify) tohle nepoužívá – tam běží `npm run build`.

import fs from "node:fs";
import path from "node:path";
import { spawn } from "node:child_process";
import EleventyDevServer from "@11ty/eleventy-dev-server";

// Každé sestavení běží v samostatném procesu – Eleventy si jinak v jednom procesu drží
// mezipaměť obsahu souborů a úprava existujícího článku by se neprojevila.
const ELEVENTY_CLI = path.join(process.cwd(), "node_modules", "@11ty", "eleventy", "cmd.cjs");
function runEleventy() {
  return new Promise((resolve, reject) => {
    const child = spawn(process.execPath, [ELEVENTY_CLI, "--quiet"], { stdio: ["ignore", "ignore", "inherit"] });
    child.on("error", reject);
    child.on("exit", (code) => (code === 0 ? resolve() : reject(new Error(`Eleventy skončil s kódem ${code}`))));
  });
}

const PORT = Number(process.env.PORT || 8082);
const SRC = "src";
const OUT = "_site";

let building = false;
let pending = false;
let timer;

async function build(reason) {
  if (building) { pending = true; return; }
  building = true;
  const started = Date.now();
  try {
    fs.rmSync(OUT, { recursive: true, force: true });
    await runEleventy();
    console.log(`[dev] Sestaveno za ${Date.now() - started} ms${reason ? ` (${reason})` : ""}`);
    server.reload({});
  } catch (err) {
    console.error("[dev] Chyba sestavení:", err?.message || err);
  } finally {
    building = false;
    if (pending) { pending = false; schedule("další změny během sestavení"); }
  }
}

function schedule(reason) {
  clearTimeout(timer);
  timer = setTimeout(() => build(reason), 250);
}

const server = EleventyDevServer.getServer("skola-web", OUT, { liveReload: true, domDiff: false });

await build("start");
server.serve(PORT);
console.log(`[dev] Web: http://localhost:${PORT}/   Administrace: http://localhost:${PORT}/admin/`);
console.log("[dev] Sleduji změny v src/ … (ukončení: Ctrl+C)");

fs.watch(SRC, { recursive: true }, (event, name) => {
  if (!name) return;
  schedule(`${event === "rename" ? "přidáno/smazáno" : "změna"}: ${name.split(path.sep).join("/")}`);
});

process.on("SIGINT", async () => { await server.close(); process.exit(0); });
