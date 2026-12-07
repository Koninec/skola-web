# Web ZŠ Podbělohorská – statická verze s redakčním systémem

Tato složka obsahuje web školy jako **statický web** (generátor [Eleventy](https://www.11ty.dev/))
s jednoduchou administrací **[Decap CMS](https://decapcms.org/)**. Vzhled je stejný jako u hotového
HTML webu o složku výš, ale texty, aktuality, menu a kontakty lze upravovat v prohlížeči bez znalosti HTML.

## Proč je to bezpečné a levné

- **Žádná databáze, žádné PHP, žádný server.** Na hostingu jsou jen hotové soubory HTML, CSS a JS.
  Není co „hacknout“ ani pravidelně aktualizovat (na rozdíl od WordPressu).
- **Administrace neběží na webu školy.** Stránka `/admin/` je jen JavaScriptová aplikace; změny
  ukládá jako commity do Git repozitáře. Hosting (Cloudflare) pak web sám znovu
  sestaví a zveřejní – obvykle do 1–2 minut.
- **Kompletní historie změn.** Každá úprava je v Gitu, jde dohledat kdo a kdy co změnil a cokoli vrátit.
- **Zdarma.** Bezplatný tarif Cloudflare Workers školnímu webu bohatě stačí. Platí se jen doména.

## Spuštění na vlastním počítači

Potřebujete [Node.js](https://nodejs.org/) 18 nebo novější (doporučeno 22).

```bash
cd cms-static
npm install        # jednou – stáhne Eleventy a decap-server
npm start          # web na http://localhost:8082 + administrace na http://localhost:8082/admin/
npm run build      # jen sestaví web do složky _site/
```

### Administrace lokálně (bez přihlašování)

Stačí `npm start` – spustí web i proxy administrace (`decap-server` na portu 8081).
Otevřete <http://localhost:8082/admin/> a klikněte na „Přihlásit“ (lokálně bez hesla).
(Proxy lze vypnout proměnnou `CMS_PROXY=0` a spustit zvlášť příkazem `npm run cms`.)
Díky volbě `local_backend: true` v `src/admin/config.yml` se změny zapisují rovnou do souborů
v `src/` a web se do ~1 s přegeneruje a otevřená stránka se sama obnoví.

> **Jak funguje `npm start`:** spouští `scripts/dev.mjs` – sleduje celou složku `src/`, při každé
> změně (nový článek, úprava, smazání, nastavení) sestaví web **načisto** do dočasné složky
> `.cache/` a teprve hotový výsledek vymění za `_site` (web tedy během sestavení nevrací 404),
> pak obnoví prohlížeč. Administrace `/admin/` se sama neobnovuje, takže rozepsaný formulář nezmizí.
> Vestavěné `eleventy --serve` se nepoužívá, protože na Windows spolehlivě nezachytí soubory,
> které zapíše decap-server. Server ukončíte **Ctrl+C** v jeho terminálu.

> **Porty:** proxy `decap-server` běží vždy na **8081** (tam ji administrace hledá), proto web
> běží na 8082. Adresa <http://localhost:8081> sama o sobě ukáže jen „Cannot GET /“ – to je v pořádku.
>
> **Složka:** `npm run cms` spouští proxy z kořene repozitáře (`skola-web/`), protože cesty
> v `config.yml` začínají `cms-static/…` – stejně jako je vidí GitHub. Pokud spouštíte
> `npx decap-server` ručně, spusťte ho v kořeni `skola-web`, ne ve `cms-static`.

## Zveřejnění na Cloudflare (Worker se statickými soubory)

Web běží jako Cloudflare Worker, který jen servíruje hotové soubory z `_site` (bez vlastního kódu).
Nastavení je v `cms-static/wrangler.jsonc`: název `podbelohorska`, složka `_site`, stránka 404,
adresy `/stranka/` → `stranka/index.html`, vypnuté adresy `*.workers.dev` i veřejné náhledy a vlastní domény (`routes`).

1. **Git repozitář:** projekt je v repozitáři `Koninec/skola-web`, soukromý repozitář je v pořádku.
   Web je v podsložce `cms-static/`, proto cesty v `src/admin/config.yml` začínají `cms-static/…`.
2. **GitHub aplikace:** na <https://github.com/settings/installations> u „Cloudflare Workers and Pages“
   povolte **jen repozitář `skola-web`**.
3. **Projekt:** [dash.cloudflare.com](https://dash.cloudflare.com/) → *Workers & Pages → Create application →
   From Git repository → GitHub* → vybrat **existující** repozitář `skola-web` (ne „Clone a public repository“ –
   to by založilo kopii). Nastavení:
   - *Project name*: `podbelohorska` (musí se shodovat s `name` ve `wrangler.jsonc`)
   - *Build command*: `npm ci && npm run build`, *Deploy command*: `npx wrangler deploy`
   - *Advanced settings → Path*: `/cms-static`; *Enable Preview builds*: vypnout
   - Verze Node.js se načte ze souboru `cms-static/.node-version` (22), jinak proměnná `NODE_VERSION` = `22`.
4. **Větev:** *Settings → Builds → Branch control* – produkční větev (`main`).
5. **Doména:** vlastní doména Workeru musí být zóna ve stejném účtu Cloudflare (DNS domény spravuje
   Cloudflare). Domény jsou ve `wrangler.jsonc` (`routes`, `custom_domain: true`) a nastaví se při nasazení
   včetně HTTPS certifikátu. Doména `podbelohorska.cz` má zapnutý **DNSSEC** – před změnou jmenných
   serverů ho u registrátora vypněte (jinak doména i e-mail přestanou fungovat) a po aktivaci zóny
   ho zapněte znovu v Cloudflare.

Omezení bezplatného tarifu: soubor nejvýš 25 MiB (velká PDF se při sestavení zmenší, viz
`lib/pdf-compress.js`), 20 000 souborů, 3 000 minut sestavování za měsíc. Požadavky na statické
soubory jsou zdarma a bez limitu.

## Přihlášení do administrace (backend GitHub)

Administrace používá backend **`github`** Decap CMS (`src/admin/config.yml`): redaktor se přihlásí
**svým účtem GitHub** a změny se ukládají jako commity přímo do repozitáře. Přihlášení (OAuth)
zprostředkuje malý **Cloudflare Worker** ze složky [`cms-oauth/`](../cms-oauth/README.md) – funguje
na jakémkoli hostingu i vlastní doméně. Redaktor se může přihlásit i **e-mailem a heslem**
bez účtu GitHub – účty zakládá správce skriptem `cms-oauth/redaktori.mjs`. Nastavení workeru,
GitHub OAuth App a správa redaktorů jsou v `cms-oauth/README.md`.

```yaml
backend:
  name: github
  repo: Koninec/skola-web        # po převodu na účet školy změnit (viz níže)
  branch: main
  base_url: https://skola-web-cms-oauth.davidzdimera007.workers.dev
  auth_endpoint: auth
local_backend: true
```

**Redaktoři** potřebují **účet GitHub s právem zápisu (Write) do repozitáře** – bez něj se do
administrace nedostanou. Doporučeno zapnout dvoufázové ověření (2FA).

**Přidání redaktora:** redaktor si založí účet na <https://github.com/> (nejlépe na školní e-mail),
správce repozitáře ho přidá v *GitHub → repozitář → Settings → Collaborators and teams → Add people*
s rolí **Write** (v organizaci školy lépe přes tým „Redaktoři“). Redaktor přijme pozvánku z e-mailu
a pak se přihlásí na `/admin/`. **Odebrání:** tamtéž *Remove* – přístup do administrace končí okamžitě.
Seznam redaktorů revidujte aspoň jednou za pololetí.

**Převod repozitáře na účet školy:** po převodu (*Settings → Transfer ownership*) změňte v
`src/admin/config.yml` hodnotu `repo` na `<organizace-skoly>/skola-web`, v Cloudflare znovu
propojte repozitář (GitHub aplikaci povolte v organizaci školy) a upravte worker podle
`cms-oauth/README.md` (`REPO`, nový token). OAuth App je vhodné vytvořit znovu v organizaci školy.

**Alternativa – Sveltia CMS:** [Sveltia CMS](https://sveltiacms.app/) je moderní náhrada Decap CMS,
která čte tentýž `config.yml`. V `src/admin/index.html` stačí nahradit skript `decap-cms.js`
skriptem `https://unpkg.com/@sveltia/cms/dist/sveltia-cms.js` (s pevnou verzí) a v `config.yml`
ponechat `base_url` a `auth_endpoint` (worker `cms-oauth`). Sveltia nepodporuje `local_backend` ani `decap-server` – lokálně místo toho otevírá přímo složku
projektu v prohlížeči (Chrome/Edge). Náhledové šablony v `index.html` je pak potřeba ověřit.
Viz <https://sveltiacms.app/docs/migration/netlify-decap-cms>.


## Návod pro redaktory

Přihlaste se na adrese **https://(adresa-webu)/admin/** tlačítkem *Přihlásit přes GitHub* (svým účtem GitHub s přístupem do repozitáře). Po uložení (*Zveřejnit*) se změna na webu
objeví zhruba do minuty.

### Přidat aktualitu

1. Vlevo **Aktuality** → **Nová Aktualita**.
2. Vyplňte **Nadpis**, **Datum** (podle data se článek zařadí do správného školního roku – září až srpen)
   a **Text článku**. Obrázek je nepovinný (nahraje se do knihovny médií).
3. Nepovinně **Perex** – krátký text na kartě na úvodní stránce. Když chybí, použije se začátek článku.
4. **Úvodní stránka** – na úvodní stránce jsou 3 karty: nejdřív *připnuté* články, pak nejnovější.
   - *Automaticky* (výchozí) – článek tam je, dokud patří mezi 3 nejnovější.
   - *Připnout* – článek zůstane na úvodní stránce i po vydání novějších (např. zápis do 1. tříd).
     Po akci připnutí zrušte.
   - *Skrýt* – článek bude jen ve výpisu Aktuality (např. drobná zpráva).
5. **Náhled vpravo** ukazuje, jak bude vypadat sekce Aktuality na úvodní stránce *po uložení*:
   kolikátá bude karta tohoto článku (je orámovaná), nebo proč se tam neukáže, a který článek
   z úvodní stránky vypadne. Pod tím je náhled celé stránky článku.
6. **Zveřejnit**. Článek dostane vlastní stránku `/aktuality/nazev-clanku/` a objeví se ve výpisu Aktuality.

### PDF jako obrázek (naskenovaná pozvánka, leták)

1. V aktualitě pole **PDF jako obrázek** (pod Textem článku), na stránce blok **PDF jako obrázek** → **Vybrat PDF…**
2. Administrace PDF sama převede na obrázky (každá strana jeden JPEG, nejvýš 10 stran) – chvíli počkejte,
   objeví se náhledy. Vyplňte **Popis (pro nevidomé)** – co je v PDF napsáno (akce, datum, místo);
   u aktuality se bez popisu použije nadpis článku.
3. **Zveřejnit**. Na webu jsou pod sebou obrázky stran a pod nimi odkaz **Stáhnout PDF**.

U aktuality jde pod náhledem strany zaškrtnout **Náhled článku**: ta strana se pak použije jako obrázek
na kartě článku (úvodní stránka) a při sdílení. Vybrat jde jen jedna strana; vyplněný *Obrázek* má přednost.
Pod zaškrtnutou stranou je **Výřez náhledu**: tažením myší posunete, která část strany bude na kartě vidět
(rámeček pro počítač i mobil), posuvníkem **Přiblížení** stranu zvětšíte, **Na střed** vrátí výchozí stav.
Odškrtnutím **Stejný výřez pro počítač i mobil** nastavíte každý rámeček zvlášť (počítač = čtvercové karty
od šířky 64em, mobil a tablet = karty na šířku); opětovným zaškrtnutím se mobil zase řídí počítačem.
Hodnota v souboru: `pdf.cover` (adresa obrázku strany), `cover_x`, `cover_y` (posun v %) a `cover_zoom`,
pro mobil zvlášť `cover_mx`, `cover_my`, `cover_mzoom` (chybí-li, platí hodnoty počítače);
na webu je vybírá `thumb` a `thumbFit` v `src/aktuality/aktuality.11tydata.js` (`coverFit` v `lib/blocks.js`).

Jak to funguje: převod dělá prohlížeč redaktora (pdf.js z CDN, `src/admin/index.html` → widget
`pdf_obrazky`), PDF i obrázky se uloží do knihovny médií (`/assets/uploads/`) spolu s článkem. Sestavení
webu nic nepřevádí, jen vypíše běžné obrázky (`lib/blocks.js` → blok `pdf`; kontrola
`node scripts/check-pdf-blok.mjs`). Hodnota v souboru: `pdf: { file, pages: [{ src, width, height }] }`.
Změnu PDF udělejte znovu tlačítkem *Nahradit jiným PDF…* (staré soubory zůstanou v knihovně médií).

### Upravit stránku

1. **Stránky** → vyberte stránku (např. *Školní jídelna*).
2. Obsah stránky je složený z **bloků** (pole *Obsah stránky*): Text, Upozornění, Rámeček, Dva rámečky,
   Seznam s fajfkami, Tabulka, Seznam termínů, Karty s odkazy, Kontaktní karty, Časté dotazy,
   Dokumenty ke stažení, Tlačítko, Obrázek, PDF jako obrázek, Mapa / video. Blok rozbalíte kliknutím na šipku,
   přesunete táhnutím za záhlaví (≡), nový přidáte tlačítkem **Přidat**, smažete křížkem.
3. Text se píše jako ve Wordu (tučně, odkaz, nadpis, seznam). Kotva nadpisu pro odkazy typu
   `/jidelna/#platby` se píše za nadpis: `Placení obědů {#platby}` – kotvy neměňte, odkazují na ně jiné stránky.
4. **Tabulka**: každý řádek textu = řádek tabulky, buňky oddělené svislou čarou `|`
   (`Kategorie | Cena za oběd`). Lze vložit i tabulku zkopírovanou z Excelu/Wordu.
5. Telefon/e-mail z *Nastavení → Kontakty a údaje školy* vložíte do textu tlačítkem **＋ → Údaj z Nastavení**
   (v tabulce a kontaktních kartách nabídkou „Údaj z kontaktů“). V editoru je to štítek s hodnotou,
   kliknutím na něj hodnotu upravíte všude na webu; v náhledu i na webu se zobrazí aktuální hodnota.
   Tabulku zvonění a seznamy povinných informací vkládají bloky **Zvonění (z Nastavení)** a
   **Povinné informace – seznam (z Nastavení)**. (Uloží se jako zápis `{{ site.phoneOffice | odkaz }}`,
   `{{ site.zvoneni | radky }}`, `{{ infz.vyrocniZpravy }}` – štítky v editoru: `CMS.registerEditorComponent`
   „udaj“ v `src/admin/index.html`, bloky: `FROM_SETTINGS` v `lib/blocks.js`.)
6. Náhled vpravo ukazuje stránku přesně jako na webu.
7. **HTML v obsahu nefunguje** (bezpečnost – skript v textu by na stejné adrese jako administrace
   přečetl přihlášení ostatních): napsané značky se zobrazí jako text, poznámka `<!-- … -->` se nezobrazí.
   Mapu nebo video vložíte blokem **Mapa / video** (YouTube, Vimeo, Mapy.cz, OpenStreetMap, Google Mapy).
   Odkazy berou jen `https:`, `http:`, `mailto:`, `tel:` a adresy na webu. Záhlaví článků a stránek
   (front matter) nesmí měnit šablonu ani adresu výstupu – sestavení webu jinak skončí chybou.
   Pravidla jsou v `lib/blocks.js` (bezpečnost obsahu) a `eleventy.config.js` (checkContentFrontMatter).

### Co se kde upravuje

| V administraci | Kde se to projeví na webu |
| --- | --- |
| **Aktuality** (nadpis, datum, obrázek, text) | vlastní stránka `/aktuality/adresa-z-nadpisu/`; výpis `/aktuality/` ve správném školním roce (září–srpen, nový rok i položka v bočním menu přibudou samy); na úvodní stránce připnuté + nejnovější, celkem 3 (bez obrázku se použije ilustrační foto). Smazání článek odstraní všude. |
| Aktuality – *Úvodní stránka* (Automaticky / Připnout / Skrýt) | zda a kde je článek na úvodní stránce |
| Aktuality – *Perex*, *Karta – kratší nadpis / text data / doplněk*, *Vlastní text data* | karta na úvodní stránce, popis pro vyhledávače, datum v článku |
| Aktuality – *Termín akce* (datum akce, do, doplňující text, krátký název; front matter `termin: { date, until, meta, title }`) | článek se sám přidá do **Nejbližších termínů** (i do `/llms.txt` a schema.org) s odkazem na článek; po akci zmizí. Odkazuje-li na článek už ruční termín, podruhé se nepřidá (`lib/terminy.js`, kontrola `node scripts/check-terminy.mjs`) |
| **Stránky** (nadpis, popis, perex, obrázek, bloky obsahu) | nadpis a drobečková navigace stránky, titulek okna, popis pro Google, fotografie v záhlaví, obsah stránky |
| **Nastavení → Kontakty a údaje školy** | hlavička (adresa, telefon, e-mail, EduPage, název a podtitul, logo), patička (adresa, telefony, odkazy EduPage / Praha 5 / Facebook, zvonění, text dole), úvodní stránka (Rychlý kontakt, logo v bloku O škole), stránka Kontakty (box „Adresa a identifikační údaje“: úplný název, IČ, IZO, datová schránka); *Adresa webu* → mapa webu `/sitemap.xml` a `/robots.txt` pro vyhledávače; údaje školy se propisují i do `/llms.txt` (souhrn webu pro AI asistenty) a do strukturovaných dat schema.org (škola, akce z Nejbližších termínů, aktuality, Časté dotazy) – obojí se generuje samo při sestavení |
| **Nastavení → Menu** | hlavní menu i mobilní menu, podmenu, boční menu a drobečková navigace podstránek (podle toho, v čím podmenu stránka je – přejmenování sekce se projeví samo), menu v patičce |
| **Nastavení → Nejbližší termíny** | karty s daty na úvodní stránce; řadí se podle data a **proběhlé se samy skryjí** (po datu „Do“, jinak po „Datum“); místo *Odkazu* lze vybrat *Článek z Aktualit* (pole `article`); k ručním termínům se přidají termíny z článků |
| **Nastavení → Úvodní stránka – texty** | titulek okna a popis úvodní stránky, banner (nadpis, text, tlačítko, obrázek), 4 dlaždice (název, odkaz, obrázek), blok O škole, nadpisy sekcí Aktuality / Termíny / Rychlý kontakt |
| **Nastavení → Stránka Aktuality – záhlaví** | nadpis, perex, popis a fotografie záhlaví výpisu `/aktuality/`, záhlaví a drobečková navigace článků, tlačítko pod článkem |
| **Nastavení → Povinné informace – žádosti (InfZ)** | stránka Povinně zveřejňované informace: bod 14 (výroční zprávy podle § 18 InfZ – zveřejnit **do 1. března** za předchozí rok) a sekce „Informace poskytnuté na žádost“ (§ 5 odst. 3 – zveřejnit **do 15 dnů** od poskytnutí, ponechat **nejméně 6 let**, bez osobních údajů). PDF se nahrávají do knihovny médií. Prázdný seznam zobrazí text pro prázdný stav. |
| **Nastavení → Archiv starších aktualit** | sekce „Starší aktuality“ a seznam dokumentů na konci `/aktuality/` a její položky v bočním menu |
| Média (nahrané obrázky) | ukládají se do `src/assets/uploads/` a na web se kopírují do `/assets/uploads/` |

- Telefon pište ve tvaru `774 115 292` – odkaz pro volání se vytvoří sám. Adresy stránek ve tvaru `/kontakty/`.
- Do textu kterékoli stránky lze vložit údaj z *Kontakty a údaje školy* zápisem `{{ site.ico }}`,
  `{{ site.email }}`, `{{ site.phoneOffice | tel }}` (číslo pro odkaz `tel:`) apod. Stránky GDPR a Stížnosti
  mají identifikační údaje zatím přímo v textu – při změně IČ / datové schránky je upravte i tam.
- Obsah se zobrazí po uložení a sestavení webu (Cloudflare, obvykle do 1–2 minut). Lokálně (`npm start`) hned.

### Denní sestavení (proběhlé termíny)

Proběhlé termíny se skrývají **při sestavení webu**. Když týden nikdo nic neuloží, web se nesestaví a
staré termíny by zůstaly vidět. Proto worker `cms-oauth` každou noc (00:15 UTC) zavolá *deploy hook*
Workers Builds – nastavení v `cms-oauth/README.md` (bod 5, tajná hodnota `DEPLOY_HOOK_URL`).

Pro test jiného „dneška“ lze sestavit `BUILD_DATE=2027-01-15 npm run build`.

Novou podstránku (nový soubor) přidává správce webu: zkopíruje např. `src/gdpr.md`, upraví
`title`, `section`, `permalink`, přidá ji do menu a do seznamu `Stránky` v `src/admin/config.yml`.

### Dokumenty ke stažení (PDF) a staré adresy

Všechny dokumenty (ŠVP, výroční zprávy, rozpočty, střednědobé výhledy, školní řád, sazebník, GDPR…)
jsou uložené přímo v projektu ve složce **`src/ke-stazeni/`**, obrázky ze starého webu (logo, plakáty
publicity EU) v **`src/pic/`**. Kopírují se beze změny na adresy `/ke-stazeni/<název souboru>` a
`/pic/<název>` – **stejné adresy jako na starém webu**, takže dosavadní odkazy na dokumenty fungují dál.
Přílohy z ještě staršího webu (Drupal, 2007–2012) jsou v **`src/files/`** (adresy `/files/…`).
Soubory proto nepřejmenovávejte. Škola je musí mít zveřejněné dálkovým přístupem (školský zákon,
InfZ, rozpočtová pravidla) – nemažte je bez náhrady.

Nový dokument: soubor PDF vložte do `src/ke-stazeni/` (název nejlépe bez diakritiky a mezer, např.
`rozpocet_2027.pdf`), commitněte ho do repozitáře a na stránce ho přidejte do bloku
*Dokumenty ke stažení* s adresou `/ke-stazeni/rozpocet_2027.pdf`. Redaktor bez přístupu k repozitáři
nahraje PDF přímo v bloku (pole *Soubor*) – uloží se do knihovny médií (`/assets/uploads/`).

Staré adresy stránek (`/kontakty.php`, `/ke-stazeni.php`, `/galerie.php` …) trvale (301) přesměrovává
soubor `src/_redirects` – Cloudflare ho čte z publikované složky `_site/`.

## Struktura projektu

```
cms-static/
├── package.json            # skripty: npm start / npm run build
├── eleventy.config.js      # nastavení Eleventy, filtry `date` (česká data, pražský čas), `upcoming`, kolekce aktualit
├── lib/blocks.js           # vykreslení bloků obsahu stránek (sdílí ho i náhled v administraci)
├── lib/pdf-compress.js     # zmenšení velkých PDF v _site (jen fotky, zbytek beze změny)
├── wrangler.jsonc          # nasazení na Cloudflare (statické soubory z _site, domény)
├── .node-version           # verze Node.js pro sestavení na Cloudflare
└── src/
    ├── index.njk           # úvodní stránka (aktuality: kolekce homeNews = připnuté + nejnovější, termíny)
    ├── preview-data.njk    # /admin/preview-data.json – data pro náhledy v administraci
    ├── aktuality.njk       # výpis /aktuality/ po školních letech + archiv
    ├── aktuality/*.md      # jednotlivé články (front matter: title, date, homepage, image, perex …)
    ├── kontakty.md …       # podstránky (front matter: title, lead, blocks – obsah z bloků)
    ├── _data/
    │   ├── site.json       # název, adresa, telefony, IČ/IZO, odkazy, zvonění
    │   ├── navigation.json # hlavní menu, podmenu a patička
    │   ├── terminy.json    # „Nejbližší termíny“ na úvodní stránce
    │   ├── home.json       # texty úvodní stránky
    │   ├── aktualityPage.json # záhlaví výpisu /aktuality/ a článků
    │   ├── archiv.json     # seznam starších aktualit
    │   └── infz.json       # výroční zprávy § 18 a informace poskytnuté na žádost (InfZ)
    ├── _includes/
    │   ├── base.njk        # hlavička, menu, patička (společné pro všechny stránky)
    │   ├── page.njk        # podstránka: záhlaví, drobečková navigace, boční menu, obsah
    │   ├── article.njk     # detail aktuality
    │   └── home.njk        # úvodní banner a dlaždice
    ├── assets/             # style.css, script.js, uploads/ (obrázky nahrané z CMS)
    ├── ke-stazeni/         # dokumenty PDF (adresy /ke-stazeni/… jako na starém webu)
    ├── pic/                # logo a obrázky ze starého webu (/pic/…)
    ├── files/              # přílohy z webu z let 2007–2012 (/files/…)
    ├── _redirects          # přesměrování starých adres *.php (Cloudflare)
    ├── _headers            # hlavičky HTTP – UTF-8 pro llms.txt a robots.txt, noindex pro testovací doménu
    ├── llms.njk            # /llms.txt – souhrn webu pro AI asistenty (generuje se z dat)
    └── admin/              # Decap CMS: index.html + config.yml
```

Výsledný web vzniká ve složce `_site/` (negeneruje se do Gitu). `npm run build` ji před sestavením
smaže a `npm start` ji pokaždé nahradí čerstvým sestavením, aby v ní nezůstaly stránky smazaných článků.
