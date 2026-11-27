# Scénář 10 – CMS: Nastavení (kontakty a údaje školy, menu, nejbližší termíny, texty úvodní stránky)

> Tento text je kompletní zadání. Vlož ho do nové session (Claude Sonnet) s přístupem k prohlížeči. Nemáš žádný další kontext – vše potřebné je zde.

## Cíl
Ověřit, že **každé pole** v Nastavení → „Kontakty a údaje školy“, „Menu“, „Nejbližší termíny (úvodní stránka)“ a „Úvodní stránka – texty“ jde upravit a že se změna **projeví všude, kde se údaj na webu zobrazuje** (hlavička, menu, podmenu, boční menu, patička, úvodní stránka, stránka Kontakty). Otestovat seznamy (přidat, odebrat, přetáhnout pořadí), limit počtu, povinná pole a výběr data. Nakonec vše vrátit.

Zamýšlené chování webu: **cokoli změněné v CMS se musí objevit na webu**. Pokud pole v CMS na webu nic nezmění, nebo se změní jen na některých místech, kde se údaj zobrazuje, je to FAIL (zapiš všechna místa, kde zůstal starý údaj).

## Testovací značka a soubory
- Značka: **`[TEST-10]`**.
- Tento scénář smí měnit jen `cms-static/src/_data/site.json`, `navigation.json`, `terminy.json`, `home.json` (4 položky Nastavení) a nahrát `test-10-logo.png`. **Nesahej** na „Archiv starších aktualit“, Aktuality ani Stránky (scénáře 08 a 09 běží souběžně).
- Testovací obrázek: `C:\Users\david\Desktop\projects\skola-web\testy\e2e\assets\test-10-logo.png` (zelené šikmé pruhy, 200×200).
- Ostatní testeři souběžně čtou web: každou skupinu změn **ihned po ověření vrať** (nenechávej web dlouho změněný). Zejména krok 2.6 (přejmenování sekce menu) vrať do 2 minut.

## Předpoklady
- Web `http://localhost:8082`, administrace `http://localhost:8082/admin/` („Přihlásit“, lokálně bez hesla), proxy CMS (`npm run cms`, port 8081) běží.
- Prohlížeč: Chrome (Claude in Chrome) nebo vestavěný prohlížeč; panel A = administrace, panel B = web.
- Viewporty: **1440×900**; kde je uvedeno, také **768×1024** a **375×812** (pod 768 px F5).

## Pravidla pro testera (platí pro celý scénář)

1. **Testuješ jako člověk.** Prohlížeč ovládej jen fyzicky: klikání, posouvání, psaní, klávesy, změna velikosti okna, výběr souboru v dialogu. **Nepoužívej** JavaScript (konzole, `javascript_tool`), čtení DOM / stromu přístupnosti (`read_page`, `find`, `get_page_text`) ani síťové logy k „ověření“ něčeho, co jsi neviděl. Text ověřuj na screenshotu. Povoleno: Ctrl+F, najetí myší na odkaz a čtení stavového řádku, adresní řádek, Zpět/Vpřed, `view-source:` jen v krocích, kde je to výslovně uvedeno.
2. **Soubory měníš výhradně přes administraci CMS** (`http://localhost:8082/admin/`) a jen tak, jak říkají kroky. Žádné úpravy souborů v editoru / terminálu. Jediný soubor, který vytvoříš mimo CMS, je soubor s výsledky (viz „Formát výsledků“ na konci).
3. **Testovací značka.** Všechno, co vytvoříš nebo připíšeš, obsahuje značku tohoto scénáře (viz níže, např. `[TEST-08]`). Nesahej na položky, které patří jinému scénáři (jiná značka nebo jiný soubor) – běží souběžně.
4. **Před každou úpravou si zapiš původní hodnotu** (do reportu, sekce „Původní hodnoty“), ať ji umíš přesně vrátit. Na konci **vše vrať přes CMS** a obnovení ověř na webu (sekce „Obnovení“ v reportu je povinná).
5. **Po uložení v CMS** počkej cca 5 s (Eleventy znovu sestaví web), pak na webu stiskni F5. Pokud změna není vidět ani po 30 s a druhém F5, je to FAIL (zapiš, jak dlouho jsi čekal).
6. **Ukládání v Decap CMS:** tlačítko vpravo nahoře „Zveřejnit“ → „Zveřejnit nyní“ (přesné popisky se mohou mírně lišit – zapiš skutečné). Po uložení musí nahoře zmizet stav „Neuložené změny“. Při opuštění editoru s neuloženými změnami CMS musí varovat.
7. **Na webu kontroluj, co vidíš:** posuň každou dotčenou stránku až dolů k patičce. Vizuální kontrola: nic se nepřekrývá, text není useknutý, obrázky jsou načtené, celá stránka nemá vodorovný posuvník.
8. **Souběh:** současně běží ostatní testeři (čtou web) a další CMS scénáře se značkami `[TEST-08]`, `[TEST-09]`, `[TEST-10]`. Cizí testovací obsah ignoruj (zapiš do „Souběh“). Stránka webu se může sama obnovit – to není chyba.
9. **Známý stav obsahu:** v aktualitách může být zapomenutý článek „TEST“ (27. 11. 2026, `/aktuality/test/`). Nemaž ho (není tvůj), jen ho jednou zapiš jako chybu „zapomenutý testovací obsah“ (Vysoká).
10. Když krok nejde provést (např. nástroj neumí obsluhovat systémový dialog pro výběr souboru), označ ho **BLOCKED**, použij uvedenou náhradní cestu a pokračuj. Pokud neběží `http://localhost:8082` nebo proxy CMS (`http://localhost:8081` – v CMS se objeví chyba připojení k lokálnímu backendu), ukonči test a napiš to do reportu.
11. Screenshot pořiď u každého FAIL a u kroků označených **[foto]**.


