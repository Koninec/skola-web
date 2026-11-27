# Výsledky – Scénář 10: CMS: Nastavení (kontakty a údaje školy, menu, nejbližší termíny, texty úvodní stránky)
- Tester: Claude Sonnet 5.5, 27. 11. 2026 (běh přibližně 2 h; přesné časy neměřeny)
- Prohlížeč: vestavěný prohlížeč aplikace Claude (`mcp__Claude_Browser__*`), vlastní 2 záložky (admin + web). Viewporty: 1440×900 (hlavní), 1024×768, 768×1024, 375×812 (jen vybrané kroky); 320×568 netestováno.
- Odchylky od pravidel scénáře (nutné kvůli nástroji): (a) `view-source:` nejde v panelu otevřít → kroky s alt/meta description = BLOCKED; (b) panel nemá stavový řádek a externí odkazy se po kliknutí neotevřou v panelu → ověření cílů `href` (tel:/mailto:/externí) = BLOCKED; (c) kvůli častým samovolným přenačtením administrace (viz S10-01) jsem u většiny kroků spojil více polí do jednoho uložení (každé pole mělo vlastní značku a ověřil jsem ho zvlášť) a screenshoty nebyly ukládány jako soubory (hodnoty čtu z obrazovky); (d) datum v kalendářovém poli jde zadat jen klávesami (`key` „2 2 1 2 …“), ne pomocí `type`.
- Souhrn: kroků celkem 37 · OK 26 · FAIL 5 · BLOCKED 2 · neprovedeno 4 (4.3, 4.4, 5.1, 5.3). Chyby: Vysoká 3 (S10-01 vývojové prostředí, S10-02, S10-03), Střední 3 (S10-04, S10-06, S10-07), Nízká 2 (S10-05, S10-08).

## Původní hodnoty
Shodovaly se s tabulkou „Výchozí hodnoty“ ve scénáři (kontrola čtením z administrace u všech měněných polí). Odchylky scénáře od skutečnosti: v Nastavení je 6 položek (navíc „Stránka Aktuality – záhlaví“), popis kolekce je „Kontakty, menu, termíny a texty úvodní stránky, záhlaví stránky Aktuality a archiv aktualit.“; nápověda termínů zní „Řadí se automaticky podle data. Proběhlé termíny (po datu „Do“, jinak po „Datum“) se na webu samy skryjí při nejbližším sestavení webu – smazat je můžete kdykoli.“; souhrn termínu je ve tvaru ISO „2026-12-15 – Vánoční dílny“; v bannerech je navíc pole „Obrázek na pozadí (volitelný)“ a v úvodní stránce sekce „Nadpisy sekcí“.

