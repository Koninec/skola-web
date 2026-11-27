# Scénář 08 – CMS: Aktuality (vytvořit, upravit, obrázek, náhled, smazat) + Archiv starších aktualit + obecné funkce CMS

> Tento text je kompletní zadání. Vlož ho do nové session (Claude Sonnet) s přístupem k prohlížeči. Nemáš žádný další kontext – vše potřebné je zde.

## Cíl
Ověřit, že redaktor v administraci (Decap CMS 3, české rozhraní) zvládne **celý životní cyklus aktuality** – vytvoření, úpravu všech polí, nahrání obrázku, náhled, změnu data (přesun mezi školními roky a z/na úvodní stránku), smazání – a **úpravy archivu starších aktualit**, a že se **každá změna z CMS projeví na webu**. Zároveň otestovat obecné funkce CMS: přihlášení/odhlášení, seznam, hledání, řazení, seskupení, knihovna médií, validace povinných polí. Nakonec vše vrátit do původního stavu.

## Testovací značka a soubory
- Značka: **`[TEST-08]`** – musí být v každém textu, který vytvoříš.
- Tento scénář smí měnit jen: **nový** soubor článku v `cms-static/src/aktuality/` (vznikne z nadpisu „[TEST-08] …“), soubor `cms-static/src/_data/archiv.json` (Nastavení → „Archiv starších aktualit“) a nahraný obrázek `test-08-obrazek.png` v knihovně médií. **Nesahej** na existující články, Stránky, ani na ostatní položky Nastavení (patří scénářům 09 a 10, které běží souběžně).
- Testovací obrázek: `C:\Users\david\Desktop\projects\skola-web\testy\e2e\assets\test-08-obrazek.png` (oranžovo-žluté šikmé pruhy, 800×450).

## Předpoklady
- Web: `http://localhost:8082` (`npm start` v `cms-static`). Administrace: `http://localhost:8082/admin/`. Lokální proxy CMS musí běžet (`npm run cms` v `cms-static`, port 8081).
- Prohlížeč: Chrome (Claude in Chrome) nebo vestavěný prohlížeč. Měj otevřené **dva panely**: A = administrace, B = web.
- Viewport: **1440×900** (krok 11 navíc 375×812).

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


## Kroky

### 0. Výchozí stav webu (panel B, 1440×900)
0.1 Otevři `http://localhost:8082/`. Zapiš nadpisy 5 karet v sekci Aktuality (očekáváno: Vánoční dílny · Den otevřených dveří · Co nás čeká v listopadu? · Halloweenská stezka v ŠD · Podbělohorská olympiáda). **[foto]**
0.2 Otevři `/aktuality/`: zapiš počet článků v H2 „Školní rok 2026/2027“ (5), „2025/2026“ (20), „2024/2025“ (1) a v archivu nadpis „Starší aktuality“, úvodní větu „Přehled starších článků ze školních let 2015/2016 až 2024/2025.“, poslední archivní rok „Školní rok 2015/2016“ (15 položek, poslední „5. 2. 2016 Velikonoční keramická dílna v DDM“), nadpis „Odkazy na dokumenty ve starších aktualitách“ (7 položek). **[foto]** konce stránky.

