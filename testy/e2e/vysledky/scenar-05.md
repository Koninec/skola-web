# Výsledky – Scénář 05: Dokumenty, Fotogalerie a všechny externí odkazy a PDF na celém webu
- Tester: Claude Sonnet 5.5, 27. 11. 2026, cca 17:05 – 17:55
- Prohlížeč a nástroj: vestavěný prohlížeč aplikace Claude (`mcp__Claude_Browser__*`), vlastní záložka. Viewporty 1440×900, 768×1024, 375×812; na konci vrácen desktop.
- Souhrn: kroků celkem 25 · OK 16 · FAIL 3 · BLOCKED 6 · chyby: Kritická 0 · Vysoká 1 · Střední 2 · Nízká 2 (+ 1 známá „TEST“ uvedená v Souběhu)

## Důležité omezení prostředí (platí pro všechny kroky s PDF)
Vestavěný prohlížeč **PDF nezobrazuje, ale pokusí se je stáhnout**. Kliknutí na PDF na stránce zůstalo bez viditelné změny (stránka se nezměnila, nový panel se neotevřel) a přímé otevření adresy PDF vyvolalo uživateli dialog „uložit soubor“ (zde jsem ho nemohl zrušit). Proto jsem PDF **neklikal po jednom** (37× dialog by byl zátěž pro uživatele) a první stránku PDF jsem **nikde neviděl**. Místo toho jsem jako náhradu – mimo prohlížeč, bez stahování těla souboru – provedl HTTP `HEAD` všech 37 adres (`curl -I`) a popisky odkazů porovnal s adresami ve zdrojích (`cms-static/src/*.md`, `archiv.json`). Tyto kroky proto značím **BLOCKED** (nesplněno „fyzicky“), s doplňkovým nálezem v poznámce. To není FAIL webu (viz pravidlo scénáře).
Rovněž `mailto:`/`tel:` v tomto prohlížeči po kliknutí nevyvolá žádný dialog ani navigaci (nic se nestane).
Při testu mi několikrát „přeběhla“ stránka (dev server se přestavuje kvůli souběžným scénářům 08–10) – klik se pak minul; opakoval jsem.

