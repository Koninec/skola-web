// Přihlášení do administrace (Decap CMS, backend github) na Cloudflare Workers.
// Funguje na GitHub Pages, Netlify i vlastní doméně. Dva způsoby přihlášení:
//   a) účtem GitHub (OAuth) – redaktor potřebuje právo zápisu do repozitáře,
//   b) e-mailem a heslem – účty spravuje správce skriptem redaktori.mjs; do repozitáře
//      pak zapisuje worker tokenem GITHUB_REPO_TOKEN (jen tento jeden repozitář).
//
//   /auth          -> přihlašovací okno (volba GitHub / e-mail + heslo)
//   /auth/github   -> přesměrování na přihlášení GitHubu
//   /callback      -> návrat z GitHubu, výměna kódu za token
//   /login (POST)  -> přihlášení e-mailem a heslem
//   /api/...       -> proxy na api.github.com (v config.yml je api_root)
//
// Proměnné (wrangler.toml) a tajné hodnoty (`npx wrangler secret put …`):
//   ALLOWED_ORIGINS        – adresy webů, kterým se smí předat přihlášení
//   REPO                   – repozitář webu (vlastník/název)
//   GITHUB_CLIENT_ID, GITHUB_CLIENT_SECRET – GitHub OAuth App (tajné)
//   GITHUB_REPO_TOKEN      – fine-grained token jen na REPO, Contents: Read and write (tajné)
//   SESSION_SECRET         – náhodný klíč pro podpis přihlášení e-mailem (tajné)
//   USERS (KV)             – účty redaktorů: user:<email> -> {"hash","name"}

const GH_API = "https://api.github.com";
const SESSION_DAYS = 30;
const MAX_FAILS = 10; // neúspěšných pokusů o heslo na e-mail za 15 minut
const enc = new TextEncoder();
const dec = new TextDecoder();

export default {
  async fetch(request, env) {
    const url = new URL(request.url);
    const p = url.pathname;
    if (p === "/api" || p.startsWith("/api/")) return api(request, env, url);
    if (p === "/auth") return loginPage(url);
    if (p === "/auth/github") return githubRedirect(env, url);
    if (p === "/callback") return githubCallback(request, env, url);
    if (p === "/login" && request.method === "POST") return emailLogin(request, env, url);
    return new Response("Decap CMS – přihlášení do administrace", { status: 200 });
  },
};

// ---------------------------------------------------------------------------------------------
// Přihlašovací okno

function loginPage(url, error = "", status = 200) {
  const scope = url.searchParams.get("scope") || "repo";
  const html = `<!doctype html><html lang="cs"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Přihlášení do administrace</title>
<style>
  body{font:16px/1.5 system-ui,sans-serif;margin:0;display:grid;place-items:center;min-height:100vh;background:#f4f5f7;color:#1d2330}
  main{background:#fff;padding:2rem;border-radius:10px;box-shadow:0 2px 12px rgba(0,0,0,.08);width:min(22rem,90vw)}
  h1{font-size:1.25rem;margin:0 0 1.25rem}
  label{display:block;font-weight:600;margin:.75rem 0 .25rem}
  input{width:100%;box-sizing:border-box;padding:.6rem;border:1px solid #b8bec9;border-radius:6px;font:inherit}
  button,a.btn{display:block;width:100%;box-sizing:border-box;margin-top:1.25rem;padding:.7rem;border:0;border-radius:6px;font:inherit;font-weight:600;text-align:center;text-decoration:none;cursor:pointer}
  button{background:#1f5fbf;color:#fff}
  a.btn{background:#24292f;color:#fff;margin-top:0}
  .or{text-align:center;color:#5b6472;margin:1.25rem 0 0}
  .err{background:#fde8e8;color:#8a1c1c;padding:.6rem .8rem;border-radius:6px;margin:0 0 1rem}
</style></head><body><main>
<h1>Přihlášení do administrace</h1>
${error ? `<p class="err" role="alert">${error}</p>` : ""}
<a class="btn" href="/auth/github?scope=${encodeURIComponent(scope)}">Přihlásit účtem GitHub</a>
<p class="or">nebo e-mailem a heslem</p>
<form method="post" action="/login">
  <label for="email">E-mail</label>
  <input id="email" name="email" type="email" autocomplete="username" required>
  <label for="password">Heslo</label>
  <input id="password" name="password" type="password" autocomplete="current-password" required>
  <button type="submit">Přihlásit</button>
</form>
</main></body></html>`;
  return new Response(html, {
    status,
    headers: { "Content-Type": "text/html; charset=utf-8", "Cache-Control": "no-store" },
  });
}

