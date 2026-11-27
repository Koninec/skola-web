# Web ZŠ Podbělohorská – statická verze s redakčním systémem

Tato složka obsahuje web školy jako **statický web** (generátor [Eleventy](https://www.11ty.dev/))
s jednoduchou administrací **[Decap CMS](https://decapcms.org/)**. Vzhled je stejný jako u hotového
HTML webu o složku výš, ale texty, aktuality, menu a kontakty lze upravovat v prohlížeči bez znalosti HTML.

## Proč je to bezpečné a levné

- **Žádná databáze, žádné PHP, žádný server.** Na hostingu jsou jen hotové soubory HTML, CSS a JS.
  Není co „hacknout“ ani pravidelně aktualizovat (na rozdíl od WordPressu).
- **Administrace neběží na webu školy.** Stránka `/admin/` je jen JavaScriptová aplikace; změny
  ukládá jako commity do Git repozitáře. Hosting (Netlify / Cloudflare Pages) pak web sám znovu
  sestaví a zveřejní – obvykle do 1 minuty.
- **Kompletní historie změn.** Každá úprava je v Gitu, jde dohledat kdo a kdy co změnil a cokoli vrátit.
- **Zdarma.** Netlify i Cloudflare Pages mají bezplatné tarify, které školnímu webu bohatě stačí.
  Platí se jen doména.

## Spuštění na vlastním počítači

Potřebujete [Node.js](https://nodejs.org/) 18 nebo novější (doporučeno 22).

```bash
cd cms-static
npm install        # jednou – stáhne Eleventy
npm start          # web na http://localhost:8082 (sám se obnovuje při změnách)
npm run build      # jen sestaví web do složky _site/
```

### Administrace lokálně (bez přihlašování)

Potřebujete **dva terminály**, oba ve složce `cms-static`:

```bash
npm start          # 1. terminál – web na http://localhost:8082
npm run cms        # 2. terminál – proxy Decap CMS na portu 8081
```

Pak otevřete <http://localhost:8082/admin/> a klikněte na „Přihlásit“ (lokálně bez hesla).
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
> v `config.yml` začínají `cms-static/…` – stejně jako je vidí Netlify/GitHub. Pokud spouštíte
> `npx decap-server` ručně, spusťte ho v kořeni `skola-web`, ne ve `cms-static`.

## Zveřejnění na Netlify (doporučeno)

1. **Git repozitář:** projekt už je v soukromém repozitáři `Koninec/skola-web` (větev `main`).
   Web je v podsložce `cms-static/`, proto cesty v `src/admin/config.yml` začínají `cms-static/…`.
2. **Propojení:** na [app.netlify.com](https://app.netlify.com/) → *Add new site* → *Import an existing project*
   → vyberte repozitář (soukromý repozitář je v pořádku – Netlify si vyžádá přístup).
   **Base directory nastavte na `cms-static`.** Zbytek se načte ze souboru `cms-static/netlify.toml`
   (příkaz `npm run build`, složka `_site`).
3. **Identity:** v nastavení webu na Netlify → *Identity* → *Enable Identity*.
   - *Registration preferences* nastavte na **Invite only** (registrovat se mohou jen pozvaní).
   - *Services → Git Gateway* → **Enable Git Gateway**.
4. **Pozvání redaktorů:** *Identity* → *Invite users* → zadejte e-maily učitelů / sekretariátu.
   Pozvaný klikne na odkaz v e-mailu, nastaví si heslo a je přesměrován do `/admin/`.
5. **Doména:** *Domain management* → přidejte doménu školy a nastavte DNS podle návodu Netlify
   (HTTPS certifikát se vystaví automaticky).

> Pozn.: Netlify Identity je v bezplatném tarifu omezena počtem uživatelů (pro školu dostatečné).
> Pokud by ji Netlify v budoucnu zrušilo, použijte variantu s GitHubem níže – obsah webu se nemění.

## Alternativa: Cloudflare Pages + přihlášení přes GitHub

1. Na Cloudflare → *Workers & Pages* → *Create* → *Pages* → připojte repozitář.
   Build command `npm run build`, output directory `_site`, proměnná `NODE_VERSION = 22`.
2. Redaktoři potřebují **GitHub účet s přístupem do repozitáře**.
3. Decap CMS potřebuje k přihlášení přes GitHub malou OAuth proxy – např.
   [decap-proxy](https://github.com/sterlingwes/decap-proxy) na Cloudflare Workers (zdarma).
   Na GitHubu vytvořte *OAuth App* a její údaje vložte do proxy.
4. V `src/admin/config.yml` zakomentujte blok `backend: name: git-gateway` a odkomentujte blok
   `backend: name: github` – doplňte `repo` (např. `skola/skola-web`) a `base_url` vaší proxy.
5. Skript Netlify Identity v `src/_includes/base.njk` a `src/admin/index.html` pak můžete odstranit.

## Návod pro redaktory

Přihlaste se na adrese **https://(adresa-webu)/admin/**. Po uložení (*Zveřejnit*) se změna na webu
objeví zhruba do minuty.

### Přidat aktualitu

1. Vlevo **Aktuality** → **Nová Aktualita**.
2. Vyplňte **Nadpis**, **Datum** (podle data se článek zařadí do správného školního roku – září až srpen)
   a **Text článku**. Obrázek je nepovinný (nahraje se do knihovny médií).
3. Nepovinně **Perex** – krátký text na kartě na úvodní stránce. Když chybí, použije se začátek článku.
4. **Zveřejnit**. Článek dostane vlastní stránku `/aktuality/nazev-clanku/`, objeví se ve výpisu
   Aktuality a pět nejnovějších článků se automaticky ukazuje na úvodní stránce.

### Upravit stránku

1. **Stránky** → vyberte stránku (např. *Školní jídelna*).
2. Obsah stránek je kvůli tabulkám, kartám a rozbalovacím otázkám uložen jako **HTML**. Editor se proto
   otevírá v režimu *Markdown* – měňte jen texty mezi značkami (`<p>text</p>`, `<td>text</td>` …),
   značky samotné nechte být. Náhled vpravo ukazuje výsledek.
3. Nový odstavec můžete napsat i obyčejným textem (oddělený prázdným řádkem nad i pod).
4. Pole *Popis pro vyhledávače* a *Perex pod nadpisem* jsou texty pro Google a pod nadpisem stránky.

### Co se kde upravuje

| V administraci | Kde se to projeví na webu |
| --- | --- |
| **Aktuality** (nadpis, datum, obrázek, text) | vlastní stránka `/aktuality/adresa-z-nadpisu/`; výpis `/aktuality/` ve správném školním roce (září–srpen, nový rok i položka v bočním menu přibudou samy); 5 nejnovějších na úvodní stránce (bez obrázku se použije ilustrační foto). Smazání článek odstraní všude. |
| Aktuality – *Perex*, *Karta – kratší nadpis / text data / doplněk*, *Vlastní text data* | karta na úvodní stránce, popis pro vyhledávače, datum v článku |
| **Stránky** (nadpis, popis, perex, obrázek, obsah) | nadpis a drobečková navigace stránky, titulek okna, popis pro Google, fotografie v záhlaví, obsah (HTML i Markdown) |
| **Nastavení → Kontakty a údaje školy** | hlavička (adresa, telefon, e-mail, EduPage, název a podtitul, logo), patička (adresa, telefony, odkazy EduPage / Praha 5 / Facebook, zvonění, text dole), úvodní stránka (Rychlý kontakt, logo v bloku O škole), stránka Kontakty (box „Adresa a identifikační údaje“: úplný název, IČ, IZO, datová schránka) |
| **Nastavení → Menu** | hlavní menu i mobilní menu, podmenu, boční menu a drobečková navigace podstránek (podle toho, v čím podmenu stránka je – přejmenování sekce se projeví samo), menu v patičce |
| **Nastavení → Nejbližší termíny** | karty s daty na úvodní stránce; řadí se podle data a **proběhlé se samy skryjí** (po datu „Do“, jinak po „Datum“) |
| **Nastavení → Úvodní stránka – texty** | titulek okna a popis úvodní stránky, banner (nadpis, text, tlačítko, obrázek), 4 dlaždice (název, odkaz, obrázek), blok O škole, nadpisy sekcí Aktuality / Termíny / Rychlý kontakt |
| **Nastavení → Stránka Aktuality – záhlaví** | nadpis, perex, popis a fotografie záhlaví výpisu `/aktuality/`, záhlaví a drobečková navigace článků, tlačítko pod článkem |
| **Nastavení → Archiv starších aktualit** | sekce „Starší aktuality“ a seznam dokumentů na konci `/aktuality/` a její položky v bočním menu |
| Média (nahrané obrázky) | ukládají se do `src/assets/uploads/` a na web se kopírují do `/assets/uploads/` |

- Telefon pište ve tvaru `774 115 292` – odkaz pro volání se vytvoří sám. Adresy stránek ve tvaru `/kontakty/`.
- Do textu kterékoli stránky lze vložit údaj z *Kontakty a údaje školy* zápisem `{{ site.ico }}`,
  `{{ site.email }}`, `{{ site.phoneOffice | tel }}` (číslo pro odkaz `tel:`) apod. Stránky GDPR a Stížnosti
  mají identifikační údaje zatím přímo v textu – při změně IČ / datové schránky je upravte i tam.
- Obsah se zobrazí po uložení a sestavení webu (Netlify, obvykle do minuty). Lokálně (`npm start`) hned.

### Denní sestavení (proběhlé termíny)

Proběhlé termíny se skrývají **při sestavení webu**. Když týden nikdo nic neuloží, web se nesestaví a
staré termíny by zůstaly vidět. Proto je v repozitáři `.github/workflows/netlify-daily-build.yml`, který
každou noc (00:15 UTC) zavolá *build hook* Netlify:

1. Netlify → *Site configuration → Build & deploy → Build hooks → Add build hook* (větev `main`) → zkopírujte URL.
2. GitHub → *Settings → Secrets and variables → Actions → New repository secret*: `NETLIFY_BUILD_HOOK` = ta URL.
3. Vyzkoušejte: GitHub → *Actions* → „Netlify – denní sestavení“ → *Run workflow*.

Pro test jiného „dneška“ lze sestavit `BUILD_DATE=2027-01-15 npm run build`.

Novou podstránku (nový soubor) přidává správce webu: zkopíruje např. `src/gdpr.md`, upraví
`title`, `section`, `permalink`, přidá ji do menu a do seznamu `Stránky` v `src/admin/config.yml`.

### Dokumenty ke stažení (PDF) a staré adresy

Všechny dokumenty (ŠVP, výroční zprávy, rozpočty, střednědobé výhledy, školní řád, sazebník, GDPR…)
jsou uložené přímo v projektu ve složce **`src/ke-stazeni/`**, obrázky ze starého webu (logo, plakáty
publicity EU) v **`src/pic/`**. Kopírují se beze změny na adresy `/ke-stazeni/<název souboru>` a
`/pic/<název>` – **stejné adresy jako na starém webu**, takže dosavadní odkazy na dokumenty fungují dál.
Soubory proto nepřejmenovávejte. Škola je musí mít zveřejněné dálkovým přístupem (školský zákon,
InfZ, rozpočtová pravidla) – nemažte je bez náhrady.

Nový dokument: soubor PDF vložte do `src/ke-stazeni/` (název nejlépe bez diakritiky a mezer, např.
`rozpocet_2027.pdf`), commitněte ho do repozitáře a na stránce na něj odkažte
`<a href="/ke-stazeni/rozpocet_2027.pdf">…</a>` (mezery v názvu se v odkazu píší jako `%20`).

Staré adresy stránek (`/kontakty.php`, `/ke-stazeni.php`, `/galerie.php` …) trvale (301) přesměrovává
soubor `src/_redirects` – Netlify ho čte z publikované složky `_site/`.

## Struktura projektu

```
cms-static/
├── package.json            # skripty: npm start / npm run build
├── eleventy.config.js      # nastavení Eleventy, filtry `date` (česká data, pražský čas), `upcoming`, kolekce aktualit
├── netlify.toml            # nastavení sestavení pro Netlify
└── src/
    ├── index.njk           # úvodní stránka (5 nejnovějších aktualit + termíny)
    ├── aktuality.njk       # výpis /aktuality/ po školních letech + archiv
    ├── aktuality/*.md      # jednotlivé články (front matter: title, date, image, perex …)
    ├── kontakty.md …       # podstránky (front matter + HTML obsah)
    ├── _data/
    │   ├── site.json       # název, adresa, telefony, IČ/IZO, odkazy, zvonění
    │   ├── navigation.json # hlavní menu, podmenu a patička
    │   ├── terminy.json    # „Nejbližší termíny“ na úvodní stránce
    │   ├── home.json       # texty úvodní stránky
    │   ├── aktualityPage.json # záhlaví výpisu /aktuality/ a článků
    │   └── archiv.json     # seznam starších aktualit
    ├── _includes/
    │   ├── base.njk        # hlavička, menu, patička (společné pro všechny stránky)
    │   ├── page.njk        # podstránka: záhlaví, drobečková navigace, boční menu, obsah
    │   ├── article.njk     # detail aktuality
    │   └── home.njk        # úvodní banner a dlaždice
    ├── assets/             # style.css, script.js, uploads/ (obrázky nahrané z CMS)
    ├── ke-stazeni/         # dokumenty PDF (adresy /ke-stazeni/… jako na starém webu)
    ├── pic/                # logo a obrázky ze starého webu (/pic/…)
    ├── _redirects          # přesměrování starých adres *.php (Netlify)
    └── admin/              # Decap CMS: index.html + config.yml
```

Výsledný web vzniká ve složce `_site/` (negeneruje se do Gitu). `npm run build` ji před sestavením
smaže a `npm start` ji pokaždé nahradí čerstvým sestavením, aby v ní nezůstaly stránky smazaných článků.
