// Lokální vývoj / náhled pro redaktory: `npm start`
//
// Proč vlastní skript místo `eleventy --serve`: na Windows vestavěný watcher Eleventy 3
// nespolehlivě zachytí soubory, které zapíše decap-server (nový článek, smazání, někdy i úpravu).
// Tady sledujeme celou složku src/ přes fs.watch, při každé změně web sestavíme NAČISTO
// do dočasné složky (.cache/…) a teprve hotový výsledek vyměníme za obsluhovanou složku _site.
// Server tak nikdy neobsluhuje prázdnou ani rozepsanou složku (žádné 404 během sestavení)
// a stránky smazaných článků zmizí. Prohlížeč se pak sám obnoví – kromě administrace /admin/,
// kde by obnovení smazalo rozepsaný formulář.
//
// Produkce (Cloudflare) tohle nepoužívá – tam běží `npm run build`.
//
// Proměnné prostředí: PORT (výchozí 8082), OUT_DIR (obsluhovaná složka, výchozí _site).

import fs from "node:fs";
import path from "node:path";
import { spawn } from "node:child_process";
import EleventyDevServer from "@11ty/eleventy-dev-server";

const PORT = Number(process.env.PORT || 8082);
const SRC = "src";
const OUT = process.env.OUT_DIR || "_site";
// Pracovní složky leží v .cache/ (je v .gitignore) na stejném disku – přejmenování je okamžité.
const WORK = ".cache";
const NEXT = path.join(WORK, `dev-next-${path.basename(OUT)}`);
const OLD = path.join(WORK, `dev-old-${path.basename(OUT)}`);

// Každé sestavení běží v samostatném procesu – Eleventy si jinak v jednom procesu drží
// mezipaměť obsahu souborů a úprava existujícího článku by se neprojevila.
const ELEVENTY_CLI = path.join(process.cwd(), "node_modules", "@11ty", "eleventy", "cmd.cjs");
function runEleventy(outDir) {
  return new Promise((resolve, reject) => {
    const child = spawn(process.execPath, [ELEVENTY_CLI, "--quiet", `--output=${outDir}`],
      // DEV=1: bez zmenšování PDF (lib/pdf-compress.js), ať je každé přegenerování rychlé
      { stdio: ["ignore", "ignore", "inherit"], env: { ...process.env, DEV: "1" } });
    child.on("error", reject);
    child.on("exit", (code) => (code === 0 ? resolve() : reject(new Error(`Eleventy skončil s kódem ${code}`))));
  });
}

const rm = (p) => fs.rmSync(p, { recursive: true, force: true, maxRetries: 5, retryDelay: 100 });

// Hotové sestavení (NEXT) vymění za obsluhovanou složku (OUT).
// 1. pokus: dvě přejmenování (OUT → OLD, NEXT → OUT) – trvá zlomek milisekundy.
// Na Windows přejmenování složky selže, když je v ní právě otevřený soubor (server ho čte,
// antivir, Průzkumník…). Pak obsah jen srovnáme soubor po souboru (sync), OUT přitom nezmizí.
function publish() {
  if (!fs.existsSync(OUT)) { fs.renameSync(NEXT, OUT); return "nová složka"; }
  try {
    rm(OLD);
    fs.renameSync(OUT, OLD);
  } catch {
    syncDir(NEXT, OUT);
    rm(NEXT);
    return "srovnání souborů";
  }
  try {
    fs.renameSync(NEXT, OUT);
  } catch {
    fs.renameSync(OLD, OUT); // vrátit původní složku a srovnat po souborech
    syncDir(NEXT, OUT);
    rm(NEXT);
    return "srovnání souborů";
  }
  try { rm(OLD); } catch { /* smaže se při příštím sestavení */ }
  return "výměna složky";
}

// Srovná složku `to` podle `from`: změněné soubory zapíše přes dočasný soubor + přejmenování
// (čtenář nikdy nedostane napůl zapsaný soubor), nadbytečné soubory a složky smaže.
function syncDir(from, to) {
  fs.mkdirSync(to, { recursive: true });
  const wanted = new Set(fs.readdirSync(from));
  for (const name of fs.readdirSync(to)) {
    if (!wanted.has(name)) rm(path.join(to, name));
  }
  for (const name of wanted) {
    const src = path.join(from, name);
    const dest = path.join(to, name);
    const srcIsDir = fs.statSync(src).isDirectory();
    const destStat = fs.statSync(dest, { throwIfNoEntry: false });
    if (destStat && destStat.isDirectory() !== srcIsDir) rm(dest);
    if (srcIsDir) { syncDir(src, dest); continue; }
    if (destStat && destStat.isFile() && destStat.size === fs.statSync(src).size
        && fs.readFileSync(src).equals(fs.readFileSync(dest))) continue;
    const tmp = `${dest}.dev-tmp`;
    fs.copyFileSync(src, tmp);
    try {
      fs.renameSync(tmp, dest);
    } catch {
      rm(tmp);
      fs.copyFileSync(src, dest);
    }
  }
}

