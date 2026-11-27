# Scénář 07 – Přístupnost a ovládání jen klávesnicí, neexistující adresy, historie prohlížeče, smoke test staré statické verze

> Tento text je kompletní zadání. Vlož ho do nové session (Claude Sonnet) s přístupem k prohlížeči. Nemáš žádný další kontext – vše potřebné je zde.

## Cíl
1. Ověřit, že web jde **ovládat pouze klávesnicí** (Tab, Shift+Tab, Enter, mezerník, Escape, šipky) na desktopu, tabletu i mobilu – odkaz „Přeskočit na obsah“, hlavní menu a podmenu, hamburger, rozbalovací otázky, mapa, štítky, karty – a že fokus je vždy vidět.
2. Vizuálně posoudit čitelnost a kontrast, chování při zvětšení (reflow) a strukturu stránek.
3. Ověřit **neexistující a nestandardní adresy** (404, adresy bez lomítka, velká písmena, `index.html`).
4. Ověřit historii prohlížeče (Zpět/Vpřed) a kotvy.
5. Krátký **smoke test staré statické HTML verze** na `http://localhost:8080` (prototyp – jen základní funkčnost).

## Předpoklady
- Web běží na `http://localhost:8082`. Stará verze na `http://localhost:8080` (spuštěná z kořene repozitáře, např. `python -m http.server 8080`); pokud neběží, část 8 označ BLOCKED.
- Prohlížeč: Chrome (Claude in Chrome) nebo vestavěný prohlížeč, vlastní okno / panel.
- Viewporty: **1440×900**, **768×1024**, **375×812**, **640×800** (simulace zvětšení 200 % na 1280 px). Pod 768 px po změně F5.
- V částech 1–4 **nepoužívej myš** k aktivaci prvků – jen klávesy (myší smíš jen kliknout do prázdného místa stránky na začátku, aby měla stránka fokus, a pořizovat screenshoty). Klávesy posílej jednotlivě a po každém Tab udělej screenshot (nebo aspoň po každých několika), aby bylo vidět, kde je fokus.

## Pravidla pro testera (platí pro celý scénář)

1. **Testuješ jako člověk.** Prohlížeč ovládej jen fyzicky: klikání, posouvání kolečkem / scroll, psaní, klávesy, změna velikosti okna. **Nepoužívej** JavaScript (konzole, `javascript_tool`), čtení DOM / stromu přístupnosti (`read_page`, `find`, `get_page_text`) ani síťové logy k „ověření“ něčeho, co jsi neviděl na obrazovce. Text ověřuj na screenshotu (případně přiblížením / zoomem výřezu). Co nevidíš, nemůžeš označit OK.
   - Povoleno: vyhledávání na stránce Ctrl+F, najetí myší a čtení cíle odkazu ve stavovém řádku vlevo dole, pravé tlačítko → „Kopírovat adresu odkazu“, adresní řádek, tlačítka Zpět/Vpřed. `view-source:` jen v krocích, kde je to výslovně uvedeno.
2. **Každou stránku ve svém rozsahu posuň až úplně dolů** – po obrazovkách (Page Down / kolečko), ne skokem na konec – až k řádku „© ZŠ Podbělohorská · Ilustrační fotografie: Unsplash“. Na každé obrazovce udělej vizuální kontrolu (bod 6).
3. **Klikni na každý odkaz ve svém rozsahu** (výčty jsou v krocích). Po kliknutí ověř cíl (adresní řádek + nadpis H1 / správný úsek stránky) a vrať se tlačítkem Zpět. Ověř, že Zpět vrátí stránku na původní místo.
   - **Externí odkazy a PDF** (mimo `localhost`): jen ověř, že se otevřou (stránka nebo PDF se načte, nejde o chybu 404/500) a že vedou na očekávanou adresu. Dál je netestuj.
   - **`mailto:` a `tel:`**: nic neodesílej a nevolej. Najeď myší a přečti cíl ve stavovém řádku (např. `tel:+420774115292`), případně klikni a dialog systémové aplikace zavři (Zrušit). Ověř, že číslo / adresa v odkazu odpovídá zobrazenému textu.
