# Scénář 04 – Sekce „Info pro rodiče“ (5 stránek × 3 šířky, všechny rozbalovací otázky)

> Tento text je kompletní zadání. Vlož ho do nové session (Claude Sonnet) s přístupem k prohlížeči. Nemáš žádný další kontext – vše potřebné je zde.

## Cíl
Projít jako člověk stránky **Školní rok, Školní družina, Zájmové kroužky, Školní jídelna, Časté dotazy** na desktopu, tabletu a mobilu: každou až dolů, každou tabulku, **každou rozbalovací otázku (14 + 2)** a **každý odkaz na kotvu** (že dopadne na správný nadpis a ten není schovaný pod lepivou hlavičkou).

## Předpoklady
- Web běží na `http://localhost:8082`. Pokud se nenačte, ukonči test a zapiš to.
- Prohlížeč: Chrome (Claude in Chrome) nebo vestavěný prohlížeč, vlastní okno / panel.
- Viewporty: **1440×900**, **768×1024**, **375×812** (pod 768 px po změně F5).
- Externí odkazy (strava.cz) jen najetím ověř cíl (otevírá je scénář 05). Interní odkazy a kotvy klikni všechny.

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


## Očekávaný obsah stránek (všechny v sekci „Info pro rodiče“; boční menu / štítky: Školní rok · Školní družina · Zájmové kroužky · Školní jídelna · Časté dotazy; drobečky „Úvod › Info pro rodiče › …“, kde „Info pro rodiče“ → /skolni-rok/)

### A. /skolni-rok/ – „Školní rok“
- Perex „Organizace školního roku 2026/27, plán třídních schůzek a rozpis zvonění.“
- H2 „Organizace školního roku 2026/27“ (kotva `#organizace`) – tabulka Období / Od / Do / Dny, **8 řádků**: Začátek vyučování – / 1. 9. 2026 / út · Podzimní prázdniny 29. 10. 2026 / 30. 10. 2026 / čt–pá · Vánoční prázdniny 23. 12. 2026 / 3. 1. 2027 / st–ne · Pololetní prázdniny – / 29. 1. 2027 / pá · Jarní prázdniny 22. 2. 2027 / 28. 2. 2027 / po–ne · Velikonoční prázdniny – / 25. 3. 2027 / čt · Konec vyučování – / 30. 6. 2027 / st · Hlavní prázdniny 1. 7. 2027 / 31. 8. 2027 / čt–út. Pod tabulkou rámeček „Vyučování ve školním roce 2027/2028 začíná ve středu **1. 9. 2027**.“
- H2 „Plán třídních schůzek“ (`#tridni-schuzky`) – seznam **6 položek** s tučným datem (1. 9. 2026 … 17. 6. 2027); od 768 px ve 2 sloupcích.
- H2 „Zvonění ve škole a přestávky“ (`#zvoneni`) – „Dopolední vyučování:“ + tabulka Hodina / Čas, **5 řádků** (shodné se zvoněním v patičce).
- H2 „Další informace pro rodiče“ – 3 dlaždice-odkazy: „Školní družina“ (Provoz, platby a oddělení ŠD) → /druzina/ · „Školní jídelna“ (Ceny obědů, platby a odhlašování) → /jidelna/ · „Zájmové kroužky“ (Přehled kroužků 2026/2027) → /krouzky/. Desktop 3 v řadě, tablet 2, mobil 1.

