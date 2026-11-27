# Scénář 06 – Výpis aktualit, archiv a všech 26 článků (desktop + mobil)

> Tento text je kompletní zadání. Vlož ho do nové session (Claude Sonnet) s přístupem k prohlížeči. Nemáš žádný další kontext – vše potřebné je zde.

## Cíl
Projít jako člověk stránku **/aktuality/** (výpis článků po školních letech + archiv starších aktualit + seznam dokumentů) a **každou z 26 stránek článků** na desktopu a mobilu; vyzkoušet všech 14 odkazů bočního menu „Školní roky“ a zkontrolovat archiv (10 školních let, 275 položek).

## Předpoklady
- Web běží na `http://localhost:8082`. Pokud se nenačte, ukonči test a zapiš to.
- Prohlížeč: Chrome (Claude in Chrome) nebo vestavěný prohlížeč, vlastní okno / panel.
- Viewporty: **1440×900** a **375×812** (výpis i všechny články), **768×1024** (jen výpis /aktuality/; články na tabletu prochází scénář 02). Pod 768 px po změně F5.
- Externí odkazy (PDF, weby v archivu) jen najetím ověř cíl (otevírá je scénář 05).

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


## Referenční seznam článků (26 článků, od nejnovějšího)

Adresa článku je `http://localhost:8082/aktuality/<slug>/`. „Datum“ je text zobrazený pod nadpisem (tučně). „FG“ = na konci je věta „Foto viz Fotogalerie Rajče.net“, kde odkaz vede na **interní** stránku `/fotogalerie/` (ne přímo na Rajče).

| # | slug | Nadpis H1 (= poslední položka drobečkové navigace) | Datum | Školní rok | Obsah / odkazy k ověření |
|---|------|------|------|------|------|
| 1 | vanocni-dilny-2026 | Vánoční dílny | 15. 12. 2026 | 2026/2027 | 3 tučné řádky „Kdy? / V kolik? / Kde?“ + 3 odstavce, bez odkazů |
| 2 | den-otevrenych-dveri-2026 | Den otevřených dveří – úterý 24. 11. 2026 | 24. 11. 2026 | 2026/2027 | tabulka Čas / Provází, 6 řádků (14.00 – 14.30 … 16.30 – 17.00) |
| 3 | co-nas-ceka-v-listopadu-2026 | Co nás čeká v listopadu? | listopad 2026 | 2026/2027 | tabulka Datum / Akce, 15 řádků; v řádku 24. 11. 2026 odkaz „Den otevřených dveří“ → /aktuality/den-otevrenych-dveri-2026/ |
| 4 | halloweenska-stezka-sd-2026 | Halloweenská stezka v ŠD – 15. 10. 2026 | 15. 10. 2026 | 2026/2027 | FG |
| 5 | podbelohorska-olympiada-2026 | Podbělohorská olympiáda - 14. 9. 2026 | 14. 9. 2026 | 2026/2027 | FG |
| 6 | step-ve-skolni-druzine-2026 | Step ve školní družině – 16. 6. 2026 | 16. 6. 2026 | 2025/2026 | FG |
| 7 | poprask-praha-5-vysledky-2026 | Vyhlášení výsledků soutěže Poprask Praha 5 | 3. 6. 2026 | 2025/2026 | FG |
| 8 | nove-logo-skoly | Nové logo Základní školy Podbělohorská | Představeno ke Dni dětí 2026 | 2025/2026 | obrázek loga (lvíček s tužkou) nad textem – musí se načíst; podpis „Mgr. Martin Krupa, ředitel školy“ |
| 9 | florbal-pohar-starostu-2026 | Florbalový turnaj „Pohár starostů Prahy 5“ - 12. 5. 2026 | 12. 5. 2026 | 2025/2026 | FG |
| 10 | carodejnicka-stezka-sd-2026 | Čarodějnická stezka ve školní družině – 28. 4. 2026 | 28. 4. 2026 | 2025/2026 | FG |
| 11 | prihlasovani-do-sd-2026-2027 | Přihlašování žáků do ŠD na školní rok 2026/2027 | 10. 4. 2026 | 2025/2026 | odkaz mailto:vedoucidruziny@podbelohorska.cz; odkaz „Školní družina“ → /druzina/ |
| 12 | duben-mesic-bezpecnosti-2026 | Duben – měsíc bezpečnosti – projekt ŠD | duben 2026 | 2025/2026 | FG |
| 13 | velikonocni-dilna-2026 | Velikonoční dílna - 27. 3. 2026 | 27. 3. 2026 | 2025/2026 | jediný odstavec, odkaz „fotogalerii Rajče.net“ → /fotogalerie/ |
| 14 | divadylko-o-princezne-mlsalce-2026 | Divadýlko z pytlíčku „O princezně Mlsalce“ v ŠD – 9. 3. 2026 | 9. 3. 2026 | 2025/2026 | FG |
| 15 | masopust-sd-2026 | Masopust v ŠD – 3. 3. 2026 | 3. 3. 2026 | 2025/2026 | FG |
| 16 | beseda-s-myslivcem-sd-2026 | Beseda s myslivcem v ŠD – 10. 2. 2026 | 10. 2. 2026 | 2025/2026 | FG |
| 17 | barevny-tyden-zimni-olympiada-2026 | Barevný týden inspirovaný XXV. zimní olympiádou v Miláně a Cortině d´Ampezo, Itálie 2026 | únor 2026 | 2025/2026 | velmi dlouhý nadpis (zalomení na mobilu!); obsah jen „Foto viz Fotogalerie Rajče.net“ |
| 18 | vanocni-besidka-1a-2025 | Vánoční besídka v 1. A – 15. 12. 2025 | 15. 12. 2025 | 2025/2026 | FG |
| 19 | vanocni-dilny-2025 | Vánoční dílny – 10. 12. 2025 | 10. 12. 2025 | 2025/2026 | FG |
| 20 | certovske-rejdeni-sd-2025 | Čertovské rejdění v ŠD – 1. 12. 2025 | 1. 12. 2025 | 2025/2026 | FG |
| 21 | den-otevrenych-dveri-2025 | Den otevřených dveří – úterý 25. 11. 2025 | 25. 11. 2025 | 2025/2026 | bez odkazů |
| 22 | divadylko-jirincina-vanocka-2025 | Divadýlko z pytlíčku „Jiřinčina vánočka“ – 4. 11. 2025 – ŠD | 4. 11. 2025 | 2025/2026 | FG |
| 23 | podbelohorska-olympiada-2025 | Podbělohorská olympiáda – 1. 10. 2025 | 1. 10. 2025 | 2025/2026 | FG |
| 24 | zajezd-terezin-2025 | Vlastivědný vzdělávací zájezd do Terezína - 26. 9. 2025 | 26. 9. 2025 | 2025/2026 | bez odkazů |
| 25 | vyberove-rizeni-2025 | Výběrové řízení – učitelka 1. stupně, asistent pedagoga / školní asistent | Vloženo 10. 9. 2025 | 2025/2026 | odkaz mailto:reditelna@podbelohorska.cz |
| 26 | volby-skolska-rada-vysledky-2025 | Výsledky voleb do školské rady za zákonné zástupce | 17. 7. 2025 | 2024/2025 | tabulka Kandidát / počet hlasů, 3 řádky (Kudličová Karolína 24, Plecháčová Johana 12, Škeříková Petra 29) + odrážky 2 jmen |

Každá stránka článku má: hlavičku s fotkou v pozadí, drobečkovou navigaci „Úvod › Aktuality › <nadpis>“ („Úvod“ → /, „Aktuality“ → /aktuality/), H1, datum, obsah, tlačítko „← Všechny aktuality“ (→ /aktuality/), v hlavním menu zvýrazněné „Aktuálně“, titulek panelu „<nadpis> – ZŠ Podbělohorská“. Boční menu „Školní roky“ (od 1024 px sloupec vlevo): 2026/2027 · 2025/2026 · 2024/2025 · Starší aktuality a pod ním odsazené 2024/2025 · 2023/2024 · 2022/2023 · 2021/2022 · 2020/2021 · 2019/2020 · 2018/2019 · 2017/2018 · 2016/2017 · 2015/2016 (celkem 14 odkazů, všechny vedou na /aktuality/#…). Pod 1024 px jen 4 štítky (2026/2027, 2025/2026, 2024/2025, Starší aktuality), vnořené roky jsou skryté.


## Očekávaný obsah výpisu /aktuality/
- Titulek panelu „Aktuality – ZŠ Podbělohorská“, drobečky „Úvod › Aktuality“, H1 „Aktuality“, perex „Novinky, pozvánky a ohlédnutí za akcemi Základní školy Podbělohorská.“, v menu zvýrazněné „Aktuálně“.
- Boční menu „Školní roky“ – 14 odkazů (viz referenční seznam článků), na této stránce vedou na kotvy v téže stránce.
- Obsah: H2 „Školní rok 2026/2027“ (5 článků: č. 1–5), H2 „Školní rok 2025/2026“ (20 článků: č. 6–25), H2 „Školní rok 2024/2025“ (1 článek: č. 26). Každý článek je zobrazený **celý**: nadpis H2 jako odkaz na stránku článku, tučné datum, celý text (včetně tabulek a obrázku).
- H2 „Starší aktuality“, odstavec „Přehled starších článků ze školních let 2015/2016 až 2024/2025.“, pak 10 nadpisů H3 se seznamy (od 768 px ve 2 sloupcích). U každé položky tučné datum, nebo šedý text „bez data“:
  | H3 | položek | z toho „bez data“ | odkazy v položkách |
  |---|---|---|---|
  | Školní rok 2024/2025 | 34 | 3 | „PDF“ (Usnesení – výše úplaty 25-26) |
  | Školní rok 2023/2024 | 26 | 1 | „Facebook“ |
  | Školní rok 2022/2023 | 32 | 2 | – |
  | Školní rok 2021/2022 | 32 | 5 | „PDF“ (Pětka dětem z Ukrajiny) |
  | Školní rok 2020/2021 | 15 | 4 | „PDF“ (vyhodnocení dotazníku), „Zpravodaj Páťák“ |
  | Školní rok 2019/2020 | 31 | 2 | – |
  | Školní rok 2018/2019 | 34 | 3 | – |
  | Školní rok 2017/2018 | 33 | 3 | – |
  | Školní rok 2016/2017 | 23 | 2 | – |
  | Školní rok 2015/2016 | 15 | 0 | – |
  | **celkem** | **275** | **25** | **5** |
- H3 „Odkazy na dokumenty ve starších aktualitách“ – 7 položek se štítkem: PDF Usnesení RMČ Praha 5 – výše úplaty 2025/26 · PDF Výše úplaty za předškolní vzdělávání a školské služby 2025/26 · PDF Pětka dětem z Ukrajiny (13. 4. 2022) · PDF Vyhodnocení dotazníkového šetření (1. 7. 2021) · Web Zápis žáků do základních škol - Praha 5 (aplikace pro zápis do 1. tříd) · Web Balíček pomoci Pražanům · Web Zpravodaj Páťák.
- **Známé podezřelé položky archivu** (useknuté rozsahy dat – na webu je vidět jen začátek rozsahu jako „datum“ a zbytek v textu). Ověř, zda jsou na webu takto, a pokud ano, zapiš každou jako chybu obsahu (Nízká): 2022/2023 „3.“ + „5. 4. 2023 – Barevné dny před Velikonocemi“; 2022/2023 „6.“ + „9. 12. 2022 – Projekt „Paleodílny““; 2021/2022 „4.“ + „8. 4. 2022 – Tvořivé dílny v Klubu Klamovka“; 2021/2022 „7.“ + „11. 2. 2022 – Barevný týden…“; 2019/2020 „15.“ + „23. 1. 2020 – Návštěva knihovny“; 2017/2018 „12.“ + „16. 2. 2018 – Barevný týden - Olympiáda“. Očekávané správně: rozsah jako jedno datum, např. „3.–5. 4. 2023“.

## Kroky

### 1. Výpis /aktuality/ – desktop 1440×900
1.1 Otevři /aktuality/ kliknutím na „Aktuálně“ v menu. Ověř titulek, drobečky (klikni „Úvod“ → `/`, Zpět), H1, perex, fotku v hlavičce, zvýraznění „Aktuálně“ (bez rozbalení). **[foto]**
1.2 Boční menu: 3 roky + „Starší aktuality“ + 10 odsazených let pod ním. Všimni si, že „2024/2025“ je v menu dvakrát (jednou pro články, jednou v archivu).
1.3 Klikni postupně na **všech 14 odkazů** bočního menu. Po každém: adresa končí správnou kotvou (`#rok-2026-2027`, `#rok-2025-2026`, `#rok-2024-2025`, `#archiv`, a pro vnořené `#rok-2024-2025-archiv`, `#rok-2023-2024` … `#rok-2015-2016`), stránka plynule sjede a **příslušný nadpis je vidět hned pod lepivou hlavičkou** (není zakrytý). První „2024/2025“ → nadpis H2 „Školní rok 2024/2025“ nad článkem „Výsledky voleb…“; vnořené „2024/2025“ → H3 „Školní rok 2024/2025“ v archivu. Boční menu zůstává při posouvání viditelné (lepí se). **[foto]** alespoň 3 cílů.
1.4 Posouvej po obrazovkách od začátku až k patičce (stránka je velmi dlouhá – nepřeskakuj). Ověř: pořadí a počty článků v letech (5 / 20 / 1) a jejich nadpisy a data dle referenčního seznamu; tabulky v článcích 2, 3, 26 se vejdou; obrázek loga v článku 8 načtený; mezi články jsou zřetelné oddělovače/mezery. **[foto]** každé ~5. obrazovky.
1.5 Archiv: spočítej položky v každém roce a „bez data“ dle tabulky (stačí počítat ze screenshotů; při nejasnosti zapiš rozdíl). Seznam ve 2 sloupcích čitelný, data zarovnaná. Ověř 6 podezřelých položek. **[foto]** roku 2022/2023.
1.6 Najetím ověř cíle 5 odkazů v archivu a 7 odkazů v seznamu dokumentů (PDF adresy na podbelohorska.cz/ke-stazeni/…, weby dle textu).
1.7 Ve výpisu klikni na nadpis každého z 26 článků (H2 odkaz) → otevře se jeho stránka se stejným H1 → Zpět (výpis se vrátí na stejné místo – zapiš, pokud ne). V článku 3 klikni na „Den otevřených dveří“ v tabulce → článek 2. Zpět.

### 2. Všech 26 článků – desktop 1440×900
Pro **každý článek 1–26** (otevírej kliknutím z výpisu):
2.1 Ověř titulek panelu, drobečky, H1, datum dle tabulky, fotku v hlavičce stránky, zvýrazněné „Aktuálně“ v menu, boční menu „Školní roky“ (14 odkazů).
2.2 Posuň po obrazovkách až k patičce; ověř obsah (sloupec „Obsah / odkazy“), tabulky, obrázek, odstavce; text má čitelnou délku řádku (ne přes celou šířku 1440 px).
2.3 Klikni na všechny odkazy v obsahu článku (FG → /fotogalerie/, „Školní družina“ → /druzina/, „Den otevřených dveří“ → článek 2; mailto jen najetím), Zpět.
2.4 Klikni „← Všechny aktuality“ → /aktuality/ (nahoře). Zpět.
2.5 U článků 1, 13 a 26 navíc klikni v drobečcích na „Aktuality“ → /aktuality/; a v bočním menu na „2025/2026“ a na vnořené „2019/2020“ → /aktuality/ sjede na správný nadpis. Zpět.
Výsledek zapiš jako 1 řádek na článek (H1 OK, datum OK, obsah OK, odkazy OK, poznámka). **[foto]** článků 1, 2, 8, 17, 26.

### 3. Výpis /aktuality/ – tablet 768×1024
3.1 F5. Místo bočního menu pruh 4 štítků (2026/2027, 2025/2026, 2024/2025, Starší aktuality); vnořené roky archivu nejsou dostupné (zapiš jako postřeh: na tabletu nelze skočit na konkrétní starší rok). Klikni na každý ze 4 štítků → správný nadpis, nezakrytý hlavičkou. **[foto]**
3.2 Posuň až dolů; archiv ve 2 sloupcích, nic nepřetéká.

### 4. Výpis /aktuality/ – mobil 375×812
4.1 F5. Pruh 4 štítků; pokud se nevejdou, jde posunout do strany. Klikni na každý → nadpis **není schovaný pod hlavičkou** (pokud je, FAIL Střední). **[foto]**
4.2 Posuň až dolů (po obrazovkách). Tabulky článků 2, 3, 26 se posouvají jen uvnitř rámečku (celá stránka bez vodorovného posuvníku); archiv v 1 sloupci; dlouhé položky archivu (COVID-19 …) se zalamují; seznam dokumentů čitelný. **[foto]** archivu a tabulky článku 3.

### 5. Všech 26 článků – mobil 375×812
Pro **každý článek 1–26**:
5.1 Otevři ho (z výpisu nebo adresou z tabulky), ověř H1 (dlouhé nadpisy č. 17, 14, 22, 25 se zalamují, nepřetékají), datum, pruh 4 štítků nad obsahem.
5.2 Posuň až k patičce; obsah čitelný, tabulky (č. 2, 3, 26) uvnitř rámečku, obrázek (č. 8) v šířce obrazovky.
5.3 Klikni „← Všechny aktuality“ → /aktuality/. (Odkazy v obsahu stačí na mobilu ověřit u č. 3, 11, 13.)
Zapiš 1 řádek na článek. **[foto]** článků 3, 8, 17.
5.4 Na jednom článku otevři hamburger → „Aktuálně“ zvýrazněné. Zavři. Vrať viewport na desktop.

## Formát výsledků

Výsledek ulož jako Markdown do souboru **`C:\Users\david\Desktop\projects\skola-web\testy\e2e\vysledky\scenar-06.md`** (pokud nemůžeš zapisovat soubory, vypiš celý výsledek jako poslední zprávu). Struktura:

```markdown
# Výsledky – Scénář 06: Výpis aktualit, archiv a všech 26 článků (desktop + mobil)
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
| S06-01 | Střední | /kontakty/ | 375×812 | … | … | … |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
## Poznámky a návrhy (UX postřehy, které nejsou chybou)
```

Závažnost: **Kritická** = stránka nefunguje / nejde se dostat k obsahu / ztráta dat v CMS; **Vysoká** = chybný nebo chybějící obsah, nefunkční odkaz, rozbité rozložení, změna z CMS se neprojeví; **Střední** = zjevná vizuální vada (překryv, useknutý text, vodorovný posuvník), nekonzistence; **Nízká** = kosmetika, drobný překlep, UX návrh.

Každý řádek tabulky kroků musí mít konkrétně vyplněnou „Skutečnost“ (co jsi viděl), ne jen „jak očekáváno“.
