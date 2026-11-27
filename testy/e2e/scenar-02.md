# Scénář 02 – Úvodní stránka na tabletu a mobilu, hamburger menu, články na tabletu

> Tento text je kompletní zadání. Vlož ho do nové session (Claude Sonnet) s přístupem k prohlížeči. Nemáš žádný další kontext – vše potřebné je zde.

## Cíl
Ověřit úvodní stránku a mobilní navigaci na všech menších šířkách (tablet, mobil na výšku i na šířku, velmi úzký telefon, hranice breakpointů), projít **všechny odkazy hamburger menu** a na šířce tabletu **všech 26 stránek článků** až dolů.

## Předpoklady
- Web běží na `http://localhost:8082`. Pokud se nenačte, ukonči test a zapiš to.
- Prohlížeč: Chrome (Claude in Chrome) nebo vestavěný prohlížeč, vlastní okno / panel.
- Viewporty: **768×1024** (tablet), **1023×768** (těsně pod desktopem), **767×1024** (těsně pod tabletem), **375×812** (mobil), **320×568** (malý telefon), **812×375** (mobil na šířku). Šířky pod 768 px se v nástroji emulují jako dotykový mobil – po změně stránku znovu načti (F5).
- Breakpointy webu: pod 768 px mobil (hamburger), 768–1023 px tablet (vodorovné menu, boční menu jako „štítky“), od 1024 px desktop.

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


## Očekávané rozložení úvodní stránky podle šířky
| Prvek | 768–1023 px (tablet) | pod 768 px (mobil) |
|---|---|---|
| Hlavička | logo + podtitul, 3 řádky kontaktů, EduPage, vodorovné menu (menší písmo) | logo (menší), malé tlačítko EduPage, hamburger; kontakty a podtitul skryté; menu skryté |
| Hero | H1 „Dobrý začátek vede k dobrému konci“, text, tlačítko „Poznejte naši školu“ | totéž, nižší |
| Dlaždice | 4 v řadě (Školní rok, Školní jídelna, Školní družina, Fotogalerie) | 2×2 |
| Aktuality (5 karet) | první karta přes celou šířku, pak 2×2 | 5 karet pod sebou |
| O škole | logo vlevo (1/3), text vpravo | logo nad textem |
| Nejbližší termíny (4 karty) | 2×2 | 2×2 (pod 359 px jedna pod druhou) |
| Rychlý kontakt | 2 sloupce položek + tlačítko | 2 sloupce, e-mail přes celou šířku |
| Patička | 2 sloupce | 1 sloupec |

Obsah karet Aktualit (shora): 1 „Vánoční dílny“ (úterý 15. 12. 2026, 16.00–19.00, hlavní budova školy), 2 „Den otevřených dveří“ (úterý 24. 11. 2026), 3 „Co nás čeká v listopadu?“ (listopad 2026), 4 „Halloweenská stezka v ŠD“ (15. 10. 2026), 5 „Podbělohorská olympiáda“ (14. 9. 2026). Termíny: 15. prosince Vánoční dílny (úterý, 16.00–19.00) → článek Vánoční dílny; 23. prosince Vánoční prázdniny (do 3. 1. 2027) → /skolni-rok/#organizace; 14. ledna Pololetní třídní schůzky (čtvrtek, I.–V. třídy) → /skolni-rok/#tridni-schuzky; 29. ledna Pololetní prázdniny (pátek) → /skolni-rok/#organizace. Rychlý kontakt: Kancelář 774 115 292, Ředitel 774 873 763, Vedoucí ŠD 774 115 293, E-mail reditelna@podbelohorska.cz, tlačítko „Všechny kontakty“.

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


## Kroky