## Kroky
| # | Krok | Očekáváno | Skutečnost | Výsledek | Poznámka |
|---|------|-----------|------------|----------|----------|
| 0.1 | Výchozí stav webu 1440 | hlavička, hero, dlaždice, O škole, termíny, rychlý kontakt, patička | všechny sekce se zobrazily, údaje podle tabulky výchozích hodnot; na úvodní stránce navíc karta „TEST“ (známá) a [TEST-08] duplicita (cizí) | OK | |
| 0.2 | Admin – Nastavení | 5 položek, popis | přihlášen automaticky (bez hesla); 6 položek (navíc „Stránka Aktuality – záhlaví“), jiný popis | OK | odchylka scénáře, ne chyba webu |
| 1.1 | Krátký název + Podtitul `[TEST-10]` | titulek podstránky a hlavička | /kontakty/: záložka „Kontakty – ZŠ Podbělohorská [TEST-10]“, hlavička „Základní škola Praha 5 - Smíchov [TEST-10]“; titulek úvodní stránky beze změny; vráceno | OK | |
| 1.2 | Adresa v hlavičce, Ulice, PSČ, Úplný název + `[TEST-10]` | hlavička, patička, /kontakty/ karta | hlavička „Podbělohorská 26/720, Praha 5 [TEST-10]“; patička „Podbělohorská 26/720 [TEST-10] / 150 00 Praha 5 - Smíchov [TEST-10]“; /kontakty/ karta: nadpis „…příspěvková organizace [TEST-10]“, řádky ulice a PSČ změněny; vráceno | OK | |
| 1.3 | E-mail `test-10@example.com` | hlavička, patička, rychlý kontakt; zapsat Kontakty/Stížnosti/FAQ | změnil se: hlavička, patička, rychlý kontakt, karta adresy na /kontakty/. NEZMĚNIL se: e-mail v kartě ředitele na /kontakty/ (`reditelna@…`), /stiznosti/ rámeček (`reditelna@…`). /caste-dotazy/ neověřeno. `mailto:` najetím nelze ověřit (BLOCKED) | FAIL | S10-02; vráceno |
| 1.4 | Telefon kancelář `700 000 010`, ředitel `700 000 011` | hlavička, patička; zapsat rychlý kontakt a /kontakty/ | hlavička „700 000 010“, patička Kancelář/Ředitel změněny. Rychlý kontakt na úvodní stránce NE (samostatný seznam, 774 115 292 / 774 873 763). /kontakty/: tabulka Telefony i karty NE (774 873 763, 774 115 292). `tel:` a zápis `+420 …` neověřeny | FAIL | S10-02; vráceno |
| 1.5 | IČ, IZO, Datová schránka | /kontakty/ a /gdpr/ | /kontakty/ karta: „IČ: 11111111 [TEST-10]“, IZO a DS s [TEST-10] – OK. /gdpr/ „Identifikační údaje správce“ beze změny (Název, Sídlo, IČO, ID datové schránky natvrdo v textu stránky) | FAIL | S10-03; vráceno |
| 1.6 | Odkazy EduPage/Praha 5/Facebook `?test10` | najetím zkontrolovat href | uloženo, vzhled beze změny; href nelze ověřit (panel nemá stavový řádek; kliknutí na Facebook v patičce panel nenavigovalo); /fotogalerie/ neověřeno | BLOCKED | vráceno |
| 1.7 | Logo (nahrání souboru) + Popis loga | nové logo v hlavičce; alt ve view-source | „Vybrat jiný obrázek“ otevřel knihovnu médií („Obrázky nenalezeny“), „Nahrát nový“ a „Nahradit z URL“ nevyvolaly viditelný dialog (systémový dialog/prompt nelze ovládat); popis loga ukládá `[TEST-10]` (vráceno), alt ověřit nelze (view-source) | BLOCKED | logo beze změny |
| 1.8 | Rychlý kontakt: Kdo + nová položka | pruh se 4 telefony, nová první | „Vedoucí ŠD [TEST-10]“ a „[TEST-10] Jídelna 731 485 166“ viditelné v pruhu (4 telefony + e-mail); přetažení na 1. místo a rozložení 768/375 jsem v tomto kroku neověřoval (přetažení funguje – viz 2.4); vráceno (položka odebrána) | OK | částečně |
| 1.9 | Zvonění: 1. hodina + 6. hodina | patička 6 řádků; /skolni-rok/ a FAQ stejně | patička „8:00–8:45 [TEST-10]“ a „6. hodina [TEST-10] 12:50–13:35“ (6 řádků; viděno na /kontakty/, /skolni-rok/). Tabulka zvonění na /skolni-rok/ (4./5. hodina) je samostatná → nepropojená. /caste-dotazy/ neověřeno; /aktuality/ článek neověřen | FAIL | S10-04; vráceno |
| 1.10 | Text v patičce (HTML) | tučné „[TEST-10] patička“, odkaz Unsplash | spodní řádek „… Unsplash · **[TEST-10] patička**“, odkaz Unsplash zachován (klik neověřen); vráceno | OK | |
| 1.11 | Prázdný E-mail | CMS neuloží | červené „Vynechali jste povinné pole. Prosím vyplňte ho.“ + „E-MAIL JE POVINNÝ“, nic se neuložilo | OK | |
| 2.1 | Menu v administraci | 6 + vnořená podmenu, 8 v patičce | 6 položek (souhrn „Název (adresa)“), nápověda, podmenu, patička 8 | OK | S10-06 |
| 2.2 | `Fotogalerie [TEST-10]` | v menu, 1 řádek | v menu; 7 položek na 1440 v 1 řádku; 375 hamburger neověřen | OK | |
| 2.3 | Podmenu Info pro rodiče + `[TEST-10] Dokumenty` | 6 položek, boční menu 6 | rozbalené podmenu i boční menu (/skolni-rok/, /druzina/) mají 6 položek, nová poslední; 375 neověřeno | OK | |
| 2.4 | Přetažení na 1. místo | první v podmenu i bočním menu | drag&drop v adminu funguje; na /druzina/ je „[TEST-10] Dokumenty“ první v bočním menu (podmenu hover také) | OK | |
| 2.5 | Nová hlavní položka `[TEST-10] Kontakty` | 7 položek, vejdou se/zalomí | 1440: 7 položek v 1 řádku; 1024 a 768: 7. a 6. položka se zalomí na 2. řádek (bez překryvu); na /kontakty/ je zvýrazněná jen „O škole“, nová položka ne | OK | S10-07 (Nízká) |
| 2.6 | Přejmenování `Zaměstnanci [TEST-10]` | menu, drobečky, boční menu zachovány | /vedeni-skoly/: menu „ZAMĚSTNANCI [TEST-10]“, drobečky „Úvod / Zaměstnanci [TEST-10] / Vedení školy“, boční menu „ZAMĚSTNANCI [TEST-10]“ s 2 položkami – nerozbilo se; vráceno hned | OK | |
| 2.7 | Menu v patičce + `GDPR [TEST-10]` | 9 odkazů | patička: 9 odkazů, „GDPR [TEST-10]“ a „[TEST-10] STÍŽNOSTI“; hlavní menu beze změny | OK | |
| 2.8 | Prázdná položka menu | CMS neuloží | „Vynechali jste povinné pole“, „NÁZEV/ADRESA JE POVINNÝ“ | OK | |
| 2.9 | Obnovení menu | jako na začátku | hlavní menu 6 položek bez značek, podmenu 5, patička 8 odkazů (ověřeno na /kontakty/ a úvodní stránce) | OK | |
| 3.1 | Termíny v adminu | 4 položky, nápověda | 4 položky; nápověda a souhrn (ISO datum) jinak než ve scénáři | OK | odchylka scénáře |
| 3.2 | Název `Vánoční dílny [TEST-10]` | 1. karta | karta „15. prosince / VÁNOČNÍ DÍLNY [TEST-10] / úterý, 16.00–19.00“ | OK | |
| 3.3 | Datum 22. 12., vymazat „Do“ | změna data, karta bez „do“ | „22. prosince / Vánoční prázdniny / do 3. 1. 2027“ (po obnově Do); před tím karta „23. prosince“ bez „do“ po vymazání Do; datum vráceno na 23. 12. 2026, Do 3. 1. 2027 | OK | datum zadáno klávesami |
| 3.4 | Přidat termín 5 | 5. karta, výchozí odkaz, rozložení | „1. března / [TEST-10] Testovací termín / pondělí, do 5. 3. 2027“, odkaz → /skolni-rok/; 1440: 4 v řádku + 5. na 2. řádku; 768: 2 sloupce; 375: 2 sloupce (5. sama); 320 netestováno | OK | |
| 3.5 | Odkaz `/aktuality/` | karta vede na /aktuality/ | kliknutím na kartu → /aktuality/ | OK | |
| 3.6 | Přetáhnout termín 5 na 1. místo | na webu první | v adminu se přetáhl, na webu zůstává podle data (5. na konci). CMS to deklaruje („Řadí se automaticky podle data“) | FAIL | S10-05, odchylka scénáře |
| 3.7 | Prázdný Název | CMS neuloží | „NÁZEV JE POVINNÝ“, toast s chybou | OK | |
| 3.8 | Obnovení termínů | 4 karty jako výchozí | 4 karty (15. 12., 23. 12. do 3. 1. 2027, 14. 1., 29. 1.) | OK | |
| 4.1 | Titulek + Popis `[TEST-10]` | titulek okna / meta | titulek záložky „ZŠ Podbělohorská – Základní škola Praha 5 - Smíchov [TEST-10]“ OK; meta description nelze ověřit (view-source) | OK | meta BLOCKED |
| 4.2 | Banner Nadpis, Text, Tlačítko | hero nové texty | hero: „DOBRÝ ZAČÁTEK VEDE K DOBRÉMU KONCI [TEST-10]“, text i tlačítko s [TEST-10]; zalomení čitelné na 1440; 375 neověřeno; vráceno | OK | |
| 4.3 | Dlaždice | 2. dlaždice, max 4, pořadí | neprovedeno (admin se v tu chvíli načetl jako „Error loading the CMS configuration – config.yml (404)“, čas vypršel) | NEPROVEDENO | |
| 4.4 | Blok O škole | nové texty, 4 odrážky | neprovedeno | NEPROVEDENO | pozn.: v adminu souhrn bodu v seznamu „Body“ je jen „Bod“ |
| 5.1 | Smazat test-10-logo.png | – | nic nenahráno, nebylo co mazat | NEPROVEDENO | |
| 5.2 | Závěrečné porovnání | bez [TEST-10] | úvodní stránka (hero, dlaždice, O škole, 4 termíny, rychlý kontakt), hlavička, menu, patička, /kontakty/ bez značek; `grep TEST-10 cms-static/src` = nic; `git diff` datových souborů zobrazuje jen přeformátování JSON (CMS) | OK | 375 neověřeno |
| 5.3 | Odhlásit, desktop | – | viewport vrácen na desktop; z CMS jsem se neodhlašoval | NEPROVEDENO | |