### 1. Přihlášení a přehled CMS (panel A)
1.1 Otevři `http://localhost:8082/admin/`. **Očekáváno:** přihlašovací obrazovka s tlačítkem „Přihlásit“ (lokálně bez hesla), titulek panelu „Správa obsahu – ZŠ Podbělohorská“. **[foto]**
1.2 Klikni „Přihlásit“ → hlavní obrazovka CMS. Vlevo 3 kolekce: **Aktuality**, **Stránky**, **Nastavení**. Nahoře přepínač Obsah / Média (nebo obdobné popisky – zapiš). **[foto]**
1.3 Klikni „Aktuality“: popis „Novinky a pozvánky. Pět nejnovějších se automaticky zobrazí na úvodní stránce.“, tlačítko „Nová Aktualita“, seznam 26 článků; každý řádek ve tvaru „<nadpis> – D. M. YYYY“ (např. „Vánoční dílny – 15. 12. 2026“).
1.4 Řazení: „Seřadit podle“ → „Datum“ (sestupně i vzestupně) → první je „Vánoční dílny – 15. 12. 2026“, resp. „Výsledky voleb do školské rady… – 17. 7. 2025“. Pak „Nadpis“ → abecedně. Zapiš, zda se volba po obnovení stránky (F5) zapamatuje.
1.5 Seskupení: „Seskupit podle“ → „Rok“ → skupiny 2026 a 2025 (počty 17 a 9 – podle kalendářního roku data, ne školního roku). Zruš seskupení.
1.6 Přepni zobrazení seznam ↔ mřížka (ikony vpravo nahoře) – obě fungují.
1.7 Hledání: do pole hledání nahoře napiš „Mlsalce“ → najde „Divadýlko z pytlíčku „O princezně Mlsalce“ v ŠD – 9. 3. 2026“. Vymaž hledání.
1.8 Otevři existující článek „Vánoční dílny“ (jen čtení!): editor ukazuje pole Nadpis („Vánoční dílny“), Datum (15. 12. 2026), Vlastní text data (prázdné), Obrázek (prázdné), Popis obrázku („Ilustrační obrázek – vánoční dílny“), Perex, Karta – kratší nadpis (prázdné), Karta – text data („úterý 15. 12. 2026“), Karta – doplněk („, 16.00–19.00, hlavní budova školy“), Text článku (s tučnými „Kdy? / V kolik? / Kde?“). Vpravo náhled se stylem webu (nadpis + text). Nic neměň, odejdi tlačítkem Zpět/„←“ – **nesmí** se objevit varování o neuložených změnách. **[foto]**

### 2. Vytvoření aktuality (panel A)
2.1 „Nová Aktualita“. Nic nevyplňuj a klikni „Zveřejnit“ → CMS nedovolí uložit a označí povinná pole (Nadpis, Datum, Text článku) chybou. **[foto]**
2.2 Vyplň:
   - Nadpis: `[TEST-08] Testovací aktualita`
   - Datum: přes výběr data (kalendář) zvol **10. 1. 2027**
   - Perex: `[TEST-08] Perex testovací aktuality pro kartu na úvodní stránce.`
   - Text článku (v režimu formátovaného textu použij tlačítka editoru): odstavec `[TEST-08] První odstavec s tučným slovem.` (slovo „tučným“ označ a dej Tučné), nadpis úrovně 2 `Mezititulek [TEST-08]`, odrážkový seznam se 2 položkami `jedna`, `dva`, odstavec `Odkaz na kontakty` kde slova „kontakty“ jsou odkaz na `/kontakty/`.
   - Ostatní pole nech prázdná.
   Náhled vpravo se průběžně aktualizuje (nadpis, tučné, mezititulek, seznam, odkaz). **[foto]**
2.3 „Zveřejnit“ → „Zveřejnit nyní“. Očekáváno: potvrzení o uložení, adresa v administraci obsahuje `test-08-testovaci-aktualita`, v seznamu Aktualit je nová položka „[TEST-08] Testovací aktualita – 10. 1. 2027“.
2.4 Pokud editor nabízí odkaz „Zobrazit na webu“ / „Náhled“ (vpravo nahoře), klikni → zapiš kam vede (očekáváno `http://localhost:8082/aktuality/test-08-testovaci-aktualita/`).

