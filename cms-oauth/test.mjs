// Kontrola: redaktor přihlášený e-mailem smí přes worker zapsat jen obsah z administrace.
// Spuštění: node cms-oauth/test.mjs (bez sítě – GitHub API je nahrazené).
import assert from "node:assert/strict";
import worker from "./src/index.js";

const enc = new TextEncoder();
const b64u = (bytes) => Buffer.from(bytes).toString("base64url");
let user = { hash: "pbkdf2$1$AA==$abcdefghijklmnop", name: "Test" };
const env = {
  REPO: "Koninec/skola-web",
  ALLOWED_ORIGINS: "https://example.test",
  SESSION_SECRET: "test-secret",
  GITHUB_REPO_TOKEN: "repo-token",
  USERS: { get: async () => user },
};

const key = await crypto.subtle.importKey("raw", enc.encode(env.SESSION_SECRET), { name: "HMAC", hash: "SHA-256" }, false, ["sign"]);
const data = b64u(enc.encode(JSON.stringify({ e: "t@example.test", v: "efghijklmnop", x: Date.now() + 1e6 })));
const token = `cms1.${data}.${b64u(new Uint8Array(await crypto.subtle.sign("HMAC", key, enc.encode(data))))}`;

let forwarded = 0;
let refUpdates = 0;
const GH = "https://api.github.com/repos/Koninec/skola-web";
const HEAD = "a".repeat(40), HEAD_TREE = "b".repeat(40);
const SAFE_COMMIT = "c".repeat(40), SAFE_TREE = "d".repeat(40);
const OLD_COMMIT = "e".repeat(40), OLD_TREE = "f".repeat(40);
const BAD_PARENT = "1".repeat(40), TRUNC_COMMIT = "2".repeat(40), TRUNC_TREE = "3".repeat(40);
const entry = (path, sha) => ({ path, sha, mode: "100644", type: "blob" });
const ghData = new Map([
  [`${GH}/git/ref/heads/main`, { object: { sha: HEAD } }],
  [`${GH}/git/commits/${HEAD}`, { tree: { sha: HEAD_TREE } }],
  [`${GH}/git/commits/${SAFE_COMMIT}`, { parents: [{ sha: HEAD }], tree: { sha: SAFE_TREE } }],
  [`${GH}/git/commits/${OLD_COMMIT}`, { parents: [{ sha: HEAD }], tree: { sha: OLD_TREE } }],
  [`${GH}/git/commits/${BAD_PARENT}`, { parents: [{ sha: OLD_COMMIT }], tree: { sha: SAFE_TREE } }],
  [`${GH}/git/commits/${TRUNC_COMMIT}`, { parents: [{ sha: HEAD }], tree: { sha: TRUNC_TREE } }],
  [`${GH}/git/trees/${HEAD_TREE}?recursive=1`, { truncated: false, tree: [
    entry("cms-oauth/src/index.js", "code-current"), entry("cms-static/src/druzina.md", "content-old"),
  ] }],
  [`${GH}/git/trees/${SAFE_TREE}?recursive=1`, { truncated: false, tree: [
    entry("cms-oauth/src/index.js", "code-current"), entry("cms-static/src/druzina.md", "content-new"),
  ] }],
  [`${GH}/git/trees/${OLD_TREE}?recursive=1`, { truncated: false, tree: [
    entry("cms-oauth/src/index.js", "code-older"), entry("cms-static/src/druzina.md", "content-old"),
  ] }],
  [`${GH}/git/trees/${TRUNC_TREE}?recursive=1`, { truncated: true, tree: [] }],
]);
globalThis.fetch = async (url, options = {}) => {
  forwarded++;
  if (String(url) === `${GH}/git/refs/heads/main` && options.method === "PATCH") refUpdates++;
  return new Response(JSON.stringify(ghData.get(String(url)) || {}), { status: 200 });
};

async function call(method, path, body) {
  const res = await worker.fetch(new Request(`https://w.test/api/repos/Koninec/skola-web${path}`, {
    method, headers: { Authorization: `token ${token}` }, body: body && JSON.stringify(body),
  }), env);
  return res.status;
}
const tree = (...paths) => ({ base_tree: "abc", tree: paths.map((path) => ({ path, mode: "100644", type: "blob", sha: "1" })) });