4. **Nic neměň.** Tento scénář je jen pro čtení – žádné úpravy souborů, žádné přihlašování do CMS. Jediný soubor, který vytvoříš, je soubor s výsledky (viz „Formát výsledků“ na konci).
5. **Souběh s jinými testery.** Současně běží další testovací sezení. Scénáře 08–10 dočasně mění obsah přes CMS a vše značí `[TEST-08]`, `[TEST-09]` nebo `[TEST-10]` (testovací článek, text v perexu stránky, položka menu, termín, text v patičce…). Pokud takový obsah uvidíš: **není to FAIL**, zapiš ho do sekce „Souběh“ a ostatní hodnoť, jako by tam nebyl (např. počty karet se posunou o testovací položku). Stránka se také může sama obnovit (dev server ji po změně z CMS znovu načte) – pokračuj, kde jsi skončil. Pokud se ti zdá, že souběžná změna znemožnila krok (např. dočasně zmizelo boční menu a v menu je `[TEST-10]`), počkej 2–3 minuty a krok zopakuj.
6. **Vizuální kontrola na každé obrazovce:** nic se nepřekrývá (ani s lepivou hlavičkou), text není useknutý ani nepřetéká z rámečku, čitelný kontrast (žádný šedý text na šedém, bílý na světlém), všechny obrázky načtené (žádné rozbité ikonky ani prázdné plochy tam, kde má být fotka), rozumné a konzistentní mezery, **celá stránka nemá vodorovný posuvník** (vodorovný posun uvnitř rámečku tabulky nebo pruhu „štítků“ je záměr – zapiš, zda funguje).
7. **Viewport:** nastav přesně uvedenou velikost (nástroj pro změnu velikosti okna / emulaci zařízení). Po každé změně udělej screenshot. Na konci scénáře vrať okno na desktop.
8. **Známý stav obsahu:** ve složce aktualit může být zapomenutý testovací článek s nadpisem „TEST“ (datum 27. 11. 2026, adresa `/aktuality/test/`, na úvodní stránce by se objevil jako karta „TEST“ s datem „TESTTEST“). Pokud ho uvidíš, zapiš ho **jednou** jako chybu „zapomenutý testovací obsah na webu“ (závažnost Vysoká) a očekávané počty uprav o +1 (např. školní rok 2026/2027 má pak 6 článků, karta „Podbělohorská olympiáda“ z úvodní stránky vypadne).
9. Když krok nejde provést (nástroj to neumí, server neběží), označ ho **BLOCKED** s důvodem a pokračuj dalším krokem. Pokud neběží `http://localhost:8082`, ukonči test a napiš to do reportu.
10. Pořiď screenshot u každého FAIL a u kroků označených **[foto]**; v reportu u kroku krátce popiš, co je na screenshotu.

## Referenční popis společných prvků (hlavička, menu, patička)

Platí pro každou stránku webu `http://localhost:8082`.

**Hlavička** (lepivá – při posouvání zůstává nahoře):
- Vlevo logo školy (lvíček s tužkou), odkaz na `/`. Od šířky 768 px vedle loga svislá linka a podtitul „Základní škola Praha 5 - Smíchov“ (pod 768 px podtitul skrytý).
- Od 768 px vpravo tři řádky kontaktů: „Podbělohorská 26/720, Praha 5“ (text), „774 115 292“ (odkaz `tel:+420774115292`), „reditelna@podbelohorska.cz“ (odkaz `mailto:reditelna@podbelohorska.cz`). Pod 768 px skryté.
- Tlačítko „EduPage“ → `https://portal.edupage.org`.
- Pod 768 px čtvercové tlačítko „hamburger“ (tři čárky); menu je skryté, dokud ho neotevřeš. Od 768 px hamburger není a menu je vodorovný pruh.

**Hlavní menu** (6 položek, v tomto pořadí; položky se šipkou mají podmenu):
| Položka | Cíl | Podmenu (v pořadí) |
|---|---|---|
| Aktuálně | /aktuality/ | – |
| O škole ▾ | /zakladni-informace/ | Kontakty /kontakty/ · Základní informace /zakladni-informace/ · GDPR /gdpr/ · Stížnosti /stiznosti/ |
| Zaměstnanci ▾ | /vedeni-skoly/ | Vedení školy /vedeni-skoly/ · Pedagogický sbor /pedagogicky-sbor/ |
| Info pro rodiče ▾ | /skolni-rok/ | Školní rok /skolni-rok/ · Školní družina /druzina/ · Zájmové kroužky /krouzky/ · Školní jídelna /jidelna/ · Časté dotazy /caste-dotazy/ |
| Dokumenty ke stažení | /dokumenty/ | – |
| Fotogalerie | /fotogalerie/ | – |

- Od 768 px se podmenu otevře po najetí myší (nebo když je v něm fokus z klávesnice) jako bílý rozbalovací panel s oranžovou/akcentovou linkou nahoře; po odjetí myší zmizí.
- Zvýraznění: položka sekce, ve které právě jsi, má akcentovou (barevnou) barvu textu; v rozbaleném podmenu má aktuální stránka světlé podbarvení. Na úvodní stránce není zvýrazněné nic. Na `/aktuality/` i na každém článku je zvýrazněné „Aktuálně“.

