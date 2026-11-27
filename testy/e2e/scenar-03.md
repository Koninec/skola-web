# Scénář 03 – Sekce „O škole“ a „Zaměstnanci“ (6 stránek × 3 šířky)

> Tento text je kompletní zadání. Vlož ho do nové session (Claude Sonnet) s přístupem k prohlížeči. Nemáš žádný další kontext – vše potřebné je zde.

## Cíl
Projít jako člověk 6 podstránek – **Kontakty, Základní informace, GDPR, Stížnosti, Vedení školy, Pedagogický sbor** – na desktopu, tabletu i mobilu: každou až dolů, každou tabulku, kartu a odkaz, mapu, boční menu i štítky.

## Předpoklady
- Web běží na `http://localhost:8082`. Pokud se nenačte, ukonči test a zapiš to.
- Prohlížeč: Chrome (Claude in Chrome) nebo vestavěný prohlížeč, vlastní okno / panel.
- Viewporty: **1440×900**, **768×1024**, **375×812** (pod 768 px po změně F5).
- Externí odkazy a PDF na těchto stránkách **neotevírej** – jen najetím myší ověř, že cíl odpovídá tabulce (otevírá je scénář 05). Interní odkazy klikni všechny.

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


## Očekávaný obsah stránek

### A. /kontakty/ – „Kontakty“ (sekce O škole)
- Drobečky „Úvod › O škole › Kontakty“, perex „Telefony, e-maily, adresa a identifikační údaje Základní školy Praha 5 - Smíchov, Podbělohorská 26/720.“
- Boční menu „O škole“: Kontakty (aktuální) · Základní informace · GDPR · Stížnosti.
- H2 „Kontaktní osoby“ – 6 karet (desktop 3 sloupce, tablet 2, mobil 1):
  | Role (malým písmem) | Jméno (nadpis) | Odkazy |
  |---|---|---|
  | Ředitel školy | Mgr. Martin Krupa | 774 873 763 (tel:+420774873763), reditelna@podbelohorska.cz |
  | Zástupkyně ředitele školy | Mgr. Šárka Levíčková | 774 115 290, levickova.sarka@podbelohorska.cz |
  | Kancelář / hospodářka školy | Alena Dvořáková | 774 115 292, hospodarka@podbelohorska.cz |
  | Vedoucí vychovatelka ŠD | Jitka Fleková | 774 115 293, vedoucidruziny@podbelohorska.cz |
  | Školní družina – oddělení | ŠD I., II., IV. a V. oddělení | ŠD I.: 774 115 294 · ŠD II.: 774 115 291 · ŠD IV.: 720 845 218 · ŠD V.: 720 845 261 |
  | Hospodář ŠJ (MŠ Pod Lipkami) | L. Vocelka | 731 485 166, kuchyne.podlipkami@seznam.cz |
- H2 „Telefony“ – tabulka Kontakt / Telefon, **9 řádků**: Ředitel 774 873 763 · Zástupkyně ředitele školy 774 115 290 · Kancelář (hospodářka školy) 774 115 292 · ŠD I. oddělení 774 115 294 · ŠD II. oddělení 774 115 291 · ŠD III. oddělení (vedoucí vychovatelka) 774 115 293 · ŠD IV. oddělení 720 845 218 · ŠD V. oddělení 720 845 261 · Hospodář ŠJ (MŠ Pod Lipkami) 731 485 166. Každé číslo je odkaz `tel:+420…` se stejnými číslicemi.
- H2 „Adresa a identifikační údaje“ – široká karta: „Škola“, nadpis „Základní škola Praha 5 - Smíchov, Podbělohorská 26/720, příspěvková organizace“, „Podbělohorská 26/720 / 150 00 Praha 5 - Smíchov“, „E-mail: reditelna@podbelohorska.cz“, „IČ: 69781885 / IZO: 600038343 / Datová schránka: wvsub7w“.
- H2 „Kde nás najdete“ – vložená mapa OpenStreetMap se značkou (výška cca 360 px, přes celou šířku obsahu), pod ní tlačítko „Zobrazit na mapě“ → https://mapy.cz/?q=Podb%C4%9Blohorsk%C3%A1%2026%2C%20Praha%205.
- Poslední odstavec: odkazy „Vedení školy“ (/vedeni-skoly/), „Školní družina“ (/druzina/), „Školní jídelna“ (/jidelna/).