// Povoleno: běžné uložení článku, stránky, dat a obrázku, smazání článku, posun main
assert.equal(await call("GET", "/contents/cms-static/eleventy.config.js"), 200);
assert.equal(await call("POST", "/git/blobs", { content: "x" }), 200);
assert.equal(await call("POST", "/git/trees", tree("cms-static/src/aktuality/novy-clanek.md", "cms-static/src/assets/uploads/Foto 1.JPG", "cms-static/src/assets/uploads/video.mp4", "cms-static/src/assets/uploads/zvuk.MP3")), 200);
assert.equal(await call("POST", "/git/trees", tree("cms-static/src/druzina.md", "cms-static/src/_data/site.json")), 200);
assert.equal(await call("POST", "/git/trees", { base_tree: "abc", tree: [{ path: "cms-static/src/aktuality/x.md", mode: "100644", type: "blob", sha: null }] }), 200);
assert.equal(await call("POST", "/git/commits", { message: "m", tree: "t", parents: ["p"] }), 200);
assert.equal(await call("PATCH", "/git/refs/heads/main", { sha: SAFE_COMMIT }), 200);
assert.equal(await call("PATCH", "/git/refs/heads/main", { sha: OLD_COMMIT }), 403, "starý strom mění kód");
assert.equal(await call("PATCH", "/git/refs/heads/main", { sha: BAD_PARENT }), 403, "jiný rodič než main");
assert.equal(await call("PATCH", "/git/refs/heads/main", { sha: TRUNC_COMMIT }), 403, "neúplný seznam souborů");
assert.equal(refUpdates, 1, "jen povolený commit smí posunout main");

// Zakázáno: kód, šablony, administrace, HTML/SVG/JS v nahraných souborech, cizí větve, přepsání historie
const before = forwarded;
for (const p of ["cms-static/src/admin/index.html", "cms-static/eleventy.config.js", "cms-static/package.json",
  "cms-static/src/aktuality/aktuality.11tydata.js", "cms-static/src/_data/extra.js", "cms-static/src/_includes/base.njk",
  "cms-static/src/assets/uploads/x.html", "cms-static/src/assets/uploads/x.svg", "cms-static/src/assets/uploads/a/b.pdf",
  "cms-static/src/aktuality/../admin/index.md", "cms-oauth/src/index.js"]) {
  assert.equal(await call("POST", "/git/trees", tree("cms-static/src/druzina.md", p)), 403, p);
}
assert.equal(await call("POST", "/git/trees", { tree: tree("cms-static/src/druzina.md").tree }), 403, "bez base_tree");
assert.equal(await call("POST", "/git/trees", { base_tree: "abc", tree: [{ path: "cms-static/src/druzina.md", mode: "040000", type: "tree", sha: "1" }] }), 403, "podstrom");
assert.equal(await call("POST", "/git/trees", { base_tree: "abc", tree: [{ path: "cms-static/src/x.sh", mode: "100755", type: "blob", sha: "1" }] }), 403, "spustitelný");
assert.equal(await call("PATCH", "/git/refs/heads/main", { sha: "s", force: true }), 403, "force");
assert.equal(await call("PATCH", "/git/refs/heads/jina", { sha: "s" }), 403, "jiná větev");
assert.equal(await call("POST", "/git/refs", { ref: "refs/heads/x", sha: "s" }), 403, "nová větev");
assert.equal(await call("PUT", "/contents/cms-static/src/admin/index.html", { message: "m", content: "eA==" }), 403, "contents API");
assert.equal(await call("DELETE", "/contents/cms-static/src/druzina.md", { message: "m", sha: "s" }), 403, "contents DELETE");
assert.equal(await call("PATCH", "", { private: false }), 403, "nastavení repozitáře");
assert.equal(forwarded, before, "zakázané požadavky nesmí dojít na GitHub");

// Správce (role admin) smí měnit i kód a administraci, ale pořád jen v tomto repozitáři
user = { ...user, role: "admin" };
assert.equal(await call("POST", "/git/trees", tree("cms-static/src/admin/index.html", "cms-static/eleventy.config.js")), 200);
assert.equal(await call("PUT", "/contents/cms-static/src/admin/index.html", { message: "m", content: "eA==" }), 200);
const other = await worker.fetch(new Request("https://w.test/api/repos/Koninec/jiny-repozitar/contents/x",
  { headers: { Authorization: `token ${token}` } }), env);
assert.equal(other.status, 403, "správce mimo repozitář");

console.log("cms-oauth: kontrola zápisu redaktorů OK");

// Noční sestavení: POST na deploy hook, chyba když hook chybí nebo selže
const calls = [];
globalThis.fetch = async (u, o) => (calls.push([u, o.method]), new Response("{}", { status: 200 }));
await worker.scheduled({}, { DEPLOY_HOOK_URL: "https://hook.test/x" });
assert.deepEqual(calls, [["https://hook.test/x", "POST"]]);
await assert.rejects(worker.scheduled({}, {}), /DEPLOY_HOOK_URL/);
globalThis.fetch = async () => new Response("", { status: 500 });
await assert.rejects(worker.scheduled({}, { DEPLOY_HOOK_URL: "https://hook.test/x" }), /500/);
console.log("cms-oauth: noční sestavení OK");
