# Výsledky – Scénář 08: CMS: Aktuality (vytvořit, upravit, obrázek, náhled, smazat) + Archiv starších aktualit + obecné funkce CMS
- Tester: Claude Sonnet, 27. 11. 2026, cca 16:30–17:20 UTC (čas podle logů dev serveru)
- Prohlížeč a nástroj: vestavěný prohlížeč aplikace Claude (`mcp__Claude_Browser__*`), dvě záložky (A = administrace, B = web). **Viewport: nativní velikost panelu ≈ 800×600** (emulace 1440×900 dávala oříznuté snímky, proto nepoužita) → web i CMS testovány v „tabletové“ šířce, ne v 1440. Krok 11 na 375×812 (preset mobile).
- Souhrn: kroků celkem 41 · **OK 33 · FAIL 1 · BLOCKED 7** · chyby: Kritická 0 · Vysoká 2 (1× zapomenutý obsah „TEST“, 1× zůstal testovací obsah po BLOCKED mazání) · Střední 3 · Nízká 7
- Odchylky od pravidel scénáře (nutné kvůli prostředí): (a) viz „Souběh“ – dev server při každém přestavění sám obnovuje i `/admin/` a maže rozpracovaný formulář, proto jsem formuláře vyplňoval v jedné rychlé dávce klávesnice/myši; Text článku v kroku 2.2 jsem zadal v režimu **Markdown** (ne tlačítky toolbaru – ty jsem otestoval jen částečně: Tučné + dropdown Nadpis fungují), datum zadáno klávesami do nativního pole (ne kalendářem). (b) Pro diagnostiku obnovování/dialogů jsem četl konzoli prohlížeče a jednou použil `find` (jen k nalezení prvku, výsledek jsem neověřoval přes něj). (c) Systémové dialogy `confirm()`/`prompt()` toto okno potlačuje (confirm → vždy „false“, prompt → chyba), viz BLOCKED.

## Původní hodnoty (před úpravou)
- Archiv (`archiv.json`): Nadpis `Starší aktuality`; Úvodní text `Přehled starších článků ze školních let 2015/2016 až 2024/2025.`; Školní roky = 10 (2024/2025 … 2015/2016); Nadpis seznamu dokumentů `Odkazy na dokumenty ve starších aktualitách`; Dokumenty = 7 (PDF Usnesení RMČ…, PDF Výše úplaty…, PDF Pětka dětem z Ukrajiny, PDF Vyhodnocení dotazníkového šetření, Web Zápis žáků…, Web Balíček pomoci Pražanům, Web Zpravodaj Páťák); Školní rok 2015/2016 měl 15 položek (poslední „5. 2. 2016 Velikonoční keramická dílna v DDM“).
- Úvodní stránka: 5 karet = Vánoční dílny · TEST · Den otevřených dveří · Co nás čeká v listopadu? · Halloweenská stezka v ŠD (zapomenutý článek „TEST“ zabírá místo „Podbělohorské olympiády“ – očekávané pořadí ze zadání proto neplatilo).
- Média: knihovna obsahovala jen `.gitkeep`. Seznam Aktualit: řazení při prvním otevření podle nadpisu (abecedně).

