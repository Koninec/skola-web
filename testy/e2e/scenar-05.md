# Scénář 05 – Dokumenty, Fotogalerie a všechny externí odkazy a PDF na celém webu

> Tento text je kompletní zadání. Vlož ho do nové session (Claude Sonnet) s přístupem k prohlížeči. Nemáš žádný další kontext – vše potřebné je zde.

## Cíl
1. Projít stránky **Dokumenty ke stažení** a **Fotogalerie** na desktopu, tabletu a mobilu.
2. **Fyzicky otevřít každý externí odkaz a každé PDF na celém webu** (37 PDF + 12 externích webů) kliknutím z místa, kde je na webu uvedený, a ověřit, že se načte a vede na správný cíl. Externí stránky dál netestuj.
3. Ověřit chování odkazů `mailto:` a `tel:` (jeden vzorek kliknutím, ostatní najetím).

## Předpoklady
- Web běží na `http://localhost:8082`; je potřeba připojení k internetu (PDF jsou na https://www.podbelohorska.cz). Pokud internet nefunguje, externí kroky označ BLOCKED.
- Prohlížeč: Chrome (Claude in Chrome) nebo vestavěný prohlížeč, vlastní okno / panel.
- Viewporty: **1440×900** (všechny odkazy), **768×1024** a **375×812** (jen stránky Dokumenty a Fotogalerie; pod 768 px po změně F5).
- Na cizích webech: cookie lištu zavři volbou „odmítnout / jen nezbytné“, nikam se nepřihlašuj, nic nestahuj mimo zobrazení PDF v prohlížeči. Pokud se PDF místo zobrazení začne **stahovat**, stahování zruš a zapiš „PDF se stahuje místo zobrazení“ (není FAIL).
- U každého externího odkazu zapiš: otevřel se ve **stejném** nebo **novém** panelu; výsledek (načteno / 404 / chyba / přesměrování jinam).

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


## Očekávaný obsah

### A. /dokumenty/ – „Dokumenty ke stažení“ (bez sekce, BEZ bočního menu – obsah přes celou šířku)
- Drobečky „Úvod › Dokumenty ke stažení“ (bez mezičlánku), perex „Školní řád, řády družiny a jídelny, kritéria přijetí a formuláře žádostí ve formátu PDF.“, v menu zvýrazněné „Dokumenty ke stažení“.
- 4 skupiny (H2) se štítkem „PDF“ u každé položky – celkem **11 PDF**:
  | Skupina | Položka | Soubor (konec adresy) |
  |---|---|---|
  | Školní družina | Kritérium přijímání do školní družiny | kriteria_prijimani_do_sd.pdf |
  | | Pokyn ředitele školy k úplatě za školské služby školní družiny | pokyn_reditele_k_uplate_skolni_druzina.pdf |
  | | Vnitřní řád školní družiny | rad_sd.pdf |
  | | Žádost o uvolnění ze školní družiny | zadost-o-uvolneni-ze-skolni-druziny.pdf |
  | Přijetí a odhlášení | Kritéria přijetí do prvních tříd | kriteria_prijeti_do_prvnich_trid.pdf |
  | | Žádost o přijetí na školu - přestup | zadost-o-prijeti.pdf |
  | | Odhlášení ze školy | odhlaseni-ze-skoly.pdf |
  | Řády a pravidla | Školní řád | skolni-rad.pdf |
  | | Pravidla pro hodnocení vzdělávání žáků | pravidla_pro_hodnoceni_vysledku_vzdelavani.pdf |
  | | Vnitřní řád školní jídelny | rad_sj.pdf |
  | Žádosti | Žádost o uvolnění z výuky | zadost-o-uvolneni.pdf |
- Rámeček na konci: odkazy „Základní informace“ (/zakladni-informace/), „GDPR“ (/gdpr/), „Stížnosti“ (/stiznosti/).
- Pozor na mezeru mezi štítkem „PDF“ a názvem – zapiš, pokud je text nalepený na štítek.

### B. /fotogalerie/ – „Fotogalerie“ (bez bočního menu)
- Drobečky „Úvod › Fotogalerie“, perex „Fotografie ze školních akcí zveřejňujeme na Rajčeti a na Facebooku školy.“, úvodní odstavec, 2 dlaždice-odkazy: „Fotogalerie na Rajčeti“ (Kompletní fotogalerie školy na Rajče.net – podbelohorska.rajce.idnes.cz) → https://podbelohorska.rajce.idnes.cz/ · „Facebook školy“ (Aktuality a fotografie ze školních akcí) → https://www.facebook.com/profile.php?id=61552289922680. Odstavec s odkazem „Aktuálně“ → /aktuality/.

### C. Rejstřík všech externích odkazů na webu (klikni z uvedené stránky)
**PDF na https://www.podbelohorska.cz/ke-stazeni/ (37):**
| # | Stránka, kde kliknout | Popisek odkazu | Soubor |
|---|---|---|---|
| 1–11 | /dokumenty/ | viz tabulka A | viz tabulka A |
| 12 | /zakladni-informace/ | Školní vzdělávací program „Dobrý začátek vede k dobrému konci“ | skolni_vzdelavaci_program.pdf |
| 13 | /zakladni-informace/ | Školní vzdělávací program ŠD | svp_pro_sd.pdf |
| 14–19 | /zakladni-informace/ | Výroční zpráva 2025-26, 2024-25, 2023-24, 2022-23, 2021-22, 2020-21 | vyrocni_zprava2526.pdf, …2425, …2324, …2223, …2122, vyrocni_zprava2021.pdf |
| 20–23 | /zakladni-informace/ | Rozpočet na rok 2026, 2025, 2024, 2023 | rozpocet_2026.pdf … rozpocet_2023.pdf |
| 24–27 | /zakladni-informace/ | Střednědobý výhled 2027-2028, 2026-2027, 2025-2026, 2024-2025 | strednedoby_vyhled_2027_2028.pdf … strednedoby_vyhled_2024_2025.pdf |
| 28 | /zakladni-informace/ | Minimální preventivní program – rok 2024-2025 | minimalni_preventivni_program_2024_2025.pdf |
| 29 | /zakladni-informace/ | Usnesení RMČ/23/464/2026 | Stanoveni_vyse_uplaty_za_predskolni_gvzdelavani_26_27.pdf |
| 30 | /zakladni-informace/ | Výše úplaty za předškolní vzdělávání a školské služby na školní rok 2026/2027 | Vyse_uplaty_za_predskolni_vzdelavani_26_27.pdf |
| 31 | /gdpr/ | Prohlášení – poučení o zpracování osobních údajů | prohlaseni%20-%20pouceni%20o%20zpracovani%20osobnich%20udaju.pdf |
| 32 | /stiznosti/ | Vyřizování stížností | Vyrizovani%20stiznosti.pdf |
| 33 | /stiznosti/ | Sazebník úhrad za poskytování informací a k vyřízení stížností | Sazebnik%20uhrad%20za%20poskytovani%20informaci%20a%20k%20vyrizeni%20stiznosti.pdf |
| 34 | /aktuality/ (na konci, „Odkazy na dokumenty ve starších aktualitách“; táž adresa je i v archivu 2024/2025 jako „PDF“) | PDF Usnesení RMČ Praha 5 – výše úplaty 2025/26 | Usneseni%20-%20vyse%20uplaty%2025-26.pdf |
| 35 | /aktuality/ (dtto) | PDF Výše úplaty za předškolní vzdělávání a školské služby 2025/26 | Vyse%20uplaty%20za%20predskovlni%20vzdelavani25-26.pdf |
| 36 | /aktuality/ (dtto; i v archivu 2021/2022 jako „PDF“) | PDF Pětka dětem z Ukrajiny 13. 4. 2022 | petka%20detem%20z%20ukrajiny%2013.%204.%202022.pdf |
| 37 | /aktuality/ (dtto; i v archivu 2020/2021 jako „PDF“) | PDF Vyhodnocení dotazníkového šetření 1. 7. 2021 | vyhonoceni%201.7.2021.pdf |

**Externí weby (12):**
| # | Kde kliknout | Popisek | Cíl |
|---|---|---|---|
| W1 | hlavička / patička (každá stránka) | EduPage | https://portal.edupage.org |
| W2 | patička | Městská část Praha 5 | https://www.praha5.cz/stitky/skolstvi/ |
| W3 | patička, /fotogalerie/, archiv 2023/2024 na /aktuality/ | Facebook / Facebook školy | https://www.facebook.com/profile.php?id=61552289922680 |
| W4 | patička (poslední řádek) | Unsplash | https://unsplash.com (jako jediný v novém panelu) |
| W5 | /fotogalerie/ | Fotogalerie na Rajčeti | https://podbelohorska.rajce.idnes.cz/ |
| W6 | /kontakty/ | Zobrazit na mapě | https://mapy.cz/?q=Podbělohorská 26, Praha 5 |
| W7 | /kontakty/ (vložená mapa) | mapa OpenStreetMap v rámečku | openstreetmap.org (jen ověř, že se mapa načte) |
| W8 | /jidelna/ (2 dlaždice) + /caste-dotazy/ otázka „Kde najdu jídelníček?“ + návod v /jidelna/ | Aktuální jídelníček / strava.cz | https://www.strava.cz/istravne/?_zarizeni=6724&_jidelnicek=A |
| W9 | /jidelna/ | Přihlášení do systému | https://www.strava.cz/istravne/?_zarizeni=6724&_prihlaseni=A |
| W10 | /gdpr/ | www.podbelohorska.cz | https://www.podbelohorska.cz |
| W11 | /aktuality/ (dokumenty ve starších aktualitách) | Web Zápis žáků do základních škol - Praha 5 | https://zapisdozs-praha5.praha.eu/ |
| W12 | /aktuality/ (dtto) | Web Balíček pomoci Pražanům | https://skoly.praha.eu/Pro-skoly/Balicek-pomoci-Prazanum/area12354 |
| W13 | /aktuality/ (dtto; i archiv 2020/2021 „Zpravodaj Páťák“) | Web Zpravodaj Páťák | https://www.zpravodajpatak.cz/ |

(W7 je vložený rámeček, proto 12 odkazů + 1 vložená mapa.)

## Kroky

### 1. Dokumenty – desktop 1440×900
1.1 Otevři /dokumenty/ přes hlavní menu. Ověř drobečky, H1, perex, zvýraznění v menu, **žádné boční menu** (obsah začíná vlevo a jde přes celou šířku). **[foto]**
1.2 Posuň až dolů; spočítej skupiny (4) a PDF položky (11), pořadí dle tabulky; každá položka vypadá jako klikací řádek se štítkem PDF; najetí myší změní vzhled.
1.3 Klikni na **každé z 11 PDF** → otevře se PDF (název/obsah odpovídá popisku – zběžně, první strana), zapiš stejný/nový panel; vrať se Zpět (nebo zavři panel).
1.4 Klikni na 3 interní odkazy v rámečku → H1 cílových stránek, Zpět.

### 2. Fotogalerie – desktop 1440×900
2.1 Otevři /fotogalerie/ přes menu. Drobečky, H1, perex, bez bočního menu, 2 dlaždice vedle sebe (nebo 3 sloupce mřížky s 2 dlaždicemi – zapiš). **[foto]**
2.2 Klikni „Fotogalerie na Rajčeti“ → Rajče se načte (W5). Zpět. Klikni „Facebook školy“ → profil školy nebo přihlašovací zeď Facebooku (zapiš). Zpět.
2.3 Klikni „Aktuálně“ → /aktuality/. Zpět. Posuň až dolů.

### 3. Zbylá PDF (12–37) – desktop 1440×900
3.1 Otevři /zakladni-informace/ a klikni postupně na PDF 12–30 (19 odkazů). U každého: načte se PDF, popisek sedí k obsahu (rok výroční zprávy / rozpočtu odpovídá), Zpět. Zapiš každé 404 / „Soubor nenalezen“ jako FAIL Vysoká.
3.2 /gdpr/: PDF 31. /stiznosti/: PDF 32 a 33.
3.3 /aktuality/: posuň na úplný konec stránky k nadpisu „Odkazy na dokumenty ve starších aktualitách“ (7 položek se štítky PDF/Web). Klikni PDF 34–37 a weby W11–W13. Pak v archivu najdi odkazy „PDF“ v letech 2024/2025, 2021/2022, 2020/2021 a „Facebook“ v roce 2023/2024 a „Zpravodaj Páťák“ v roce 2020/2021 → klikni, ověř, že vedou na stejné cíle jako v seznamu dokumentů.

### 4. Externí weby W1–W13 – desktop 1440×900
4.1 Na úvodní stránce klikni EduPage v hlavičce (W1) a pak v patičce: EduPage, Městská část Praha 5 (W2), Facebook (W3), Unsplash (W4 – nový panel, zavři ho).
4.2 /kontakty/: W6 „Zobrazit na mapě“ (mapy.cz ukáže Podbělohorskou ulici), W7 vložená mapa se načetla.
4.3 /jidelna/: W8 a W9 (strava.cz se otevře s jídelnou 6724 – jídelníček / přihlašovací formulář; nic nevyplňuj). /caste-dotazy/: rozbal „Kde najdu jídelníček?“ a klikni „strava.cz“ (W8).
4.4 /gdpr/: W10.
4.5 Vyplň tabulku všech 37 PDF + W1–W13 (sloupce: #, cíl, načteno ano/ne, HTTP problém, stejný/nový panel, poznámka).

### 5. mailto: a tel: (1440×900)
5.1 Na /kontakty/ klikni na „774 115 292“ v tabulce Telefony → prohlížeč nabídne otevření aplikace (nebo nic). Dialog zavři / nic nepotvrzuj. Zapiš chování.
5.2 Klikni na „reditelna@podbelohorska.cz“ v patičce → nabídka poštovního klienta. Zruš, nic neodesílej. Zapiš chování.
5.3 (Ostatní mailto/tel ověřují scénáře podle stránek – zde netřeba.)

### 6. Tablet 768×1024
6.1 /dokumenty/: F5, posuň až dolů. Dlouhé názvy PDF se zalamují uvnitř řádku, štítek PDF neodskočí. Žádné boční menu ani štítky sekce. **[foto]**
6.2 /fotogalerie/: dlaždice 2 v řadě, posuň až dolů. **[foto]**
6.3 Klikni 2 PDF a obě dlaždice fotogalerie (ověř, že fungují i na této šířce), Zpět.

### 7. Mobil 375×812
7.1 /dokumenty/: F5, posuň až dolů; položky celé klikací, text nepřetéká, štítek PDF a text zarovnané. Klikni na „Školní řád“ → PDF se otevře / stáhne (zapiš). **[foto]**
7.2 /fotogalerie/: dlaždice pod sebou, celé klikací, text „Kompletní fotogalerie školy na Rajče.net – podbelohorska.rajce.idnes.cz“ se zalomí (dlouhé slovo nepřetéká). Klikni obě. **[foto]**
7.3 Vrať viewport na desktop.

## Formát výsledků

Výsledek ulož jako Markdown do souboru **`C:\Users\david\Desktop\projects\skola-web\testy\e2e\vysledky\scenar-05.md`** (pokud nemůžeš zapisovat soubory, vypiš celý výsledek jako poslední zprávu). Struktura:

```markdown
# Výsledky – Scénář 05: Dokumenty, Fotogalerie a všechny externí odkazy a PDF na celém webu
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
| S05-01 | Střední | /kontakty/ | 375×812 | … | … | … |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
## Poznámky a návrhy (UX postřehy, které nejsou chybou)
```

Závažnost: **Kritická** = stránka nefunguje / nejde se dostat k obsahu / ztráta dat v CMS; **Vysoká** = chybný nebo chybějící obsah, nefunkční odkaz, rozbité rozložení, změna z CMS se neprojeví; **Střední** = zjevná vizuální vada (překryv, useknutý text, vodorovný posuvník), nekonzistence; **Nízká** = kosmetika, drobný překlep, UX návrh.

Každý řádek tabulky kroků musí mít konkrétně vyplněnou „Skutečnost“ (co jsi viděl), ne jen „jak očekáváno“.