### 1. Tablet 768×1024 – úvodní stránka
1.1 Nastav 768×1024, otevři `http://localhost:8082/`. Ověř hlavičku dle tabulky: menu se vejde (případně zalomí do 2 řádků úhledně, bez překryvu s logem/kontakty), žádný hamburger. **[foto]**
1.2 Najeď myší na „O škole“, „Zaměstnanci“, „Info pro rodiče“ → podmenu se rozbalí (4 / 2 / 5 položek), nepřesahuje pravý okraj. **[foto]** „Info pro rodiče“.
1.3 Poznámka k dotyku: na skutečném tabletu nelze „najet myší“. Klikni (jedním klepnutím) na „O škole“ → stránka přejde rovnou na /zakladni-informace/ (podmenu se nestihne otevřít). Ověř, že na cílové stránce jsou ostatní stránky sekce dostupné přes pruh štítků (Kontakty, Základní informace, GDPR, Stížnosti). Zapiš jako UX postřeh, ne jako FAIL. Zpět.
1.4 Posouvej po obrazovkách až dolů, ověř každý prvek dle tabulky (tablet) a obsah karet/termínů/kontaktu. Žádný vodorovný posuvník. **[foto]** každé obrazovky.
1.5 Klikni na: tlačítko „Poznejte naši školu“ (sjede na O škole, nadpis neschovaný pod hlavičkou), všechny 4 dlaždice, všech 5 karet aktualit, „Všechny aktuality“, „Více o škole“, „Celý školní rok“, všechny 4 termíny (ověř, že cílový nadpis na /skolni-rok/ je vidět pod hlavičkou), „Všechny kontakty“. U každého ověř adresu a H1 a vrať se Zpět.

### 2. Hranice breakpointů
2.1 Nastav 1023×768, F5. Rozložení stále tabletové (karty aktualit: první přes celou šířku, termíny 2×2, patička 2 sloupce), menu vodorovné. **[foto]**
2.2 Nastav 767×1024, F5. Už mobilní hlavička s hamburgerem, kontakty skryté. **[foto]** Žádné „mezistavy“ (např. menu napůl viditelné).

### 3. Mobil 375×812 – úvodní stránka
3.1 Nastav 375×812, F5. Hlavička: logo, „EduPage“, hamburger se vejdou do jednoho řádku bez překryvu; hlavička ~64 px vysoká a lepivá. **[foto]**
3.2 Posouvej po obrazovkách až dolů, ověř všechny prvky dle tabulky (mobil). Nadpisy karet a dlouhá slova se nelámou nesmyslně, nic nepřetéká, tlačítka jsou dost velká na prst. **[foto]** každé obrazovky.
3.3 Klepni „Poznejte naši školu“ → sjede na „O škole“. **Zkontroluj, zda nadpis „O škole“ není schovaný pod lepivou hlavičkou** (na mobilu není rezerva pro hlavičku – pokud je nadpis zakrytý, zapiš FAIL Střední). **[foto]**
3.4 Klepni na termín „23. prosince Vánoční prázdniny“ → /skolni-rok/#organizace; ověř totéž pro nadpis „Organizace školního roku 2026/27“. Zpět.
3.5 Klepni na všechny 4 dlaždice, 5 karet aktualit, „Všechny aktuality“, „Více o škole“, „Celý školní rok“, zbylé 3 termíny, „Všechny kontakty“ → ověř cíle, Zpět.
3.6 V patičce (1 sloupec) klepni na všech 8 odkazů menu patičky → ověř H1, Zpět. Telefony a e-mail ověř najetím/dlouhým stiskem (nevolat).

### 4. Hamburger menu (375×812)
4.1 Klepni na hamburger → pod hlavičkou se otevře menu, ikona se změní na křížek (X). Menu obsahuje všech 6 hlavních položek a pod „O škole“, „Zaměstnanci“, „Info pro rodiče“ jejich podpoložky (celkem 17 odkazů) – podpoložky vizuálně odlišené (odsazení/menší písmo). **[foto]**
4.2 Pokud je menu vyšší než obrazovka, musí jít posunout uvnitř menu až na poslední položku „Fotogalerie“. Ověř, že se dá dojet na konec.
4.3 Klepni znovu na křížek → menu se zavře, ikona zpět na 3 čárky.
4.4 Otevři menu, stiskni Escape → menu se zavře.
4.5 Postupně pro **každý ze 17 odkazů**: otevři hamburger, klepni na odkaz → na nové stránce je menu zavřené, adresa a H1 odpovídají (Aktuálně → Aktuality; O škole → Základní informace; Kontakty; Základní informace; GDPR; Stížnosti; Zaměstnanci → Vedení školy; Vedení školy; Pedagogický sbor; Info pro rodiče → Školní rok; Školní rok; Školní družina; Zájmové kroužky; Školní jídelna; Časté dotazy; Dokumenty ke stažení; Fotogalerie). Vrať se Zpět.
4.6 Na stránce /jidelna/ otevři hamburger → „Info pro rodiče“ má barevný (akcentový) text, „Školní jídelna“ je odlišená. **[foto]**
4.7 Otevři menu a zkus posunout stránku za ním – zapiš, co se stane (posouvá se menu, nebo stránka pod ním?). Postřeh.