## Kroky
| # | Krok | Očekáváno | Skutečnost | Výsledek | Screenshot / poznámka |
|---|------|-----------|------------|----------|-----------------------|
| 0.1 | Úvod – 5 karet Aktualit | 5 karet dle zadání | Vánoční dílny · TEST · Den otevřených dveří · Co nás čeká v listopadu? · Halloweenská stezka v ŠD (místo Podbělohorské olympiády je známý článek TEST) | OK | foto pořízeno; odchylka = známý TEST |
| 0.2 | /aktuality/ výchozí stav | H2 roky, archiv, 15 pol., 7 dokumentů | Viděl jsem H2 „Školní rok 2026/2027“, nadpis „Starší aktuality“, úvodní větu, boční menu s 10 roky, konec stránky s patičkou; počty článků/položek jsem nepočítal jednotlivě | OK | částečné ověření počtů; konec stránky = nadpis dokumentů + 7 položek |
| 1.1 | /admin/ přihlašovací obrazovka | Tlačítko „Přihlásit“, titulek panelu | Při otevření už byl uživatel přihlášen (sdílený profil); přihlašovací obrazovku jsem viděl až po odhlášení (10.1): logo Decap + tlačítko „Přihlásit“; titulek záložky „Správa obsahu – ZŠ Podbělohorská“, na obrazovce samotné jen logo | OK | viz S08-10 |
| 1.2 | Hlavní obrazovka | 3 kolekce, Obsah/Média | Kolekce Aktuality, Stránky, Nastavení; nahoře „Obsah“ a „Média“ | OK | |
| 1.3 | Seznam Aktualit | Popis, „Nová Aktualita“, 26 článků, „<nadpis> – D. M. YYYY“ | Popis správně; tlačítko se jmenuje „+ Aktualita“ (ne „Nová Aktualita“); u článků s vlastním textem data se datum opakuje („Beseda s myslivcem v ŠD – 10. 2. 2026 – 10. 2. 2026“); počet 26 nepočítán | FAIL | Nízká, S08-03/04 |
| 1.4 | Řazení | Datum sestupně/vzestupně, Nadpis | Datum sestupně: 1. „Vánoční dílny – 15. 12. 2026“, 2. „TEST – 27. 11. 2026“; vzestupně: 1. „Výsledky voleb… – 17. 7. 2025“; Nadpis abecedně (Barevný týden…, Beseda…, Co nás čeká…). Po F5 zůstalo řazení Datum zapamatováno | OK | |
| 1.5 | Seskupení Rok | Skupiny 2026 a 2025 | „Rok 2026“ a „Rok 2025“ (počty se v CMS nezobrazují); zrušeno opětovným výběrem | OK | |
| 1.6 | Seznam ↔ mřížka | obě fungují | Mřížka (karty) i seznam fungují | OK | |
| 1.7 | Hledání „Mlsalce“ | najde Divadýlko… | Po napsání se nabídne „Hledat v: Všechny kolekce / Aktuality / Stránky / Nastavení“; po výběru Aktuality: „Divadýlko z pytlíčku „O princezně Mlsalce“ v ŠD – 9. 3. 2026 – 9. 3. 2026“ | OK | |
| 1.8 | Čtení „Vánoční dílny“ | pole + náhled; žádné varování | Pole: Nadpis, Datum 15.12.2026, Vlastní text data prázdné, Obrázek, Popis „Ilustrační obrázek – vánoční dílny“, Perex, Karta kratší nadpis (prázdný), Karta text data „úterý 15. 12. 2026“, Doplněk „, 16.00–19.00, hlavní budova školy“, Text článku (tučné Kdy?/V kolik?/Kde?). Náhled vpravo s nadpisem a textem. Odchod šipkou ← bez varování | OK | |
| 2.1 | Nová aktualita bez dat → Publikovat | chyby povinných polí | „Nadpis je povinný“, „Datum je povinné“ (červeně) + toast „Vynechali jste povinné pole.“; Text článku jsem pod okrajem neviděl | OK | tlačítko je „Publikovat“ → menu „Publikovat teď / a vytvořit nový / a duplikovat“ |
| 2.2 | Vyplnění aktuality | Nadpis, datum 10. 1. 2027, perex, formátovaný text | Vyplněno vše; datum klávesami (nativní pole dd.mm.rrrr), text článku v Markdownu (tučné, `##`, seznam 2 položky, odkaz `/kontakty/`) – náhled vpravo zobrazil nadpis, tučné, mezititulek, odrážky, odkaz. Toolbar: Tučné a Nadpis 1–6 fungují; tlačítko odkazu by volalo prompt() (nelze) | OK | odchylka postupu, viz hlavička |
| 2.3 | Zveřejnit nyní | uloženo, adresa se slugem | URL → `…/entries/test-08-testovaci-aktualita`, stav „Publikovaný“, „Změny uloženy“, objevilo se „Vymazat položku“ | OK | |
| 2.4 | Zobrazit na webu/Náhled | odkaz na /aktuality/test-08-… | V editoru je jen tlačítko „Zkontrolovat náhled ↻“ (rozbalený náhled je vpravo); neklikal jsem na něj | BLOCKED | nezkoušeno |
| 3.1 | Stránka článku | titulek, drobečky, H1, datum, formát, odkaz | Titulek „[TEST-08] Testovací aktualita – ZŠ Podbělohorská [TEST-10]“ (cizí [TEST-10]); drobečky „Úvod / Aktuality / [TEST-08] Testovací aktualita“; H1; datum „10. 1. 2027“; tučné „tučným“, mezititulek, 2 odrážky; odkaz „kontakty“ → /kontakty/ | OK | foto pořízeno; patičku článku jsem neprojel |
| 3.2 | /aktuality/ | první pod 2026/2027 | Článek je první pod „Školní rok 2026/2027“, celý text zobrazen; boční menu beze změny | OK | počet 6 neověřen |
| 3.3 | Úvod – karta | první karta, datum, perex | První velká karta „[TEST-08] TESTOVACÍ AKTUALITA“, datum „10. 1. 2027“, text = perex, ilustrační fotka (vánoční dekorace); karty: [TEST-08] · Vánoční dílny · TEST · Den otevřených dveří · Co nás čeká (Halloweenská stezka vypadla, ne olympiáda – kvůli TEST) | OK | klik na kartu neověřen |
| 4.1 | Vyplnění polí karty + vlastní datum | uloženo | Vlastní text data `leden 2027 [TEST-08]`, Karta nadpis, text data, doplněk vyplněno, Publikovat teď → „Změny uloženy“ | OK | |
| 4.2 | Web – karta a datum | karta „[TEST-08] Karta“ + řádek data; datum „leden 2027 [TEST-08]“ | Karta: nadpis „[TEST-08] KARTA“, řádek „neděle 10. 1. 2027, 10.00–12.00, tělocvična“; článek i výpis ukazují „LEDEN 2027 [TEST-08]“, H1 beze změny | OK | foto |
| 5.1 | Nahrání obrázku | pruhy v knihovně | Knihovna se otevírá jako modal („Obrázky nenalezeny“, tlačítka Kopírovat/Stáhnout/Nahrát nový). „Nahrát nový“ otevírá systémový výběr souboru – v panelu nic neviditelné/neovladatelné. Náhradní cesta „Přidat z URL“ volá `prompt()` → v konzoli „Uncaught Error: prompt() is not supported“ | BLOCKED | obě cesty nepoužitelné |
| 5.2 | Obrázek na webu | pruhy/logo | Neprovedeno (bez obrázku) | BLOCKED | navazuje na 5.1 |
| 5.3 | Média + hledání | knihovna obsahuje test-08-obrazek.png | Záložka Média = modal s položkou `.gitkeep`; hledání „test-08“ → „Nic nenalezeno.“ (obrázek nebyl nahrán) | BLOCKED | viz S08-05 |
| 6.1 | Datum → 15. 10. 2025 | uloženo | Datum změněno klávesami, uloženo (stav Publikovaný) | OK | |
| 6.2 | /aktuality/ přesun | 2026/27 bez článku, 2025/26 mezi 4. 11. a 1. 10. | Z 2026/2027 zmizel; ve „Školní rok 2025/2026“ je těsně nad „Podbělohorská olympiáda – 1. 10. 2025“, datum stále „leden 2027 [TEST-08]“ (vlastní text má přednost) | OK | počty a Jiřinčina vánočka přímo nad ním neověřeny |
| 6.3 | Úvod | karta zmizela, 5 původních | Karty: Vánoční dílny, (TEST), Den otevřených dveří, Co nás čeká, Halloweenská stezka – jako v 0.1 | OK | |
| 7.1 | Duplicitní nadpis | CMS neuloží/ nepřepíše | CMS uložil pod adresou **`test-08-testovaci-aktualita-1`** bez varování (původní článek nepřepsán; v editoru má původní perex i pole karty) | OK | dle scénáře zapsáno, S08-02; duplikát musí být smazán (viz 9.2) |
| 7.2 | Neuložené změny | varování při odchodu | Po připsání „ neuloženo“ a kliknutí na ← CMS zobrazil `confirm` „Opravdu chcete opustit tuto stránku?“ (viditelné jen v konzoli, dialog je potlačen = odchod zůstal zablokován). Po F5 perex „neuloženo“ neobsahuje | OK | potvrzení odchodu nešlo klepnout; varování vyvoláno |
| 8.1 | Nastavení – seznam | 5 položek | Seznam má **6 položek** (navíc „Stránka Aktuality – záhlaví“); bez tlačítka pro nový záznam/mazání. Archiv: pole Nadpis, Úvodní text, Školní roky (10), Nadpis seznamu dokumentů, Dokumenty (7) | OK | zadání je pozadu o 1 položku; S08-11 |
| 8.2 | Nadpis + Úvodní text | web H2, věta, boční menu | Web: H2 „STARŠÍ AKTUALITY [TEST-08]“, úvodní věta „…2024/2025. [TEST-08]“, boční menu „Starší aktuality [TEST-08]“ | OK | foto; menu článku ověřeno na /aktuality/ |
| 8.3 | Položky 2015/2016 | 2 nové položky, odkaz funguje | Přidány (první uložena samostatně – řazení kroků upraveno kvůli obnovování): na konci 2015/2016: „1. 1. 2016 [TEST-08] [TEST-08] položka s odkazem“ (datum tučně, odkaz „odkazem“ → /kontakty/ ✔) a „bez data [TEST-08] položka bez data“ (šedě) | OK | foto |
| 8.4 | Nový rok TEST-08 | H3 + vnořená položka v menu | Kotva `rok-test-08`, Nadpis `Školní rok TEST-08`, 1 položka → web: H3 „ŠKOLNÍ ROK TEST-08“ s „bez data [TEST-08] položka nového roku“; menu: nová vnořená položka „TEST-08“ → po kliknutí URL `#rok-test-08` a stránka sjede na nadpis | OK | foto |
| 8.5 | Přetažení na první místo | první v archivu i menu | Tažením úchytu (dvě etapy) rok na 1. místě; web: v menu pod „Starší aktuality [TEST-08]“ je první „TEST-08“ | OK | pořadí sekcí v archivu jsem vizuálně nepotvrdil, jen menu |
| 8.6 | Nadpis dokumentů + nový dokument | 8. položka, PDF, poznámka „test“ | Nadpis „…aktualitách [TEST-08]“; 8. položka se štítkem PDF „[TEST-08] Školní řád (test)“ a šedou poznámkou „test“ | OK | odkaz (externí PDF) jsem neotevíral |
| 8.7 | Validace prázdného dokumentu | povinná pole, neuloží | „Odkaz je povinný“, „Štítek (PDF/WEB) je povinný“, „Název je povinný“ + toast; po odstranění (X) položka zmizela bez dotazu a nic se neuložilo | OK | |
| 8.8 | Sbalení/rozbalení | funguje, souhrn | Šipka rozbalí/sbalí položku; souhrn sbalené položky: u dokumentu „PDF <název>“, u položky „<datum> <text>“ | OK | |
| 9.1 | Obnovení archivu | stav jako 0.2 | Odebrány rok TEST-08, obě položky 2015/2016 a dokument; Nadpis/Úvodní text/Nadpis dokumentů vráceny. Web: menu „Starší aktuality“ bez TEST-08, 2015/2016 končí „5. 2. 2016 Velikonoční keramická dílna v DDM“, 7 dokumentů, nadpis původní. `grep TEST-08` v `src` už archiv nenajde | OK | foto |
| 9.2 | Smazání aktualit | 26 položek | „Vymazat položku“ → `confirm` „Opravdu chcete smazat tuto publikovanou položku?“ potlačen (vrací false) → mazání nelze provést | BLOCKED | **Zůstaly 2 články**, viz Obnovení |
| 9.3 | Web po smazání | 404 | Nesmazáno → `/aktuality/test-08-testovaci-aktualita/` stále existuje; duplikát `…-1` je na /aktuality/ první | BLOCKED | |
| 9.4 | Smazání obrázku | – | Obrázek se nenahrál (5.1) | BLOCKED | |
| 10.1 | Odhlášení | login obrazovka | Ikona uživatele → „Odhlásit“ → obrazovka s logem Decap a „Přihlásit“; opět přihlášeno | OK | |
| 11.1 | Mobil 375×812 | použitelnost | Seznam, menu kolekcí a řazení jsou čitelné/ovladatelné. Editor článku: pole čitelná, ale obsah je širší než displej (pravý okraj „Publikovaný“/polí oříznutý), náhled na telefonu není vidět | OK | postřeh S08-07 (Nízká) |

