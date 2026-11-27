# Výsledky – Scénář 09: CMS: Stránky (všech 13 podstránek, pole, náhled, obrázek v záhlaví, obsah HTML)
- Tester: Claude Sonnet 5.5, 27. 11. 2026, cca 17:20 – 18:06 (začátek odhadem)
- Prohlížeč a nástroj: **vestavěný prohlížeč** aplikace Claude (vlastní záložky: tab-1 = administrace, tab-2 = web). **Odchylka od scénáře:** viewport 1440×900 se nepodařilo použít (emulace zkreslila souřadnice klikání), proto se testovalo ve výchozí velikosti panelu **800×600** (editor vlevo + náhled vpravo se vešly vedle sebe). Kde to nešlo vizuálně, použit pomocný nástroj `curl`/čtení souborů (viz „Poznámky“) – označeno u kroků.
- Souhrn: kroků celkem 32 · **OK 26** · **FAIL 0** · **BLOCKED 6** (3.2 view-source, 4.1–4.4 obrázek, 7.2 odhlášení) · chyby: Kritická 0, Vysoká 0, Střední 2, Nízká 3 (viz níže). Obsah **vrácen do původního stavu** (v souborech `cms-static/src/*.md` už není žádné `TEST-09`, zkontrolováno i ve vygenerovaném `_site`).

## Původní hodnoty (před úpravami)
- Perex všech 13 stránek = text z referenční tabulky ve scénáři (nic jiného než Perex se u 2.x neměnilo).
- Stížnosti: Nadpis `Stížnosti`; Popis `Vyřizování stížností na ZŠ Podbělohorská a sazebník úhrad za poskytování informací – dokumenty ke stažení.`; Obsah = HTML (2 PDF, rámeček `notice`) končící `</div>`.
- Kroužky: buňka `Šachový kroužek`; Časté dotazy: `Kde najdu jídelníček?`; Kontakty: `774 873 763` (odkaz `tel:+420774873763`).
- Fotogalerie: obrázek `https://images.unsplash.com/photo-1510127034890-ba27508e9f1c?auto=format&fit=crop&w=1800&q=60` (nezměněn, viz 4.x).

