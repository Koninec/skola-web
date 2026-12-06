# Přihlášení do administrace (Cloudflare Worker)

Na GitHub Pages není Netlify, které by zprostředkovalo přihlášení. Tuto roli přebírá malý
Cloudflare Worker v této složce (zdarma, bez serveru). Redaktor si v přihlašovacím okně vybere:

- **účet GitHub** – redaktor potřebuje vlastní účet GitHub s právem zápisu (Write) do repozitáře,
- **e-mail a heslo** – účet mu založí správce skriptem `redaktori.mjs`; GitHub nepotřebuje.
  Do repozitáře za něj zapisuje worker tokenem, který smí jen do tohoto jednoho repozitáře,
  a to jen soubory spravované administrací (články, stránky, data v `_data`, nahrané dokumenty
  a obrázky) – ne šablony, skripty ani administraci. Seznam je v `src/index.js` (`EDITOR_FILES`):
  při přidání kolekce nebo souboru do `config.yml` ho doplňte. Kontrola: `node cms-oauth/test.mjs`.
  Autorem commitu je „Jméno (administrace)“; e-mail redaktora se do veřejné historie nezapisuje.

Adresa workeru: `https://skola-web-cms-oauth.davidzdimera007.workers.dev`
(v `cms-static/src/admin/config.yml` jako `base_url` a `api_root`).

## Správa redaktorů s e-mailem a heslem

Ve složce `cms-oauth` (jednou předtím `npx wrangler login`):

```powershell
node redaktori.mjs pridat jana.novakova@skola.cz "Jana Nováková"
node redaktori.mjs heslo jana.novakova@skola.cz
node redaktori.mjs odebrat jana.novakova@skola.cz
node redaktori.mjs role jana.novakova@skola.cz admin      # správce; zpět: … redaktor
node redaktori.mjs seznam
```

- `pridat` a `heslo` vygenerují náhodné heslo a **ukážou ho jen jednou** – předejte ho redaktorovi
  bezpečně (osobně, SMS). Ve workeru se ukládá jen hash (PBKDF2-SHA256). Nový účet začne fungovat
  zhruba **do minuty**.
- `heslo` = nové heslo (zapomenuté heslo); dosavadní přihlášení redaktora tím přestanou platit.
  `node redaktori.mjs heslo <e-mail> "vlastni heslo"` nastaví zvolené heslo (aspoň 6 znaků) – jen pro testovací účty.
- `odebrat` ukončí přístup nejpozději do minuty, i když je redaktor zrovna přihlášený.
- Přihlášení platí 30 dní, pak se redaktor přihlásí znovu. Po 10 chybných heslech se e-mail
  na 15 minut zablokuje.
- Redaktor si heslo sám změnit nemůže; o nové požádá správce.
- **Role:** nový účet je *redaktor* – smí měnit jen obsah z administrace (články, stránky, data,
  nahrané dokumenty a obrázky). *Správce* (`role … admin`) smí v repozitáři webu měnit cokoli,
  i šablony, skripty a administraci – dávejte ji jen tomu, kdo web technicky spravuje. Změna role
  platí do minuty a redaktor se nemusí znovu přihlašovat.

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
5. **Noční sestavení webu:** v Cloudflare *Workers & Pages* → projekt `podbelohorska` → *Settings → Builds →
   Deploy Hooks* (větev, ze které se web nasazuje), zkopírovat URL a `npx wrangler secret put DEPLOY_HOOK_URL`.
   Worker ji pak každou noc v 00:15 UTC zavolá (`[triggers]` ve `wrangler.toml`). URL je tajná –
   kdo ji zná, může spouštět sestavení. Vyzkoušet: `npx wrangler dev --test-scheduled` a otevřít
   `http://localhost:8787/__scheduled`.

## Vlastní doména / další adresy

Každou adresu, ze které se do administrace přihlašuje, přidejte do `ALLOWED_ORIGINS`
ve `wrangler.toml` (např. `https://www.podbelohorska.cz`) a znovu `npx wrangler deploy`.
Po převodu repozitáře na účet školy změňte `REPO` ve `wrangler.toml`, vytvořte nový
`GITHUB_REPO_TOKEN` pro nový repozitář a změňte `repo` v `config.yml`.