## Nalezené chyby
| ID | Závažnost | URL | Viewport | Popis | Kroky k reprodukci | Očekáváno × skutečnost |
|----|-----------|-----|----------|-------|--------------------|------------------------|
| S10-01 | Vysoká (dev prostředí) | /admin/ | 1440 | Administrace se při každé přestavbě webu (každé uložení v CMS – i od jiného uživatele) samovolně přenačte a **zahodí neuložené změny**; během přestavby někdy ukáže 404 „Error loading the CMS configuration – Failed to load config.yml (404)“ nebo „Načítání položky…“. Příčina: `cms-static/scripts/dev.mjs` zapíná `liveReload: true` i pro /admin/. V produkci se nemusí projevit, při souběžné práci více redaktorů na dev serveru ano | otevřít libovolnou položku Nastavení, začít psát; kdokoli jiný uloží v CMS | změny zůstanou do uložení × stránka se po pár sekundách vrátí do výchozího stavu |
| S10-02 | Vysoká | /kontakty/, /stiznosti/, úvodní stránka | 1440 | Telefony a e-mail z „Kontakty a údaje školy“ se projeví jen v hlavičce a patičce. Stará čísla/e-mail zůstávají: karta ředitele a tabulka „Telefony“ na /kontakty/, rámeček na /stiznosti/, rychlý kontakt na úvodní stránce (telefony; samostatný seznam) | změnit Telefon – kancelář/ředitel a E-mail, obnovit web | všude nové × jen hlavička+patička (+ e-mail v kartě adresy a rychlém kontaktu) |
| S10-03 | Vysoká | /gdpr/ (a /stiznosti/) | 1440 | „Identifikační údaje správce“ na /gdpr/ (název, sídlo, IČO, ID datové schránky, tel.) i adresa/DS v rámečku /stiznosti/ jsou natvrdo v textu stránky; pole IČ/IZO/DS/Ulice v Nastavení je neovlivní (CMS u polí na to upozorňuje) | změnit IČ/Ulici/DS, otevřít /gdpr/ | změna i zde × beze změny |
| S10-04 | Střední | /skolni-rok/ | 1440 | Tabulka zvonění v textu stránky je nezávislá na seznamu „Zvonění (patička)“ (4./5. hodina i změněná 1. hodina se v tabulce neprojeví) | změnit 1. hodinu v Nastavení | jeden údaj všude × jen patička |
| S10-05 | Nízká | úvodní stránka | 1440 | Termíny se řadí podle data, ne podle seznamu; přetažení v adminu nemá na web vliv (CMS to uvádí v nápovědě). Scénář 3.6 s tím nepočítá – rozhodnout, co je zamýšlené | termín 5 přetáhnout na 1. místo, uložit | scénář: první × web: podle data |
| S10-06 | Střední | /admin/#/collections/nastaveni/entries/navigation | 1440 | Přímé otevření adresy položky „Menu“ (nový záložka/navigate) ukázalo >4 s **prázdný formulář** („0 hlavní menu“, stav „ZMĚNY ULOŽENY“); po otevření z výpisu Nastavení se menu načetlo. Hrozí publikování prázdného menu | `navigate` na uvedenou adresu | 6 položek × 0 položek |
| S10-07 | Nízká | /kontakty/ | 1440/768 | Nová hlavní položka `/kontakty/` není zvýrazněná (zvýrazněná je „O škole“); při 7 položkách se menu na 1024 a 768 zalomí na 2 řádky | přidat položku `[TEST-10] Kontakty` | – |
| S10-08 | Nízká | /admin/ | 1440 | Souhrn položky seznamu „Body“ v bloku O škole ukazuje jen „Bod“ (ne text); souhrn termínu je ISO datum (2026-12-15) místo „15. 12. 2026“ | otevřít Úvodní stránka – texty / Termíny | čitelný souhrn |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
- Na úvodní stránce karta „TEST“ (známý zapomenutý článek, Vysoká) a „[TEST-08] duplicita“; na /stiznosti/ nadpis „Stížnosti [TEST-09]“ a odstavce „[TEST-09] …“ (cizí scénář 09). Neřešeno.
- Web i administrace se v pravidelných intervalech samy přenačítaly (dev server), několik pokusů o uložení bylo zahozeno (viz S10-01) a byly zopakovány.