## Výchozí hodnoty (pro kontrolu a obnovení)
**Kontakty a údaje školy:** Krátký název `ZŠ Podbělohorská` · Podtitul `Základní škola Praha 5 - Smíchov` · Úplný název `Základní škola Praha 5 - Smíchov, Podbělohorská 26/720, příspěvková organizace` · Logo `https://www.podbelohorska.cz/pic/logo_2026.png` · Popis loga `Logo školy – lvíče s tužkou` · Ulice `Podbělohorská 26/720` · PSČ a město `150 00 Praha 5 - Smíchov` · Adresa v hlavičce `Podbělohorská 26/720, Praha 5` · E-mail `reditelna@podbelohorska.cz` · Telefon – kancelář `774 115 292` · Telefon – ředitel `774 873 763` · IČ `69781885` · IZO `600038343` · Datová schránka `wvsub7w` · EduPage `https://portal.edupage.org` · Praha 5 `https://www.praha5.cz/stitky/skolstvi/` · Facebook `https://www.facebook.com/profile.php?id=61552289922680` · Rychlý kontakt: Kancelář 774 115 292 / Ředitel 774 873 763 / Vedoucí ŠD 774 115 293 · Zvonění: 1. hodina 8:00–8:45 / 2. hodina 8:55–9:40 / 3. hodina 10:00–10:45 / 4. hodina 11:00–11:45 / 5. hodina 11:55–12:40 · Text v patičce `© ZŠ Podbělohorská · Ilustrační fotografie: <a href="https://unsplash.com" target="_blank" rel="noopener">Unsplash</a>`.
**Menu:** Hlavní menu = Aktuálně (/aktuality/) · O škole (/zakladni-informace/; podmenu Kontakty, Základní informace, GDPR, Stížnosti) · Zaměstnanci (/vedeni-skoly/; Vedení školy, Pedagogický sbor) · Info pro rodiče (/skolni-rok/; Školní rok, Školní družina, Zájmové kroužky, Školní jídelna, Časté dotazy) · Dokumenty ke stažení (/dokumenty/) · Fotogalerie (/fotogalerie/). Menu v patičce = Aktuálně, O škole, Kontakty, Zaměstnanci, Info pro rodiče, Dokumenty ke stažení, Fotogalerie, GDPR.
**Termíny:** (1) 15. 12. 2026 Vánoční dílny, „úterý, 16.00–19.00“, do –, odkaz /aktuality/vanocni-dilny-2026/ · (2) 23. 12. 2026 Vánoční prázdniny, –, do 3. 1. 2027, /skolni-rok/#organizace · (3) 14. 1. 2027 Pololetní třídní schůzky, „čtvrtek, I.–V. třídy“, /skolni-rok/#tridni-schuzky · (4) 29. 1. 2027 Pololetní prázdniny, „pátek“, /skolni-rok/#organizace.
**Úvodní stránka – texty:** Titulek `ZŠ Podbělohorská – Základní škola Praha 5 - Smíchov` · Popis `Základní škola Praha 5 - Smíchov, Podbělohorská 26/720. Škola I. stupně nad parkem Klamovka.` · Banner: Nadpis `Dobrý začátek vede k dobrému konci`, Text `Škola I. stupně nad parkem Klamovka – malá škola s rodinným charakterem v klidné vilové čtvrti.`, Tlačítko `Poznejte naši školu` · Dlaždice: Školní rok /skolni-rok/ · Školní jídelna /jidelna/ · Školní družina /druzina/ · Fotogalerie /fotogalerie/ · Blok O škole: Nadpis `O škole`, Text `Jsme škola I. stupně 1.-5. ročník. Do areálu školy patří zahrada se školním hřištěm, pavilon I. tříd a tělocvična, vše v pěkném klidném prostředí vilové čtvrti nad parkem Klamovka.`, Body: `Od I. tříd povinná výuka anglického jazyka.` / `Každá třída vyjíždí jednou za rok na školu v přírodě.` / `Kvalifikovaný a stabilní pedagogický sbor.`, Tlačítko `Více o škole`, Odkaz `/zakladni-informace/`.

