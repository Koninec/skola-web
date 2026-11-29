# Scénář 01 – Úvodní stránka na desktopu (hlavička, menu, všechny sekce, patička)

> Tento text je kompletní zadání. Vlož ho do nové session (Claude Sonnet) s přístupem k prohlížeči. Nemáš žádný další kontext – vše potřebné je zde.

## Cíl
Jako člověk u počítače projít **úvodní stránku** webu ZŠ Podbělohorská na desktopových šířkách, rozbalit každé podmenu, kliknout na **každý odkaz a tlačítko** na úvodní stránce (včetně hlavního menu, podmenu a patičky) a ověřit obsah, rozložení a vzhled.

## Předpoklady
- Web běží na `http://localhost:8082` (Eleventy dev server). Pokud se nenačte, ukonči test a zapiš to.
- Prohlížeč: Chrome (Claude in Chrome) nebo vestavěný prohlížeč. Používej vlastní okno / panel.
- Viewporty: **1440×900** (hlavní), **1024×768** (hranice desktopu), **1920×1080** (široký monitor).
- Rozsah: jen `http://localhost:8082/` + cílové stránky odkazů (na nich jen ověř H1 a vrať se). Podrobný test podstránek dělají jiné scénáře.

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


## Očekávaný obsah úvodní stránky (shora dolů)
1. **Hero** (velká fotka školy se ztmavením zleva): H1 „Dobrý začátek vede k dobrému konci“, text „Škola I. stupně nad parkem Klamovka – malá škola s rodinným charakterem v klidné vilové čtvrti.“, tlačítko „Poznejte naši školu“ (→ kotva `#o-skole`).
2. **Dlaždice** (4 fotky s popiskem na pruhu): Školní rok → /skolni-rok/ · Školní jídelna → /jidelna/ · Školní družina → /druzina/ · Fotogalerie → /fotogalerie/. Na desktopu 4 v řadě.
3. **Aktuality**: nadpis „Aktuality“, vpravo odkaz „Všechny aktuality“ (→ /aktuality/). 5 tmavých karet; na desktopu (≥1024 px) je první karta vlevo přes dva řádky (vyšší), další 4 vpravo v mřížce 2×2. Každá karta: ilustrační fotka, nadpis, datum, text, „PŘEČTI SI VÍCE →“. Celá karta je klikací.
   | Pořadí | Nadpis karty | Řádek s datem | Začátek textu | Cíl |
   |---|---|---|---|---|
   | 1 (velká) | Vánoční dílny | úterý 15. 12. 2026, 16.00–19.00, hlavní budova školy | „V učebnách budou připraveny dílničky…“ | /aktuality/vanocni-dilny-2026/ |
   | 2 | Den otevřených dveří | úterý 24. 11. 2026 | „Vážení rodiče, od 14.00 do 16.30…“ | /aktuality/den-otevrenych-dveri-2026/ |
   | 3 | Co nás čeká v listopadu? | listopad 2026 | „12. 11. Třídní schůzky · 16. 11. Ředitelské volno · …“ | /aktuality/co-nas-ceka-v-listopadu-2026/ |
   | 4 | Halloweenská stezka v ŠD | 15. 10. 2026 | „Na školní zahradě se odpoledne sešli duchové…“ | /aktuality/halloweenska-stezka-sd-2026/ |
   | 5 | Podbělohorská olympiáda | 14. 9. 2026 | „V pondělí dopoledne proběhla v naší škole…“ | /aktuality/podbelohorska-olympiada-2026/ |