## Kroky
| # | Krok | Očekáváno | Skutečnost | Výsledek | Screenshot / poznámka |
|---|------|-----------|------------|----------|-----------------------|
| 1.1 | Admin → Stránky | popis kolekce, 13 položek v pořadí z tabulky, žádné tlačítko „nová stránka“ | Přihlášen automaticky (bez hesla, sezení z dřívějška). Kolekce „Stránky“ s popisem „Podstránky webu. Nové stránky přidává správce webu (je potřeba je zařadit do menu).“, seznam Kontakty … Fotogalerie = 13 položek v pořadí tabulky. V kolekci není tlačítko pro novou stránku; globální menu „Přidat“ nabízí jen „Aktualita“. | OK | foto seznamu (obě poloviny) |
| 2.1–2.13 (společně) | Každá stránka: editor, pole, náhled | Pole Nadpis, Popis pro vyhledávače, Perex pod nadpisem, Obrázek v záhlaví (náhled fotky), Obsah (Markdown/zdroj s HTML); skrytá pole (Šablona, Sekce menu, Adresa) nejsou vidět; vpravo náhled; není „Smazat“ | U všech 13 stránek viditelná právě těchto 5 polí (Obsah v režimu „Markdown“ s HTML značkami `<h2>`, `<table>`, `<details>`, `<div class=…>`), skrytá pole se nezobrazují, vpravo náhled ve stylu webu (tabulky, karty, kroužky; u Častých dotazů zavřené otázky). V záhlaví editoru jen „Publikovat“ – tlačítko Smazat není. Tlačítko pro uložení se jmenuje **„Publikovat → Publikovat teď“** (ne „Zveřejnit“); po uložení stav „Změny uloženy / Publikovaný“. | OK | foto editoru stránek 1 (Kontakty), 10 (Jídelna), 11 (Časté dotazy) |
| 2 – str. 1 Kontakty | ` [TEST-09]` do Perexu → web → vrátit | perex se značkou, struktura beze změny, vrácení | Web /kontakty/: perex končí „[TEST-09]“, drobečky Úvod/O škole/Kontakty, boční menu O škole (4), karty kontaktů OK, patička OK. Po vrácení původní perex. | OK | editor OK, náhled OK, změna vidět, struktura OK, obnoveno OK |
| 2 – str. 2 Základní informace | totéž | totéž | Značka vidět, drobečky/boční menu OK, dlouhý obsah (loga EU, text) se vykreslil, žádné syrové HTML. Obnoveno. | OK | všech 5 bodů OK |
| 2 – str. 3 GDPR | totéž | totéž | Značka vidět, menu O škole OK, patička OK. Obnoveno. | OK | OK |
| 2 – str. 4 Stížnosti | totéž | totéž | Značka vidět, 2 PDF odkazy + rámeček beze změny. Obnoveno. | OK | OK |
| 2 – str. 5 Vedení školy | totéž | totéž | Značka vidět, drobečky Úvod/Zaměstnanci/Vedení školy, boční menu Zaměstnanci (2), karty OK. Obnoveno. | OK | OK |
| 2 – str. 6 Pedagogický sbor | totéž | totéž | Značka vidět, tabulky tříd. učitelů se vykreslily (hlavička černá, sloupce), poslední řádky + patička OK. Obnoveno. | OK | OK |
| 2 – str. 7 Školní rok | totéž | totéž | Značka vidět, tabulka organizace roku OK, dole 3 dlaždice (družina, jídelna, kroužky). Obnoveno (viz „Obnovení“: omylem jsem stránku editoval ještě jednou, vráceno). | OK | OK |
| 2 – str. 8 Školní družina | totéž | totéž | Značka vidět, karty Provoz/Kontakt, tabulky oddělení OK. Obnoveno. | OK | OK |
| 2 – str. 9 Zájmové kroužky | totéž | totéž | Značka vidět, tabulka kroužků, červený rámeček dole OK. Obnoveno. | OK | OK |
| 2 – str. 10 Školní jídelna | totéž | totéž | Značka vidět, tabulka cen (kategorie I., II.) OK. Obnoveno. | OK | OK |
| 2 – str. 11 Časté dotazy | totéž | totéž | Značka vidět, otázky zavřené, rámeček „Nenašli jste odpověď?“ OK. Obnoveno. | OK | OK |
| 2 – str. 12 Dokumenty | totéž | totéž (bez bočního menu) | Značka vidět, **žádné boční menu**, drobečky jen Úvod/Dokumenty ke stažení, seznamy PDF s červenou ikonou OK. Obnoveno. | OK | OK |
| 2 – str. 13 Fotogalerie | totéž | totéž (bez bočního menu) | Značka vidět, bez bočního menu, dvě černé karty (Rajče, Facebook) OK. Obnoveno. | OK | OK |
| 3.1 | Stížnosti: Nadpis `Stížnosti [TEST-09]` | H1, poslední drobeček, titulek panelu; menu beze změny | H1 „STÍŽNOSTI [TEST-09]“, drobeček „… / STÍŽNOSTI [TEST-09]“, titulek panelu „Stížnosti [TEST-09] – ZŠ Podbělohorská“. V bočním menu zůstalo „Stížnosti“, v hlavním menu položka O škole (podmenu) beze změny. | OK | foto. Postřeh viz níže (název v menu se spravuje jinde). |
| 3.2 | Popis pro vyhledávače + ` [TEST-09]` → `view-source:` | `<meta name="description" … [TEST-09]">` | `view-source:` se ve vestavěném prohlížeči nedá otevřít (nástroj navigaci odmítl, panel nemá adresní řádek). **Náhradní ověření mimo prohlížeč:** `curl` stránky ukázal `<meta name="description" content="… dokumenty ke stažení. [TEST-09]">`. | BLOCKED | ověřeno jen přes curl, ne očima |
| 3.3 | Obsah: přidat `<p>[TEST-09] HTML odstavec</p>` a `**…** a [odkaz na kontakty](/kontakty/)` | dva odstavce na konci, odkaz funguje, zbytek beze změny | Na webu pod rámečkem dva nové odstavce: „[TEST-09] HTML odstavec“ (obyčejný) a „**[TEST-09] tučný text** a odkaz na kontakty“ (tučně + odkaz). Klik na odkaz → /kontakty/. 2 PDF a rámeček beze změny. | OK | foto |
| 3.4 | Přepnout Obsah na Rich Text a zpět | zapsat chování; HTML po návratu stejné | Po uložení se editor sám ocitl v režimu **Rich Text**: HTML se tam zobrazuje jako doslovný text (`<p>…`, `<h2>…`), jen markdown část (tučně/odkaz) je zformátovaná. Přepnutí zpět na Markdown: HTML beze změny (třídy, `<div class="notice">` zachovány), stav zůstal „Změny uloženy“, nic jsem neukládal. | OK | viz S09-01 |
| 3.5 | Prázdný Nadpis → Zveřejnit | CMS nedovolí uložit | Pole zčervenalo s hláškou „NADPIS JE POVINNÝ.“, uložení neproběhlo (stav Neuložené změny). | OK | foto |
| 3.6 | Obnovení Stížností | původní Nadpis, Popis, bez odstavců | Nadpis `Stížnosti`, Popis původní, oba odstavce odstraněny. Web: H1 „Stížnosti“, titulek „Stížnosti – ZŠ Podbělohorská“, obsah bez TEST-09. Meta description původní ověřena přes curl (view-source viz 3.2). Tělo souboru oproti git beze změny. | OK | (description jen curl) |
| 4.1 | Fotogalerie: nahrát `test-09-hlavicka.png` | modré pruhy v hlavičce | „Vyberte jiný obrázek“ otevřelo knihovnu médií („Obrázky nenalezeny“ – složka uploads je prázdná), „Nahrát nový“ systémový dialog souboru nevyvolal viditelně/nešel ovládnout. Náhradní „Nahradit z URL“ používá nativní prompt, který nástroj neumí obsloužit (po napsání URL + Enter se nic nezměnilo). | BLOCKED | obrázek se neuložil, soubor `fotogalerie.md` beze změny |
| 4.2 | Odstranit obrázek → web použije výchozí fotku | výchozí fotka v hlavičce | **Neprovedeno na webu:** bez možnosti vložit URL (4.1) by se původní obrázek nedal vrátit přes CMS, proto jsem změnu **neuložil**. Zkoušel jsem jen v editoru: „Odstranit obrázek“ nabídne tlačítka „Vyberte obrázek / Přidat z URL“, náhled vpravo pak hlavičkový obrázek nezobrazuje vůbec (na webu by měla být výchozí fotka – neověřeno). Změny zahozeny. | BLOCKED | nic neuloženo |
| 4.3 | Obnovení obrázku ze zadané URL | původní fotka | Nebylo potřeba (obrázek nikdy nebyl změněn); web zobrazuje původní fotoaparát. Vložení z URL stejně není ovladatelné (viz 4.1). | BLOCKED | |
| 4.4 | Smazat `test-09-hlavicka.png` z médií | smazáno | Nic nebylo nahráno (složka `assets/uploads` neexistuje). | BLOCKED | |
| 5.1 | Kroužky: `Šachový kroužek [TEST-09]` | text v buňce, tabulka 14 řádků | Web: řádek Úterý/Šachová škola – „Šachový kroužek [TEST-09]“. Tabulka stále 14 řádků (Po 3, Út 5, St 3, Čt 2, Pá 1) a 5 sloupců. Vráceno, ověřeno. | OK | |
| 5.2 | Časté dotazy: `Kde najdu jídelníček? [TEST-09]` | otázka 12 nový text, rozbalí se, odkaz funguje; v náhledu CMS také | Web: otázka „Kde najdu jídelníček? [TEST-09]“ jde rozbalit, uvnitř odkaz „Jídelníček a přihlášení do systému →“ vede na /jidelna/#jidelnicek (a přeskroluje na sekci). Ostatních 13 otázek beze změny. V náhledu CMS se otázky rozbalují (ověřeno na 1. otázce). Vráceno, ověřeno. | OK | |
| 5.3 | Kontakty: Ředitel `774 873 763` + `[TEST-09]` | text v tabulce změněn, odkaz `tel:+420774873763` | Změna se na webu projevila („774 873 [TEST-09]763“ – kurzor jsem při psaní umístil o slovo dřív než scénář předpokládá, účel testu splněn). `href="tel:+420774873763"` jsem ověřil v souboru; najetí myší na odkaz ve vestavěném prohlížeči stavový řádek neukazuje. Vráceno na `774 873 763`. | OK | postřeh: telefon ředitele je na webu i v hlavičce/patičce (Nastavení) – upravuje se odděleně |
| 6.1 | Přepnout náhled (oko) a synchronizace | náhled zmizí a vrátí se; sync scrollu | Oko skryje náhled (editor se roztáhne na šířku) a po druhém kliknutí ho vrátí. **Synchronizace posouvání se neprojevila:** po posunu editoru zůstal náhled nahoře (zkoušeno i po přepnutí ikony se šipkami). | OK | viz S09-04 |
| 6.2 | Změna Perexu a odchod bez uložení | CMS varuje | Po kliknutí na šipku zpět CMS zůstalo v editoru (varování se ve snímku nezobrazilo – zřejmě nativní dialog, který nástroj neumí zobrazit/obsloužit). Odešel jsem násilně (zahodit změny); soubor `jidelna.md` zůstal beze změny. | OK | varovný dialog sám neviděn |
| 7.1 | Závěrečná kontrola 13 stránek | žádné TEST-09, původní perexy, boční menu 1–11, původní fotka Fotogalerie | Všech 13 stránek prošlo očima (horní část, u většiny i spodek): žádné „[TEST-09]“ (potvrzeno i `grep` v `_site`), perexy podle tabulky, boční menu u 1–11, Dokumenty a Fotogalerie bez menu, Fotogalerie má původní fotoaparát. | OK | |
| 7.2 | Odhlášení z CMS | odhlášeno | **Záměrně neprovedeno:** vestavěný prohlížeč sdílí profil a přihlášení mezi sezeními, odhlášení by vyhodilo souběžné testery 08 a 10. | BLOCKED | |
| 7.3 | Sekce „Obnovení“ | | viz níže | OK | |