## Kroky

### 0. Výchozí stav (panel B, 1440×900)
0.1 Screenshoty pro pozdější porovnání: hlavička + menu, úvodní stránka celá (hero, dlaždice, O škole, termíny, rychlý kontakt), patička, /kontakty/ sekce „Adresa a identifikační údaje“, /vedeni-skoly/ (boční menu „Zaměstnanci“). **[foto]**
0.2 Panel A: přihlas se, otevři „Nastavení“ → 5 položek (Kontakty a údaje školy · Menu · Nejbližší termíny (úvodní stránka) · Úvodní stránka – texty · Archiv starších aktualit), popis „Kontakty, menu, termíny na úvodní stránce a archiv aktualit.“ Nastavení nemá náhled vpravo.

### 1. Kontakty a údaje školy
Každou podskupinu: změň → Zveřejnit → ověř na webu (F5) **na všech uvedených místech** → vrať → Zveřejnit → ověř vrácení.
1.1 **Podtitul** + ` [TEST-10]` → hlavička (≥768 px) vedle loga. **Krátký název** + ` [TEST-10]` → titulek panelu podstránek „Kontakty – ZŠ Podbělohorská [TEST-10]“ (titulek úvodní stránky se nemění – ten je v „Úvodní stránka – texty“). **[foto]** Vrať.
1.2 **Adresa v hlavičce** + ` [TEST-10]` → hlavička vpravo (768 i 1440). **Ulice** + ` [TEST-10]`, **PSČ a město** + ` [TEST-10]` → patička „Kontaktujte nás“ **a** /kontakty/ karta „Adresa a identifikační údaje“ (zamýšleno; pokud se Kontakty nezmění, FAIL Vysoká „adresa na Kontaktech není napojená na CMS“). **Úplný název** + ` [TEST-10]` → /kontakty/ nadpis karty adresy (zamýšleno; jinak FAIL – pole bez účinku). **[foto]** Vrať.
1.3 **E-mail** → `test-10@example.com` → hlavička (text i `mailto:` najetím), patička, rychlý kontakt na úvodní stránce (položka E-mail). Zapiš navíc, zda se změnil e-mail na /kontakty/ (adresa a karta ředitele), /stiznosti/ (rámeček) a /caste-dotazy/ (rámeček „Nenašli jste odpověď?“) – místa, kde zůstal starý e-mail, vyjmenuj (FAIL Střední „nekonzistence“). Vrať.
1.4 **Telefon – kancelář** → `700 000 010` → hlavička (text + odkaz `tel:+420700000010`), patička „Kancelář“. **Telefon – ředitel** → `700 000 011` → patička „Ředitel“ (`tel:+420700000011`). Zapiš, zda se změnil i rychlý kontakt na úvodní stránce (je to samostatný seznam – pokud ne, postřeh „redaktor musí měnit číslo na 2 místech“) a /kontakty/ (zamýšleno: ano). Zkus i nestandardní zápis `+420 700 000 012` → odkaz `tel:+420700000012` (ne „+420+420…“). Vrať obě čísla. **[foto]**
1.5 **IČ** → `11111111 [TEST-10]`, **IZO** + ` [TEST-10]`, **Datová schránka** + ` [TEST-10]` → zamýšleno: /kontakty/ (karta adresy) a /gdpr/ (identifikační údaje). Zapiš, kde se změna projevila; pokud nikde, FAIL Vysoká „pole v CMS bez účinku“. Vrať.
1.6 **Odkaz EduPage** → `https://portal.edupage.org/?test10` → najetím na EduPage v hlavičce i patičce. **Odkaz Praha 5** → `https://www.praha5.cz/?test10` → patička. **Odkaz Facebook** → `https://www.facebook.com/?test10` → patička; zapiš, zda se změnil i odkaz na /fotogalerie/ (dlaždice Facebook školy). Vrať.
1.7 **Logo**: Vybrat/nahrát → `C:\Users\david\Desktop\projects\skola-web\testy\e2e\assets\test-10-logo.png` → Zveřejnit. Web: zelené pruhy místo loga v hlavičce (všechny stránky) a v sekci „O škole“ na úvodní stránce; nic se nedeformuje. **Popis loga** + ` [TEST-10]` → ověř jen `view-source:http://localhost:8082/` očima (Ctrl+F „TEST-10“ v `alt=`). **[foto]** Obnov logo vložením původní URL (vložení z URL), Popis loga vrať. Pokud vložení URL nejde, BLOCKED a uveď v Obnovení. Náhradní cesta, když nejde dialog souboru: BLOCKED, použij URL `https://www.podbelohorska.cz/pic/spolufinancovano_eu2024.png`.
1.8 **Rychlý kontakt** (seznam): u „Vedoucí ŠD“ změň Kdo na `Vedoucí ŠD [TEST-10]`; „Přidat“ položku Kdo `[TEST-10] Jídelna`, Telefon `731 485 166`; přetáhni ji na **první** místo. Zveřejnit. Web `/`: pruh Rychlý kontakt má 4 telefony + e-mail, první „[TEST-10] Jídelna 731 485 166“ (`tel:+420731485166`). Zkontroluj rozložení pruhu na 1440, 768 a 375 (nic nepřetéká, e-mail na mobilu přes celou šířku). **[foto]** ×3. Pak novou položku odeber (koš) a „Vedoucí ŠD“ vrať.
1.9 **Zvonění**: u 1. hodiny změň Čas na `8:00–8:45 [TEST-10]`; přidej `6. hodina [TEST-10]` / `12:50–13:35`. Zveřejnit. Web: patička „Zvonění“ na **každé** stránce (ověř `/`, `/kontakty/`, jeden článek) má 6 řádků a změněný čas. Zapiš, zda se změnila i tabulka zvonění na `/skolni-rok/#zvoneni` a seznam v otázce „V kolik začíná vyučování a kdy zvoní?“ na `/caste-dotazy/` (zamýšleno: jeden údaj = všude stejně; jinak FAIL Střední „nekonzistence“). Vrať (odeber 6. hodinu).
1.10 **Text v patičce (HTML)**: na konec připiš ` · <strong>[TEST-10] patička</strong>` → web: spodní řádek patičky s tučným „[TEST-10] patička“, odkaz Unsplash stále funguje. Vrať přesně původní text (včetně `<a …>Unsplash</a>`).
1.11 **Validace**: vymaž E-mail (povinné pole) → Zveřejnit → CMS neuloží a pole označí. Vrať.