## Nalezené chyby
| ID | Závažnost | URL | Viewport | Popis | Kroky k reprodukci | Očekáváno × skutečnost |
|----|-----------|-----|----------|-------|--------------------|------------------------|
| S08-00 | Vysoká | /aktuality/, / | všechny | Zapomenutý testovací článek „TEST“ (27. 11. 2026) | otevřít úvodní stránku | má být odstraněn × 2. karta na úvodu (známé) |
| S08-01 | Střední (dev) | /admin/ | 800 (nativní) | `npm start` (Eleventy dev server) při každém přestavění obnoví i otevřenou administraci (log „[11ty] Page reload initiated.“ každých ≈10–40 s při souběhu); rozpracovaný formulář (i dlouhý) se tím smaže a text se může zapsat do jiného pole; Decap nabídne obnovu konceptu přes `confirm`, který se potlačí. Stejně se sám obnovuje i web | v administraci začít vyplňovat novou aktualitu a chvíli psát při běžícím `npm start` | formulář zůstane × vyprázdní se (v produkci bez dev serveru nenastane; pro testy doporučeno spouštět CMS bez live-reloadu nebo `--watch` jen pro web) |
| S08-02 | Střední | /admin/ nová Aktualita | 800 | Při stejném nadpisu CMS potichu vytvoří druhý článek s adresou `…-1` (a tím druhý článek na webu/úvodu) | krok 7.1 | scénář očekával hlášení × bez varování, duplikát uložen |
| S08-03 | Nízká | /admin/#/collections/aktuality | 800 | V seznamu se u článků s „Vlastním textem data“ zobrazí datum dvakrát („… – 10. 2. 2026 – 10. 2. 2026“) | otevřít seznam Aktualit | „<nadpis> – D. M. YYYY“ × datum dvakrát |
| S08-04 | Nízká | /admin/ | 800 | Popisky se liší od zadání: „+ Aktualita“ místo „Nová Aktualita“, „Publikovat / Publikovat teď“ místo „Zveřejnit / Zveřejnit nyní“, „Zkontrolovat náhled“ místo „Zobrazit na webu“ | – | – |
| S08-05 | Nízká | /admin/ Média | 800 | V knihovně médií se redaktorovi zobrazuje soubor `.gitkeep` (rozbitá miniatura) | Média | jen skutečné obrázky |
| S08-06 | Nízká | /admin/ nová položka | 800 | Stavový text „ZMĚNY ULOŽENY“ u prázdné nové položky (vypadá, že už je uloženo) | Nová Aktualita | „Neuložené změny/Nová položka“ |
| S08-07 | Nízká | /admin/ editor | 375×812 | Editor článku je širší než displej, pravý okraj oříznut, náhled nedostupný | otevřít článek na mobilu | vše v šířce displeje |
| S08-08 | Nízká (dev) | / | 800 | Během přestavění dev server na chvíli vrací „Cannot GET /“ (HTTP 404) | otevřít web těsně po uložení v CMS | – |
| S08-09 | **Vysoká (zůstalo po testu)** | /aktuality/ | – | Po testu zůstaly 2 testovací články, které nešlo smazat (confirm potlačen): `cms-static/src/aktuality/test-08-testovaci-aktualita.md` (datum 15. 10. 2025, ve „Školní rok 2025/2026“, text data „leden 2027 [TEST-08]“, karta pole vyplněna) a `…-1.md` (datum 1. 2. 2027, text „[TEST-08] duplicita“, je **první článek na úvodní stránce i ve výpisu**) | – | má být smazáno ručně správcem (viz Obnovení) |
| S08-10 | Nízká | /admin/ | 800 | Přihlašovací obrazovka je jen logo Decap + „Přihlásit“, titulek „Správa obsahu – ZŠ Podbělohorská“ je jen v záložce | odhlásit se | titulek panelu na obrazovce |
| S08-11 | Nízká | /admin/ Nastavení | 800 | Nastavení má 6 položek (zadání: 5) – navíc „Stránka Aktuality – záhlaví“ | otevřít Nastavení | zadání neaktuální |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
- Web i administrace se po každém přestavění (Eleventy dev server) samy obnovují, v konzoli „[11ty] Page reload initiated.“ – typicky co 10–40 s. Opakovaně jsem kvůli tomu přišel o rozpracované úpravy (dohromady asi 10 pokusů) a kroky 2.2, 8.3, 8.4, 8.5, 8.6, 9.1 jsem dělal po částech/ jednou dávkou.
- Viděl jsem cizí obsah scénáře 10: `[TEST-10]` v titulku (např. „…ZŠ Podbělohorská [TEST-10]“), v hlavičce adresa „Podbělohorská 26/720, Praha 5 [TEST-10]“, telefon 700 000 010, e-mail `test-10@example.com`, položky menu „Zaměstnanci [TEST-10]“, „Dokumenty ke stažení [TEST-10]“, „Fotogalerie [TEST-10]“, „[TEST-10] Kontakty“. Vše se později vrátilo do původního stavu. Ignoruji.
- Sdílený profil prohlížeče: CMS bylo při startu už přihlášeno; odhlášení v kroku 10.1 trvalo pár sekund (hned jsem se znovu přihlásil), mohlo však krátce zasáhnout i jiného testera.
- Zapomenutý článek „TEST“ (/aktuality/test/) – viz S08-00; neměnil jsem ho.

