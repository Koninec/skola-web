# Přihlášení do administrace (Cloudflare Worker)

Na GitHub Pages není Netlify, které by zprostředkovalo přihlášení. Tuto roli přebírá malý
Cloudflare Worker v této složce (zdarma, bez serveru). Redaktor si v přihlašovacím okně vybere:

- **účet GitHub** – redaktor potřebuje vlastní účet GitHub s právem zápisu (Write) do repozitáře,
- **e-mail a heslo** – účet mu založí správce skriptem `redaktori.mjs`; GitHub nepotřebuje.
  Do repozitáře za něj zapisuje worker tokenem, který smí jen do tohoto jednoho repozitáře.
  Autorem commitu je „Jméno (administrace)“; e-mail redaktora se do veřejné historie nezapisuje.

Adresa workeru: `https://skola-web-cms-oauth.davidzdimera007.workers.dev`
(v `cms-static/src/admin/config.yml` jako `base_url` a `api_root`).

## Správa redaktorů s e-mailem a heslem

Ve složce `cms-oauth` (jednou předtím `npx wrangler login`):

```powershell
node redaktori.mjs pridat jana.novakova@skola.cz "Jana Nováková"
node redaktori.mjs heslo jana.novakova@skola.cz
node redaktori.mjs odebrat jana.novakova@skola.cz
node redaktori.mjs seznam
```

- `pridat` a `heslo` vygenerují náhodné heslo a **ukážou ho jen jednou** – předejte ho redaktorovi
  bezpečně (osobně, SMS). Ve workeru se ukládá jen hash (PBKDF2-SHA256). Nový účet začne fungovat
  zhruba **do minuty**.
- `heslo` = nové heslo (zapomenuté heslo); dosavadní přihlášení redaktora tím přestanou platit.
- `odebrat` ukončí přístup nejpozději do minuty, i když je redaktor zrovna přihlášený.
- Přihlášení platí 30 dní, pak se redaktor přihlásí znovu. Po 10 chybných heslech se e-mail
  na 15 minut zablokuje.
- Redaktor si heslo sám změnit nemůže; o nové požádá správce.

## Nastavení od nuly (jednou)

1. **Worker:** účet na <https://dash.cloudflare.com/> a ve složce `cms-oauth`:
   ```powershell
   npx wrangler login --scopes account:read user:read workers:write workers_scripts:write workers_kv:write offline_access
   npx wrangler kv namespace create USERS     # id zapsat do wrangler.toml
   npx wrangler deploy
   ```
2. **GitHub OAuth App** (přihlášení účtem GitHub): <https://github.com/settings/developers> →
   *New OAuth App*, callback `https://<worker>/callback`, volbu *Expire user access tokens*
   nechat vypnutou. Pak `npx wrangler secret put GITHUB_CLIENT_ID` a `… GITHUB_CLIENT_SECRET`.
3. **Token pro zápis** (přihlášení e-mailem): <https://github.com/settings/personal-access-tokens/new>
   → *Fine-grained token*, *Repository access: Only select repositories* → jen repozitář webu,
   *Permissions → Contents: Read and write* (Metadata: Read se přidá sám). Pak
   `npx wrangler secret put GITHUB_REPO_TOKEN`. Token má datum vypršení – před ním vytvořte nový
   a příkaz zopakujte, jinak redaktoři s e-mailem přestanou moci ukládat.
4. **Podpisový klíč:** `npx wrangler secret put SESSION_SECRET` a vložte dlouhý náhodný řetězec
   (např. z `$b = [byte[]]::new(32); [Security.Cryptography.RandomNumberGenerator]::Create().GetBytes($b); [Convert]::ToBase64String($b)`). Změnou klíče se
   všichni redaktoři s e-mailem odhlásí.

## Vlastní doména / další adresy

Každou adresu, ze které se do administrace přihlašuje, přidejte do `ALLOWED_ORIGINS`
ve `wrangler.toml` (např. `https://www.podbelohorska.cz`) a znovu `npx wrangler deploy`.
Po převodu repozitáře na účet školy změňte `REPO` ve `wrangler.toml`, vytvořte nový
`GITHUB_REPO_TOKEN` pro nový repozitář a změňte `repo` v `config.yml`.