### 2. Menu
2.1 Otevři „Menu“: seznam „Hlavní menu“ (6 položek, souhrn „Název (adresa)“, nápověda o tvaru adres), u O škole / Zaměstnanci / Info pro rodiče vnořený seznam „Podmenu“; seznam „Menu v patičce“ (8 položek).
2.2 Přejmenuj hlavní položku `Fotogalerie` → `Fotogalerie [TEST-10]`. Zveřejnit. Web 1440: v menu „Fotogalerie [TEST-10]“, na /fotogalerie/ zvýrazněná; 375: v hamburgeru. Menu se stále vejde do jednoho řádku na 1440 a 1024 px. **[foto]**
2.3 Do Podmenu „Info pro rodiče“ přidej `[TEST-10] Dokumenty` → `/dokumenty/`. Zveřejnit. Web: rozbalené podmenu má 6 položek (poslední nová, odkaz funguje), boční menu na /skolni-rok/ a dalších stránkách sekce má 6 položek, na 375 px 6 štítků. **[foto]**
2.4 Přetáhni novou podpoložku na **první** místo podmenu. Zveřejnit. Web: v podmenu i bočním menu je první.
2.5 Přidej novou hlavní položku na konec: `[TEST-10] Kontakty` → `/kontakty/` (bez podmenu). Zveřejnit. Web: 7 položek menu; na 1440 a 1024 px se vejdou nebo úhledně zalomí (bez překryvu s hlavičkou), na 768 px zkontroluj, na 375 px v hamburgeru. Na /kontakty/ je zvýrazněná položka „O škole“ i/nebo „[TEST-10] Kontakty“ (zapiš). **[foto]** 1440 a 768.
2.6 **Přejmenování sekce**: hlavní položku `Zaměstnanci` přejmenuj na `Zaměstnanci [TEST-10]`. Zveřejnit. Web /vedeni-skoly/ a /pedagogicky-sbor/: **zamýšleno** – v menu nový název, stránky si zachovají drobečky se sekcí a boční menu (nadpis „Zaměstnanci [TEST-10]“, 2 položky). Pokud boční menu a mezičlánek drobečků **zmizí**, FAIL Vysoká „přejmenování položky menu rozbije boční menu sekce (vazba přes název)“. **[foto]** **Ihned vrať** na `Zaměstnanci` a ověř, že boční menu je zpět.
2.7 Menu v patičce: přidej `[TEST-10] Stížnosti` → `/stiznosti/`, přejmenuj `GDPR` → `GDPR [TEST-10]`. Zveřejnit. Web: patička 9 odkazů, oba fungují. Hlavní menu se tím nezmění.
2.8 Validace: přidej do hlavního menu prázdnou položku (bez Názvu a Adresy) → Zveřejnit → CMS neuloží. Prázdnou položku odeber.
2.9 **Obnovení menu**: odeber `[TEST-10] Kontakty`, `[TEST-10] Dokumenty`, `[TEST-10] Stížnosti`; vrať `Fotogalerie`, `GDPR`. Zveřejnit. Web: menu, podmenu, boční menu a patička přesně jako na screenshotech z kroku 0.1.