let building = false;
let pending = false;
let timer;

async function build(reason) {
  if (building) { pending = true; return; }
  building = true;
  const started = Date.now();
  try {
    fs.mkdirSync(WORK, { recursive: true });
    rm(NEXT);
    await runEleventy(NEXT);
    const how = publish();
    console.log(`[dev] Sestaveno za ${Date.now() - started} ms${reason ? ` (${reason})` : ""} – ${how}`);
    server?.reload({});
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

// Administrace bez live-reloadu: HTML stránky pod /admin/ vrátíme sami (jako Response s Bufferem),
// takže do nich dev server nevloží reload-client.js a obnovení webu nezahodí rozepsaný formulář.
// Ostatní soubory (config.yml…) a neexistující cesty obslouží server běžně.
function adminWithoutReload({ url }) {
  let rel = decodeURIComponent(url.pathname);
  if (rel.endsWith("/")) rel += "index.html";
  if (!rel.endsWith(".html")) return;
  const root = path.resolve(OUT);
  const file = path.resolve(root, "." + rel);
  if (!file.startsWith(root + path.sep)) return;
  let body;
  try { body = fs.readFileSync(file); } catch { return; }
  return new Response(body, {
    headers: { "Content-Type": "text/html; charset=utf-8", "Cache-Control": "no-store" },
  });
}

// Textové soubory s češtinou (llms.txt, robots.txt) s kódováním UTF-8 – dev server posílá jen „text/plain“
// a prohlížeč pak diakritiku rozsype. Na Cloudflare totéž zajišťuje soubor src/_headers.
function txtUtf8({ url }) {
  let body;
  try { body = fs.readFileSync(path.join(OUT, url.pathname)); } catch { return; }
  return new Response(body, { headers: { "Content-Type": "text/plain; charset=utf-8", "Cache-Control": "no-store" } });
}

let server;
await build("start");
server = EleventyDevServer.getServer("skola-web", OUT, {
  liveReload: true,
  domDiff: false,
  onRequest: { "/admin/*": adminWithoutReload, "/llms.txt": txtUtf8, "/robots.txt": txtUtf8 },
});
server.serve(PORT);
console.log(`[dev] Web: http://localhost:${PORT}/   Administrace: http://localhost:${PORT}/admin/`);
console.log("[dev] Sleduji změny v src/ … (ukončení: Ctrl+C)");

fs.watch(SRC, { recursive: true }, (event, name) => {
  if (!name) return;
  schedule(`${event === "rename" ? "přidáno/smazáno" : "změna"}: ${name.split(path.sep).join("/")}`);
});
// Vykreslování bloků stránek (lib/) a konfigurace Eleventy – každé sestavení běží v novém procesu,
// takže se změna projeví bez restartu.
fs.watch("lib", { recursive: true }, (event, name) => name && schedule(`změna: lib/${name}`));
fs.watch(".", (event, name) => name === "eleventy.config.js" && schedule("změna: eleventy.config.js"));

// Proxy administrace (decap-server) na portu 8081 – spouští se sama, takže stačí jedno `npm start`.
// Běží z kořene repozitáře (cesty v config.yml začínají cms-static/…). Vypnout: CMS_PROXY=0.
let proxy;
if (process.env.CMS_PROXY !== "0") {
  const PROXY_CLI = path.join(process.cwd(), "node_modules", "decap-server", "dist", "index.js");
  if (fs.existsSync(PROXY_CLI)) {
    const repoRoot = path.resolve(process.cwd(), "..");
    proxy = spawn(process.execPath, [PROXY_CLI], {
      cwd: repoRoot,
      env: { ...process.env, PORT: "8081", GIT_REPO_DIRECTORY: repoRoot, LOG_LEVEL: "warn" },
      stdio: ["ignore", "ignore", "inherit"],
    });
    proxy.on("exit", (code) => {
      if (code) console.error(`[dev] Proxy administrace skončila (kód ${code}) – běží už jiná na portu 8081?`);
    });
    console.log("[dev] Administrace ukládá do souborů přes proxy na portu 8081 (bez přihlášení).");
  } else {
    console.log("[dev] decap-server není nainstalovaný (npm install) – administrace se nepřipojí.");
  }
}

async function shutdown() {
  proxy?.kill();
  await server.close();
  process.exit(0);
}
process.on("SIGINT", shutdown);
process.on("SIGTERM", shutdown);
