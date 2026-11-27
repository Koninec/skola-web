# Scénář 09 – CMS: Stránky (všech 13 podstránek, pole, náhled, obrázek v záhlaví, obsah HTML)

> Tento text je kompletní zadání. Vlož ho do nové session (Claude Sonnet) s přístupem k prohlížeči. Nemáš žádný další kontext – vše potřebné je zde.

## Cíl
Ověřit, že v administraci lze upravit **každou ze 13 podstránek** a že se změna každého pole (Nadpis, Popis pro vyhledávače, Perex pod nadpisem, Obrázek v záhlaví, Obsah) **projeví na webu**, aniž by se rozbila struktura stránky (boční menu, tabulky, karty, rozbalovací otázky, adresa stránky). Nakonec vše vrátit.

## Testovací značka a soubory
- Značka: **`[TEST-09]`**.
- Tento scénář smí měnit jen 13 souborů kolekce **Stránky** (`cms-static/src/<stranka>.md`) a nahrát obrázek `test-09-hlavicka.png`. **Nesahej** na Aktuality ani Nastavení (scénáře 08 a 10 běží souběžně).
- Testovací obrázek: `C:\Users\david\Desktop\projects\skola-web\testy\e2e\assets\test-09-hlavicka.png` (modré šikmé pruhy, 1800×500).
- Úpravy dělej po jedné stránce a **ihned je vracej** (ostatní testeři čtou tytéž stránky).

## Předpoklady
- Web: `http://localhost:8082`. Administrace: `http://localhost:8082/admin/`, tlačítko „Přihlásit“ (lokálně bez hesla). Proxy CMS (`npm run cms`, port 8081) musí běžet.
- Prohlížeč: Chrome (Claude in Chrome) nebo vestavěný prohlížeč; panel A = administrace, panel B = web.
- Viewport: **1440×900**.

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


## Referenční tabulka stránek (původní Perex = text pod H1 na webu)
| # | Položka v CMS | Adresa | Sekce (drobečky, boční menu) | Původní Perex pod nadpisem |
|---|---|---|---|---|
| 1 | Kontakty | /kontakty/ | O škole | Telefony, e-maily, adresa a identifikační údaje Základní školy Praha 5 - Smíchov, Podbělohorská 26/720. |
| 2 | Základní informace | /zakladni-informace/ | O škole | Škola I. stupně (1.–5. ročník) s rodinnou atmosférou ve vilové čtvrti nad parkem Klamovka. |
| 3 | GDPR | /gdpr/ | O škole | Oznámení o jmenování pověřence pro ochranu osobních údajů. |
| 4 | Stížnosti | /stiznosti/ | O škole | Pravidla pro vyřizování stížností a sazebník úhrad ke stažení. |
| 5 | Vedení školy | /vedeni-skoly/ | Zaměstnanci | Ředitel školy, zástupkyně ředitele, hospodářka školy a vedoucí školní družiny. |
| 6 | Pedagogický sbor | /pedagogicky-sbor/ | Zaměstnanci | Pedagogický sbor ve školním roce 2026/27: třídní učitelé, další vyučující, asistenti pedagoga a vychovatelky školní družiny. |
| 7 | Školní rok | /skolni-rok/ | Info pro rodiče | Organizace školního roku 2026/27, plán třídních schůzek a rozpis zvonění. |
| 8 | Školní družina | /druzina/ | Info pro rodiče | Provoz denně od 6.30 do 17.30 hodin, přihlašování, úplata a rozdělení do oddělení. |
| 9 | Zájmové kroužky | /krouzky/ | Info pro rodiče | Přehled kroužků ve školním roce 2026/2027 – dny, časy a termíny zahájení. |
| 10 | Školní jídelna | /jidelna/ | Info pro rodiče | Ceny obědů, placení, odhlašování stravy a jídelníček v aplikaci strava.cz. |
| 11 | Časté dotazy | /caste-dotazy/ | Info pro rodiče | Rychlé odpovědi na otázky ke školnímu roku, družině, obědům a kroužkům. |
| 12 | Dokumenty ke stažení | /dokumenty/ | žádná (bez bočního menu) | Školní řád, řády družiny a jídelny, kritéria přijetí a formuláře žádostí ve formátu PDF. |
| 13 | Fotogalerie | /fotogalerie/ | žádná (bez bočního menu) | Fotografie ze školních akcí zveřejňujeme na Rajčeti a na Facebooku školy. |

Původní „Popis pro vyhledávače“ stránky Stížnosti: `Vyřizování stížností na ZŠ Podbělohorská a sazebník úhrad za poskytování informací – dokumenty ke stažení.`
Původní Obrázek v záhlaví stránky Fotogalerie: `https://images.unsplash.com/photo-1510127034890-ba27508e9f1c?auto=format&fit=crop&w=1800&q=60`

## Kroky