4. **O škole** (světlejší pruh): vlevo logo školy, vpravo H2 „O škole“, text „Jsme škola I. stupně 1.-5. ročník. Do areálu školy patří zahrada…“, 3 odrážky s fajfkou („Od I. tříd povinná výuka anglického jazyka.“, „Každá třída vyjíždí jednou za rok na školu v přírodě.“, „Kvalifikovaný a stabilní pedagogický sbor.“), tlačítko „Více o škole“ → /zakladni-informace/.
5. **Nejbližší termíny**: H2 „Nejbližší termíny“, vpravo „Celý školní rok“ → /skolni-rok/. 4 karty (na desktopu 4 v řadě), velké číslo dne + měsíc v 2. pádě:
   | Karta | Datum | Název | Doplněk | Cíl |
   |---|---|---|---|---|
   | 1 | 15. prosince | Vánoční dílny | úterý, 16.00–19.00 | /aktuality/vanocni-dilny-2026/ |
   | 2 | 23. prosince | Vánoční prázdniny | do 3. 1. 2027 | /skolni-rok/#organizace |
   | 3 | 14. ledna | Pololetní třídní schůzky | čtvrtek, I.–V. třídy | /skolni-rok/#tridni-schuzky |
   | 4 | 29. ledna | Pololetní prázdniny | pátek | /skolni-rok/#organizace |
6. **Rychlý kontakt** (pruh): nadpis „Rychlý kontakt“, položky „Kancelář 774 115 292“, „Ředitel 774 873 763“, „Vedoucí ŠD 774 115 293“, „E-mail reditelna@podbelohorska.cz“, tlačítko „Všechny kontakty“ → /kontakty/. Na desktopu vše v jedné řadě.
7. **Patička** – viz referenční popis.

## Kroky

### 1. Načtení a hlavička (1440×900)
1.1 Nastav viewport 1440×900, otevři `http://localhost:8082/`. **Očekáváno:** stránka se načte bez chyb, titulek panelu „ZŠ Podbělohorská – Základní škola Praha 5 - Smíchov“, písmo je bezpatkové (Noto Sans), ne Times. **[foto]**
1.2 Zkontroluj hlavičku: logo vlevo, svislá čára + „Základní škola Praha 5 - Smíchov“, vpravo 3 řádky kontaktů, tlačítko „EduPage“, žádný hamburger. Menu: 6 položek v jednom řádku, 3 se šipkou dolů. Žádná položka není zvýrazněná.
1.3 Najeď myší na telefon „774 115 292“ v hlavičce → stavový řádek `tel:+420774115292`. Na e-mail → `mailto:reditelna@podbelohorska.cz`.
1.4 Klikni na „EduPage“ v hlavičce → otevře se https://portal.edupage.org (externí – jen ověř načtení), vrať se Zpět.

### 2. Hlavní menu a podmenu (1440×900)
2.1 Najeď myší na „O škole“ → plynule se rozbalí bílý panel se 4 položkami v pořadí Kontakty, Základní informace, GDPR, Stížnosti. Panel není useknutý, překrývá hero (je nad ním), text čitelný. **[foto]** Odjeď myší → panel zmizí.
2.2 Totéž pro „Zaměstnanci“ (Vedení školy, Pedagogický sbor) a „Info pro rodiče“ (Školní rok, Školní družina, Zájmové kroužky, Školní jídelna, Časté dotazy). **[foto]** každého.
2.3 Přejeď myší z „O škole“ přímo dolů do panelu a po položkách – panel se nesmí zavřít dřív, než na položku dojedeš.
2.4 Klikni postupně na všech **17 odkazů menu** (6 hlavních + 11 v podmenu). U každého ověř adresu a H1, ověř zvýraznění sekce v menu (barevný text u „O škole“, „Zaměstnanci“, „Info pro rodiče“, „Aktuálně“, „Dokumenty ke stažení“, „Fotogalerie“) a vrať se Zpět na úvod:
   | Odkaz | Adresa | H1 |
   |---|---|---|
   | Aktuálně | /aktuality/ | Aktuality |
   | O škole | /zakladni-informace/ | Základní informace |
   | Kontakty | /kontakty/ | Kontakty |
   | Základní informace | /zakladni-informace/ | Základní informace |
   | GDPR | /gdpr/ | GDPR |
   | Stížnosti | /stiznosti/ | Stížnosti |
   | Zaměstnanci | /vedeni-skoly/ | Vedení školy |
   | Vedení školy | /vedeni-skoly/ | Vedení školy |
   | Pedagogický sbor | /pedagogicky-sbor/ | Pedagogický sbor |
   | Info pro rodiče | /skolni-rok/ | Školní rok |
   | Školní rok | /skolni-rok/ | Školní rok |
   | Školní družina | /druzina/ | Školní družina |
   | Zájmové kroužky | /krouzky/ | Zájmové kroužky |
   | Školní jídelna | /jidelna/ | Školní jídelna |
   | Časté dotazy | /caste-dotazy/ | Časté dotazy |
   | Dokumenty ke stažení | /dokumenty/ | Dokumenty ke stažení |
   | Fotogalerie | /fotogalerie/ | Fotogalerie |