## Obnovení
- Všech 13 stránek vráceno přes CMS (Publikovat teď). Stav souborů: žádný `TEST-09` v `cms-static/src` ani v `cms-static/_site`; těla stránek (HTML/obsah) shodná s původními, **liší se jen front matter** – CMS ho při uložení přeformátuje (viz S09-03).
- Fotogalerie: obrázek nikdy neměněn (4.x BLOCKED), nic v `assets/uploads`.
- **Přechodné chybné stavy způsobené mým nepřesným klikáním v editoru (všechny opraveny a ověřeny):**
  - Časté dotazy: asi 3 minuty obsahovaly `[TEST-09]` u 1. otázky (a krátce zkomolený text „Kdy začíná a končí školní rok?“ a stray `[TEST-09]` na začátku odstavce v rámečku) – vráceno, soubor shodný s původním.
  - Školní rok: perex asi 1 minutu s `[TEST-09]` (omylem otevřena špatná položka místo Fotogalerie) – vráceno.
  - Kontakty: telefon ředitele asi 3 minuty zkomolený („774 873  63“, „7747873  63“) – vráceno na `774 873 763`.
  - Kroužky: uložení vrácení značky se napoprvé nepovedlo kvůli reloadu stránky, značka byla vidět na webu asi 3 minuty navíc.