## Kroky
| # | Krok | Očekáváno | Skutečnost | Výsledek | Screenshot / poznámka |
|---|------|-----------|------------|----------|-----------------------|
| 1.1 | /dokumenty/ přes hlavní menu, 1440×900 | Drobečky Úvod › Dokumenty ke stažení, H1, perex, zvýrazněné menu, bez bočního menu | Z úvodu klik na „Dokumenty ke stažení“ → /dokumenty/, titulek „Dokumenty ke stažení – ZŠ Podbělohorská“. Drobečky „ÚVOD / DOKUMENTY KE STAŽENÍ“, H1, perex „Školní řád, řády družiny a jídelny, kritéria přijetí a formuláře žádostí ve formátu PDF.“, položka v menu tmavě červená, obsah bez sloupce vlevo | OK | foto: tmavý pruh s kalendářem a připínáčkem v pozadí, text čitelný |
| 1.2 | Posun dolů, 4 skupiny / 11 PDF, hover | 4 H2, 11 řádků se štítkem PDF, hover mění vzhled | 4 skupiny: Školní družina (4), Přijetí a odhlášení (3), Řády a pravidla (3), Žádosti (1) = 11, pořadí podle tabulky. Každý řádek má červený štítek PDF + mezera + název (žádný text nalepený na štítek). Hover → řádek zbělá. Dole rámeček + patička (3 sloupce, řádek „© ZŠ Podbělohorská · Ilustrační fotografie: Unsplash“) | OK | Poznámka: seznam je užší a odsazený (~22 px zleva, vpravo mezera) oproti linii pod H2 – viz S05-05 |
| 1.3 | Klik na každé z 11 PDF | PDF se otevře, zapsat panel | Kliknuto 2× na „Žádost o uvolnění z výuky“: nic viditelného se nestalo, stejný panel, zůstala stránka /dokumenty/ (PDF se stahuje, viz omezení). Ostatních 10 neklikáno. Doplněk: `HEAD` všech 11 adres = 200 application/pdf; popisky odpovídají souborům dle tabulky A | BLOCKED | PDF se stahuje místo zobrazení; obsah 1. strany neověřen |
| 1.4 | 3 interní odkazy v rámečku | Základní informace, GDPR, Stížnosti → správné H1, Zpět | Základní informace → /zakladni-informace/ (H1 ZÁKLADNÍ INFORMACE); GDPR → /gdpr/ (H1 GDPR); Stížnosti → /stiznosti/ (H1 STÍŽNOSTI). Zpět vrátilo /dokumenty/ na původní scroll pozici (dole u rámečku) | OK | |
| 2.1 | /fotogalerie/ přes menu, 1440 | Drobečky, H1, perex, 2 dlaždice vedle sebe | „ÚVOD / FOTOGALERIE“, H1, perex „Fotografie ze školních akcí zveřejňujeme na Rajčeti a na Facebooku školy.“, úvodní odstavec, 2 černé dlaždice vedle sebe (v 3sloupcové mřížce, 3. buňka prázdná): „FOTOGALERIE NA RAJČETI – Kompletní fotogalerie školy na Rajče.net – podbelohorska.rajce.idnes.cz“, „FACEBOOK ŠKOLY – Aktuality a fotografie ze školních akcí“. Odstavec „Novinky ze školy najdete také v sekci Aktuálně.“ Menu: Fotogalerie zvýrazněno | OK | foto: pozadí fotoaparát, dlaždice černé s červenou linkou nahoře |
| 2.2 | Rajče a Facebook školy | Rajče se načte; Facebook profil / zeď | Rajče: načten „podbelohorska – seznam alb na Rajčeti“ (podbelohorska.rajce.idnes.cz), stejný panel, cookie lišta Rajče (neřešeno). Zpět OK. Facebook: „Zš Podbělohorská | Facebook“, přesměrováno na facebook.com/people/Zš-Podbělohorská/…; po „odmítnout volitelné cookies“ se zobrazí profil s přihlašovací zdí („Zobrazit víc na Facebooku“), stejný panel | OK | Zapsáno W5 a W3 |
| 2.3 | „Aktuálně“ + posun dolů | /aktuality/, Zpět, dolů | Klik → /aktuality/ (H1 AKTUALITY, výpis školní rok 2026/2027). Zpět → Fotogalerie. Posun dolů po obrazovkách: až k patičce „© ZŠ Podbělohorská · Ilustrační fotografie: Unsplash“ | OK | |
| 3.1 | PDF 12–30 na /zakladni-informace/ | Každé PDF se načte | PDF **neklikána** (viz omezení). Vizuálně prošla stránka po obrazovkách: Školní vzdělávací programy (2), Výroční zprávy 2025-26 … 2020-21 (6), Rozpočty 2026–2023 (4), Střednědobé výhledy 2027-2028 … 2024-2025 (4), Min. preventivní program (1), Usnesení RMČ/23/464/2026 + Výše úplaty 2026/2027 (2) = 19 odkazů, popisky odpovídají souborům ve zdroji; `HEAD` všech 19 = 200 application/pdf (žádný 404) | BLOCKED | Doplňkově OK: 19× HTTP 200 |
| 3.2 | PDF 31 (/gdpr/), 32–33 (/stiznosti/) | načtení | /gdpr/ a /stiznosti/ zobrazeny (stiznosti: 2 řádky se štítkem PDF „Vyřizování stížností“, „Sazebník úhrad…“; gdpr: odkaz „Prohlášení – poučení o zpracování osobních údajů“). PDF neklikána; `HEAD` 3× 200 | BLOCKED | |
| 3.3a | /aktuality/ – konec, PDF 34–37 | 7 položek PDF/Web, PDF se načtou | Na úplném konci (nadpis „ODKAZY NA DOKUMENTY VE STARŠÍCH AKTUALITÁCH“) 7 položek: 4× PDF (Usnesení RMČ Praha 5 – výše úplaty 2025/26; Výše úplaty… 2025/26; Pětka dětem z Ukrajiny 13. 4. 2022; Vyhodnocení dotazníkového šetření 1. 7. 2021), 3× WEB. PDF neklikána; `HEAD` 4× 200 | BLOCKED | |
| 3.3b | Weby W11–W13 | Načtou se | W11 Zápis žáků: načteno zapisdozs-praha5.praha.eu („Zápis žáků do základních škol – Praha 5“), stejný panel. W12 Balíček pomoci: přesměrováno na obecnou stránku „Školství – Praha – MHMP“ (praha.eu/skolstvi-v-praze), nikoliv na obsah Balíčku – viz S05-02. **W13 Zpravodaj Páťák: po kliknutí se nestalo nic (stránka se nenačetla); doména www.zpravodajpatak.cz neexistuje (DNS „Non-existent domain“)** – S05-01 | FAIL | S05-01, S05-02 |
| 3.3c | Archiv: „PDF“ 2024/25, 2021/22, 2020/21; „Facebook“ 2023/24; „Zpravodaj Páťák“ 2020/21 | Stejné cíle jako v seznamu | Přes boční odkazy roků (hladký scroll) nalezeno: 2024/2025 „(PDF)“ u Usnesení RMČ, 2021/2022 „(PDF)“ u Pětky dětem z Ukrajiny, 2020/2021 „(PDF)“ u dotazníkového šetření (PDF neklikána). „Facebook“ 2023/2024 (podzim 2023) → stejný profil jako v patičce. „Zpravodaj Páťák“ 2020/2021 (duben 2021) → nic se nenačetlo (mrtvá doména) | FAIL | S05-01 |
| 4.1 | Úvodní stránka – EduPage hlavička/patička, M. č. Praha 5, Facebook, Unsplash | Správné cíle | EduPage hlavička → login1.edupage.org („Přihlaste se prosím“), stejný panel. EduPage patička → totéž. Facebook patička → profil „Zš Podbělohorská“, stejný panel. Unsplash: stránka se pokusila otevřít **nový panel** (prohlížeč ho zablokoval – akce od nástroje), po ručním otevření unsplash.com se načetl. M. č. Praha 5 → praha5.cz načteno, **ale adresa byla `https://www.praha5.cz/?test10`** (souběžný scénář 10 měnil odkaz v patičce; po jeho vrácení je v site.json `praha5Url` = …/stitky/skolstvi/, nově už jsem neověřil) | OK | Souběh [TEST-10]; W2 cíl nutno znovu ověřit po skončení scénáře 10 |
| 4.2 | /kontakty/ – W6 mapa.cz, W7 vložená mapa | mapy.cz ukáže Podbělohorskou, mapa OSM se načte | Vložená mapa (OpenStreetMap, zelená špendlík, ovládání +/−, copyright OSM) načtena, v rámečku. „Zobrazit na mapě“ → mapy.com/cs/turisticka?q=Podbělohorská 26, Praha 5 („Podbělohorská 720/26 (Adresa) • Mapy.com“, špendlík na mapě), stejný panel. mapy.cz přesměrováno na mapy.com | OK | |
| 4.3 | /jidelna/ W8, W9 + /caste-dotazy/ W8 | strava.cz s jídelnou 6724 | /jidelna/: obě černé dlaždice (Aktuální jídelníček / Přihlášení do systému) → obě skončily na **stejné** stránce „Strava.cz | Přihlásit se“ (app.strava.cz/prihlasit-se?jidelna) s prázdným polem „Číslo jídelny“ – jídelna 6724 se nepředvyplnila, jídelníček se bez přihlášení nezobrazí. /caste-dotazy/: „Kde najdu jídelníček?“ rozbaleno, odkaz „strava.cz“ → stejné místo | FAIL | S05-03; nic jsem nevyplňoval |
| 4.4 | /gdpr/ W10 www.podbelohorska.cz | otevře se web školy | Odkaz „www.podbelohorska.cz“ v tabulce Identifikační údaje správce → https://www.podbelohorska.cz („Základní škola Podbělohorská – Aktuálně“, starý web školy), stejný panel | OK | |
| 4.5 | Tabulka 37 PDF + W1–W13 | vyplnit | Viz tabulka níže | OK | |
| 5.1 | /kontakty/ klik na „774 115 292“ | nabídka aplikace / nic | Po kliknutí na telefon (tabulka Telefony) se v prohlížeči nestalo nic (žádný dialog, stránka beze změny); číslo v textu 774 115 292 odpovídá hlavičce a patičce | OK | Cíl `tel:` ve stavovém řádku nelze v panelu přečíst |
| 5.2 | Klik na e-mail v patičce | nabídka poštovního klienta | Klik na „reditelna@podbelohorska.cz“ v patičce: nestalo se nic, stránka zůstala. Text e-mailu odpovídá hlavičce | OK | |
| 6.1 | Tablet 768×1024: /dokumenty/ | Zalamování, bez bočního menu | Po F5 a posunu dolů: menu v jednom řádku, kontakty vpravo v hlavičce, názvy PDF se vejdou na řádek (nejdelší „Pokyn ředitele školy k úplatě za školské služby školní družiny“ na jednom řádku), štítek PDF vlevo, bez bočního menu, patička ve 2 sloupcích. Bez vodorovného posuvníku | OK | foto: celá stránka čistá |
| 6.2 | /fotogalerie/ tablet | 2 dlaždice v řadě | Obě dlaždice vedle sebe přes celou šířku, text se zalamuje, dole patička 2 sloupce, bez vodorovného posuvníku | OK | |
| 6.3 | Tablet: 2 PDF + 2 dlaždice | fungují | Rajče → načteno, Facebook → načteno, Zpět OK. PDF neklikána (viz omezení) | BLOCKED | dlaždice OK, PDF část nesplněna |
| 7.1 | Mobil 375×812: /dokumenty/ | Položky klikací, text nepřetéká; klik na Školní řád | F5 + posun dolů: hamburger vpravo, EduPage uprostřed, položky se zalamují na 2 řádky (štítek PDF zůstává vlevo na úrovni prvního řádku), bez horizontálního posuvníku, patička v 1 sloupci s menu ve 2 sloupcích. Klik na „Školní řád“ jsem na mobilu neprovedl (PDF by se stáhlo; na desktopu viz 1.3) | BLOCKED | layout OK, PDF klik neproveden |
| 7.2 | Mobil: /fotogalerie/ | Dlaždice pod sebou, text se zalomí; klik obě | Dlaždice pod sebou přes celou šířku, „podbelohorska.rajce.idnes.cz“ se vejde na řádek bez přetékání. Rajče → načteno, Facebook → „Profil Zš Podbělohorská“, Zpět OK. Posun až k patičce s „Unsplash“ | OK | foto: obě dlaždice čisté |
| 7.3 | Vrátit viewport | desktop | Provedeno (preset desktop) | OK | |