### B. /zakladni-informace/ – „Základní informace“ (sekce O škole)
- Perex „Škola I. stupně (1.–5. ročník) s rodinnou atmosférou ve vilové čtvrti nad parkem Klamovka.“
- H2 v pořadí: „O škole“ · „Hlavní motto školy „Dobrý začátek vede k dobrému konci““ (+ 2 odrážky s fajfkou) · „Vedení školy“ (tabulka Funkce/Jméno, **3 řádky**: Ředitel školy – Mgr. Martin Krupa; Zástupkyně ředitele školy – Mgr. Šárka Levíčková; Hospodářka školy – Alena Dvořáková; pod ní odkazy „Vedení školy“, „Kontakty“) · „Seznam členů školské rady“ (tabulka Za/Jméno, **6 řádků**: 2× za pedagogy, 2× za rodiče, 2× za MČ Praha 5) · „Školní vzdělávací programy“ (2 PDF) · „Výroční zprávy“ (6 PDF: 2025-26 … 2020-21) · „Ekonomické ukazatele“ s H3 „Rozpočty“ (4 PDF: 2026, 2025, 2024, 2023) a „Střednědobé výhledy“ (4 PDF: 2027-2028 … 2024-2025) · „Minimální preventivní program“ (1 PDF) · „Stanovení výše úplaty za zájmové vzdělávání ve školních družinách pro školní rok 2026/2027“ (2 PDF) · „Projekty spolufinancované EU“ (2 rámečky: „PROJEKT Šablony II OPJAK – ZŠ Podbělohorská“ s logem EU; „PROJEKT Šablony I – ZŠ Podbělohorská“ s registračním číslem, logem EU a 2 plakáty).
- Každá položka dokumentu má štítek „PDF“ a název; celkem **19 PDF** odkazů na `https://www.podbelohorska.cz/ke-stazeni/…`.
- Obrázky EU (4×) se musí načíst z podbelohorska.cz a nepřetékat šířku.