// ---------------------------------------------------------------------------------------------
// a) GitHub OAuth

function githubRedirect(env, url) {
  const state = crypto.randomUUID();
  const gh = new URL("https://github.com/login/oauth/authorize");
  gh.searchParams.set("client_id", env.GITHUB_CLIENT_ID);
  gh.searchParams.set("redirect_uri", `${url.origin}/callback`);
  gh.searchParams.set("scope", url.searchParams.get("scope") || "repo");
  gh.searchParams.set("state", state);
  return new Response(null, {
    status: 302,
    headers: {
      Location: gh.toString(),
      "Set-Cookie": `decap_oauth_state=${state}; Path=/callback; HttpOnly; Secure; SameSite=Lax; Max-Age=600`,
    },
  });
}

async function githubCallback(request, env, url) {
  const code = url.searchParams.get("code");
  const state = url.searchParams.get("state");
  const cookie = request.headers.get("Cookie") || "";
  const saved = /(?:^|;\s*)decap_oauth_state=([^;]+)/.exec(cookie)?.[1];
  if (!code || !state || state !== saved) {
    return handshake(env, "error", { message: "Neplatný požadavek na přihlášení (state). Zkuste to znovu." });
  }
  const res = await fetch("https://github.com/login/oauth/access_token", {
    method: "POST",
    headers: { Accept: "application/json", "Content-Type": "application/json" },
    body: JSON.stringify({
      client_id: env.GITHUB_CLIENT_ID,
      client_secret: env.GITHUB_CLIENT_SECRET,
      code,
      redirect_uri: `${url.origin}/callback`,
    }),
  });
  const data = await res.json().catch(() => ({}));
  if (!data.access_token) {
    return handshake(env, "error", { message: data.error_description || "GitHub nevrátil token." });
  }
  return handshake(env, "success", { token: data.access_token, provider: "github" });
}

// ---------------------------------------------------------------------------------------------
// b) E-mail a heslo

async function emailLogin(request, env, url) {
  const form = await request.formData();
  const email = String(form.get("email") || "").trim().toLowerCase();
  const password = String(form.get("password") || "");

  const failKey = `fail:${email}`;
  const fails = Number(await env.USERS.get(failKey)) || 0;
  if (fails >= MAX_FAILS) {
    return loginPage(url, "Příliš mnoho neúspěšných pokusů. Zkuste to znovu za 15 minut.", 429);
  }

  const user = email ? await env.USERS.get(`user:${email}`, "json") : null;
  // I pro neexistující účet se heslo „ověří“ (stejně dlouho), aby nešlo zjistit, které e-maily existují.
  const ok = await verifyPassword(password, user?.hash || DUMMY_HASH);
  if (!user || !ok) {
    await env.USERS.put(failKey, String(fails + 1), { expirationTtl: 900 });
    return loginPage(url, "Nesprávný e-mail nebo heslo.", 401);
  }
  if (fails) await env.USERS.delete(failKey);

  const token = await signSession(env, {
    e: email,
    v: user.hash.slice(-12), // po změně hesla přestanou platit stará přihlášení
    x: Date.now() + SESSION_DAYS * 864e5,
  });
  return handshake(env, "success", { token, provider: "github" });
}

