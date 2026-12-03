// OAuth proxy pro Decap CMS (backend github) na Cloudflare Workers.
// Nahrazuje Netlify OAuth, takže administrace funguje i na GitHub Pages / vlastní doméně.
//
//   /auth      -> přesměruje na přihlášení GitHubu
//   /callback  -> vymění kód za token a předá ho oknu administrace (postMessage)
//
// Proměnné (wrangler.toml / tajné hodnoty přes `npx wrangler secret put`):
//   GITHUB_CLIENT_ID, GITHUB_CLIENT_SECRET  – z GitHub OAuth App (tajné)
//   ALLOWED_ORIGINS                         – adresy webů, kterým se token smí předat

export default {
  async fetch(request, env) {
    const url = new URL(request.url);

    if (url.pathname === "/auth") {
      if (url.searchParams.get("provider") !== "github") {
        return new Response("Podporovaný je jen poskytovatel github.", { status: 400 });
      }
      const state = crypto.randomUUID();
      const gh = new URL("https://github.com/login/oauth/authorize");
      gh.searchParams.set("client_id", env.GITHUB_CLIENT_ID);
      gh.searchParams.set("redirect_uri", `${url.origin}/callback`);
      gh.searchParams.set("scope", url.searchParams.get("scope") || "repo,user");
      gh.searchParams.set("state", state);
      return new Response(null, {
        status: 302,
        headers: {
          Location: gh.toString(),
          "Set-Cookie": `decap_oauth_state=${state}; Path=/callback; HttpOnly; Secure; SameSite=Lax; Max-Age=600`,
        },
      });
    }

    if (url.pathname === "/callback") {
      const code = url.searchParams.get("code");
      const state = url.searchParams.get("state");
      const cookie = request.headers.get("Cookie") || "";
      const saved = /(?:^|;\s*)decap_oauth_state=([^;]+)/.exec(cookie)?.[1];

      if (!code || !state || state !== saved) {
        return page(env, "error", { message: "Neplatný požadavek na přihlášení (state). Zkuste to znovu." });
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
        return page(env, "error", { message: data.error_description || "GitHub nevrátil token." });
      }
      return page(env, "success", { token: data.access_token, provider: "github" });
    }

    return new Response("Decap CMS OAuth proxy", { status: 200 });
  },
};

// Stránka v přihlašovacím okně: handshake s Decap CMS a předání výsledku
// jen oknu z povolené adresy (ALLOWED_ORIGINS).
function page(env, status, content) {
  const allowed = (env.ALLOWED_ORIGINS || "")
    .split(",")
    .map((s) => s.trim())
    .filter(Boolean);
  const message = `authorization:github:${status}:${JSON.stringify(content)}`;
  const html = `<!doctype html><html lang="cs"><meta charset="utf-8"><title>Přihlášení</title>
<body><p>Přihlašování…</p><script>
(function () {
  var allowed = ${JSON.stringify(allowed)};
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