### 1. Přihlášení a kolekce Stránky (panel A)
1.1 `http://localhost:8082/admin/` → „Přihlásit“ → klikni „Stránky“. Popis „Podstránky webu. Nové stránky přidává správce webu (je potřeba je zařadit do menu).“ Seznam **13 položek** v pořadí z tabulky. **Není** tlačítko pro novou stránku. **[foto]**

### 2. Každá ze 13 stránek: otevřít, zkontrolovat editor, připsat značku do Perexu, ověřit, vrátit
Pro **každou stránku 1–13** (po jedné, v pořadí):
2.1 Otevři ji v CMS. Ověř, že editor ukazuje pole **Nadpis** (= H1 stránky), **Popis pro vyhledávače**, **Perex pod nadpisem** (= text z tabulky), **Obrázek v záhlaví** (náhled současné fotky), **Obsah** (editor v režimu Markdown/zdroj – je vidět HTML značky jako `<h2>`, `<table>`, `<details>`). Skrytá pole (Šablona, Sekce menu, Adresa stránky) se nezobrazují. Vpravo je **náhled**: nadpis a obsah ve stylu webu (tabulky, karty, rámečky; na Častých dotazech zavřené otázky). Žádné tlačítko „Smazat“. **[foto]** editoru stránek 1, 10, 11.
2.2 Na konec Perexu připiš ` [TEST-09]` → Zveřejnit.
2.3 Panel B (F5 po ~5 s): na stránce je pod H1 perex končící „[TEST-09]“. Zkontroluj, že stránka **jinak zůstala stejná**: stejná adresa, drobečky se sekcí, boční menu (u 1–11; u 12–13 žádné), obsah se vykresluje jako dřív (tabulky, karty, rozbalovací otázky fungují – **nikde se neobjevily syrové HTML značky** typu `<div class=…>` jako text ani šedé bloky „kódu“). Posuň až dolů. Pokud stránka po uložení zmizela (404) nebo ztratila boční menu/drobečky, FAIL **Kritická** (uložení z CMS poškodilo skrytá pole).
2.4 Panel A: z Perexu odstraň ` [TEST-09]` (text přesně jako v tabulce) → Zveřejnit → panel B: perex je původní.
Výsledek zapiš jako 1 řádek na stránku (editor OK, náhled OK, změna vidět, struktura zachována, obnoveno).

### 3. Hloubkový test polí – stránka Stížnosti (panel A ↔ B)
3.1 **Nadpis** → `Stížnosti [TEST-09]` → Zveřejnit. Web /stiznosti/: H1 „Stížnosti [TEST-09]“, poslední položka drobečků totéž, titulek panelu „Stížnosti [TEST-09] – ZŠ Podbělohorská“. V hlavním menu a v bočním menu zůstává „Stížnosti“ (menu se spravuje v Nastavení → Menu – zapiš jako postřeh, zda je to pro redaktora pochopitelné). **[foto]**
3.2 **Popis pro vyhledávače**: připiš ` [TEST-09]` → Zveřejnit. Web: otevři `view-source:http://localhost:8082/stiznosti/` a **očima** (Ctrl+F „TEST-09“) ověř `<meta name="description" content="… [TEST-09]">`. (Toto je jediné povolené použití zdrojového kódu.)
3.3 **Obsah** (zdrojový/Markdown režim): na úplný konec přidej prázdný řádek a pak `<p>[TEST-09] HTML odstavec</p>`, prázdný řádek a `**[TEST-09] tučný text** a [odkaz na kontakty](/kontakty/)`. Zveřejnit. Web: na konci obsahu dva nové odstavce – první obyčejný, druhý s tučným textem a odkazem → klikni → /kontakty/. Zpět. Zbytek stránky (2 PDF, rámeček) beze změny. **[foto]**
3.4 **Přepnutí režimu editoru**: v poli Obsah přepni na formátovaný text („Rich text“). Zapiš, jak se HTML obsah zobrazí (zachová se seznam dokumentů a rámeček?). **Neukládej.** Přepni zpět do zdrojového režimu a zkontroluj, zda je HTML stejné jako před přepnutím. Pokud se obsah změnil (zmizely třídy, `<div>` apod.), zapiš FAIL Vysoká „přepnutí režimu poškodí HTML“ a **odejdi bez uložení** (zahodit změny), pak stránku znovu otevři.
3.5 **Validace**: vymaž Nadpis → Zveřejnit → CMS nedovolí uložit (povinné pole). Vrať nadpis.
3.6 **Obnovení Stížností**: Nadpis `Stížnosti`, Popis přesně původní (viz výše), z Obsahu odstraň oba přidané odstavce. Zveřejnit. Web: H1 „Stížnosti“, titulek panelu, obsah bez [TEST-09]; `view-source:` ověř původní description.