### 3. Ověření nové aktuality na webu (panel B, F5 po ~5 s)
3.1 `http://localhost:8082/aktuality/test-08-testovaci-aktualita/`: titulek panelu „[TEST-08] Testovací aktualita – ZŠ Podbělohorská“, drobečky „Úvod › Aktuality › [TEST-08] Testovací aktualita“, H1, datum „10. 1. 2027“, text s tučným slovem, mezititulek, seznam 2 odrážek, odkaz „kontakty“ → klikni → /kontakty/. Zpět. Posuň až dolů. **[foto]**
3.2 `/aktuality/`: článek je **první** pod H2 „Školní rok 2026/2027“ (nyní 6 článků), celý text zobrazený. Boční menu beze změny.
3.3 `/` (úvod): **první velká karta** je „[TEST-08] Testovací aktualita“, datum „10. 1. 2027“, text = perex; karta „Podbělohorská olympiáda“ zmizela (stále 5 karet). Karta má ilustrační fotku (žádný obrázek zatím nemá). Klik na kartu → článek. **[foto]**

### 4. Úprava polí karty a vlastního data (panel A → B)
4.1 Otevři „[TEST-08] Testovací aktualita“, vyplň: Karta – kratší nadpis `[TEST-08] Karta`; Karta – text data `neděle 10. 1. 2027`; Karta – doplněk `, 10.00–12.00, tělocvična`; Vlastní text data `leden 2027 [TEST-08]`. Zveřejnit.
4.2 Web `/`: první karta má nadpis „[TEST-08] Karta“ a řádek data „neděle 10. 1. 2027, 10.00–12.00, tělocvična“. Článek i výpis `/aktuality/` ukazují datum „leden 2027 [TEST-08]“, H1 zůstává „[TEST-08] Testovací aktualita“. **[foto]**

### 5. Obrázek a knihovna médií (panel A → B)
5.1 V článku klikni na pole Obrázek → „Vybrat obrázek“ (otevře se knihovna médií) → „Nahrát“ → vyber soubor `C:\Users\david\Desktop\projects\skola-web\testy\e2e\assets\test-08-obrazek.png` → obrázek se objeví v knihovně → vyber ho a potvrď („Vybrat“). Pole ukazuje náhled pruhů. Popis obrázku: `[TEST-08] Oranžovo-žluté pruhy`. Zveřejnit. **[foto]**
   - Náhradní cesta, pokud nástroj neumí obsloužit systémový dialog výběru souboru: krok označ **BLOCKED**, v poli Obrázek použij vložení z URL (např. „Vložit z URL“) s adresou `https://www.podbelohorska.cz/pic/logo_2026.png` a pokračuj (v dalších krocích pak čekej logo místo pruhů).
5.2 Web: stránka článku – pod datem obrázek pruhů (načtený, nepřetéká šířku textu). `/` – první karta má místo ilustrační fotky pruhy. `/aktuality/` – článek s obrázkem. Přímá adresa `http://localhost:8082/assets/uploads/test-08-obrazek.png` zobrazí obrázek. **[foto]**
5.3 Panel A: nahoře „Média“ → knihovna obsahuje `test-08-obrazek.png`; vyzkoušej hledání v médiích („test-08“). Nic jiného nemaž.

### 6. Změna data – přesun mezi školními roky (panel A → B)
6.1 V článku změň Datum na **15. 10. 2025** (kalendářem). Zveřejnit.
6.2 Web `/aktuality/`: článek už není v „Školní rok 2026/2027“ (zpět 5 článků), je ve „Školní rok 2025/2026“ (21 článků) seřazený podle data – mezi „Divadýlko z pytlíčku „Jiřinčina vánočka“ – 4. 11. 2025 – ŠD“ (nad ním) a „Podbělohorská olympiáda – 1. 10. 2025“ (pod ním). Datum se stále zobrazuje jako „leden 2027 [TEST-08]“ (vlastní text data má přednost – zapiš jako postřeh).
6.3 Web `/`: karta [TEST-08] zmizela, vrátila se „Podbělohorská olympiáda“ (5 karet jako v kroku 0.1).