### 3. Nejbližší termíny (úvodní stránka)
3.1 Otevři „Nejbližší termíny (úvodní stránka)“: seznam „Termíny“ se 4 položkami (souhrn „datum – název“), nápověda „Zobrazují se v uvedeném pořadí. Proběhlé termíny smažte.“
3.2 Termín 1: Název `Vánoční dílny [TEST-10]`. Zveřejnit. Web `/`: první karta „15. prosince / Vánoční dílny [TEST-10] / úterý, 16.00–19.00“, odkaz na článek funguje.
3.3 Termín 2: Datum kalendářem na **22. 12. 2026**. Zveřejnit. Web: karta „22. prosince / Vánoční prázdniny / do 3. 1. 2027“. Vymaž v termínu 2 pole „Do“ → Zveřejnit → karta bez „do …“ (prázdný doplněk). **[foto]** Vrať datum 23. 12. 2026 a Do 3. 1. 2027.
3.4 „Přidat“ termín 5: Datum **1. 3. 2027**, Název `[TEST-10] Testovací termín`, Doplňující text `pondělí`, Do **5. 3. 2027**, Odkaz prázdný. Zveřejnit. Web: 5. karta „1. března / [TEST-10] Testovací termín / pondělí, do 5. 3. 2027“, klik → `/skolni-rok/` (výchozí cíl). Rozložení: 1440 – 4 karty v řadě a 5. na druhém řádku; 768 a 375 – 2 sloupce; 320×568 – 1 sloupec. **[foto]** všech šířek.
3.5 U termínu 5 vyplň Odkaz `/aktuality/` → Zveřejnit → karta vede na /aktuality/.
3.6 Přetáhni termín 5 na **první** místo → Zveřejnit → na webu je první (pořadí podle seznamu, ne podle data).
3.7 Validace: v termínu 5 vymaž Název → Zveřejnit → CMS neuloží. Vrať název.
3.8 **Obnovení**: odeber termín 5, termín 1 vrať na `Vánoční dílny`. Zveřejnit. Web: 4 karty přesně jako výchozí.

