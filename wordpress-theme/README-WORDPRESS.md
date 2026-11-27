# Web ZŠ Podbělohorská ve WordPressu

Převod webu **Eleventy + Decap CMS** (`cms-static/` – zdroj pravdy) do klasické šablony WordPress **bez nutnosti pluginů**. Vzhled i značkování (HTML třídy a struktura) jsou stejné jako na webu Eleventy, styl a skript jsou jeho přesné kopie. Běží na běžném sdíleném webhostingu (Wedos, Forpsi, Active24 apod.), VPS není potřeba.

## Co je v této složce

| Soubor / složka | Účel |
|---|---|
| `podbelohorska.zip` | šablona připravená k nahrání do WordPressu |
| `podbelohorska/` | zdrojové soubory šablony (totéž co v ZIPu) |
| `podbelohorska-obsah.xml` | veškerý obsah webu pro import (WXR 1.2): 18 stránek, 26 článků, rubrika Aktuality, 2 menu (18 + 10 položek) |
| `htaccess-redirects.txt` | přesměrování starých adres `*.php` pro `.htaccess` (Apache) |
| `tools/build_wxr.py` | skript, který z **vygenerovaného** webu Eleventy vytvoří `podbelohorska-obsah.xml` |
| `tools/build_zip.py` | skript, který do šablony zkopíruje `style.css` a `script.js` z `cms-static/src/assets` a vytvoří ZIP |
| `docker/` | lokální spuštění v Dockeru (viz níže) |