### 7. Duplicitní adresa a neuložené změny (panel A)
7.1 „Nová Aktualita“ s nadpisem přesně `[TEST-08] Testovací aktualita`, libovolné datum a text `[TEST-08] duplicita`. Zveřejnit → očekáváno: CMS ohlásí, že záznam se stejnou cestou už existuje, a **nepřepíše** původní článek. Pokud by uložil pod jinou adresou (např. `…-1`), zapiš adresu a tento duplicitní článek v kroku 9 také smaž. Ověř na webu, že původní článek má stále obrázek a perex z kroků 4–5.
7.2 Otevři „[TEST-08] Testovací aktualita“, připiš do Perexu ` neuloženo`, a bez uložení klikni zpět na seznam → CMS musí varovat před ztrátou neuložených změn. Potvrď odchod bez uložení (pokud nástroj systémový dialog neumí obsloužit, krok BLOCKED). Ověř, že se změna neuložila (na webu ani po F5 v CMS není „neuloženo“).

### 8. Archiv starších aktualit (panel A → B) – Nastavení → „Archiv starších aktualit“
8.1 Otevři Nastavení: seznam 5 položek (Kontakty a údaje školy · Menu · Nejbližší termíny (úvodní stránka) · Úvodní stránka – texty · Archiv starších aktualit). Nastavení nemá tlačítko pro nový záznam ani mazání. Otevři **jen** „Archiv starších aktualit“. Pole: Nadpis, Úvodní text, Školní roky (10 položek se souhrnem „Školní rok 2024/2025“ …), Nadpis seznamu dokumentů, Dokumenty (7 položek se souhrnem „PDF Usnesení RMČ…“). Zapiš původní hodnoty měněných polí.
8.2 Nadpis → `Starší aktuality [TEST-08]`; na konec Úvodního textu připiš ` [TEST-08]`. Zveřejnit. Web `/aktuality/`: H2 „Starší aktuality [TEST-08]“, úvodní věta s „[TEST-08]“; v bočním menu (desktop) položka „Starší aktuality [TEST-08]“; totéž v bočním menu libovolného článku. **[foto]**
8.3 Rozbal rok „Školní rok 2015/2016“ → v jeho Položkách „Přidat“ položku: Datum (text) `1. 1. 2016 [TEST-08]`, Datum strojově `2016-01-01`, Text `[TEST-08] položka s <a href="/kontakty/">odkazem</a>`. Přidej druhou položku s **prázdným** datem a textem `[TEST-08] položka bez data`. Zveřejnit. Web: na konci seznamu 2015/2016 dvě nové položky; první s tučným datem a funkčním odkazem „odkazem“ → /kontakty/ (klikni, Zpět); druhá s šedým „bez data“.
8.4 Ve Školních rocích „Přidat“ nový rok: Kotva `rok-test-08`, Nadpis `Školní rok TEST-08`, jedna položka s textem `[TEST-08] položka nového roku`. Zveřejnit. Web: na konci archivu H3 „Školní rok TEST-08“ s položkou; v bočním menu pod „Starší aktuality [TEST-08]“ nová vnořená položka „TEST-08“ → klik → sjede na ten nadpis. **[foto]**
8.5 Přesuň nový rok tažením (úchyt položky seznamu) na **první** místo. Zveřejnit. Web: „Školní rok TEST-08“ je první archivní rok, ve vnořeném bočním menu první.
8.6 Nadpis seznamu dokumentů: připiš ` [TEST-08]`. V Dokumentech „Přidat“: Odkaz `https://www.podbelohorska.cz/ke-stazeni/skolni-rad.pdf`, Štítek `PDF`, Název `[TEST-08] Školní řád (test)`, Poznámka `test`. Zveřejnit. Web: na konci stránky upravený nadpis a 8. položka se štítkem PDF a šedou poznámkou „test“; odkaz otevře PDF.
8.7 Validace: přidej další dokument s prázdným Názvem a Odkazem → Zveřejnit → CMS označí povinná pole a neuloží. Tento prázdný dokument odstraň (ikona koše/„Odstranit“ u položky).
8.8 Sbalení/rozbalení položek seznamu (šipka u položky) funguje; souhrn sbalené položky ukazuje datum + text.

