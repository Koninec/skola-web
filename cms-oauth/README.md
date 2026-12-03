# Přihlášení do administrace na GitHub Pages (Cloudflare Worker)

Na GitHub Pages není Netlify, které by zprostředkovalo přihlášení přes GitHub (OAuth).
Tuto roli přebírá malý Cloudflare Worker v této složce (zdarma, ~100 řádků, bez databáze).

## 1. Nasazení workeru (jednou)

Potřeba: účet na <https://dash.cloudflare.com/> (zdarma) a Node.js.

```powershell
cd cms-oauth
npx wrangler login
npx wrangler deploy
```

Wrangler vypíše adresu workeru, např. `https://skola-web-cms-oauth.<vas-ucet>.workers.dev`.

## 2. GitHub OAuth App

<https://github.com/settings/developers> → *OAuth Apps → New OAuth App*:

- *Homepage URL*: `https://koninec.github.io/skola-web/`
- **Authorization callback URL**: `https://skola-web-cms-oauth.<vas-ucet>.workers.dev/callback`

Zkopírujte *Client ID*, vygenerujte *Client secret* a uložte je do workeru:

```powershell
npx wrangler secret put GITHUB_CLIENT_ID
npx wrangler secret put GITHUB_CLIENT_SECRET
```

## 3. Administrace

V `cms-static/src/admin/config.yml` v bloku `backend` (už nastaveno):

```yaml
  base_url: https://skola-web-cms-oauth.davidzdimera007.workers.dev
  auth_endpoint: auth
```

Commit a push → GitHub Actions web znovu nasadí. Pak otevřete
`https://koninec.github.io/skola-web/admin/` → *Přihlásit přes GitHub*.

## Vlastní doména / další adresy

Každou adresu, ze které se do administrace přihlašuje, přidejte do `ALLOWED_ORIGINS`
ve `wrangler.toml` (např. `https://www.podbelohorska.cz`) a znovu `npx wrangler deploy`.
Stejný worker funguje i pro web na Netlify – pak už Netlify OAuth není potřeba.
