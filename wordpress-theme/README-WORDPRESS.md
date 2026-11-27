# Web ZŠ Podbělohorská ve WordPressu

Převod statického webu do klasické šablony WordPress **bez nutnosti pluginů**. Běží na běžném sdíleném webhostingu (Wedos, Forpsi, Active24 apod.), VPS není potřeba.

## Co je v této složce

| Soubor / složka | Účel |
|---|---|
| `podbelohorska.zip` | šablona připravená k nahrání do WordPressu |
| `podbelohorska/` | zdrojové soubory šablony (totéž co v ZIPu) |
| `podbelohorska-obsah.xml` | veškerý obsah webu pro import (WXR 1.2): 19 stránek, 26 článků, rubrika Aktuality, 2 menu |
| `tools/build_wxr.py` | skript, který z HTML stránek vygeneruje `podbelohorska-obsah.xml` |
| `tools/build_zip.py` | skript, který do šablony zkopíruje `style.css` a `script.js` ze statického webu a vytvoří ZIP |

## Požadavky

- sdílený webhosting s **PHP 8.1 nebo novějším** (šablona funguje od PHP 7.4, ale starší verze už nedostávají bezpečnostní opravy – v administraci hostingu zvolte nejnovější nabízenou verzi, např. 8.3),
- databáze **MySQL 8** nebo **MariaDB 10.6+** (u hostingů standard),
- **HTTPS** (certifikát Let's Encrypt bývá u hostingu zdarma – zapněte ho před instalací),
- WordPress **6.0 nebo novější** (vždy instalujte aktuální verzi),
- WordPress v **kořeni domény** (např. `https://www.podbelohorska.cz/`). Pokud poběží v podsložce, vygenerujte import znovu s parametrem `--base` (viz níže).

## 1. Instalace WordPressu

1. V administraci hostingu založte databázi (nebo použijte „instalaci aplikace jedním klikem“, pokud ji hosting nabízí).
2. Jinak stáhněte českou verzi z <https://cs.wordpress.org/download/>, nahrajte ji přes FTP do kořene webu a otevřete adresu webu – průvodce se zeptá na údaje k databázi.
3. Při instalaci:
   - **Název webu:** `ZŠ Podbělohorská`
   - uživatelské jméno správce **ne** `admin`, silné heslo (správce hesel), skutečný e-mail školy.
4. **Nastavení → Obecné:**
   - Popis webu: `Základní škola Praha 5 - Smíchov` (zobrazuje se pod názvem v hlavičce a v titulku úvodní stránky),
   - Časové pásmo: `Praha`, formát data `j. n. Y`.

## 2. Nahrání šablony

**Vzhled → Motivy → Přidat nový motiv → Nahrát motiv** → vyberte `podbelohorska.zip` → **Instalovat** → **Aktivovat**.

Jeden výchozí motiv (např. Twenty Twenty-Five) ponechte jako záložní, ostatní nepoužívané motivy smažte.

## 3. Trvalé odkazy (před importem)

**Nastavení → Trvalé odkazy → Název příspěvku** (`/%postname%/`) → Uložit.

Import s tímto tvarem počítá – interní odkazy v obsahu jsou přepsané takto:

| Statický web | WordPress |
|---|---|
| `index.html` | `/` |
| `kontakty.html` | `/o-skole/kontakty/` |
| `vedeni-skoly.html` | `/zamestnanci/vedeni-skoly/` |
| `jidelna.html#ceny` | `/info-pro-rodice/jidelna/#ceny` |
| `dokumenty.html`, `fotogalerie.html` | `/dokumenty/`, `/fotogalerie/` |
| `aktuality.html` | `/aktuality/` |
| `aktuality.html#vanocni-dilny-2026` (článek) | `/vanocni-dilny-2026/` |
| `aktuality.html#rok-2024-2025` (archiv) | `/aktuality/archiv-aktualit/#rok-2024-2025` |

Slugy stránek jsou stejné jako názvy statických souborů. Sekce z menu jsou rodičovské stránky **O škole** (`o-skole`), **Zaměstnanci** (`zamestnanci`) a **Info pro rodiče** (`info-pro-rodice`) – podle nich šablona skládá drobečkovou navigaci a boční podmenu. Na rodičovské stránce se automaticky vypíšou karty s odkazy na podstránky.

## 4. Import obsahu

1. **Nástroje → Import → WordPress → Instalovat nyní** (oficiální importér WordPressu; po importu ho můžete smazat).
2. **Spustit importér** → vyberte `podbelohorska-obsah.xml` (cca 230 kB) → **Nahrát soubor a importovat**.
3. Autora `skola` přiřaďte svému existujícímu uživateli. Volbu „Stáhnout a importovat přílohy“ nechte vypnutou (soubor žádné přílohy neobsahuje, obrázky se načítají z původních adres).
4. Import spouštějte jako **administrátor** – obsah obsahuje vloženou mapu (`<iframe>`) a HTML, které by jiné role oříznuly.

Výsledek: 19 stránek (vč. „Úvod“, „Aktuality“, „Archiv aktualit“ a tří sekcí), 26 článků v rubrice **Aktuality**, menu **Hlavní menu** a **Patička**.

Obsah je uložený v blocích: běžné odstavce jako blok *Odstavec*, tabulky, seznamy dokumentů, rozbalovací FAQ, karty apod. jako blok *Vlastní HTML*. Díky tomu WordPress značkování nemění a styly šablony fungují beze změn.

Články s budoucím datem akce (Vánoční dílny 15. 12. 2026) mají datum publikace posunuté na den před vygenerováním souboru, aby nebyly „naplánované“. Zobrazené datum akce je ve vlastním poli `datum_text` (viz níže).

## 5. Úvodní stránka a stránka pro příspěvky

**Nastavení → Zobrazení:**

- Na hlavní stránce zobrazit: **Statickou stránku**
- Hlavní stránka: **Úvod**
- Stránka pro příspěvky: **Aktuality**
- Počet příspěvků na stránku: doporučeno **20** (výpis aktualit obsahuje celé články, seskupené podle školních roků)

**Nastavení → Psaní:** výchozí rubrika **Aktuality**. Rubriku „Bez rubriky“ pak můžete smazat.

## 6. Menu

**Vzhled → Menu → Spravovat umístění:**

- **Hlavní menu** → menu „Hlavní menu“
- **Patička** → menu „Patička“

Podmenu vytvoříte posunutím položky doprava pod nadřazenou položku (jen 2 úrovně). Dokud není menu přiřazené, šablona zobrazuje záložní menu se stejnou strukturou jako statický web.

## 7. Vzhled → Přizpůsobit

- **Vlastnosti webu → Logo** – vlastní logo (jinak se použije logo ze serveru školy).
- **Kontaktní údaje školy** – adresa (v hlavičce a v patičce), telefony kanceláře, ředitele a vedoucí ŠD, e-mail, IČ, IZO, datová schránka, odkazy na EduPage, Facebook a MČ Praha 5. Údaje lze vložit i do textu stránky zkratkou, např. `[skola pole="ic"]`, `[skola pole="izo"]`, `[skola pole="datova_schranka"]`, `[skola pole="email"]`.
- **Úvodní stránka**
  - nadpis, text, tlačítko (text + odkaz) a obrázek úvodního pruhu,
  - body seznamu v bloku „O škole“ (odstavec se bere z prvního odstavce stránky *Základní informace*),
  - **Nejbližší termíny** – jeden termín na řádek ve tvaru `datum|popisek|odkaz|doplněk`:

    ```
    2026-12-15|Vánoční dílny|/vanocni-dilny-2026/|úterý, 16.00–19.00
    23. 12. 2026|Vánoční prázdniny|/info-pro-rodice/skolni-rok/#organizace|do 3. 1. 2027
    2027-01-29|Pololetní prázdniny
    ```

    Proběhlé termíny se samy skryjí, zobrazí se nejbližší čtyři. Bez doplňku se vypíše den v týdnu, bez odkazu vede karta na stránku Školní rok. Když nezbude žádný budoucí termín, sekce se nezobrazí – **průběžně doplňujte**.
- **Widgety → Patička – třetí sloupec** – vlastní obsah třetího sloupce patičky. Prázdné = rozpis zvonění.

Aktuality na úvodní stránce = 5 nejnovějších článků. Obrázek karty = náhledový obrázek článku, jinak ilustrační fotografie. Text karty = stručný výpis článku (u importovaných je to text ze statické úvodní stránky), jinak začátek článku.

## 8. Jak upravovat obsah

- **Perex pod nadpisem stránky** = *Stručný výpis* (v postranním panelu editoru stránky).
- **Obrázek v hlavičce stránky** = *Náhledový obrázek*. Importované stránky mají adresu obrázku ve vlastním poli `obrazek_hlavicky`; náhledový obrázek má přednost.
- **Pořadí v bočním podmenu** = *Atributy stránky → Pořadí*; zařazení do sekce = *Nadřazená stránka*.
- **Datum článku** se zobrazuje z data publikace. Jiný text (např. „listopad 2026“ nebo datum konání akce) zadejte do vlastního pole `datum_text`, strojové datum do `datum_iso` (např. `2026-12-15`). Panel vlastních polí zapnete v editoru: ⋮ → *Předvolby* → *Panely* → *Vlastní pole*.
- **Komponenty** ze statického webu fungují v bloku *Vlastní HTML* se stejnými třídami: `.notice`, `.table-wrap > table.data-table`, `.doc-list` (`span.doc-badge`, `span.doc-meta`), `.faq > details > summary + div.faq-body`, `.link-cards > a.link-card`, `.contact-grid > .contact-card`, `.two-col > .panel`, `table.hours`, `.check-list`, `.btn`. Nové běžné texty pište normálními bloky.
- **Archiv aktualit** je obyčejná stránka (`/aktuality/archiv-aktualit/`).
- Komentáře a zpětné odkazy šablona vypíná (web školy je nepoužívá, předchází se spamu).

## 9. Zabezpečení

Co dělá šablona sama (bez pluginu):

- skrývá verzi WordPressu (meta generator),
- vypíná XML-RPC včetně pingbacků (`xmlrpc_enabled`, `xmlrpc_methods`),
- brání zjišťování uživatelských jmen: `?author=N` a `/author/…` přesměruje na úvod, REST `/wp/v2/users` jen pro přihlášené, vypnutá sitemapa uživatelů, oEmbed bez jména autora,
- při chybném přihlášení vrací obecnou hlášku,
- všechny výstupy escapuje (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`), nepoužívá `eval` ani externí knihovny.

Co nastavit vy:

1. **Automatické aktualizace** – *Nástěnka → Aktualizace*: „Povolit automatické aktualizace pro všechny nové verze WordPressu“. U motivů (Vzhled → Motivy) zapněte automatické aktualizace výchozího motivu. Šablona Podbělohorská není z katalogu WordPress.org, aktualizuje se nahráním nového ZIPu.
2. **Žádné zbytečné pluginy** – každý plugin je další kód, který je třeba aktualizovat. Smažte předinstalované (Akismet, Hello Dolly) a po importu i importér. Pokud plugin opravdu potřebujete, jen z katalogu WordPress.org, s aktivním vývojem a mnoha instalacemi.
3. **Silná hesla a dvoufázové ověření** – správce hesel, jedinečná hesla. Zapněte 2FA u účtu hostingu (administrace, FTP, e-mail). Pro přihlášení do WordPressu – pokud to hosting nenabízí na své úrovni – je přijatelnou výjimkou z pravidla „bez pluginů“ oficiální plugin **Two Factor** (vývojáři WordPressu) nebo **WP 2FA**.
4. **Málo administrátorů** – 1–2 účty s rolí *Administrátor*; učitelé a další autoři dostanou roli *Editor* nebo *Autor*. Nepoužívané účty mažte.
5. **Zálohy** – zapněte automatické zálohy u hostingu (soubory i databáze) a pravidelně si stáhněte vlastní kopii (*Nástroje → Export* + záloha databáze z administrace hostingu). Občas vyzkoušejte obnovu.
6. **Hosting s WAF a ochranou přihlášení** – pokud hosting nabízí webový firewall, omezení pokusů o přihlášení nebo ochranu proti botům, zapněte je. Vynucujte HTTPS.
7. **Aktuální PHP** – v administraci hostingu hlídejte verzi PHP a přecházejte na podporované verze.
8. **wp-config.php** – doporučené doplnění: `define( 'DISALLOW_FILE_EDIT', true );` (vypne editor souborů v administraci). Práva souborů 644, složek 755, `wp-config.php` 600 nebo 640, pokud to hosting dovolí.
9. **Změna adresy přihlášení** (`/wp-admin`) – jen pro úplnost: snižuje počet automatických pokusů, ale nejde o skutečné zabezpečení a vyžaduje plugin. Přednost má 2FA a omezení pokusů na úrovni hostingu.

Poznámka k GDPR: písmo Noto Sans se načítá z Google Fonts (stejně jako na statickém webu), prohlížeč tedy kontaktuje servery Googlu. Pokud to škola nechce, lze písmo stáhnout do šablony (`assets/fonts/`) a upravit `podbelohorska_fonts_url()` ve `functions.php`.

## 10. Opětovné vygenerování souborů

Po změně statického webu (z kořene projektu `skola-web`):

```
python -I wordpress-theme/tools/build_zip.py     # style.css + script.js do šablony, nový ZIP
python -I wordpress-theme/tools/build_wxr.py     # nový podbelohorska-obsah.xml
python -I wordpress-theme/tools/build_wxr.py --base /web   # WordPress v podsložce /web
```

Skript `build_wxr.py` na konci ověří, že XML jde načíst, a vypíše varování u odkazů, které neumí přepsat. Opakovaný import do stejného webu přeskočí položky se stejným názvem a datem – pro čistý import použijte prázdnou instalaci.

## 11. Co nebylo ověřeno

PHP v prostředí, kde šablona vznikala, nebylo k dispozici – soubory prošly jen kontrolou struktury (párování závorek, `endif`/`endwhile`…) a ručním čtením. Před spuštěním ostrého webu šablonu a import **vyzkoušejte na testovací instalaci** (mnoho hostingů nabízí testovací subdoménu) a projděte všechny stránky, menu, úvodní stránku a aktuality.
