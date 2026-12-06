#!/usr/bin/env node
// Správa redaktorů, kteří se do administrace přihlašují e-mailem a heslem.
// Spouštět ve složce cms-oauth (po `npx wrangler login`):
//
//   node redaktori.mjs pridat jana.novakova@skola.cz "Jana Nováková"   -> vypíše nové heslo
//   node redaktori.mjs heslo  jana.novakova@skola.cz                   -> nové heslo (stará přihlášení končí)
//   node redaktori.mjs heslo  jana.novakova@skola.cz "vlastni heslo"    -> nastaví zvolené heslo (min. 6 znaků)
//   node redaktori.mjs odebrat jana.novakova@skola.cz                  -> přístup končí do minuty
//   node redaktori.mjs role   jana.novakova@skola.cz admin             -> správce: smí měnit i šablony a kód webu
//   node redaktori.mjs role   jana.novakova@skola.cz redaktor          -> jen obsah z administrace (výchozí)
//   node redaktori.mjs seznam
//
// Heslo se generuje náhodně a ukáže se jen jednou – předejte ho redaktorovi bezpečně (osobně, SMS).
// Ve workeru (KV úložiště USERS) se ukládá jen jeho hash (PBKDF2-SHA256).

import { pbkdf2Sync, randomBytes, randomInt } from "node:crypto";
import { spawnSync } from "node:child_process";
import { mkdtempSync, writeFileSync, rmSync } from "node:fs";
import { tmpdir } from "node:os";
import { join, dirname } from "node:path";
import { fileURLToPath } from "node:url";

const HERE = dirname(fileURLToPath(import.meta.url));
const ITERATIONS = 100000; // víc Cloudflare Workers u PBKDF2 nepodporují

function wrangler(args) {
  const r = spawnSync("npx", ["wrangler", ...args, "--binding", "USERS", "--remote"], {
    cwd: HERE,
    shell: true,
    encoding: "utf8",
  });
  if (r.status !== 0) {
    process.stderr.write(r.stderr || r.stdout || "");
    process.exit(1);
  }
  return r.stdout;
}

function checkEmail(email) {
  const e = String(email || "").trim().toLowerCase();
  if (!/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/.test(e)) {
    console.error(`Neplatný e-mail: ${email}`);
    process.exit(1);
  }
  return e;
}

function newPassword() {
  const abc = "abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789";
  const part = () => Array.from({ length: 5 }, () => abc[randomInt(abc.length)]).join("");
  return `${part()}-${part()}-${part()}`;
}

function hash(password) {
  const salt = randomBytes(16);
  const h = pbkdf2Sync(password, salt, ITERATIONS, 32, "sha256");
  return `pbkdf2$${ITERATIONS}$${salt.toString("base64")}$${h.toString("base64")}`;
}

function put(email, user) {
  const dir = mkdtempSync(join(tmpdir(), "redaktor-"));
  const file = join(dir, "user.json");
  try {
    writeFileSync(file, JSON.stringify(user));
    wrangler(["kv", "key", "put", `user:${email}`, "--path", `"${file}"`]);
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
}

function save(email, name, password = newPassword(), role) {
  put(email, { hash: hash(password), name, ...(role === "admin" ? { role } : {}) });
  console.log(`\nE-mail:  ${email}\nJméno:   ${name}\nHeslo:   ${password}\n`);
  console.log("Heslo se už znovu nezobrazí – předejte ho redaktorovi bezpečně.");
}

function existing(email) {
  const r = spawnSync("npx", ["wrangler", "kv", "key", "get", `user:${email}`, "--binding", "USERS", "--remote"], {
    cwd: HERE,
    shell: true,
    encoding: "utf8",
  });
  try {
    return JSON.parse(r.stdout.trim().split(/\r?\n/).pop());
  } catch {
    return null;
  }
}

const [cmd, arg, ...rest] = process.argv.slice(2);

switch (cmd) {
  case "pridat": {
    const email = checkEmail(arg);
    const name = rest.join(" ").trim();
    if (!name) {
      console.error('Chybí jméno: node redaktori.mjs pridat <e-mail> "Jméno Příjmení"');
      process.exit(1);
    }
    if (/["`$]/.test(name)) {
      console.error("Jméno nesmí obsahovat znaky \" ` $");
      process.exit(1);
    }
    if (existing(email)) {
      console.error(`Účet ${email} už existuje. Nové heslo: node redaktori.mjs heslo ${email}`);
      process.exit(1);
    }
    save(email, name);
    break;
  }
  case "heslo": {
    const email = checkEmail(arg);
    const user = existing(email);
    if (!user) {
      console.error(`Účet ${email} neexistuje.`);
      process.exit(1);
    }
    const own = rest.join(" ");
    if (rest.length && own.length < 6) {
      console.error("Vlastní heslo musí mít aspoň 6 znaků.");
      process.exit(1);
    }
    save(email, user.name || email, own || undefined, user.role);
    break;
  }
  case "role": {
    const email = checkEmail(arg);
    const role = rest[0];
    if (role !== "admin" && role !== "redaktor") {
      console.error("Role je admin nebo redaktor: node redaktori.mjs role <e-mail> admin|redaktor");
      process.exit(1);
    }
    const user = existing(email);
    if (!user) {
      console.error(`Účet ${email} neexistuje.`);
      process.exit(1);
    }
    const { role: _old, ...rest2 } = user;
    put(email, role === "admin" ? { ...rest2, role } : rest2);
    console.log(`Účet ${email}: ${role === "admin" ? "správce (smí měnit celý web)" : "redaktor (jen obsah z administrace)"} – platí do minuty.`);
    break;
  }
  case "odebrat": {
    const email = checkEmail(arg);
    wrangler(["kv", "key", "delete", `user:${email}`]);
    console.log(`Účet ${email} odebrán – přístup do administrace končí nejpozději do minuty.`);
    break;
  }
  case "seznam": {
    const out = wrangler(["kv", "key", "list", "--prefix", "user:"]);
    const keys = JSON.parse(out.slice(out.indexOf("[")));
    if (!keys.length) console.log("Žádní redaktoři s přihlášením e-mailem.");
    for (const k of keys) console.log(k.name.slice(5));
    break;
  }
  default:
    console.log(`Použití (ve složce cms-oauth):
  node redaktori.mjs pridat <e-mail> "Jméno Příjmení"
  node redaktori.mjs heslo <e-mail> [vlastní heslo]
  node redaktori.mjs odebrat <e-mail>
  node redaktori.mjs role <e-mail> admin|redaktor
  node redaktori.mjs seznam`);
}