### 5. Malý telefon 320×568
5.1 Nastav 320×568, F5. Hlavička se vejde (logo, EduPage, hamburger – nic nepřetéká). **[foto]**
5.2 Posouvej až dolů: hero text se zalamuje, dlaždice 2×2 čitelné, karty aktualit čitelné, **termíny jsou v jednom sloupci** (pod sebou), rychlý kontakt čitelný, patička. Žádný vodorovný posuvník. **[foto]** každé obrazovky.
5.3 Otevři hamburger, dojeď na konec menu, zavři.

### 6. Mobil na šířku 812×375
6.1 Nastav 812×375, F5. Šířka ≥768 → tabletové rozložení (vodorovné menu, bez hamburgeru). Zapiš, jakou část výšky obrazovky zabírá lepivá hlavička + menu a zda je obsah pod ní ještě použitelný. **[foto]**
6.2 Posuň až dolů, vizuální kontrola. Rozbal podmenu „Info pro rodiče“ – vejde se do výšky okna? (pokud ne, zapiš).

### 7. Všech 26 článků na tabletu 768×1024
7.1 Nastav 768×1024, otevři `http://localhost:8082/aktuality/`. Pro **každý z 26 článků** z referenčního seznamu: klikni na jeho nadpis ve výpisu (nebo použij adresu z tabulky), pak na stránce článku:
   - ověř titulek panelu, drobečkovou navigaci, H1 a datum dle tabulky,
   - ověř pruh štítků nad obsahem: 4 štítky „2026/2027“, „2025/2026“, „2024/2025“, „Starší aktuality“ (vnořené roky archivu skryté), žádný štítek není tmavě zvýrazněný (zapiš, co vidíš),
   - posuň po obrazovkách až dolů k patičce (tabulky v článcích 2, 3 a 26 se vejdou nebo se posouvají uvnitř svého rámečku – celá stránka bez vodorovného posuvníku; obrázek v článku 8 načtený a nepřetéká),
   - klikni na odkazy uvedené ve sloupci „Obsah / odkazy“ (interní: ověř cíl a Zpět; mailto jen najetím),
   - klikni „← Všechny aktuality“ → /aktuality/.
   Výsledek zapiš do tabulky (1 řádek na článek). **[foto]** článků 3, 8, 17 a 26.
7.2 Na jednom článku (např. č. 10) klikni na štítek „2025/2026“ → přejde na /aktuality/ a sjede na nadpis „Školní rok 2025/2026“. Zpět. Klikni na „Starší aktuality“ → nadpis „Starší aktuality“. Zpět.
7.3 Vrať viewport na desktop.

## Formát výsledků

Výsledek ulož jako Markdown do souboru **`C:\Users\david\Desktop\projects\skola-web\testy\e2e\vysledky\scenar-02.md`** (pokud nemůžeš zapisovat soubory, vypiš celý výsledek jako poslední zprávu). Struktura:

```markdown
# Výsledky – Scénář 02: Úvodní stránka na tabletu a mobilu, hamburger menu, články na tabletu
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
| S02-01 | Střední | /kontakty/ | 375×812 | … | … | … |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
## Poznámky a návrhy (UX postřehy, které nejsou chybou)
```

Závažnost: **Kritická** = stránka nefunguje / nejde se dostat k obsahu / ztráta dat v CMS; **Vysoká** = chybný nebo chybějící obsah, nefunkční odkaz, rozbité rozložení, změna z CMS se neprojeví; **Střední** = zjevná vizuální vada (překryv, useknutý text, vodorovný posuvník), nekonzistence; **Nízká** = kosmetika, drobný překlep, UX návrh.

Každý řádek tabulky kroků musí mít konkrétně vyplněnou „Skutečnost“ (co jsi viděl), ne jen „jak očekáváno“.