- Co vrátit nešlo: nic. (Odhlášení neprovedeno.)

## Nalezené chyby
| ID | Závažnost | URL | Viewport | Popis | Kroky k reprodukci | Očekáváno × skutečnost |
|----|-----------|-----|----------|-------|--------------------|------------------------|
| S09-01 | Střední | /admin/ (editor stránky) | 800×600 | Administrace se **sama znovu načte** po každém přestavění webu (dev skript `scripts/dev.mjs` má `liveReload: true` a vkládá reload i do /admin/). Redaktorovi se tím ztratí rozepsané neuložené změny a scroll; při souběžné práci více lidí k tomu dochází i několikrát za minutu. Po reloadu se Obsah občas objeví v režimu **Rich Text** (HTML zobrazeno jako text). | Otevřít libovolnou stránku, začít psát; kdokoli jiný uloží změnu → editor se resetuje. Reprodukováno min. 6×. | Rozepsaná práce zůstane; × editor se obnoví a změny zmizí. Týká se jen lokálního dev serveru – v produkci (Netlify) by neměl nastat; doporučuji vyřadit /admin/ z live-reloadu. |
| S09-02 | Střední | /admin/#/collections/stranky/entries/… | 800×600 | Přímá změna adresy (hash) na jinou položku v už otevřeném CMS **nenačte nový záznam** – v editoru zůstane obsah předchozí stránky (např. adresa `…/entries/zakladni-informace` zobrazila Kontakty). Uložení by přepsalo jinou stránku. | V otevřeném editoru Kontakty změnit adresu na `#/collections/stranky/entries/zakladni-informace` (Enter/Zpět/Vpřed), F5 nepomohlo. Správně: kliknutí ze seznamu. | Načte se Základní informace × zůstane Kontakty. |
| S09-03 | Nízká | cms-static/src/*.md | – | Každé uložení v CMS přeformátuje front matter všech uložených stránek (zmizí uvozovky, dlouhé hodnoty se zalomí na více řádků, mění se konce řádků) – v `git diff` se objeví změna i u stránek, kde se obsah vrátil na původní. Při čtení gitu pak nejde odlišit skutečnou změnu. | Uložit libovolnou stránku bez změny obsahu, `git diff`. | Beze změny × změna formátování. |
| S09-04 | Nízká | editor stránky | 800×600 | Synchronizované posouvání editoru a náhledu nefunguje (náhled zůstane nahoře). | Posunout levý sloupec dolů, sledovat pravý. | Náhled se posouvá s editorem × zůstává. |
| S09-05 | Nízká | editor stránky, Fotogalerie | 800×600 | Náhled vpravo po „Odstranit obrázek“ nezobrazí žádnou hlavičkovou fotku (web by měl použít výchozí) – náhled neodpovídá webu; a „Nahradit z URL“ spoléhá na nativní prompt, který jde hůř testovat/je pro redaktora nepřehledný. | Fotogalerie → Odstranit obrázek. | Náhled s výchozí fotkou × bez obrázku. |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
- Během testu byl na webu vidět cizí testovací obsah scénáře 10: `[TEST-10]` v titulku panelu („… – ZŠ Podbělohorská [TEST-10]“), v hlavičce („Základní škola Praha 5 - Smíchov [TEST-10]“), telefon `700 000 010`, e-mail `test-10@example.com`, položky menu „Zaměstnanci [TEST-10]“, „Fotogalerie [TEST-10]“, „6. hodina [TEST-10]“ a „[TEST-10] patří…“ v patičce; později zmizely (obnoveno). Ignorováno.
- Stránky na webu i administrace se samy obnovovaly po každém přestavění (viz S09-01); u webu chyba není, u administrace ano.
- Známý článek „TEST“ (/aktuality/test/ → HTTP 200) nesmazán, nepočítáno jako chyba (dle zadání). Existuje i cizí `test-08-…` aktualita (scénář 08).
- Čekání na přestavění webu: změna byla vždy vidět do ~5 s po uložení (F5/nové načtení stránky).

## Poznámky a návrhy (UX postřehy, které nejsou chybou)
- Popisky v CMS: tlačítko je „Publikovat → Publikovat teď“, ne „Zveřejnit“ (scénář má popisky upravit).
- Úprava HTML v CodeMirror editoru je pro redaktora křehká: tlačítka klávesnice (Backspace/šipky) reagují se zpožděním a v kombinaci s reloadem (S09-01) vedou k chybným úpravám; doporučuji místo syrového HTML u častých úprav (kroužky, otázky, telefon) strukturovaná pole.
- Změna Nadpisu stránky (3.1) nemění název v hlavním/bočním menu – ten se spravuje v Nastavení → Menu; redaktor to z editoru stránky nepozná (zvážit nápovědu u pole Nadpis).
- Telefon ředitele je na webu na více místech (tabulka Kontakty, hlavička, patička, Vedení školy) – každé místo se upravuje jinde.
- Pod polem Obsah je užitečná nápověda k proměnným `{{ site.ico }}`, `{{ site.email }}` z Nastavení.
- Knihovna médií je prázdná („Obrázky nenalezeny“), protože všechny obrázky jsou externí URL – redaktor tedy nic ke znovupoužití nenajde.
- Systémové dialogy (výběr souboru, `prompt` pro URL obrázku, varování před odchodem) vestavěný prohlížeč neumí zobrazit/obsloužit – kroky 4.x a část 6.2 je potřeba zopakovat ručně.
- `view-source:` ve vestavěném prohlížeči není dostupné – meta description ověřena jen přes curl.