### B. /druzina/ – „Školní družina“
- Perex „Provoz denně od 6.30 do 17.30 hodin, přihlašování, úplata a rozdělení do oddělení.“
- 2 rámečky „Provoz“ a „Kontakt“ (Jitka Fleková, mailto vedoucidruziny@podbelohorska.cz).
- H2 „Přihlašování žáků do ŠD na školní rok 2026/2027“ (`#prihlasovani`), datum 10. 4. 2026, 4 odstavce (mailto vedoucidruziny@…).
- H2 „Stanovení platby za ŠD“ (`#platba`) – 500,- Kč měsíčně, seznam 6 položek s fajfkou, podpis, rámeček s platbou (účet 19-130892369/0800, 2 odrážky), tabulka Doba / Úplata **4 řádky** (jeden týden 125,- Kč … celý měsíc 500,- Kč), H3 „Navýšení úplaty za školní družinu“ s datem 30. 5. 2025.
- H2 „Rozdělení dětí do jednotlivých oddělení školní družiny“ (`#oddeleni`) – tabulka Budova / Oddělení / Třídy / Vychovatelka, **5 řádků** (I.–V. oddělení ŠD).
- H2 „Režim pobytu ve školní družině“ (`#rezim`) – tabulka Čas / Činnost **3 řádky** (11.45–14.00, 14.00–15.00, 15.00–17.30 hod).
- H2 „O družině“ (`#o-druzine`) – 3 odstavce, odkaz „Zájmové kroužky“ → /krouzky/.

### C. /krouzky/ – „Zájmové kroužky“
- Perex „Přehled kroužků ve školním roce 2026/2027 – dny, časy a termíny zahájení.“
- H2 „Kroužky v roce 2026/2027“ – tabulka Den / Pořadatel / kroužek / Čas / Náplň / Zahájení, **14 řádků** (Pondělí Jsme in-line 14.00–15.00 … Pátek Olymp florbal 14.00–15.00 od 2. 10. 2026).
- Rámeček: kroužky ŠD jsou bezplatné, odkaz „Školní družina“ → /druzina/.

### D. /jidelna/ – „Školní jídelna“
- Perex „Ceny obědů, placení, odhlašování stravy a jídelníček v aplikaci strava.cz.“
- H2 „Informace ke stravování“ (`#ceny`) – tabulka Kategorie / Cena za oběd / Měsíčně, **2 řádky** (39,- Kč/oběd 858,- Kč; 40,- Kč/oběd 880,- Kč); čip 123,- Kč; telefony 731 485 166 a 774 115 292.
- H2 „Jídelníček a přihlášení do systému“ (`#jidelnicek`) – 2 dlaždice-odkazy: „Aktuální jídelníček“ → https://www.strava.cz/istravne/?_zarizeni=6724&_jidelnicek=A · „Přihlášení do systému“ → https://www.strava.cz/istravne/?_zarizeni=6724&_prihlaseni=A; odkaz „Návod k používání internetové aplikace“ → kotva `#navod`.
- H2 „Placení obědů“ (`#platby`), H2 „Odhlašování a změny stravy“ (`#odhlasovani`, 4 odrážky, telefony), H2 „Dodavatel obědů“ (`#dodavatel`, 2 karty: Luděk Vocelka; A. Dvořáková).
- H2 „Podrobné informace“ (`#podrobne`) – **2 rozbalovací položky** (zavřené): „Nárok na odebírání školních obědů“ (5 odstavců, podpis Mgr. Martin Krupa) a „Návod k používání internetové aplikace pro objednávání stravy“ (`#navod`; H3 Výdej stravy, Placení obědů, Upozornění, Prohlížení jídelníčku; uvnitř odkazy strava.cz a 2 telefony).
- H2 „Školní mléko a ovoce do škol“ (`#projekty`) – 2 rámečky.