### Tabulka 4.5 – 37 PDF + externí weby
Sloupec „načteno“ u PDF = ověřeno jen `HEAD` mimo prohlížeč (200 application/pdf). „Panel“ = chování po kliknutí v prohlížeči (odkazy PDF bez `target`, stránka zůstala/stahuje se); nové okno jen Unsplash.

| # | Cíl | Načteno | HTTP problém | Panel | Poznámka |
|---|-----|---------|--------------|-------|----------|
| 1 | kriteria_prijimani_do_sd.pdf | HEAD ano | 200 | stejný | v prohlížeči se stahuje |
| 2 | pokyn_reditele_k_uplate_skolni_druzina.pdf | HEAD ano | 200 | stejný | |
| 3 | rad_sd.pdf | HEAD ano | 200 | stejný | |
| 4 | zadost-o-uvolneni-ze-skolni-druziny.pdf | HEAD ano | 200 | stejný | |
| 5 | kriteria_prijeti_do_prvnich_trid.pdf | HEAD ano | 200 | stejný | |
| 6 | zadost-o-prijeti.pdf | HEAD ano | 200 | stejný | |
| 7 | odhlaseni-ze-skoly.pdf | HEAD ano | 200 | stejný | |
| 8 | skolni-rad.pdf | HEAD ano | 200 | stejný | |
| 9 | pravidla_pro_hodnoceni_vysledku_vzdelavani.pdf | HEAD ano | 200 | stejný | |
| 10 | rad_sj.pdf | HEAD ano | 200 | stejný | |
| 11 | zadost-o-uvolneni.pdf | HEAD ano; v prohlížeči kliknuto 2× → stahování | 200 | stejný | |
| 12 | skolni_vzdelavaci_program.pdf | HEAD ano | 200 | stejný | |
| 13 | svp_pro_sd.pdf | HEAD ano | 200 | stejný | |
| 14 | vyrocni_zprava2526.pdf | HEAD ano | 200 | stejný | popisek 2025-26 sedí |
| 15 | vyrocni_zprava2425.pdf | HEAD ano | 200 | stejný | 2024-25 |
| 16 | vyrocni_zprava2324.pdf | HEAD ano | 200 | stejný | 2023-24 |
| 17 | vyrocni_zprava2223.pdf | HEAD ano | 200 | stejný | 2022-23 |
| 18 | vyrocni_zprava2122.pdf | HEAD ano | 200 | stejný | 2021-22 |
| 19 | vyrocni_zprava2021.pdf | HEAD ano | 200 | stejný | 2020-21 |
| 20 | rozpocet_2026.pdf | HEAD ano | 200 | stejný | |
| 21 | rozpocet_2025.pdf | HEAD ano | 200 | stejný | |
| 22 | rozpocet_2024.pdf | HEAD ano | 200 | stejný | |
| 23 | rozpocet_2023.pdf | HEAD ano | 200 | stejný | |
| 24 | strednedoby_vyhled_2027_2028.pdf | HEAD ano | 200 | stejný | |
| 25 | strednedoby_vyhled_2026_2027.pdf | HEAD ano | 200 | stejný | |
| 26 | strednedoby_vyhled_2025_2026.pdf | HEAD ano | 200 | stejný | |
| 27 | strednedoby_vyhled_2024_2025.pdf | HEAD ano | 200 | stejný | |
| 28 | minimalni_preventivni_program_2024_2025.pdf | HEAD ano | 200 | stejný | |
| 29 | Stanoveni_vyse_uplaty_za_predskolni_gvzdelavani_26_27.pdf | HEAD ano | 200 | stejný | „Usnesení RMČ/23/464/2026“; v názvu souboru překlep „gvzdelavani“ (existuje) |
| 30 | Vyse_uplaty_za_predskolni_vzdelavani_26_27.pdf | HEAD ano | 200 | stejný | |
| 31 | prohlaseni - pouceni o zpracovani osobnich udaju.pdf | HEAD ano | 200 | stejný | |
| 32 | Vyrizovani stiznosti.pdf | HEAD ano | 200 | stejný | |
| 33 | Sazebnik uhrad … stiznosti.pdf | HEAD ano | 200 | stejný | |
| 34 | Usneseni - vyse uplaty 25-26.pdf | HEAD ano | 200 | stejný | i v archivu 2024/25 „PDF“ |
| 35 | Vyse uplaty za predskovlni vzdelavani25-26.pdf | HEAD ano | 200 | stejný | v názvu souboru překlep „predskovlni“ (existuje) |
| 36 | petka detem z ukrajiny 13. 4. 2022.pdf | HEAD ano | 200 | stejný | i v archivu 2021/22 |
| 37 | vyhonoceni 1.7.2021.pdf | HEAD ano | 200 | stejný | i v archivu 2020/21; překlep „vyhonoceni“ (existuje) |
| W1 | portal.edupage.org | ano (login1.edupage.org, „Přihlaste se prosím“) | – | stejný | hlavička i patička |
| W2 | praha5.cz/stitky/skolstvi/ | ano, ale otevřelo se `praha5.cz/?test10` | – | stejný | souběh [TEST-10] |
| W3 | facebook.com/profile.php?id=61552289922680 | ano (profil „Zš Podbělohorská“ + přihlašovací zeď) | – | stejný | patička, /fotogalerie/, archiv 2023/24 |
| W4 | unsplash.com | ano (po ručním otevření; po kliku pokus o nový panel zablokoval prohlížeč) | – | **nový** | |
| W5 | podbelohorska.rajce.idnes.cz | ano („seznam alb na Rajčeti“) | – | stejný | |
| W6 | mapy.cz/?q=Podbělohorská 26, Praha 5 | ano → mapy.com, Podbělohorská 720/26 | přesměrování | stejný | |
| W7 | vložená mapa OSM | ano | – | (iframe) | |
| W8 | strava.cz …_jidelnicek=A | načteno, ale cíl = obecné přihlášení app.strava.cz/prihlasit-se?jidelna | přesměrování | stejný | S05-03; 3 místa (2 dlaždice /jidelna/ jsou W8+W9, FAQ) |
| W9 | strava.cz …_prihlaseni=A | načteno, stejné přihlášení | přesměrování | stejný | |
| W10 | www.podbelohorska.cz | ano (starý web školy) | – | stejný | |
| W11 | zapisdozs-praha5.praha.eu | ano | – | stejný | |
| W12 | skoly.praha.eu/…/Balicek-pomoci-Prazanum/area12354 | načteno, ale přesměrováno na obecnou „Školství – Praha – MHMP“ (praha.eu/skolstvi-v-praze) | přesměrování jinam | stejný | S05-02 |
| W13 | www.zpravodajpatak.cz | **ne** (po kliku nic) | doména neexistuje (NXDOMAIN) | – | S05-01 |