## Obnovení
- **Vráceno a ověřeno na webu:** Archiv starších aktualit (`archiv.json`) – Nadpis `Starší aktuality`, Úvodní text beze značky, Nadpis seznamu dokumentů `Odkazy na dokumenty ve starších aktualitách`, 10 školních let (rok TEST-08 odebrán), 2015/2016 bez 2 přidaných položek (končí „5. 2. 2016 Velikonoční keramická dílna v DDM“), 7 dokumentů. Kontrola souborů: v `cms-static/src` už `archiv.json` značku `TEST-08` neobsahuje.
- **Nešlo vrátit (BLOCKED):** nutno smazat ručně správcem:
  1. `cms-static/src/aktuality/test-08-testovaci-aktualita.md` (v CMS „Vymazat položku“ potlačí potvrzení `confirm`),
  2. `cms-static/src/aktuality/test-08-testovaci-aktualita-1.md` (duplikát, je první na úvodní stránce a ve výpisu).
  Po smazání zmizí `/aktuality/test-08-testovaci-aktualita/` (404) a úvodní stránka se vrátí k 5 původním kartám.
- Obrázek `test-08-obrazek.png` se nenahrál (BLOCKED v 5.1), nic v knihovně médií nezůstalo.
- Řazení „Datum sestupně“ v seznamu Aktualit zůstalo uloženo v prohlížeči (lokální nastavení, ne obsah).

## Poznámky a návrhy (UX postřehy, které nejsou chybou)
- Vlastní „Text data“ má přednost před skutečným datem (po přesunu článku do 2025/2026 se stále zobrazuje „leden 2027 [TEST-08]“) – redaktor to může přehlédnout; hint pod polem to ale říká.
- Při změně data se článek přesune mezi školními roky i na úvodu automaticky – funguje dobře.
- Pole „Datum“ je nativní `<input type=date>` s UTC – klávesové zadání funguje, ale není vidět kalendář; „Teď“/„Vymazat“ jsou fajn.
- Seznam Aktualit se při prvním otevření řadí abecedně, ne podle data – redaktor by čekal nejnovější nahoře.
- Řádek archivní položky ve sbaleném stavu ukazuje „datum text“ – u HTML odkazu v textu se zobrazuje celý HTML kód (`<a href="…">`).
- Aktualizovat scénář: počet položek Nastavení (6), názvy tlačítek, očekávané karty na úvodu při přítomnosti článku TEST, kroky mazání (potřebují ovladatelný `confirm`) a nahrání obrázku (potřebují ovladatelný výběr souboru / `prompt`) → doporučuji zopakovat 5.x a 9.2–9.4 v Chrome (Claude in Chrome) nebo ručně.