### E. /caste-dotazy/ – „Časté dotazy“
- Perex „Rychlé odpovědi na otázky ke školnímu roku, družině, obědům a kroužkům.“, úvodní věta, **14 rozbalovacích otázek** (všechny na začátku zavřené), pod nimi rámeček „Nenašli jste odpověď?“ (mailto reditelna@…, tel 774 115 292, odkaz „Kontakty“ → /kontakty/).
  | # | Otázka (text v řádku) | Odkaz na konci odpovědi | Cíl (nadpis, kam musí stránka sjet) |
  |---|---|---|---|
  | 1 | Kdy začíná a končí školní rok 2026/2027? | Organizace školního roku → | /skolni-rok/#organizace (Organizace školního roku 2026/27) |
  | 2 | Kdy jsou ve školním roce 2026/2027 prázdniny? (6 odrážek) | Organizace školního roku → | /skolni-rok/#organizace |
  | 3 | V kolik začíná vyučování a kdy zvoní? (5 odrážek) | Zvonění ve škole a přestávky → | /skolni-rok/#zvoneni |
  | 4 | Kdy jsou třídní schůzky? | Plán třídních schůzek → | /skolni-rok/#tridni-schuzky |
  | 5 | Jaká je provozní doba školní družiny a kdy si mohu dítě vyzvednout? | Režim pobytu ve školní družině → | /druzina/#rezim |
  | 6 | Kolik stojí školní družina a jak se platí? | Stanovení platby za ŠD → | /druzina/#platba |
  | 7 | Jak přihlásit dítě do školní družiny? (+ mailto vedoucidruziny@…) | Přihlašování do ŠD → | /druzina/#prihlasovani |
  | 8 | Kolik stojí oběd ve školní jídelně? | Informace ke stravování → | /jidelna/#ceny |
  | 9 | Jak a dokdy se platí obědy? | Placení obědů → | /jidelna/#platby |
  | 10 | Jak odhlásit oběd? (+ 2 telefony) | Odhlašování a změny stravy → | /jidelna/#odhlasovani |
  | 11 | Dítě onemocnělo – mohu si vyzvednout jeho oběd? | Nárok na odebírání školních obědů → | /jidelna/#podrobne (Podrobné informace) |
  | 12 | Kde najdu jídelníček? (+ odkaz strava.cz) | Jídelníček a přihlášení do systému → | /jidelna/#jidelnicek |
  | 13 | Dostávají žáci mléko a ovoce zdarma? | Školní mléko a ovoce do škol → | /jidelna/#projekty |
  | 14 | Jaké zájmové kroužky škola nabízí? | Přehled kroužků s časy → | /krouzky/ (nahoře) |
  Očekávaný počet rozbalovacích otázek je **14** – spočítej je na stránce; jiný počet zapiš jako FAIL.

## Kroky

### 1. Desktop 1440×900 – všechny stránky
Pro stránky A–E (otevírej přes hlavní menu → „Info pro rodiče“ → podmenu):
1.1 Ověř titulek panelu, drobečky (klikni na „Info pro rodiče“ → /skolni-rok/, Zpět), H1, perex, fotku v hlavičce stránky, zvýraznění „Info pro rodiče“ v menu, boční menu (5 položek, aktuální zvýrazněná). Klikni na všech 5 položek bočního menu. **[foto]**
1.2 Posouvej po obrazovkách až k patičce; boční menu se lepí a nepřekrývá obsah. Ověř obsah dle popisu, **spočítej řádky všech tabulek** (A: 8 a 5; B: 4, 5, 3; C: 14; D: 2), položky seznamů a dlaždice. **[foto]** každé tabulky.
1.3 Stránka A: klikni na 3 dlaždice „Další informace pro rodiče“ → cíle, Zpět. Porovnej tabulku zvonění s tabulkou „Zvonění“ v patičce – musí být shodné.
1.4 Stránka B a C: klikni na interní odkazy (B: „Zájmové kroužky“; C: „Školní družina“), Zpět. Mailto/tel ověř najetím.
1.5 Stránka D: najeď na obě dlaždice strava.cz (cíle dle popisu, `&` v adrese, ne `&amp;`). Klikni na odkaz „Návod k používání internetové aplikace“ → stránka sjede na rozbalovací položku „Návod k používání…“. Zapiš, zda se položka **sama rozbalila** (ideální stav), nebo zůstala zavřená (pak UX nález Nízká). **[foto]**
1.6 Stránka D, rozbalovací položky: klikni na „Nárok na odebírání školních obědů“ → rozbalí se, obsah dle popisu; klikni znovu → sbalí se. Totéž pro „Návod…“; v rozbaleném návodu posuň až na konec („Děkuji a přeji vám příjemnou práci s novým systémem.“), najeď na 2 odkazy strava.cz a 2 telefony. Ověř, že lze mít obě položky otevřené současně. **[foto]** rozbalené.
1.7 Stránka E: spočítej rozbalovací otázky. Pro **každou otázku**: klikni na řádek → odpověď se rozbalí (ikonka/šipka změní stav), text čitelný; klikni na odkaz na konci odpovědi → přejde na cílovou stránku a **sjede na správný nadpis**, který je vidět celý pod lepivou hlavičkou; Zpět (stránka E se vrátí, zapiš, zda zůstala otázka rozbalená); klikni na otázku znovu → sbalí se. Výsledek zapiš pro každou otázku zvlášť. **[foto]** otázky 2 rozbalené a cíle otázky 11.
1.8 Stránka E: otevři najednou 3 otázky → všechny zůstanou otevřené (nejde o „akordeon“, který zavírá ostatní – zapiš skutečné chování). Rámeček „Nenašli jste odpověď?“: mailto a tel najetím, „Kontakty“ kliknutím.