## Nalezené chyby
| ID | Závažnost | URL | Viewport | Popis | Kroky k reprodukci | Očekáváno × skutečnost |
|----|-----------|-----|----------|-------|--------------------|------------------------|
| S05-01 | Vysoká | /aktuality/ (konec „Odkazy na dokumenty ve starších aktualitách“ + archiv 2020/2021, duben 2021) | 1440×900 | Odkaz „Zpravodaj Páťák“ je mrtvý – doména `www.zpravodajpatak.cz` už neexistuje (DNS NXDOMAIN). Zdroj: `cms-static/src/_data/archiv.json` (řádky ~681 a ~1480) | /aktuality/ → End → klik „Zpravodaj Páťák“; totéž v archivu 2020/2021 | Načte se web Zpravodaje × nic se nenačte (stránka zůstane). Odstranit/nahradit odkaz nebo zobrazit jako prostý text |
| S05-02 | Střední | /aktuality/ (konec) | 1440×900 | Odkaz „Balíček pomoci Pražanům“ (`skoly.praha.eu/Pro-skoly/Balicek-pomoci-Prazanum/area12354`) přesměruje na obecnou stránku „Školství – Praha – MHMP“ (praha.eu/skolstvi-v-praze), zobrazená bez stylů; původní obsah už neexistuje | /aktuality/ → End → klik „Balíček pomoci Pražanům“ | Stránka o Balíčku pomoci × obecný rozcestník školství |
| S05-03 | Střední | /jidelna/ (2 dlaždice), /caste-dotazy/ („Kde najdu jídelníček?“) | 1440×900 | Odkazy „Aktuální jídelníček“ i „Přihlášení do systému“ vedou přes staré parametry `?_zarizeni=6724&_jidelnicek=A` / `_prihlaseni=A` na stejnou obecnou přihlašovací stránku app.strava.cz/prihlasit-se?jidelna s prázdným polem „Číslo jídelny“. Jídelna 6724 se nepředvyplní a jídelníček se bez přihlášení nezobrazí (dlaždice slibuje „Aktuální jídelníček – strava.cz, jídelna č. 6724“) | /jidelna/ → posun k „Jídelníček a přihlášení do systému“ → klik na obě dlaždice | Jídelníček jídelny 6724 / přihlášení pro jídelnu 6724 × obecný login; zvážit aktuální veřejný odkaz nebo upravit popisek („nutné přihlášení, číslo jídelny 6724“) |
| S05-04 | Nízká | /dokumenty/ | 1440×900, 768, 375 | Seznam PDF je odsazen zleva (~22 px) a končí dřív než linka pod nadpisem skupiny (vpravo ~50–60 px mezera), takže nesedí na okraje nadpisu a rámečku dole | /dokumenty/, porovnat linku pod H2 a řádky | Řádky seznamu v šířce nadpisu × užší, odsazené |
| S05-05 | Nízká | všechny stránky | 1440×900 | Patička je světle šedá se tmavým textem, zatímco referenční popis uvádí „Patička (tmavá)“; ověřit, zda jde o záměr (nebo o chybu popisu) | libovolná stránka, End | Tmavá patička × světle šedá |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
- **[TEST-10]** viděno opakovaně během testu: podtitul v hlavičce „Základní škola Praha 5 - Smíchov [TEST-10]“, titulek panelu „… [TEST-10]“, perex /zakladni-informace/ „… Klamovka. [TEST-10]“, kontakty v hlavičce „Podbělohorská 26/720, Praha 5 [TEST-10]“, „700 000 010“, „test-10@example.com“, v patičce „Ředitel: 700 000 011“, „Kancelář: 700 000 010“, 6. hodina „12:50–13:35 [TEST-10]“, „8:00–8:45 [TEST-10]“, „[TEST-10] patička“; na /kontakty/ „ZŠ PRAHA 5 … PŘÍSPĚVKOVÁ ORGANIZACE [TEST-10]“, IČ „11111111 [TEST-10]“; odkaz „Městská část Praha 5“ vedl na `praha5.cz/?test10`. Část hodnot se během testu vracela zpět (po obnovení stránky už jen IČ/IZO a zvonění zůstaly). Nehodnoceno jako chyba.
- **[TEST-08]/[TEST-09]**: neviděl jsem.
- **Zapomenutý článek „TEST“** je vidět v /aktuality/ (školní rok 2026/2027, druhá položka pod „Vánoční dílny“) – dle pravidla scénáře 05 jednou zapsáno jako „zapomenutý testovací obsah“ (Vysoká, mimo toto číslování; obsah mého scénáře nijak neovlivnil).
- **Samovolné přestavby webu**: během testu 4× krátce chybová odpověď „Cannot GET /gdpr/“ a „Cannot GET /fotogalerie/“ (HTTP 404, prázdná stránka) při načtení/kliknutí na menu (dev server se právě přestavoval); po 5–8 s vše fungovalo. Také několik stránek se samovolně obnovilo a vrátilo na začátek, takže se kliky minuly.