const DUMMY_HASH = "pbkdf2$100000$AAAAAAAAAAAAAAAAAAAAAA==$AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=";

// Formát (stejný jako ve skriptu redaktori.mjs): pbkdf2$<iterace>$<sůl base64>$<hash base64>
async function verifyPassword(password, stored) {
  const [alg, iter, salt, hash] = String(stored).split("$");
  if (alg !== "pbkdf2") return false;
  const key = await crypto.subtle.importKey("raw", enc.encode(password), "PBKDF2", false, ["deriveBits"]);
  const bits = await crypto.subtle.deriveBits(
    { name: "PBKDF2", hash: "SHA-256", salt: fromB64(salt), iterations: Number(iter) },
    key,
    256,
  );
  const expected = fromB64(hash);
  const actual = new Uint8Array(bits);
  return expected.length === actual.length && crypto.subtle.timingSafeEqual(expected, actual);
}

// Přihlášení e-mailem = podepsaný token „cms1.<data>.<podpis>“ (HMAC-SHA256, klíč SESSION_SECRET).
async function hmacKey(env) {
  return crypto.subtle.importKey("raw", enc.encode(env.SESSION_SECRET), { name: "HMAC", hash: "SHA-256" }, false, [
    "sign",
    "verify",
  ]);
}

async function signSession(env, payload) {
  const data = toB64u(enc.encode(JSON.stringify(payload)));
  const sig = await crypto.subtle.sign("HMAC", await hmacKey(env), enc.encode(data));
  return `cms1.${data}.${toB64u(new Uint8Array(sig))}`;
}

async function readSession(env, token) {
  const [, data, sig] = token.split(".");
  if (!data || !sig) return null;
  let valid = false;
  try {
    valid = await crypto.subtle.verify("HMAC", await hmacKey(env), fromB64u(sig), enc.encode(data));
  } catch {
    return null;
  }
  if (!valid) return null;
  const s = JSON.parse(dec.decode(fromB64u(data)));
  if (!s.e || !(s.x > Date.now())) return null;
  // Účet musí pořád existovat a mít stejné heslo (odebraný redaktor ztratí přístup).
  const user = await env.USERS.get(`user:${s.e}`, "json");
  if (!user || user.hash.slice(-12) !== s.v) return null;
  return { email: s.e, name: user.name || s.e };
}

// ---------------------------------------------------------------------------------------------
// Proxy na GitHub API