### 9. Obnovení (povinné) – smazání a vrácení všeho
9.1 Archiv: odstraň rok „Školní rok TEST-08“, obě přidané položky v roce 2015/2016 a dokument „[TEST-08] Školní řád (test)“; Nadpis vrať na `Starší aktuality`, z Úvodního textu i Nadpisu seznamu dokumentů odstraň ` [TEST-08]` (přesně původní text). Zveřejnit. Web `/aktuality/`: stav jako v kroku 0.2 (10 let, 2015/2016 má 15 položek, 7 dokumentů, žádné „[TEST-08]“). **[foto]**
9.2 Aktualita: otevři „[TEST-08] Testovací aktualita“ → „Smazat zveřejněný záznam“ (nebo obdobné) → potvrď. Totéž pro případný duplicitní článek z kroku 7.1. Seznam Aktualit má opět 26 položek.
9.3 Web (F5): `/aktuality/test-08-testovaci-aktualita/` → **stránka nenalezena (404)**. Pokud se stránka stále zobrazuje i po 30 s a F5, zapiš FAIL Střední „smazaný článek dev server dál servíruje (zastaralý výstup v _site) – ověřit čistým `npm run build`“. `/aktuality/` bez [TEST-08] (2025/2026 = 20 článků), `/` – 5 původních karet.
9.4 Média: v knihovně médií označ `test-08-obrazek.png` → smazat → potvrď. `http://localhost:8082/assets/uploads/test-08-obrazek.png` → nenalezeno (nebo zapiš, že se zobrazuje dál).

### 10. Odhlášení
10.1 Vpravo nahoře v CMS (ikona uživatele) → „Odhlásit“ → přihlašovací obrazovka s „Přihlásit“.

### 11. Administrace na mobilu (375×812) – jen pohled
11.1 Nastav 375×812, F5 na `/admin/`, přihlas se. Otevři Aktuality a jeden článek (bez úprav). Zapiš, zda je CMS na telefonu použitelné (čitelné, ovladatelné, editor a náhled). Nepoužitelnost zapiš jako postřeh (Nízká), ne jako FAIL. Odhlas se, vrať viewport na desktop.

### 12. Sekce „Obnovení“ ve výsledcích
Vypiš, co jsi vrátil, a potvrzení z webu (archiv = výchozí stav, testovací článek 404, obrázek smazán). Pokud něco vrátit nešlo, napiš přesně co a proč – správce to pak vrátí ručně.

## Formát výsledků

Výsledek ulož jako Markdown do souboru **`C:\Users\david\Desktop\projects\skola-web\testy\e2e\vysledky\scenar-08.md`** (pokud nemůžeš zapisovat soubory, vypiš celý výsledek jako poslední zprávu). Struktura:

```markdown
# Výsledky – Scénář 08: CMS: Aktuality (vytvořit, upravit, obrázek, náhled, smazat) + Archiv starších aktualit + obecné funkce CMS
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
| S08-01 | Střední | /kontakty/ | 375×812 | … | … | … |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
## Poznámky a návrhy (UX postřehy, které nejsou chybou)
```

Závažnost: **Kritická** = stránka nefunguje / nejde se dostat k obsahu / ztráta dat v CMS; **Vysoká** = chybný nebo chybějící obsah, nefunkční odkaz, rozbité rozložení, změna z CMS se neprojeví; **Střední** = zjevná vizuální vada (překryv, useknutý text, vodorovný posuvník), nekonzistence; **Nízká** = kosmetika, drobný překlep, UX návrh.

Každý řádek tabulky kroků musí mít konkrétně vyplněnou „Skutečnost“ (co jsi viděl), ne jen „jak očekáváno“.