## Poznámky a návrhy (UX postřehy, které nejsou chybou)
- PDF odkazy (včetně archivu) nemají `target="_blank"` a v prohlížečích bez PDF prohlížeče se pouze stahují; návrh: otevírat PDF v novém panelu (jako Unsplash), ať uživatel neopustí web. Ověřit na běžném Chromu (vestavěný prohlížeč PDF nezobrazuje).
- Odkaz „Facebook školy“ se na Facebooku přesměruje na `/people/Zš-Podbělohorská/pfbid…`; zobrazí se profil s přihlašovací zdí (očekávané chování Facebooku).
- Názvy souborů PDF obsahují překlepy (`gvzdelavani`, `predskovlni`, `vyhonoceni`); soubory existují, je to jen kosmetika adres.
- Dlaždice na /fotogalerie/ tvoří 2 ze 3 sloupců mřížky na desktopu (třetí buňka prázdná) – vypadá záměrně, jen zapsáno.
- Hladký scroll po klikání na roky v archivu na /aktuality/ funguje (adresa se mění na `#rok-2023-2024`, `#rok-2024-2025-archiv` …).
- Kliknutí na `tel:` a `mailto:` v zabudovaném prohlížeči nevyvolá nic; cíl odkazu jsem proto ověřil jen podle viditelného textu (shodný v hlavičce, patičce a tabulce kontaktů).
- Stav testovacího prostředí: v `git status` jsou necommitnuté změny více souborů v `cms-static/src` (zřejmě scénáře 08–10 v průběhu) – žádný mnou nezměněn.