2.5 Na libovolné podstránce (např. /gdpr/) najeď na „O škole“ → v podmenu má „GDPR“ světlé podbarvení. Klikni na logo → vrátí se na `/`.

### 3. Hero a dlaždice (1440×900)
3.1 Zkontroluj texty hera dle očekávání, fotka načtená, text čitelný na ztmavení. **[foto]**
3.2 Klikni „Poznejte naši školu“ → stránka plynule sjede na sekci „O škole“, adresa končí `#o-skole`, nadpis „O škole“ není schovaný pod lepivou hlavičkou. Stiskni Zpět → adresa bez kotvy, stránka nahoře.
3.3 Dlaždice: 4 v jedné řadě, každá s jinou fotkou (načtenou), popisek čitelný. Najeď myší na dlaždici → fotka ztmavne a pruh s popiskem se zvětší. **[foto]**
3.4 Klikni na každou ze 4 dlaždic → ověř adresu + H1 (Školní rok / Školní jídelna / Školní družina / Fotogalerie), vrať se Zpět.

### 4. Aktuality (1440×900)
4.1 Posuň na sekci Aktuality. Ověř nadpis, odkaz „Všechny aktuality“, rozložení (velká karta vlevo přes 2 řádky, 4 menší vpravo 2×2) a obsah všech 5 karet dle tabulky (nadpis, řádek s datem, začátek textu, „PŘEČTI SI VÍCE →“). Všech 5 fotek načtených, karty stejně vysoké v řádku, text nepřetéká. **[foto]**
4.2 Najeď myší na kartu → zprůhlední (ztlumí se). Kurzor ruka na celé ploše karty.
4.3 Klikni na kartu 1 do **obrázku**, kartu 2 na **„Přečtěte si více →“**, karty 3–5 na **nadpis**. Vždy ověř adresu a H1 článku (H1 je plný nadpis článku, např. „Den otevřených dveří – úterý 24. 11. 2026“), vrať se Zpět.
4.4 Klikni „Všechny aktuality“ → /aktuality/, H1 „Aktuality“. Zpět.

### 5. O škole, termíny, rychlý kontakt (1440×900)
5.1 Sekce O škole: logo vlevo načtené (ne roztažené/deformované), texty a 3 odrážky dle očekávání. Klikni „Více o škole“ → /zakladni-informace/. Zpět.
5.2 Nejbližší termíny: 4 karty v řadě, obsah dle tabulky (den velkým písmem, měsíc, název, doplněk). Najeď myší na kartu → zvýrazní se okraj a název. **[foto]**
5.3 Klikni na každou ze 4 karet: karta 1 → článek „Vánoční dílny“; karty 2 a 4 → /skolni-rok/ a stránka je posunutá na nadpis „Organizace školního roku 2026/27“ (nadpis viditelný pod hlavičkou); karta 3 → nadpis „Plán třídních schůzek“. Vždy Zpět.
5.4 Klikni „Celý školní rok“ → /skolni-rok/ nahoře. Zpět.
5.5 Rychlý kontakt: vše v jedné řadě, texty dle očekávání. Najeď na 3 telefony → `tel:+420774115292`, `tel:+420774873763`, `tel:+420774115293`; na e-mail → `mailto:reditelna@podbelohorska.cz`. Klikni „Všechny kontakty“ → /kontakty/. Zpět.