### 4. Obrázek v záhlaví – stránka Fotogalerie (panel A ↔ B)
4.1 Otevři Fotogalerie → pole Obrázek v záhlaví → vybrat/nahrát nový → v knihovně médií „Nahrát“ → soubor `C:\Users\david\Desktop\projects\skola-web\testy\e2e\assets\test-09-hlavicka.png` → vybrat. Zveřejnit. Web /fotogalerie/: tmavý pruh hlavičky stránky má v pozadí **modré pruhy** místo fotky, text (drobečky, H1, perex) čitelný. **[foto]**
   - Náhradní cesta, pokud nejde obsloužit dialog výběru souboru: BLOCKED a použij vložení z URL s adresou `https://images.unsplash.com/photo-1545048702-79362596cdc9?auto=format&fit=crop&w=1800&q=60` (na webu pak jiná fotka).
4.2 Odstraň obrázek (tlačítko pro odebrání obrázku v poli) → Zveřejnit. Web: hlavička stránky použije výchozí fotku webu (budova školy – stejná jako v hero na úvodní stránce), text stále čitelný. Žádná prázdná/rozbitá plocha. **[foto]**
4.3 **Obnovení**: do pole vlož původní adresu (viz výše) přes vložení z URL → Zveřejnit. Web: původní fotka. Pokud CMS neumožní vložit URL, zapiš BLOCKED a uveď to v sekci Obnovení (správce vrátí ručně).
4.4 Média: smaž `test-09-hlavicka.png` z knihovny médií (jen tento soubor).

### 5. Obsah se složitými komponentami (panel A ↔ B)
5.1 **Zájmové kroužky**: ve zdrojovém režimu najdi buňku `Šachový kroužek` a změň na `Šachový kroužek [TEST-09]`. Zveřejnit. Web /krouzky/: v tabulce (řádek Úterý, Šachová škola) je text s [TEST-09], tabulka má stále 14 řádků a stejné sloupce. Vrať text, Zveřejnit, ověř.
5.2 **Časté dotazy**: změň text otázky `Kde najdu jídelníček?` na `Kde najdu jídelníček? [TEST-09]`. Zveřejnit. Web /caste-dotazy/: otázka 12 má nový text, jde rozbalit, odkaz uvnitř funguje; ostatních 13 otázek beze změny. V náhledu CMS (vpravo) otázku také rozbal. Vrať text, Zveřejnit, ověř.
5.3 **Kontakty**: v tabulce Telefony změň u „Ředitel“ zobrazený text `774 873 763` na `774 873 763 [TEST-09]` (ponech odkaz tel:). Zveřejnit. Web: v tabulce text s [TEST-09], odkaz (najetím) stále `tel:+420774873763`. Vrať, Zveřejnit, ověř. Poznámka: telefony v hlavičce/patičce se mění v Nastavení, ne zde – zapiš postřeh, že telefon ředitele je na webu na více místech, které se upravují odděleně.

### 6. Náhled a ovládání editoru (panel A)
6.1 Na stránce Školní jídelna vypni a zapni náhled (ikona oka / „Přepnout náhled“) – náhled zmizí a vrátí se. Při posouvání editoru se posouvá i náhled (synchronizace) – zapiš.
6.2 Proveď změnu v Perexu a bez uložení odejdi → CMS varuje před ztrátou změn; odejdi bez uložení. Ověř, že se nic neuložilo.

### 7. Závěrečná kontrola a obnovení
7.1 Projdi na webu všech 13 stránek (stačí horní část + rychlé posunutí dolů): žádné „[TEST-09]“, perexy a nadpisy jako v tabulce, boční menu u stránek 1–11, fotka v záhlaví Fotogalerie původní.
7.2 Odhlas se z CMS (ikona uživatele → „Odhlásit“).
7.3 Sekce „Obnovení“ ve výsledcích: seznam všech změn a potvrzení vrácení; co vrátit nešlo.

## Formát výsledků

Výsledek ulož jako Markdown do souboru **`C:\Users\david\Desktop\projects\skola-web\testy\e2e\vysledky\scenar-09.md`** (pokud nemůžeš zapisovat soubory, vypiš celý výsledek jako poslední zprávu). Struktura:

```markdown
# Výsledky – Scénář 09: CMS: Stránky (všech 13 podstránek, pole, náhled, obrázek v záhlaví, obsah HTML)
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
| S09-01 | Střední | /kontakty/ | 375×812 | … | … | … |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
## Poznámky a návrhy (UX postřehy, které nejsou chybou)
```

Závažnost: **Kritická** = stránka nefunguje / nejde se dostat k obsahu / ztráta dat v CMS; **Vysoká** = chybný nebo chybějící obsah, nefunkční odkaz, rozbité rozložení, změna z CMS se neprojeví; **Střední** = zjevná vizuální vada (překryv, useknutý text, vodorovný posuvník), nekonzistence; **Nízká** = kosmetika, drobný překlep, UX návrh.

Každý řádek tabulky kroků musí mít konkrétně vyplněnou „Skutečnost“ (co jsi viděl), ne jen „jak očekáváno“.