**Hlavička podstránky:** tmavý pruh s fotografií v pozadí, drobečková navigace (např. „Úvod › O škole › Kontakty“ – „Úvod“ i název sekce jsou odkazy, poslední položka není odkaz), nadpis H1 a u většiny stránek perex (větší text pod nadpisem).

**Boční menu sekce:** stránky v sekcích O škole / Zaměstnanci / Info pro rodiče mají od 1024 px vlevo sloupec s nadpisem sekce a seznamem jejích stránek (aktuální stránka má podbarvení a svislou akcentovou čárku vlevo; sloupec se při posouvání „lepí“). Pod 1024 px se místo sloupce zobrazí vodorovný pruh „štítků“ (chipů) nad obsahem, nadpis sekce je skrytý, aktuální štítek je tmavý s bílým textem; když se štítky nevejdou, pruh jde posunout do strany. Stránky Dokumenty ke stažení a Fotogalerie boční menu nemají (obsah přes celou šířku).

**Patička** (tmavá; od 1024 px 3 sloupce, 768–1023 px 2 sloupce, pod 768 px 1 sloupec):
- „Menu“: 8 odkazů – Aktuálně /aktuality/ · O škole /zakladni-informace/ · Kontakty /kontakty/ · Zaměstnanci /vedeni-skoly/ · Info pro rodiče /skolni-rok/ · Dokumenty ke stažení /dokumenty/ · Fotogalerie /fotogalerie/ · GDPR /gdpr/.
- „Kontaktujte nás“: „Podbělohorská 26/720“ / „150 00 Praha 5 - Smíchov“; „Ředitel: 774 873 763“ (`tel:+420774873763`); „Kancelář: 774 115 292“ (`tel:+420774115292`); „reditelna@podbelohorska.cz“ (mailto); tlačítko „EduPage“ (https://portal.edupage.org), odkaz „Městská část Praha 5“ (https://www.praha5.cz/stitky/skolstvi/), odkaz „Facebook“ (https://www.facebook.com/profile.php?id=61552289922680).
- „Zvonění“: tabulka 5 řádků – 1. hodina 8:00–8:45 · 2. hodina 8:55–9:40 · 3. hodina 10:00–10:45 · 4. hodina 11:00–11:45 · 5. hodina 11:55–12:40.
- Spodní řádek: „© ZŠ Podbělohorská · Ilustrační fotografie: Unsplash“ (Unsplash = odkaz na https://unsplash.com, otevírá se v novém panelu).

**Titulek panelu prohlížeče:** u podstránek „<Nadpis stránky> – ZŠ Podbělohorská“.


## Kroky

### 1. Klávesnice – úvodní stránka, desktop 1440×900
1.1 Otevři `http://localhost:8082/`, klikni do adresního řádku a Enter (nebo F5), pak stiskni **Tab**. **Očekáváno:** vlevo nahoře se objeví odkaz „Přeskočit na obsah“ (dříve skrytý), je zřetelně vidět. **[foto]**
1.2 Stiskni Enter → stránka přeskočí na hlavní obsah (hero). Další Tab → fokus je na tlačítku „Poznejte naši školu“ (ne na logu/menu). **[foto]**
1.3 F5 a projdi Tabem celou stránku od začátku. Očekávané pořadí: Přeskočit na obsah → logo → telefon 774 115 292 → e-mail → EduPage → Aktuálně → O škole → (podmenu se při fokusu na „O škole“ nebo jeho položky **rozbalí**) Kontakty → Základní informace → GDPR → Stížnosti → Zaměstnanci → Vedení školy → Pedagogický sbor → Info pro rodiče → Školní rok → Školní družina → Zájmové kroužky → Školní jídelna → Časté dotazy → Dokumenty ke stažení → Fotogalerie → Poznejte naši školu → 4 dlaždice → Všechny aktuality → 5 karet aktualit (celá karta dostane rámeček) → Více o škole → Celý školní rok → 4 karty termínů → 3 telefony + e-mail rychlého kontaktu → Všechny kontakty → 8 odkazů patičky → Ředitel tel. → Kancelář tel. → e-mail → EduPage → Městská část Praha 5 → Facebook → Unsplash. Zapiš skutečné pořadí a každé místo, kde **fokus není vidět** (žádný rámeček / podtržení) nebo kde se fokus ztratí pod hlavičkou či mimo obrazovku. **[foto]** fokusu na: podmenu O škole, dlaždici, kartě aktuality, kartě termínu, odkazu v patičce.
1.4 Když fokus opustí podmenu („Stížnosti“ → Tab na „Zaměstnanci“), podmenu „O škole“ se zavře a otevře se „Zaměstnanci“.
1.5 Shift+Tab několikrát zpět → pořadí obrácené, podmenu se zase otevírají.
1.6 Tabem na kartu „Den otevřených dveří“ → Enter → otevře se článek. Alt+← (Zpět) → návrat.
1.7 Tabem na „Poznejte naši školu“ → Enter → sjede na „O škole“; další Tab → „Více o škole“ (fokus pokračuje od cíle kotvy, ne od začátku).

### 2. Klávesnice – podstránky, desktop 1440×900
2.1 /kontakty/: Tab → „Přeskočit na obsah“ → Enter → další Tab skončí v obsahu (drobečky nebo boční menu, ne v hlavním menu). Projdi Tabem boční menu (Kontakty, Základní informace, GDPR, Stížnosti) – fokus viditelný.
2.2 /kontakty/: Tabem dojdi k vložené mapě. Fokus vstoupí do mapy (ovládací prvky +/−), dalším Tabem z mapy **vystoupí** na „Zobrazit na mapě“ (žádná past na klávesnici). Pokud fokus z mapy nejde dostat, FAIL Vysoká.
2.3 /caste-dotazy/: Tabem na první otázku → Enter → odpověď se rozbalí; Enter znovu → sbalí. Mezerník dělá totéž. Tab uvnitř rozbalené odpovědi → fokus na odkaz „Organizace školního roku →“ → Enter → přejde na /skolni-rok/ a sjede na nadpis. Alt+← zpět. Projdi Tabem všech 14 otázek (fokus viditelný na každé). **[foto]**
2.4 /jidelna/: Tabem na „Návod k používání internetové aplikace“ (odkaz v textu) → Enter → stránka sjede k rozbalovací položce; fokus/čtení pokračuje tam. Tab na položku „Nárok na odebírání školních obědů“ → Enter rozbalí.
2.5 /aktuality/: Tabem projdi boční menu „Školní roky“ (14 odkazů) a Enter na „2019/2020“ → sjede na nadpis v archivu.

### 3. Klávesnice – tablet 768×1024
3.1 Úvod: Tab až na „O škole“ → podmenu se otevře (fokus uvnitř), Tab prochází jeho položky, pak se zavře. Totéž „Info pro rodiče“. **[foto]**
3.2 /druzina/: Tabem projdi pruh štítků (5 štítků) – když fokus přejde na štítek mimo viditelnou část pruhu, pruh se sám posune, aby byl štítek vidět. Zapiš.

### 4. Klávesnice – mobil 375×812
4.1 Úvod (F5): Tab → „Přeskočit na obsah“ → Tab → logo → Tab → EduPage → Tab → hamburger (rámeček fokusu viditelný). Odkazy menu nejsou ve fokusu, dokud je menu zavřené (Tab z hamburgeru jde rovnou do obsahu). **[foto]**
4.2 Na hamburgeru Enter → menu se otevře; Tab prochází jeho odkazy (17) shora dolů; Escape → menu se zavře a **fokus se vrátí na hamburger**. **[foto]**
4.3 Mezerník na hamburgeru → otevře; mezerník znovu → zavře.
4.4 Otevři menu klávesou, Tab na „Časté dotazy“ → Enter → na nové stránce je menu zavřené.

### 5. Čitelnost, kontrast, reflow
5.1 1440×900: posuď kontrast na úvodní stránce (text hera přes fotku, šedý text karet aktualit na černé, popisky dlaždic, text v patičce, drobečky na tmavé hlavičce podstránky, „bez data“ v archivu na /aktuality/, štítky PDF). Zapiš každé místo, kde je text obtížně čitelný (Střední). Ověř, že odkazy v textu jsou odlišitelné od běžného textu (barva/podtržení). **[foto]**
5.2 640×800 (odpovídá zvětšení 200 % na monitoru 1280 px): F5, projdi úvod, /pedagogicky-sbor/, /caste-dotazy/, /aktuality/ až dolů – žádný vodorovný posuvník celé stránky, nic se nepřekrývá, všechny funkce dostupné (menu = hamburger). **[foto]**
5.3 `view-source:http://localhost:8082/` – **pouze očima** (Ctrl+F) ověř: `<html lang="cs">`, `<title>`, `<meta name="description" …>`, `alt="Logo školy – lvíče s tužkou"` u loga. Totéž na `view-source:http://localhost:8082/zakladni-informace/` – obrázky EU mají smysluplný `alt` („Spolufinancováno Evropskou unií“, „Plakát povinné publicity EU …“). Zapiš chybějící/prázdné alt.
5.4 Na každé stránce, kterou v tomto scénáři otevřeš, ověř, že je právě jeden H1 (vizuálně největší nadpis) a nadpisy sekcí jsou menší.

### 6. Neexistující a nestandardní adresy (1440×900)
Pro každou adresu zapiš, co se zobrazí. **Očekávaný (zamýšlený) stav:** u neexistující stránky vlastní česká stránka 404 v designu webu (hlavička, menu, patička, text „Stránka nenalezena“ a odkaz na úvod). Pokud se zobrazí holé „Not Found“ / chyba dev serveru, zapiš FAIL Střední „chybí vlastní stránka 404 (na hostingu se zobrazí obecná chyba)“.
6.1 `http://localhost:8082/neexistuje/`
6.2 `http://localhost:8082/aktuality/neexistujici-clanek/`
6.3 `http://localhost:8082/kontakty` (bez koncového lomítka) → očekáváno přesměrování na /kontakty/ nebo zobrazení Kontaktů.
6.4 `http://localhost:8082/Kontakty/` (velké K) → zapiš chování (na Windows může fungovat, na hostingu bude 404 – postřeh).
6.5 `http://localhost:8082/index.html` → úvodní stránka.
6.6 `http://localhost:8082/aktuality/index.html` → výpis aktualit.
6.7 `http://localhost:8082/assets/` → nemá se zobrazit výpis souborů (zapiš).
6.8 `http://localhost:8082/admin` (bez lomítka) → přesměrování na administraci nebo 404 (zapiš; **nepřihlašuj se**, jen ověř, že se načte přihlašovací obrazovka s tlačítkem „Přihlásit“ a titulkem „Správa obsahu – ZŠ Podbělohorská“).
6.9 `http://localhost:8082/skolni-rok/#neexistujici-kotva` → stránka se načte nahoře bez chyby.

### 7. Historie a kotvy (1440×900)
7.1 Z úvodu přejdi kliknutím: Aktuálně → článek „Vánoční dílny“ → v menu Školní jídelna → odkaz „Návod k používání…“ (kotva) → v menu Časté dotazy. Pak 5× Zpět → každý krok vrátí předchozí stránku/kotvu ve správném pořadí a pozici; 2× Vpřed. Zapiš.
7.2 Na /skolni-rok/ klikni v adresním řádku, doplň `#zvoneni`, Enter → sjede na „Zvonění ve škole a přestávky“; F5 → po obnovení zůstane na kotvě (zapiš).

### 8. Smoke test staré statické verze (http://localhost:8080) – jen orientačně
8.1 1440×900: otevři `http://localhost:8080/`. Stránka se načte se styly (ne holý text), je vidět hlavička, menu a obsah. **[foto]**
8.2 Klikni v menu na „Aktuálně“, „Kontakty“ a „Časté dotazy“ → adresy `aktuality.html`, `kontakty.html`, `caste-dotazy.html`, stránky se načtou se styly. Rozbal jednu otázku na Častých dotazech.
8.3 375×812 (F5): hamburger otevře a zavře menu.
8.4 Rozdíly proti verzi na 8082 **nehodnoť jako chyby** – je to starý prototyp; zapiš jen, pokud se něco vůbec nenačte. Vrať viewport na desktop.

## Formát výsledků

Výsledek ulož jako Markdown do souboru **`C:\Users\david\Desktop\projects\skola-web\testy\e2e\vysledky\scenar-07.md`** (pokud nemůžeš zapisovat soubory, vypiš celý výsledek jako poslední zprávu). Struktura:

```markdown
# Výsledky – Scénář 07: Přístupnost a ovládání jen klávesnicí, neexistující adresy, historie prohlížeče, smoke test staré statické verze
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
| S07-01 | Střední | /kontakty/ | 375×812 | … | … | … |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
## Poznámky a návrhy (UX postřehy, které nejsou chybou)
```

Závažnost: **Kritická** = stránka nefunguje / nejde se dostat k obsahu / ztráta dat v CMS; **Vysoká** = chybný nebo chybějící obsah, nefunkční odkaz, rozbité rozložení, změna z CMS se neprojeví; **Střední** = zjevná vizuální vada (překryv, useknutý text, vodorovný posuvník), nekonzistence; **Nízká** = kosmetika, drobný překlep, UX návrh.

Každý řádek tabulky kroků musí mít konkrétně vyplněnou „Skutečnost“ (co jsi viděl), ne jen „jak očekáváno“.