### 4. Úvodní stránka – texty
4.1 **Titulek okna prohlížeče** + ` [TEST-10]` → titulek panelu úvodní stránky. **Popis pro vyhledávače** + ` [TEST-10]` → `view-source:http://localhost:8082/` očima (`<meta name="description"`). Vrať.
4.2 **Úvodní banner**: Nadpis, Text a Text tlačítka – ke každému připiš ` [TEST-10]`. Web: hero ukazuje nové texty (dlouhý nadpis se zalamuje, čitelný na 1440 i 375), tlačítko stále sjede na „O škole“. **[foto]** Vrať.
4.3 **Dlaždice**: u 2. dlaždice Název `Školní jídelna [TEST-10]`, Adresa `/krouzky/`. Zveřejnit. Web: druhá dlaždice má nový popisek a vede na /krouzky/. Zkus „Přidat“ 5. dlaždici → CMS to nedovolí (max. 4: tlačítko neaktivní nebo chyba při uložení) – zapiš. Přetáhni 4. dlaždici (Fotogalerie) na 1. místo → Zveřejnit → na webu je „Fotogalerie“ první; zapiš, zda se fotka dlaždice přesunula s ní, nebo zůstala na pozici (fotky dlaždic nejdou v CMS měnit – postřeh Nízká). **[foto]** Vrať pořadí a 2. dlaždici.
4.4 **Blok O škole**: Nadpis + ` [TEST-10]`, Text + ` [TEST-10]`, v Bodech „Přidat“ `[TEST-10] bod`, Text tlačítka + ` [TEST-10]`, Odkaz tlačítka `/kontakty/`. Zveřejnit. Web: sekce O škole má nové texty, 4 odrážky s fajfkou, tlačítko vede na /kontakty/. Odeber jeden původní bod → na webu 3 body. **[foto]** Vrať vše (včetně odebraného bodu na původní místo – 2. pozice).

### 5. Závěrečná kontrola a obnovení
5.1 Média: smaž `test-10-logo.png` z knihovny médií.
5.2 Web 1440 + 375: porovnej hlavičku, menu (včetně podmenu a hamburgeru), úvodní stránku, patičku, /kontakty/, /vedeni-skoly/ se screenshoty z 0.1 – žádné „[TEST-10]“, žádné rozdíly. **[foto]**
5.3 Odhlas se z CMS. Vrať viewport na desktop.
5.4 Sekce „Obnovení“ ve výsledcích: každá změněná položka → vráceno ano/ne; co nešlo vrátit.
5.5 Do „Poznámek“ shrň **seznam míst na webu, která nejsou napojená na CMS** (údaj se v CMS změnil, ale na tomto místě zůstal starý) – to je klíčový výstup pro vývojáře.

## Formát výsledků

Výsledek ulož jako Markdown do souboru **`C:\Users\david\Desktop\projects\skola-web\testy\e2e\vysledky\scenar-10.md`** (pokud nemůžeš zapisovat soubory, vypiš celý výsledek jako poslední zprávu). Struktura:

```markdown
# Výsledky – Scénář 10: CMS: Nastavení (kontakty a údaje školy, menu, nejbližší termíny, texty úvodní stránky)
- Tester: Claude Sonnet, datum a čas začátku/konce
- Prohlížeč a nástroj (Claude in Chrome / vestavěný prohlížeč), použité viewporty
- Souhrn: kroků celkem N · OK n · FAIL n · BLOCKED n · počet chyb podle závažnosti

## Kroky
| # | Krok | Očekáváno | Skutečnost | Výsledek (OK/FAIL/BLOCKED) | Screenshot / poznámka |
|---|------|-----------|------------|----------------------------|-----------------------|
| 1.1 | … | … | … | OK | foto: hlavička 1440 px, menu v jednom řádku |

## Nalezené chyby
| ID | Závažnost | URL | Viewport | Popis | Kroky k reprodukci | Očekáváno × skutečnost |
|----|-----------|-----|----------|-------|--------------------|------------------------|
| S10-01 | Střední | /kontakty/ | 375×812 | … | … | … |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
## Poznámky a návrhy (UX postřehy, které nejsou chybou)
```

Závažnost: **Kritická** = stránka nefunguje / nejde se dostat k obsahu / ztráta dat v CMS; **Vysoká** = chybný nebo chybějící obsah, nefunkční odkaz, rozbité rozložení, změna z CMS se neprojeví; **Střední** = zjevná vizuální vada (překryv, useknutý text, vodorovný posuvník), nekonzistence; **Nízká** = kosmetika, drobný překlep, UX návrh.

Každý řádek tabulky kroků musí mít konkrétně vyplněnou „Skutečnost“ (co jsi viděl), ne jen „jak očekáváno“.