### 2. Tablet 768×1024
2.1 Pro A–E: F5, místo bočního menu pruh 5 štítků; pokud se nevejdou, pruh jde posunout do strany a lze dojet na „Časté dotazy“; aktuální štítek tmavý. Klikni na každý štítek. **[foto]**
2.2 Posuň každou stránku až dolů. Tabulka kroužků (5 sloupců) – vejde se, nebo se posouvá uvnitř rámečku; celá stránka bez vodorovného posuvníku. Plán třídních schůzek ve 2 sloupcích. Dlaždice-odkazy 2 v řadě. **[foto]** /krouzky/.
2.3 Na stránce E rozbal otázky 1, 7 a 14, klikni na jejich odkazy → nadpis cíle viditelný pod hlavičkou (hlavička je na tabletu vyšší – ověř!). Zpět.

### 3. Mobil 375×812
3.1 Pro A–E: F5, posuň až dolů, vizuální kontrola (dlouhé texty, čísla účtů „115-774290267/0100“ a „19-130892369/0800“ se nelámou mimo obrazovku). **[foto]** každé stránky alespoň 1×.
3.2 Tabulky: /krouzky/ (14 řádků × 5 sloupců), /skolni-rok/ organizace (4 sloupce), /druzina/ oddělení (4 sloupce) – posouvají se vodorovně jen uvnitř rámečku, záhlaví a první sloupec čitelné. Vyzkoušej vodorovný posun prstem/tažením. **[foto]**
3.3 Stránka E: rozbal a zase sbal **všech 14 otázek** na mobilu (text odpovědí se zalamuje, nic nepřetéká). U otázek 1, 5, 8, 11 a 13 klikni na odkaz → **ověř, že cílový nadpis není schovaný pod lepivou hlavičkou** (na mobilu je hlavička 64 px; pokud je nadpis zakrytý, FAIL Střední). Zpět.
3.4 Stránka D: obě rozbalovací položky otevři, posuň až na konec, zavři. Odkaz „Návod k používání…“ → stejné ověření jako 1.5.
3.5 Na stránce A klikni na 3 dlaždice-odkazy (pod sebou, celé klikací), Zpět.
3.6 Vrať viewport na desktop.

## Formát výsledků

Výsledek ulož jako Markdown do souboru **`C:\Users\david\Desktop\projects\skola-web\testy\e2e\vysledky\scenar-04.md`** (pokud nemůžeš zapisovat soubory, vypiš celý výsledek jako poslední zprávu). Struktura:

```markdown
# Výsledky – Scénář 04: Sekce „Info pro rodiče“ (5 stránek × 3 šířky, všechny rozbalovací otázky)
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
| S04-01 | Střední | /kontakty/ | 375×812 | … | … | … |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
## Poznámky a návrhy (UX postřehy, které nejsou chybou)
```

Závažnost: **Kritická** = stránka nefunguje / nejde se dostat k obsahu / ztráta dat v CMS; **Vysoká** = chybný nebo chybějící obsah, nefunkční odkaz, rozbité rozložení, změna z CMS se neprojeví; **Střední** = zjevná vizuální vada (překryv, useknutý text, vodorovný posuvník), nekonzistence; **Nízká** = kosmetika, drobný překlep, UX návrh.

Každý řádek tabulky kroků musí mít konkrétně vyplněnou „Skutečnost“ (co jsi viděl), ne jen „jak očekáváno“.