Dokumenty (`cms-static/src/ke-stazeni/`, 37 PDF, cca 54 MB) a obrázky (`cms-static/src/pic/`) se **nekopírují** do této složky ani do WordPressu – viz [Dokumenty a obrázky](#4-dokumenty-a-obrázky-ke-stazeni-a-pic).

## Požadavky

- sdílený webhosting s **PHP 8.1 nebo novějším** (šablona funguje od PHP 7.4, ale starší verze už nedostávají bezpečnostní opravy – v administraci hostingu zvolte nejnovější nabízenou verzi, např. 8.3),
- databáze **MySQL 8** nebo **MariaDB 10.6+** (u hostingů standard),
- **HTTPS** (certifikát Let's Encrypt bývá u hostingu zdarma – zapněte ho před instalací),
- WordPress **6.0 nebo novější** (vždy instalujte aktuální verzi),
- WordPress v **kořeni domény** (např. `https://www.podbelohorska.cz/`). Pokud poběží v podsložce, vygenerujte import znovu s parametrem `--base` (viz níže).

## Spuštění lokálně (Docker)

Na vyzkoušení na vlastním počítači není potřeba PHP ani MySQL – stačí **Docker Desktop**.
Složka `docker/` obsahuje vždy **nejnovější WordPress** (obraz `wordpress:php8.4-apache`, PHP 8.4 + Apache), databázi MariaDB a WP-CLI.

```powershell
cd wordpress-theme\docker
powershell -ExecutionPolicy Bypass -File .\zprovoznit.ps1
```

Skript při prvním spuštění (2–5 minut) sám: spustí kontejnery, nainstaluje WordPress v češtině,
nastaví časové pásmo a trvalé odkazy `/%postname%/`, aktivuje šablonu **Podbělohorská**,
naimportuje `podbelohorska-obsah.xml` (stránky, 26 aktualit, menu), nastaví úvodní stránku
a stránku aktualit a přiřadí menu „Hlavní menu“ a „Patička“. Při **každém** spuštění navíc
aktualizuje WordPress a češtinu na nejnovější verzi a smaže nepoužívané pluginy (Akismet,
Hello Dolly, importér) – šablona žádný plugin nepotřebuje.

| Co | Adresa |
|---|---|
| Web | <http://localhost:8090/> |
| Administrace | <http://localhost:8090/wp-admin/> |
| Přihlašovací údaje | soubor `docker/.admin-heslo.txt` (vygeneruje se, je v `.gitignore`) |

- Šablona je do kontejneru připojená přímo ze složky `podbelohorska/` – úpravy PHP/CSS se projeví po obnovení stránky.
- Dokumenty `cms-static/src/ke-stazeni/` a obrázky `cms-static/src/pic/` jsou dostupné na `/ke-stazeni/…` a `/pic/…` (stejně jako na starém webu).
- Další spuštění: znovu `.\zprovoznit.ps1` (instalaci přeskočí). Zastavení: `docker compose stop` ve složce `docker/`.
- Úplně od začátku (smaže databázi i obsah): `.\zprovoznit.ps1 -Reset`.

## 1. Instalace WordPressu

1. V administraci hostingu založte databázi (nebo použijte „instalaci aplikace jedním klikem“, pokud ji hosting nabízí).
2. Jinak stáhněte českou verzi z <https://cs.wordpress.org/download/>, nahrajte ji přes FTP do kořene webu a otevřete adresu webu – průvodce se zeptá na údaje k databázi.
3. Při instalaci:
   - **Název webu:** `ZŠ Podbělohorská`
   - uživatelské jméno správce **ne** `admin`, silné heslo (správce hesel), skutečný e-mail školy.
4. **Nastavení → Obecné:**
   - Popis webu: `Základní škola Praha 5 - Smíchov` (zobrazuje se pod názvem v hlavičce),
   - Časové pásmo: `Praha`, formát data `j. n. Y`.

## 2. Nahrání šablony

**Vzhled → Motivy → Přidat nový motiv → Nahrát motiv** → vyberte `podbelohorska.zip` → **Instalovat** → **Aktivovat**.

Jeden výchozí motiv (např. Twenty Twenty-Five) ponechte jako záložní, ostatní nepoužívané motivy smažte.

Šablona načítá `assets/style.css` a `assets/script.js` (kopie `cms-static/src/assets`, beze změn) a malý doplněk `assets/css/wordpress.css` (panel nástrojů přihlášeného uživatele, stránkování, zarovnání obrázků z editoru). `style.css` v kořeni šablony obsahuje jen hlavičku motivu.

## 3. Trvalé odkazy (před importem)

**Nastavení → Trvalé odkazy → Název příspěvku** (`/%postname%/`) → Uložit.

Stránky mají **stejné adresy jako web Eleventy** – všechny jsou na nejvyšší úrovni (bez rodičovských stránek). Liší se jen adresy článků a archivu:

| Web Eleventy | WordPress |
|---|---|
| `/`, `/kontakty/`, `/skolni-rok/#zvoneni`, `/povinne-zverejnovane-informace/` … | stejné |
| `/aktuality/` | `/aktuality/` (stránka pro příspěvky) |
| `/aktuality/vanocni-dilny-2026/` (článek) | `/vanocni-dilny-2026/` – staré adresy šablona přesměruje (301) |
| `/aktuality/#rok-2026-2027` (školní rok s články) | `/aktuality/#rok-2026-2027` |
| `/aktuality/#archiv`, `/aktuality/#rok-2023-2024` (starší aktuality) | `/aktuality/archiv-aktualit/`, `/aktuality/archiv-aktualit/#rok-2023-2024` |
| `/ke-stazeni/…`, `/pic/…` | stejné (soubory v kořeni webu, viz kap. 4) |

**Proč bez rodičovských stránek:** sekce *O škole*, *Zaměstnanci* a *Info pro rodiče* nejsou na webu Eleventy samostatné stránky (v menu vedou na Základní informace, Vedení školy a Školní rok). Šablona proto sekci určuje z **hlavního menu** stejně jako Eleventy (filtr `navSection`): sekce = položka menu, v jejímž podmenu stránka je. Z ní se skládá drobečková navigace (Úvod › O škole › Kontakty) i boční podmenu. Přesunutím stránky v menu (Vzhled → Menu) se změní i drobečky a podmenu. Stránka, která v žádném podmenu není (Dokumenty, Fotogalerie, Prohlášení o přístupnosti), se zobrazí bez postranního panelu. Jedinou podstránkou je *Archiv aktualit* (rodič *Aktuality*) – dostane boční podmenu „Školní roky“ jako články.

## 4. Dokumenty a obrázky (`/ke-stazeni/` a `/pic/`)

Odkazy v obsahu vedou na `/ke-stazeni/<soubor>.pdf` a `/pic/<soubor>` (stejné adresy jako na starém webu i na webu Eleventy, logo školy je `/pic/logo_2026.png`). Soubory **nejsou v knihovně médií ani v ZIPu šablony** – musí ležet v **kořeni webu WordPressu** (vedle `wp-config.php`):

| Zdroj (repozitář) | Adresa na webu | Lokálně (Docker) | Hosting |
|---|---|---|---|
| `cms-static/src/ke-stazeni/` | `/ke-stazeni/` | připojí se jako svazek do kořene WordPressu | nahrát přes FTP do `<kořen webu>/ke-stazeni/` |
| `cms-static/src/pic/` | `/pic/` | připojí se jako svazek | nahrát přes FTP do `<kořen webu>/pic/` |

Názvy souborů (včetně mezer a velikosti písmen) neměňte – odkazy v obsahu na ně míří přesně. Nový dokument můžete nahrát buď přes FTP do `ke-stazeni/` (adresa `/ke-stazeni/nazev.pdf`), nebo běžně do **Média** (adresa pak bude `/wp-content/uploads/…`).

## 5. Import obsahu

1. **Nástroje → Import → WordPress → Instalovat nyní** (oficiální importér WordPressu; po importu ho můžete smazat).
2. **Spustit importér** → vyberte `podbelohorska-obsah.xml` (cca 280 kB) → **Nahrát soubor a importovat**.
3. Autora `skola` přiřaďte svému existujícímu uživateli. Volbu „Stáhnout a importovat přílohy“ nechte vypnutou (soubor žádné přílohy neobsahuje).
4. Import spouštějte jako **administrátor** – obsah obsahuje vloženou mapu (`<iframe>`) a HTML, které by jiné role oříznuly.

Výsledek:

- **18 stránek:** Úvod, Aktuality, Archiv aktualit (pod Aktualitami) a 15 stránek webu – Kontakty, Základní informace, GDPR, Stížnosti, **Povinně zveřejňované informace**, Vedení školy, Pedagogický sbor, Školní rok, Školní družina, Zájmové kroužky, Školní jídelna, Časté dotazy, Dokumenty ke stažení, Fotogalerie, **Prohlášení o přístupnosti**. Stránka 404 není stránka – vypisuje ji šablona (`404.php`).
- **26 článků** v rubrice **Aktuality** (testovací článek „TEST“ z CMS se vynechává).
- menu **Hlavní menu** (18 položek) a **Patička** (10 položek, včetně obou povinných stránek) podle `cms-static/src/_data/navigation.json`.

Obsah stránek = vnitřní HTML `.prose` vygenerovaného webu Eleventy, tj. zápisy `{{ site.* }}` a `{{ infz.* }}` jsou už nahrazené hodnotami. Obsah je uložený v blocích: běžné odstavce jako blok *Odstavec*, tabulky, seznamy dokumentů, rozbalovací FAQ, karty apod. jako blok *Vlastní HTML*. Díky tomu WordPress značkování nemění a styly fungují beze změn. Šablona vypíná automatickou „typografii“ WordPressu (`wptexturize`), aby text zůstal přesně jako na webu Eleventy.

Článek s budoucím datem akce (Vánoční dílny 15. 12. 2026) má datum publikace posunuté na den před vygenerováním souboru, aby nebyl „naplánovaný“; skutečné datum je ve vlastním poli `datum_iso` (viz kap. 9).

## 6. Úvodní stránka a stránka pro příspěvky

**Nastavení → Zobrazení:**

- Na hlavní stránce zobrazit: **Statickou stránku**
- Hlavní stránka: **Úvod**
- Stránka pro příspěvky: **Aktuality**

Stránka Aktuality vypisuje **všechny** články najednou (jako web Eleventy), seskupené podle školních let **září–srpen**; boční podmenu „Školní roky“ odkazuje na kotvy `#rok-…`. Nastavení „Počet příspěvků na stránku“ se na ni proto neuplatní. Pod články je odkaz na *Archiv aktualit*.

**Nastavení → Psaní:** výchozí rubrika **Aktuality**. Rubriku „Bez rubriky“ pak můžete smazat.

## 7. Menu

**Vzhled → Menu → Spravovat umístění:**

- **Hlavní menu** → menu „Hlavní menu“
- **Patička** → menu „Patička“

Podmenu vytvoříte posunutím položky doprava pod nadřazenou položku (jen 2 úrovně). Podle podmenu šablona určuje sekci stránky (drobečky, boční podmenu – viz kap. 3). Dokud není menu přiřazené, šablona zobrazuje záložní menu se stejnou strukturou jako `navigation.json`.

## 8. Vzhled → Přizpůsobit

Výchozí hodnoty všech polí = data webu Eleventy (`site.json`, `home.json`, `terminy.json`), takže web vypadá stejně i bez úprav.

- **Vlastnosti webu → Logo** – vlastní logo (jinak `/pic/logo_2026.png` z kořene webu).
- **Kontakty a údaje školy** (= `site.json`):
  - úplný název, adresa (hlavička, patička), e-mail ředitelny,
  - telefony a e-maily: kancelář, ředitel, pevná linka, hospodářka, zástupkyně, vedoucí ŠD, oddělení ŠD 1, 2, 4, 5, jídelna,
  - IČ, IZO, datová schránka, odkazy EduPage, MČ Praha 5, Facebook, popis loga,
  - **Rychlý kontakt** – řádky `role|údaj`, údaj = klíč telefonu výše (`phone_office`, `phone_director`, `phone_sd_head` …) nebo přímo číslo; e-mail školy se připojí vždy,
  - **Zvonění** – řádky `hodina|čas` (patička),
  - **Řádek pod patičkou** (povolené odkazy).
- **Úvodní stránka – texty** (= `home.json`): titulek a popis úvodní stránky, úvodní pruh (nadpis, text, tlačítko, obrázek), **dlaždice** (`název|odkaz|obrázek`), nadpisy a odkazy sekcí Aktuality / Nejbližší termíny / Rychlý kontakt, blok **O škole** (nadpis, text, body, tlačítko).
- **Nejbližší termíny** (= `terminy.json`) – jeden termín na řádek ve tvaru `datum|popisek|odkaz|doplněk|do`:

  ```
  2026-12-15|Vánoční dílny|/vanocni-dilny-2026/|úterý, 16.00–19.00
  2026-12-23|Vánoční prázdniny|/skolni-rok/#organizace||2027-01-03
  2027-01-29|Pololetní prázdniny|/skolni-rok/#organizace|pátek
  ```

  Termíny se řadí podle data a **proběhlé se skryjí automaticky** při každém zobrazení stránky (rozhoduje „do“, jinak datum) – na rozdíl od webu Eleventy není potřeba denní sestavení. Bez odkazu vede karta na Školní rok. Když nezbude žádný termín, zobrazí se text „Další termíny zveřejníme brzy.“ – **průběžně doplňujte**.

Aktuality na úvodní stránce = 5 nejnovějších článků. Obrázek karty = náhledový obrázek článku, jinak ilustrační fotografie `ph-a`…`ph-e` vybraná podle slugu článku (stejný výpočet jako na webu Eleventy – u starších článků se po přidání nového nemění). Text karty = stručný výpis (perex), jinak prvních cca 200 znaků článku.

## 9. Jak upravovat obsah

- **Perex pod nadpisem stránky** = *Stručný výpis* (v postranním panelu editoru stránky).
- **Popis pro vyhledávače** (meta description) = vlastní pole `popis`, jinak stručný výpis.
- **Obrázek v hlavičce stránky** = *Náhledový obrázek*, jinak vlastní pole `obrazek_hlavicky` (importované stránky; Povinně zveřejňované informace a Prohlášení o přístupnosti ho nemají – použije se výchozí).
- **Zařazení stránky do sekce** = umístění v podmenu hlavního menu (kap. 3).
- **Články** – vlastní pole (stejný význam jako v Decap CMS):
  - `datum_text` – jiný text data (např. „listopad 2026“, „Představeno ke Dni dětí 2026“),
  - `datum_iso` – skutečné datum akce `RRRR-MM-DD`, pokud se liší od data publikace,
  - `karta_nadpis`, `karta_datum`, `karta_doplnek` – nadpis, datum a doplněk karty na úvodní stránce (např. `, 16.00–19.00, hlavní budova školy`),
  - perex karty = *Stručný výpis*.

  Panel vlastních polí zapnete v editoru: ⋮ → *Předvolby* → *Panely* → *Vlastní pole*.
- **Údaje školy v textu** – zkratky (obdoba `{{ site.* }}` na webu Eleventy): `[skola pole="ic"]`, `[skola pole="phone_office" odkaz="1"]` (odkaz `tel:`/`mailto:`), `[skola_zvoneni]` (řádky `<tr>` do tabulky `table.hours`), `[skola_zvoneni format="seznam"]` (položky `<li>`). Klíče polí jsou v kap. 8 (`full_name`, `email`, `phone_director`, `phone_sd1`, `email_kitchen`, `izo`, `datova_schranka` …). **Importovaný obsah má údaje vypsané napevno** (z vygenerovaného webu) – po změně kontaktu v Přizpůsobit je upravte i v textu stránek, nebo je tam nahraďte zkratkami.
- **Povinně zveřejňované informace** – výroční zprávy (§ 18) a informace poskytnuté na žádost (§ 5 odst. 3) jsou v textu stránky jako seznam `.doc-list` a tabulka `.data-table` (na webu Eleventy se generovaly z `infz.json`). Nové položky doplňujte přímo v bloku *Vlastní HTML* téže struktury. Žluté `[DOPLNÍ ŠKOLA: …]` jsou místa, která musí škola doplnit.
- **Komponenty** fungují v bloku *Vlastní HTML* se stejnými třídami jako na webu Eleventy: `.notice`, `.table-wrap > table.data-table`, `.doc-list` (`span.doc-badge`, `span.doc-meta`), `.faq > details > summary + div.faq-body` (odkaz na `#kotva` uvnitř `<details>` ho otevře), `.link-cards > a.link-card`, `.contact-grid > .contact-card`, `.two-col > .panel`, `table.hours`, `.check-list`, `.btn`. Nové běžné texty pište normálními bloky.
- **Archiv aktualit** je obyčejná stránka (`/aktuality/archiv-aktualit/`); roky v bočním podmenu se berou z jejích nadpisů `<h3 id="rok-…">`.
- Komentáře a zpětné odkazy šablona vypíná (web školy je nepoužívá, předchází se spamu).

## 10. Přesměrování starých adres

Adresy starého webu (`/kontakty.php`, `/ke-stazeni.php` → `/dokumenty/`, `/galerie.php` → `/fotogalerie/` … – stejný seznam jako `cms-static/src/_redirects`) přesměrovává **šablona sama** trvalým přesměrováním 301 (`inc/redirects.php`, seznam v `podbelohorska_legacy_redirects()` v `inc/defaults.php`). `/index.php` se přesměruje jen bez parametrů (WordPress sám používá `/index.php?p=…`).

Šablona také přesměruje adresy článků webu Eleventy `/aktuality/<slug>/` na `/<slug>/` (jen když adresa ve WordPressu neexistuje a článek s tímto slugem ano).

Na hostingu s **Apache** můžete přesměrování `*.php` přidat i do `.htaccess` – obsah `htaccess-redirects.txt` vložte na začátek `.htaccess`, **před** blok `# BEGIN WordPress`. Přesměrování pak proběhne bez spuštění PHP; souběh se šablonou nevadí. Na nginx stačí šablona.

## 11. Zabezpečení

Co dělá šablona sama (bez pluginu):

- skrývá verzi WordPressu (meta generator),
- vypíná XML-RPC včetně pingbacků (`xmlrpc_enabled`, `xmlrpc_methods`),
- brání zjišťování uživatelských jmen: `?author=N` a `/author/…` přesměruje na úvod, REST `/wp/v2/users` jen pro přihlášené, vypnutá sitemapa uživatelů, oEmbed bez jména autora,
- při chybném přihlášení vrací obecnou hlášku,
- všechny výstupy escapuje (`esc_html`, `esc_attr`, `esc_url`, `wp_kses`), nastavení z Přizpůsobit sanitizuje, nepoužívá `eval` ani externí knihovny.

Co nastavit vy:

1. **Automatické aktualizace** – *Nástěnka → Aktualizace*: „Povolit automatické aktualizace pro všechny nové verze WordPressu“. U motivů (Vzhled → Motivy) zapněte automatické aktualizace výchozího motivu. Šablona Podbělohorská není z katalogu WordPress.org, aktualizuje se nahráním nového ZIPu.
2. **Žádné zbytečné pluginy** – každý plugin je další kód, který je třeba aktualizovat. Smažte předinstalované (Akismet, Hello Dolly) a po importu i importér. Pokud plugin opravdu potřebujete, jen z katalogu WordPress.org, s aktivním vývojem a mnoha instalacemi.
3. **Silná hesla a dvoufázové ověření** – správce hesel, jedinečná hesla. Zapněte 2FA u účtu hostingu (administrace, FTP, e-mail). Pro přihlášení do WordPressu – pokud to hosting nenabízí na své úrovni – je přijatelnou výjimkou z pravidla „bez pluginů“ oficiální plugin **Two Factor** (vývojáři WordPressu) nebo **WP 2FA**.
4. **Málo administrátorů** – 1–2 účty s rolí *Administrátor*; učitelé a další autoři dostanou roli *Editor* nebo *Autor*. Nepoužívané účty mažte.
5. **Zálohy** – zapněte automatické zálohy u hostingu (soubory i databáze, včetně složek `ke-stazeni/` a `pic/`) a pravidelně si stáhněte vlastní kopii (*Nástroje → Export* + záloha databáze z administrace hostingu). Občas vyzkoušejte obnovu.
6. **Hosting s WAF a ochranou přihlášení** – pokud hosting nabízí webový firewall, omezení pokusů o přihlášení nebo ochranu proti botům, zapněte je. Vynucujte HTTPS.
7. **Aktuální PHP** – v administraci hostingu hlídejte verzi PHP a přecházejte na podporované verze.
8. **wp-config.php** – doporučené doplnění: `define( 'DISALLOW_FILE_EDIT', true );` (vypne editor souborů v administraci). Práva souborů 644, složek 755, `wp-config.php` 600 nebo 640, pokud to hosting dovolí.
9. **Změna adresy přihlášení** (`/wp-admin`) – jen pro úplnost: snižuje počet automatických pokusů, ale nejde o skutečné zabezpečení a vyžaduje plugin. Přednost má 2FA a omezení pokusů na úrovni hostingu.

Poznámka k GDPR: písmo Noto Sans se načítá z Google Fonts (stejně jako na webu Eleventy), prohlížeč tedy kontaktuje servery Googlu. Pokud to škola nechce, lze písmo stáhnout do šablony (`assets/fonts/`) a upravit `podbelohorska_fonts_url()` ve `functions.php`. Ilustrační fotografie (hlavičky stránek, dlaždice, karty) se načítají z Unsplash.

## 12. Opětovné vygenerování souborů

Po změně webu Eleventy (z kořene projektu `skola-web`; `npm run build` nespouštějte, pokud běží vývojový server – použijte vlastní výstupní složku):

```
cd cms-static
npx @11ty/eleventy --quiet --output=../wordpress-theme/.wp_ref
cd ..
python -I wordpress-theme/tools/build_zip.py                                   # style.css + script.js do šablony, nový ZIP
python -I wordpress-theme/tools/build_wxr.py --ref wordpress-theme/.wp_ref     # nový podbelohorska-obsah.xml
python -I wordpress-theme/tools/build_wxr.py --ref wordpress-theme/.wp_ref --base /web   # WordPress v podsložce /web
```

Bez `--ref` čte `build_wxr.py` složku `cms-static/_site` (výstup `npm run build`). Z `cms-static/src` čte jen `_data/navigation.json` (menu) a front matter článků (perex, texty karet). Skript na konci ověří, že XML jde načíst, a vypíše varování u odkazů, které neumí přepsat (návratový kód 1). Pomocnou složku `.wp_ref` pak můžete smazat. Opakovaný import do stejného webu přeskočí položky se stejným názvem a datem – pro čistý import použijte prázdnou instalaci.

## 13. Rozdíly oproti webu Eleventy

- Adresy článků `/<slug>/` místo `/aktuality/<slug>/` (staré se přesměrují) a starší aktuality na samostatné stránce `/aktuality/archiv-aktualit/` místo konce stránky `/aktuality/`.
- Kontakty a zvonění v **textu stránek** jsou po importu napevno (zkratky `[skola …]` jsou k dispozici); hlavička, patička, úvodní stránka a rychlý kontakt se berou z Přizpůsobit.
- Seznamy InfZ (výroční zprávy, poskytnuté informace) jsou součástí textu stránky, ne samostatná data.
- Administrace Decap CMS (`/admin/`) se nepřevádí – obsah se upravuje v administraci WordPressu.

## 14. Co bylo ověřeno

- `php -l` (PHP 8.2 i 8.4) všech souborů šablony bez chyb; ověřeno na WordPressu 7.1.5 / PHP 8.4 bez chyb v logu, `podbelohorska-obsah.xml` je platné XML.
- Zkušební instalace WordPress 6 (Docker) s importem: všechny stránky, články, výpis aktualit, archiv i 404 mají po normalizaci bílých znaků stejné značkování jako web Eleventy (odlišnosti jen v escapování atributu `style` a v `decoding="async"` u obrázků, které doplňuje WordPress); fungují přesměrování `*.php` i `/aktuality/<slug>/`, záložní menu bez přiřazeného menu i skrývání proběhlých termínů.

Před spuštěním ostrého webu přesto šablonu a import **vyzkoušejte na testovací instalaci** a projděte všechny stránky, menu, úvodní stránku a aktuality (hlavně administraci – Přizpůsobit, editor bloků).