## Obnovení
| Položka | Vráceno | Poznámka |
|---------|---------|----------|
| site.json: Krátký název, Podtitul, Úplný název, Ulice, PSČ, Adresa v hlavičce, E-mail, Telefony, IČ, IZO, DS, EduPage, Praha 5, Facebook | ano | ověřeno na /kontakty/ a patičce |
| site.json: Popis loga, Rychlý kontakt, Zvonění, Text v patičce | ano | Kdo „Vedoucí ŠD“, 5 zvonění, text patičky bez dodatku |
| site.json: Logo | nezměněno | nahrání/URL BLOCKED |
| navigation.json: hlavní menu (6), podmenu Info pro rodiče (5), patička (8; GDPR bez značky) | ano | ověřeno na webu |
| terminy.json: 4 původní termíny (název, datum 23. 12., Do 3. 1. 2027) | ano | termín 5 odebrán |
| home.json: titulek, popis, banner (nadpis, text, tlačítko) | ano | 4.3/4.4 neměněno |
| test-10-logo.png | – | nikdy nenahráno |
| `grep TEST-10 cms-static/src` | nic nenalezeno | `git diff` data ukazuje jen formát JSON (přeuložení CMS), obsah shodný |

## Poznámky a návrhy
**Místa na webu nenapojená na CMS (klíčový výstup 5.5):**
1. Karta ředitele a tabulka „Telefony“ na /kontakty/ (telefony, e-mail) – natvrdo.
2. Rychlý kontakt na úvodní stránce – telefony jsou vlastní seznam (jen e-mail je z `site.email`).
3. /gdpr/ – Identifikační údaje správce (název, sídlo, IČO, ID datové schránky, telefon, web) – natvrdo v textu.
4. /stiznosti/ – rámeček „Kontaktní údaje školy“ (adresa, e-mail, DS) – natvrdo.
5. /skolni-rok/ – tabulka zvonění (a pravděpodobně seznam zvonění v FAQ /caste-dotazy/ – neověřeno).
6. Titulek podstránek bere „Krátký název“, ale úvodní stránka má vlastní titulek (záměr).
7. Hero text na /kontakty/ „…údaje Základní školy Praha 5 - Smíchov, Podbělohorská 26/720.“ je natvrdo (neověřeno změnou).
Dále: tel:/mailto:/externí href, alt loga a meta description jsem v tomto prostředí nemohl ověřit (BLOCKED) – doporučuji ruční kontrolu nebo automatický test.