### 6. Patička (1440×900)
6.1 Posuň až na úplný konec. Patička ve 3 sloupcích (Menu / Kontaktujte nás / Zvonění), obsah přesně dle referenčního popisu, tabulka zvonění 5 řádků zarovnaná. **[foto]**
6.2 Klikni na všech 8 odkazů sloupce „Menu“ → ověř adresu a H1 (Aktuality, Základní informace, Kontakty, Vedení školy, Školní rok, Dokumenty ke stažení, Fotogalerie, GDPR). Vždy Zpět.
6.3 Najeď na „Ředitel: 774 873 763“ (`tel:+420774873763`), „Kancelář: 774 115 292“ (`tel:+420774115292`) a e-mail (`mailto:reditelna@podbelohorska.cz`).
6.4 Klikni „EduPage“ (patička), „Městská část Praha 5“ a „Facebook“ → otevřou se https://portal.edupage.org, https://www.praha5.cz/stitky/skolstvi/, https://www.facebook.com/profile.php?id=61552289922680 (na Facebooku odmítni nepovinné cookies, nepřihlašuj se). Zapiš, zda se otevírají ve stejném nebo novém panelu. Zpět.
6.5 Klikni „Unsplash“ v posledním řádku → otevře se https://unsplash.com v **novém** panelu. Panel zavři.

### 7. Celé posouvání a lepivá hlavička (1440×900)
7.1 Načti `/` znovu, posouvej po obrazovkách až dolů. Na každé obrazovce: hlavička zůstává nahoře, nic se pod ní „neprosvítá“ ani nepřekrývá, sekce mají konzistentní mezery, žádný vodorovný posuvník. **[foto]** každé obrazovky (zapiš počet obrazovek).
7.2 F5 na posunuté stránce → stránka se znovu načte bez rozbití rozložení.

### 8. Šířka 1024×768 (hranice desktopu)
8.1 Nastav 1024×768, načti `/`. Hlavička: kontakty i EduPage viditelné, menu v jednom řádku (6 položek se vejde), žádný hamburger. **[foto]**
8.2 Rozbal všechna 3 podmenu – panel „Info pro rodiče“ nesmí přesahovat pravý okraj okna.
8.3 Aktuality stále v desktopovém rozložení (velká karta vlevo), termíny 4 v řadě, rychlý kontakt v jedné řadě, patička 3 sloupce. Posuň až dolů, vizuální kontrola, žádný vodorovný posuvník. **[foto]**

### 9. Šířka 1920×1080
9.1 Nastav 1920×1080, načti `/`. Obsah je vycentrovaný v rozumné šířce, hero fotka pokrývá celou šířku bez pixelizace/opakování, dlaždice nejsou absurdně velké. Posuň až dolů. **[foto]**
9.2 Vrať viewport na desktop (výchozí).

## Formát výsledků

Výsledek ulož jako Markdown do souboru **`C:\Users\david\Desktop\projects\skola-web\testy\e2e\vysledky\scenar-01.md`** (pokud nemůžeš zapisovat soubory, vypiš celý výsledek jako poslední zprávu). Struktura:

```markdown
# Výsledky – Scénář 01: Úvodní stránka na desktopu (hlavička, menu, všechny sekce, patička)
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
| S01-01 | Střední | /kontakty/ | 375×812 | … | … | … |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
## Poznámky a návrhy (UX postřehy, které nejsou chybou)
```

Závažnost: **Kritická** = stránka nefunguje / nejde se dostat k obsahu / ztráta dat v CMS; **Vysoká** = chybný nebo chybějící obsah, nefunkční odkaz, rozbité rozložení, změna z CMS se neprojeví; **Střední** = zjevná vizuální vada (překryv, useknutý text, vodorovný posuvník), nekonzistence; **Nízká** = kosmetika, drobný překlep, UX návrh.

Každý řádek tabulky kroků musí mít konkrétně vyplněnou „Skutečnost“ (co jsi viděl), ne jen „jak očekáváno“.