async function api(request, env, url) {
  const origin = request.headers.get("Origin");
  const cors = {};
  if (origin && allowedOrigins(env).includes(origin)) {
    cors["Access-Control-Allow-Origin"] = origin;
    cors["Access-Control-Expose-Headers"] = "ETag, Link, Location, X-GitHub-Request-Id, X-RateLimit-Remaining";
    cors["Vary"] = "Origin";
  }
  if (request.method === "OPTIONS") {
    return new Response(null, {
      status: 204,
      headers: {
        ...cors,
        "Access-Control-Allow-Methods": "GET, HEAD, POST, PUT, PATCH, DELETE, OPTIONS",
        "Access-Control-Allow-Headers": request.headers.get("Access-Control-Request-Headers") || "Authorization, Content-Type",
        "Access-Control-Max-Age": "86400",
      },
    });
  }

  const path = url.pathname.slice(4) || "/";
  const raw = (request.headers.get("Authorization") || "").replace(/^(token|bearer)\s+/i, "");
  const headers = new Headers({ "User-Agent": "skola-web-cms-oauth" });
  for (const h of ["Accept", "Content-Type", "If-None-Match", "If-Modified-Since"]) {
    const v = request.headers.get(h);
    if (v) headers.set(h, v);
  }
  let body = ["GET", "HEAD"].includes(request.method) ? undefined : await request.arrayBuffer();

  if (raw.startsWith("cms1.")) {
    // Redaktor přihlášený e-mailem: jen tento repozitář, zápis tokenem workeru.
    const s = await readSession(env, raw);
    if (!s) return json({ message: "Přihlášení vypršelo. Odhlaste se a přihlaste znovu." }, 401, cors);
    if (path === "/user") {
      return json({ login: s.email, name: s.name, email: s.email, avatar_url: "", id: 0, type: "User" }, 200, cors);
    }
    const repo = `/repos/${env.REPO}`.toLowerCase();
    const lp = path.toLowerCase();
    if (lp !== repo && !lp.startsWith(`${repo}/`)) {
      return json({ message: "Tato adresa není pro redaktory povolená." }, 403, cors);
    }
    headers.set("Authorization", `token ${env.GITHUB_REPO_TOKEN}`);
    // Autor commitu = jméno redaktora (e-mail se do veřejné historie nezapisuje).
    if (request.method === "POST" && lp === `${repo}/git/commits` && body) {
      const commit = JSON.parse(dec.decode(body));
      commit.author = { name: `${s.name} (administrace)`, email: "redakce@users.noreply.github.com", date: new Date().toISOString() };
      body = enc.encode(JSON.stringify(commit));
    }
  } else if (raw) {
    headers.set("Authorization", `token ${raw}`); // vlastní token redaktora z GitHub OAuth
  }

  const res = await fetch(GH_API + path + url.search, { method: request.method, headers, body });
  const out = new Headers(res.headers);
  out.delete("Set-Cookie");
  const link = out.get("Link");
  if (link) out.set("Link", link.split(GH_API).join(`${url.origin}/api`));
  for (const [k, v] of Object.entries(cors)) out.set(k, v);
  return new Response(res.body, { status: res.status, statusText: res.statusText, headers: out });
}

function json(data, status, extra = {}) {
  return new Response(JSON.stringify(data), {
    status,
    headers: { "Content-Type": "application/json; charset=utf-8", ...extra },
  });
}

// ---------------------------------------------------------------------------------------------
// Předání výsledku přihlášení oknu administrace (handshake Decap CMS), jen povoleným adresám.

function allowedOrigins(env) {
  return (env.ALLOWED_ORIGINS || "")
    .split(",")
    .map((s) => s.trim())
    .filter(Boolean);
}

function handshake(env, status, content) {
  const message = `authorization:github:${status}:${JSON.stringify(content)}`;
  const html = `<!doctype html><html lang="cs"><meta charset="utf-8"><title>Přihlášení</title>
<body><p>Přihlašování…</p><script>
(function () {
  var allowed = ${JSON.stringify(allowedOrigins(env))};
  var msg = ${JSON.stringify(message)};
  if (!window.opener) { document.body.textContent = "Okno otevřete z administrace webu."; return; }
  window.addEventListener("message", function (e) {
    if (allowed.indexOf(e.origin) === -1) return;
    window.opener.postMessage(msg, e.origin);
    setTimeout(function () { window.close(); }, 200);
  }, false);
  window.opener.postMessage("authorizing:github", "*");
})();
</script></body></html>`;
  return new Response(html, {
    headers: {
      "Content-Type": "text/html; charset=utf-8",
      "Cache-Control": "no-store",
      "Set-Cookie": "decap_oauth_state=; Path=/callback; HttpOnly; Secure; SameSite=Lax; Max-Age=0",
    },
  });
}

// ---------------------------------------------------------------------------------------------
// base64

function fromB64(s) {
  return Uint8Array.from(atob(s), (c) => c.charCodeAt(0));
}
function toB64u(bytes) {
  let s = "";
  for (const b of bytes) s += String.fromCharCode(b);
  return btoa(s).replace(/\+/g, "-").replace(/\//g, "_").replace(/=+$/, "");
}
function fromB64u(s) {
  const b = s.replace(/-/g, "+").replace(/_/g, "/");
  return fromB64(b + "=".repeat((4 - (b.length % 4)) % 4));
}