### C. /gdpr/ – „GDPR“ (sekce O škole)
- Perex „Oznámení o jmenování pověřence pro ochranu osobních údajů.“; H2 „Oznámení o jmenování pověřence pro ochranu osobních údajů“, 4 odstavce textu, 1 PDF „Prohlášení – poučení o zpracování osobních údajů“.
- Dva rámečky vedle sebe (od 768 px; na mobilu pod sebou): „Identifikační údaje správce“ (9 řádků s fajfkou: Název, Sídlo, Zastoupena: Mgr. Martinem Krupou, IČO: 69781885, DIČ: --, Tel.: 257 211 633 (tel:+420257211633), ID datové schránky: wvsub7w, Elektronická podatelna: --, Webové stránky: www.podbelohorska.cz (→ https://www.podbelohorska.cz)) a „Pověřenec pro ochranu osobních údajů“ (Mgr. Lucie Kolářová, Tel.: +420 257 000 844, E-mail: poverenec@praha5.cz, adresa Úřad městské části Praha 5, Štefánikova 236/13, 246/15, 150 22 Praha 5, kancelář č. 209).

### D. /stiznosti/ – „Stížnosti“ (sekce O škole)
- Perex „Pravidla pro vyřizování stížností a sazebník úhrad ke stažení.“; úvodní odstavec; H2 „Dokumenty ke stažení“ se 2 PDF („Vyřizování stížností“, „Sazebník úhrad za poskytování informací a k vyřízení stížností“); zvýrazněný rámeček s kontakty (mailto reditelna@…, odkaz „Kontakty“ → /kontakty/).

### E. /vedeni-skoly/ – „Vedení školy“ (sekce Zaměstnanci)
- Drobečky „Úvod › Zaměstnanci › Vedení školy“; perex „Ředitel školy, zástupkyně ředitele, hospodářka školy a vedoucí školní družiny.“
- Boční menu „Zaměstnanci“: Vedení školy (aktuální) · Pedagogický sbor.
- H2 „Kontakty na vedení školy“, 4 karty: Ředitel školy – Mgr. Martin Krupa (reditelna@…, 774 873 763) · Zástupkyně ředitele – Mgr. Šárka Levíčková (levickova.sarka@…, 774 115 290) · Hospodářka školy – Alena Dvořáková (hospodarka@…, 774 115 292) · Vedoucí ŠD – Jitka Fleková (vedoucidruziny@…, 774 115 293).
- Odstavec s odkazy „Pedagogický sbor“ (/pedagogicky-sbor/) a „Kontakty“ (/kontakty/).

### F. /pedagogicky-sbor/ – „Pedagogický sbor“ (sekce Zaměstnanci)
- Perex „Pedagogický sbor ve školním roce 2026/27: třídní učitelé, další vyučující, asistenti pedagoga a vychovatelky školní družiny.“
- 4 tabulky (každý e-mail je odkaz mailto se stejnou adresou):
  - „Třídní učitelé“ – sloupce Jméno / Třída / E-mail / Místnost, **11 řádků** (1. A Bc. Hana Větrovcová … 5. B Mgr. Šárka Levíčková).
  - „Další vyučující“ – Jméno / Předmět / třída / E-mail, **7 řádků** (Ing. Viktoriya Fedorenko … Mgr. Marie Štolcová „neuvedeno“).
  - „Asistenti pedagoga“ – Jméno / Třída / E-mail, **9 řádků** (Marie Makovická 1. A … Ing. Viktoriya Fedorenko 5. B).
  - „Školní družina“ – Jméno / Oddělení / E-mail, **5 řádků** (Hana Hájková I. odd. … Iveta Fejfarová V. odd.).
- Poslední odstavec: odkazy „Školní družina“ (/druzina/), „Vedení školy“ (/vedeni-skoly/).

## Kroky

### 1. Desktop 1440×900 – každá stránka
Pro každou stránku A–F v pořadí (otevři ji kliknutím v hlavním menu, ne psaním adresy):
1.1 Ověř titulek panelu („<H1> – ZŠ Podbělohorská“), drobečky, H1, perex, fotku v hlavičce stránky (načtená), zvýraznění sekce v hlavním menu. **[foto]**
1.2 Ověř boční menu vlevo (nadpis sekce, položky, aktuální stránka zvýrazněná svislou čárkou). Klikni na každou položku bočního menu → správná stránka. (Na stránce A klikni ve drobečcích na „O škole“ → /zakladni-informace/, na „Úvod“ → `/`; na stránce E klikni „Zaměstnanci“ → /vedeni-skoly/.)
1.3 Posouvej po obrazovkách až k patičce. Boční menu se při posouvání „lepí“ pod hlavičkou (nezmizí nahoru) a nepřekrývá obsah ani patičku. Ověř obsah dle popisu: **spočítej řádky každé tabulky**, karty a PDF položky; zkontroluj, že tabulky nemají useknuté sloupce a záhlaví je odlišené. **[foto]** každé tabulky.
1.4 Interní odkazy v textu klikni všechny (A: Vedení školy, Školní družina, Školní jídelna; B: Vedení školy, Kontakty; D: Kontakty; E: Pedagogický sbor, Kontakty; F: Školní družina, Vedení školy) → ověř H1, Zpět.
1.5 Externí odkazy a PDF jen najetím: ověř, že stavový řádek ukazuje `https://www.podbelohorska.cz/ke-stazeni/…pdf` (resp. mapy.cz, www.podbelohorska.cz) a název souboru odpovídá popisku (např. „Rozpočet na rok 2025“ → `rozpocet_2025.pdf`). Zapiš každou nesrovnalost.
1.6 Všechny `tel:` a `mailto:` odkazy na stránce ověř najetím (číslo / adresa v cíli = zobrazený text). Na stránce F stačí každý e-mail jednou.

### 2. Mapa na /kontakty/ (1440×900)
2.1 Mapa se načte (dlaždice mapy, ne prázdný rámeček), je vidět značka u Podbělohorské ulice. **[foto]**
2.2 Táhni mapu myší (posun) a použij tlačítka +/− v mapě → mapa reaguje. Zapiš, zda kolečko myši nad mapou posouvá stránku nebo zoomuje mapu (postřeh).
2.3 Najeď na „Zobrazit na mapě“ → cíl mapy.cz s dotazem „Podbělohorská 26, Praha 5“.

### 3. Tablet 768×1024
3.1 Pro každou stránku A–F: F5, ověř, že místo bočního sloupce je nad obsahem **pruh štítků** (O škole: 4 štítky; Zaměstnanci: 2), aktuální štítek tmavý s bílým textem, nadpis sekce skrytý. Klikni na každý štítek → správná stránka. **[foto]**
3.2 Kontaktní karty ve 2 sloupcích, široká karta adresy přes celou šířku, GDPR rámečky vedle sebe. Tabulky se vejdou, nebo se posouvají uvnitř rámečku (celá stránka bez vodorovného posuvníku).
3.3 Posuň každou stránku až dolů, vizuální kontrola. **[foto]** /pedagogicky-sbor/ – tabulka Třídní učitelé.

### 4. Mobil 375×812
4.1 Pro každou stránku A–F: F5, posuň až dolů. Štítky v pruhu: pokud se nevejdou (O škole – 4 štítky), pruh jde posunout prstem/tažením do strany a lze dojet na „Stížnosti“. **[foto]**
4.2 Karty pod sebou, čísla a e-maily se nelámou uprostřed nesmyslně a nepřetékají kartu (dlouhé e-maily typu „stovickova.kristyna@podbelohorska.cz“!).
4.3 Tabulky: zejména /pedagogicky-sbor/ (4 sloupce s e-maily) a /kontakty/ „Telefony“ – tabulka se buď vejde, nebo se posouvá vodorovně **uvnitř svého rámečku**; celá stránka nesmí mít vodorovný posuvník. Vyzkoušej vodorovné posunutí tabulky. **[foto]**
4.4 Mapa na /kontakty/ má plnou šířku a nepřetéká; tlačítko „Zobrazit na mapě“ celé viditelné.
4.5 Obrázky EU na /zakladni-informace/ se zmenší na šířku obrazovky (žádné přetečení). **[foto]**
4.6 GDPR: rámečky pod sebou, dlouhé řádky („Webové stránky: www.podbelohorska.cz“) se zalamují.
4.7 Na jedné stránce otevři hamburger, ověř, že „O škole“ (resp. „Zaměstnanci“) je zvýrazněné. Zavři.
4.8 Vrať viewport na desktop.

## Formát výsledků

Výsledek ulož jako Markdown do souboru **`C:\Users\david\Desktop\projects\skola-web\testy\e2e\vysledky\scenar-03.md`** (pokud nemůžeš zapisovat soubory, vypiš celý výsledek jako poslední zprávu). Struktura:

```markdown
# Výsledky – Scénář 03: Sekce „O škole“ a „Zaměstnanci“ (6 stránek × 3 šířky)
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
| S03-01 | Střední | /kontakty/ | 375×812 | … | … | … |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
## Poznámky a návrhy (UX postřehy, které nejsou chybou)
```

Závažnost: **Kritická** = stránka nefunguje / nejde se dostat k obsahu / ztráta dat v CMS; **Vysoká** = chybný nebo chybějící obsah, nefunkční odkaz, rozbité rozložení, změna z CMS se neprojeví; **Střední** = zjevná vizuální vada (překryv, useknutý text, vodorovný posuvník), nekonzistence; **Nízká** = kosmetika, drobný překlep, UX návrh.

Každý řádek tabulky kroků musí mít konkrétně vyplněnou „Skutečnost“ (co jsi viděl), ne jen „jak očekáváno“.
