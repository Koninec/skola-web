# Matice pokrytí E2E scénářů

Každý řádek = jedna testovatelná věc → čísla scénářů, které ji pokrývají (01–10 = `scenar-01.md` … `scenar-10.md`). Každý řádek má alespoň jeden scénář. Stav obsahu ke dni přípravy 27. 11. 2026.

## Souhrn počtů

| Oblast | Počet položek | Pokryto |
|---|---|---|
| Veřejné stránky (úvod 1 + podstránky 13 + výpis aktualit 1 + články 26) | **41** | 41 |
| Další adresy (administrace, 404 a nestandardní adresy, stará verze 8080) | 1 + 9 + 4 | vše |
| Odkazy hlavního menu (6 hlavních + 11 podmenu) / menu v patičce | **17 / 8** | vše |
| Interní cílové stránky / kotvy (`#…`) | 41 / **29** | vše |
| Externí weby + vložená mapa | **12 + 1** | vše |
| PDF dokumenty (unikátní adresy) | **37** | vše |
| `mailto:` (unikátní adresy) / `tel:` (unikátní čísla) | **32 / 11** | vše |
| Interaktivní prvky a chování (menu, hamburger, štítky, rozbalovací položky, mapa, klávesnice…) | **27** | vše |
| Rozbalovací položky `<details>` | **16** (14 Časté dotazy + 2 Jídelna) | vše |
| Tabulky (obsahové 17 + zvonění v patičce) | **18** | vše |
| Kolekce / položky CMS | 3 kolekce; Aktuality (složka), 13 Stránek, 5 souborů Nastavení | vše |
| Pole CMS (včetně polí v seznamech a objektech) | **77** | vše |
| Akce CMS (přihlášení, vytvoření, úprava, smazání, upload, náhled, řazení…) | **26** | vše |
| Viewporty | **10** (1920, 1440, 1024, 1023, 812×375, 768, 767, 640, 375, 320) | vše |

Legenda šířek: D = 1440×900, T = 768×1024, M = 375×812.

## A. Stránky a viewporty

| Stránka | URL | D (1440) | T (768) | M (375) | Další šířky |
|---|---|---|---|---|---|
| Úvodní stránka | / | 01, 07 | 02, 07 | 02, 07 | 1024/1920: 01 · 1023/767/320/812×375: 02 · 640: 07 · CMS ověření: 08, 10 |
| Aktuality – výpis + archiv | /aktuality/ | 06, 05 | 06 | 06 | 640: 07 · CMS: 08 |
| Kontakty | /kontakty/ | 03 | 03 | 03 | CMS: 09, 10 |
| Základní informace | /zakladni-informace/ | 03 | 03 | 03 | CMS: 09 |
| GDPR | /gdpr/ | 03 | 03 | 03 | CMS: 09, 10 |
| Stížnosti | /stiznosti/ | 03 | 03 | 03 | CMS: 09 (hloubkový test polí) |
| Vedení školy | /vedeni-skoly/ | 03 | 03 | 03 | CMS: 09, 10 (přejmenování sekce) |
| Pedagogický sbor | /pedagogicky-sbor/ | 03 | 03 | 03 | 640: 07 · CMS: 09 |
| Školní rok | /skolni-rok/ | 04 | 04 | 04 | CMS: 09, 10 (zvonění) |
| Školní družina | /druzina/ | 04 | 04, 07 | 04 | CMS: 09 |
| Zájmové kroužky | /krouzky/ | 04 | 04 | 04 | CMS: 09 (buňka tabulky) |
| Školní jídelna | /jidelna/ | 04 | 04 | 04 | CMS: 09 |
| Časté dotazy | /caste-dotazy/ | 04, 07 | 04 | 04 | 640: 07 · CMS: 09 |
| Dokumenty ke stažení | /dokumenty/ | 05 | 05 | 05 | CMS: 09 |
| Fotogalerie | /fotogalerie/ | 05 | 05 | 05 | CMS: 09 (obrázek v záhlaví) |
| Články 1–26 (každý zvlášť, viz seznam níže) | /aktuality/&lt;slug&gt;/ | 06 | 02 | 06 | — |
| Testovací článek CMS | /aktuality/test-08-testovaci-aktualita/ | 08 | — | — | vytvoření i smazání (404) |
| Administrace | /admin/ | 08, 09, 10 | — | 08 (jen pohled) | /admin bez lomítka: 07 |
| Neexistující a nestandardní adresy (9) | /neexistuje/, /aktuality/neexistujici-clanek/, /kontakty, /Kontakty/, /index.html, /aktuality/index.html, /assets/, /admin, /skolni-rok/#neexistujici-kotva | 07 | — | — | — |
| Stará statická verze | http://localhost:8080/ + aktuality.html, kontakty.html, caste-dotazy.html | 07 | — | 07 | — |

**Články (26) – všechny: D 06, T 02, M 06; odkazy v obsahu 06 (D) + 02 (T):**
vanocni-dilny-2026 · den-otevrenych-dveri-2026 (tabulka) · co-nas-ceka-v-listopadu-2026 (tabulka, interní odkaz) · halloweenska-stezka-sd-2026 · podbelohorska-olympiada-2026 · step-ve-skolni-druzine-2026 · poprask-praha-5-vysledky-2026 · nove-logo-skoly (obrázek) · florbal-pohar-starostu-2026 · carodejnicka-stezka-sd-2026 · prihlasovani-do-sd-2026-2027 (mailto, odkaz /druzina/) · duben-mesic-bezpecnosti-2026 · velikonocni-dilna-2026 · divadylko-o-princezne-mlsalce-2026 · masopust-sd-2026 · beseda-s-myslivcem-sd-2026 · barevny-tyden-zimni-olympiada-2026 (dlouhý nadpis) · vanocni-besidka-1a-2025 · vanocni-dilny-2025 · certovske-rejdeni-sd-2025 · den-otevrenych-dveri-2025 · divadylko-jirincina-vanocka-2025 · podbelohorska-olympiada-2025 · zajezd-terezin-2025 · vyberove-rizeni-2025 (mailto) · volby-skolska-rada-vysledky-2025 (tabulka). Zapomenutý článek `/aktuality/test/` („TEST“) – hlásí 01, 02, 06, 08 jako chybu obsahu.

## B. Globální prvky (na každé stránce)

| Prvek | Scénáře |
|---|---|
| Logo (odkaz na /) + podtitul (≥768) | 01, 02, 03 · klávesnice 07 · CMS logo/podtitul/název 10 |
| Kontakty v hlavičce: adresa, tel:+420774115292, mailto (≥768) | 01, 02 · CMS 10 |
| Tlačítko EduPage v hlavičce | 01, 05 · CMS 10 |
| Lepivá hlavička (nepřekrývá obsah, cíle kotev viditelné) | 01, 02, 04, 06 |
| Hlavní menu – 6 položek, zvýraznění aktivní sekce | 01, 02, 03, 04, 05, 06 · CMS 10 |
| Podmenu O škole (4), Zaměstnanci (2), Info pro rodiče (5) – najetí myší | 01 (1440, 1024), 02 (768, 812×375) |
| Podmenu přes klávesnici (focus-within) | 07 |
| Hamburger: otevřít/zavřít, ikona X, Escape, klik na odkaz zavře, posun dlouhého menu, 17 odkazů | 02 (375, 320) · klávesnice 07 |
| Drobečková navigace (Úvod › sekce › stránka) | 03, 04, 05, 06 · CMS 09 |
| Boční menu sekce (≥1024, lepivé) | 03, 04, 06 · CMS 10 |
| Pruh štítků (<1024, vodorovný posun, aktivní štítek) | 02, 03, 04, 06 · klávesnice 07 |
| Patička – 8 odkazů menu | 01, 02 · CMS 10 |
| Patička – adresa, tel. ředitel/kancelář, e-mail | 01 · CMS 10 |
| Patička – EduPage, Městská část Praha 5, Facebook | 01, 05 · CMS 10 |
| Patička – tabulka Zvonění (5 řádků) | 01, 04 (porovnání se Školním rokem) · CMS 10 |
| Patička – text „© … Unsplash“ (nový panel) | 01, 05 · CMS 10 |
| Odkaz „Přeskočit na obsah“ | 07 |
| Titulek panelu prohlížeče | 01, 03, 04, 06 · CMS 08, 09, 10 |
| Písmo Noto Sans načtené | 01 |

## C. Úvodní stránka

| Prvek | Scénáře |
|---|---|
| Hero – nadpis, text, tlačítko „Poznejte naši školu“ (#o-skole) | 01, 02, 07 · CMS 10 |
| 4 dlaždice (texty, fotky, hover, odkazy) | 01, 02 · CMS 10 (název, adresa, max. 4, pořadí) |
| Aktuality – 5 karet, velká karta, rozložení D/T/M, celá karta klikací, „Všechny aktuality“ | 01, 02 · CMS 08 (nová karta, card_* pole, obrázek, posun data) |
| Blok O škole – logo, text, 3 body, tlačítko | 01, 02 · CMS 10 |
| Nejbližší termíny – 4 karty, odkazy, „Celý školní rok“; 1 sloupec pod 359 px | 01, 02 · CMS 10 |
| Rychlý kontakt – 3 telefony + e-mail + „Všechny kontakty“ | 01, 02 · CMS 10 |

## D. Odkazy

### D1. Interní cíle a kotvy (29 kotev)
| Cíl | Scénáře |
|---|---|
| 15 stránek (/ + 13 podstránek + /aktuality/) z menu, patičky, dlaždic, textů | 01, 02, 03, 04, 05, 06 |
| 26 článků (z výpisu, karet, interního odkazu v článku 3) | 01, 02, 06 |
| /#o-skole, #obsah (skip link) | 01, 02, 07 |
| /aktuality/#rok-2026-2027, #rok-2025-2026, #rok-2024-2025, #archiv | 06 (D, T, M), 02 (z článku), 07 |
| /aktuality/#rok-2024-2025-archiv, #rok-2023-2024 … #rok-2015-2016 (10) | 06 (D z výpisu i z článků), 07 |
| /skolni-rok/#organizace, #tridni-schuzky, #zvoneni | 01, 02, 04, 07 |
| /druzina/#platba, #prihlasovani, #rezim | 04 |
| /jidelna/#ceny, #jidelnicek, #odhlasovani, #platby, #podrobne, #projekty, #navod | 04, 07 |
| Odkaz „Fotogalerie Rajče.net“ v 17 článcích → /fotogalerie/ | 06, 02 |

### D2. Externí weby (12) + vložená mapa
| Cíl | Kde | Scénáře |
|---|---|---|
| https://portal.edupage.org | hlavička, patička | 01, 05 · CMS 10 |
| https://www.praha5.cz/stitky/skolstvi/ | patička | 01, 05 · CMS 10 |
| https://www.facebook.com/profile.php?id=61552289922680 | patička, /fotogalerie/, archiv | 01, 05 · CMS 10 |
| https://unsplash.com | patička | 01, 05 |
| https://podbelohorska.rajce.idnes.cz/ | /fotogalerie/ | 05 |
| https://mapy.cz/?q=… | /kontakty/ | 03 (cíl), 05 |
| https://www.strava.cz/…&_jidelnicek=A | /jidelna/, /caste-dotazy/ | 04 (cíl), 05 |
| https://www.strava.cz/…&_prihlaseni=A | /jidelna/ | 04 (cíl), 05 |
| https://www.podbelohorska.cz | /gdpr/ | 03 (cíl), 05 |
| https://zapisdozs-praha5.praha.eu/ | /aktuality/ dokumenty | 06 (cíl), 05 |
| https://skoly.praha.eu/…/area12354 | /aktuality/ dokumenty | 06 (cíl), 05 |
| https://www.zpravodajpatak.cz/ | /aktuality/ dokumenty + archiv 2020/2021 | 06 (cíl), 05 |
| Vložená mapa OpenStreetMap (iframe) | /kontakty/ | 03, 05, 07 (klávesnice) |

### D3. PDF (37 unikátních, vše `https://www.podbelohorska.cz/ke-stazeni/…`) – otevírá 05, cíl najetím ověřuje scénář stránky
| # | Soubor | Stránka | Scénáře |
|---|---|---|---|
| 1 | kriteria_prijimani_do_sd.pdf | /dokumenty/ | 05 |
| 2 | pokyn_reditele_k_uplate_skolni_druzina.pdf | /dokumenty/ | 05 |
| 3 | rad_sd.pdf | /dokumenty/ | 05 |
| 4 | zadost-o-uvolneni-ze-skolni-druziny.pdf | /dokumenty/ | 05 |
| 5 | kriteria_prijeti_do_prvnich_trid.pdf | /dokumenty/ | 05 |
| 6 | zadost-o-prijeti.pdf | /dokumenty/ | 05 |
| 7 | odhlaseni-ze-skoly.pdf | /dokumenty/ | 05 |
| 8 | skolni-rad.pdf | /dokumenty/ | 05 (+ 08 jako testovací dokument archivu) |
| 9 | pravidla_pro_hodnoceni_vysledku_vzdelavani.pdf | /dokumenty/ | 05 |
| 10 | rad_sj.pdf | /dokumenty/ | 05 |
| 11 | zadost-o-uvolneni.pdf | /dokumenty/ | 05 |
| 12 | skolni_vzdelavaci_program.pdf | /zakladni-informace/ | 05, 03 |
| 13 | svp_pro_sd.pdf | /zakladni-informace/ | 05, 03 |
| 14–19 | vyrocni_zprava2526 / 2425 / 2324 / 2223 / 2122 / 2021.pdf | /zakladni-informace/ | 05, 03 |
| 20–23 | rozpocet_2026 / 2025 / 2024 / 2023.pdf | /zakladni-informace/ | 05, 03 |
| 24–27 | strednedoby_vyhled_2027_2028 / 2026_2027 / 2025_2026 / 2024_2025.pdf | /zakladni-informace/ | 05, 03 |
| 28 | minimalni_preventivni_program_2024_2025.pdf | /zakladni-informace/ | 05, 03 |
| 29 | Stanoveni_vyse_uplaty_za_predskolni_gvzdelavani_26_27.pdf | /zakladni-informace/ | 05, 03 |
| 30 | Vyse_uplaty_za_predskolni_vzdelavani_26_27.pdf | /zakladni-informace/ | 05, 03 |
| 31 | prohlaseni - pouceni o zpracovani osobnich udaju.pdf | /gdpr/ | 05, 03 |
| 32 | Vyrizovani stiznosti.pdf | /stiznosti/ | 05, 03 |
| 33 | Sazebnik uhrad za poskytovani informaci a k vyrizeni stiznosti.pdf | /stiznosti/ | 05, 03 |
| 34 | Usneseni - vyse uplaty 25-26.pdf | /aktuality/ (dokumenty + archiv 2024/2025) | 05, 06 |
| 35 | Vyse uplaty za predskovlni vzdelavani25-26.pdf | /aktuality/ (dokumenty) | 05, 06 |
| 36 | petka detem z ukrajiny 13. 4. 2022.pdf | /aktuality/ (dokumenty + archiv 2021/2022) | 05, 06 |
| 37 | vyhonoceni 1.7.2021.pdf | /aktuality/ (dokumenty + archiv 2020/2021) | 05, 06 |

### D4. `mailto:` (32 unikátních) – ověření najetím (cíl = text), vzorek kliknutím 05
| Adresa | Stránky | Scénáře |
|---|---|---|
| reditelna@podbelohorska.cz | hlavička + patička všech stránek, úvod (rychlý kontakt), /kontakty/, /vedeni-skoly/, /stiznosti/, /caste-dotazy/, článek vyberove-rizeni-2025 | 01, 02, 03, 04, 05, 06 · CMS 10 |
| vedoucidruziny@podbelohorska.cz | /kontakty/, /vedeni-skoly/, /pedagogicky-sbor/, /druzina/, /caste-dotazy/, článek prihlasovani-do-sd | 03, 04, 06 |
| levickova.sarka@podbelohorska.cz | /kontakty/, /vedeni-skoly/, /pedagogicky-sbor/ | 03 |
| hospodarka@podbelohorska.cz | /kontakty/, /vedeni-skoly/ | 03 |
| kuchyne.podlipkami@seznam.cz | /kontakty/, /jidelna/ | 03, 04 |
| poverenec@praha5.cz | /gdpr/ | 03 |
| 26 adres pedagogů na /pedagogicky-sbor/: vetrovcova.hana, topolankova.hana, pesikova.zuzana, markovicova.lada, skorepova.irena, kollarova.barbora, kocova.eva, stovickova.kristyna, cervena.alena, lnenickova.irena, fedorenko.viktoriya, osvaldova.eliska, haklova.tamara, zdimera.david, laubova.lucie, stolcova.marie, makovicka.marie, hanhur.hanna, fejfarova.iveta, vejdovska.hana, kubalik.tomas, prerostova.pavlina, camrova.kristyna, lnenickova.jana, hajkova.hana, hruskova.pavla (@podbelohorska.cz) | /pedagogicky-sbor/ | 03 |

### D5. `tel:` (11 unikátních)
| Číslo | Stránky | Scénáře |
|---|---|---|
| +420774115292 (kancelář) | hlavička + patička všude, úvod, /kontakty/, /vedeni-skoly/, /jidelna/, /caste-dotazy/ | 01, 02, 03, 04, 05 · CMS 10 |
| +420774873763 (ředitel) | patička všude, úvod, /kontakty/, /vedeni-skoly/ | 01, 03 · CMS 09, 10 |
| +420774115293 (vedoucí ŠD) | úvod, /kontakty/, /vedeni-skoly/ | 01, 03 · CMS 10 |
| +420774115290, +420774115291, +420774115294, +420720845218, +420720845261 | /kontakty/ (+ /vedeni-skoly/) | 03 |
| +420731485166 | /kontakty/, /jidelna/, /caste-dotazy/ | 03, 04 · CMS 10 |
| +420257211633, +420257000844 | /gdpr/ | 03 |

## E. Interaktivní prvky a chování (27)

| # | Prvek / chování | Scénáře |
|---|---|---|
| 1 | Rozbalení podmenu najetím myší (3 podmenu) | 01, 02 |
| 2 | Podmenu otevřené fokusem klávesnice | 07 |
| 3 | Hamburger – otevření/zavření klepnutím | 02 |
| 4 | Hamburger – Escape, Enter/mezerník, návrat fokusu | 02, 07 |
| 5 | Hamburger – zavření po kliknutí na odkaz | 02, 07 |
| 6 | Hamburger – posun dlouhého menu | 02 |
| 7 | Zvýraznění aktivní položky (menu, podmenu, hamburger) | 01, 02, 03, 04, 05, 06 |
| 8 | Lepivé boční menu (≥1024) | 03, 04, 06 |
| 9 | Pruh štítků – vodorovný posun, aktivní štítek | 02, 03, 04, 06, 07 |
| 10 | Rozbalovací otázky Časté dotazy (14) – klik | 04 (D, T, M) |
| 11 | Rozbalovací položky Jídelna (2) – klik | 04 |
| 12 | Rozbalovací položky – klávesnice (Enter/mezerník) | 07 |
| 13 | Odkaz na kotvu uvnitř zavřené rozbalovací položky (#navod) | 04, 07 |
| 14 | Plynulé posouvání na kotvu + cíl neschovaný pod hlavičkou | 01, 02, 04, 06 |
| 15 | Vložená mapa – posun, zoom, kolečko | 03 |
| 16 | Vložená mapa – žádná past na klávesnici | 07 |
| 17 | Celá karta aktuality klikací (obrázek, text, „Přečtěte si více“) | 01, 02 |
| 18 | Hover efekty (karty, dlaždice, termíny, PDF řádky) | 01, 05 |
| 19 | Vodorovný posun tabulek uvnitř rámečku na mobilu | 03, 04, 06 |
| 20 | Skip link „Přeskočit na obsah“ | 07 |
| 21 | Viditelný fokus a logické pořadí Tab (celý úvod, podstránky) | 07 |
| 22 | Otevírání externích odkazů (stejný / nový panel) | 05 |
| 23 | mailto/tel – chování po kliknutí | 05 |
| 24 | Zpět/Vpřed, obnovení stránky na kotvě | 01, 07 |
| 25 | Reflow při 200 % (640 px) | 07 |
| 26 | Kontrast a čitelnost | 07 (+ vizuální kontrola ve všech) |
| 27 | Struktura nadpisů, `lang`, `alt`, meta description (view-source) | 07 · CMS 09, 10 |

## F. Tabulky (18)

| Tabulka | Řádků | Scénáře |
|---|---|---|
| /kontakty/ Telefony | 9 | 03 · CMS 09 |
| /zakladni-informace/ Vedení školy | 3 | 03 |
| /zakladni-informace/ Členové školské rady | 6 | 03 |
| /pedagogicky-sbor/ Třídní učitelé / Další vyučující / Asistenti pedagoga / Školní družina | 11 / 7 / 9 / 5 | 03 |
| /skolni-rok/ Organizace školního roku | 8 | 04 |
| /skolni-rok/ Zvonění | 5 | 04 · CMS 10 (konzistence) |
| /druzina/ Poměrná úplata / Oddělení / Režim | 4 / 5 / 3 | 04 |
| /krouzky/ Kroužky | 14 | 04 · CMS 09 |
| /jidelna/ Ceny obědů | 2 | 04 |
| Článek Den otevřených dveří 2026 | 6 | 06, 02 |
| Článek Co nás čeká v listopadu? | 15 | 06, 02 |
| Článek Výsledky voleb do školské rady | 3 | 06, 02 |
| Patička – Zvonění (všechny stránky) | 5 | 01, 02 · CMS 10 |

Archiv (seznamy, ne tabulky): 10 let, 275 položek, 25 „bez data“, 6 podezřelých useknutých dat, 7 dokumentů – 06 · CMS 08.

## G. CMS (Decap CMS 3)

### G1. Kolekce a položky
| Kolekce / položka | Soubor | Scénáře |
|---|---|---|
| Aktuality (složka, create/delete) | cms-static/src/aktuality/*.md | 08 |
| Stránky – Kontakty, Základní informace, GDPR, Stížnosti, Vedení školy, Pedagogický sbor, Školní rok, Školní družina, Zájmové kroužky, Školní jídelna, Časté dotazy, Dokumenty ke stažení, Fotogalerie (13) | cms-static/src/*.md | 09 (každá) |
| Nastavení – Kontakty a údaje školy | _data/site.json | 10 |
| Nastavení – Menu | _data/navigation.json | 10 |
| Nastavení – Nejbližší termíny (úvodní stránka) | _data/terminy.json | 10 |
| Nastavení – Úvodní stránka – texty | _data/home.json | 10 |
| Nastavení – Archiv starších aktualit | _data/archiv.json | 08 |

### G2. Pole (77)
| Kolekce | Pole | Scénáře |
|---|---|---|
| Aktuality (10) | Nadpis, Datum (kalendář), Vlastní text data, Obrázek, Popis obrázku, Perex, Karta – kratší nadpis, Karta – text data, Karta – doplněk za datem, Text článku (formátovaný text: tučné, nadpis, seznam, odkaz) | 08 |
| Stránky (5 viditelných + 3 skrytá) | Nadpis, Popis pro vyhledávače, Perex pod nadpisem, Obrázek v záhlaví (nahrát, odebrat, URL), Obsah (zdrojový režim, přepnutí na formátovaný); skryté Šablona / Sekce menu / Adresa stránky – zachování po uložení | 09 |
| Kontakty a údaje školy (20 + 4 v seznamech) | Krátký název, Podtitul, Úplný název, Logo, Popis loga, Ulice, PSČ a město, Adresa v hlavičce, E-mail, Telefon – kancelář, Telefon – ředitel, IČ, IZO, Datová schránka, Odkaz EduPage, Odkaz Praha 5, Odkaz Facebook, Rychlý kontakt (Kdo, Telefon), Zvonění (Hodina, Čas), Text v patičce (HTML) | 10 |
| Menu (2 seznamy, 6 polí) | Hlavní menu (Název, Adresa, Podmenu: Název, Adresa), Menu v patičce (Název, Adresa) | 10 |
| Nejbližší termíny (1 seznam, 5 polí) | Datum, Název, Doplňující text, Do (nepovinné), Odkaz (prázdný → /skolni-rok/) | 10 |
| Úvodní stránka – texty (12) | Titulek okna, Popis pro vyhledávače, Banner (Nadpis, Text, Text tlačítka), Dlaždice (Název, Adresa; max. 4), Blok O škole (Nadpis, Text, Body, Text tlačítka, Odkaz tlačítka) | 10 |
| Archiv (12) | Nadpis, Úvodní text, Školní roky (Kotva, Nadpis, Položky: Datum text, Datum strojově, Text s HTML odkazem), Nadpis seznamu dokumentů, Dokumenty (Odkaz, Štítek, Název, Poznámka) | 08 |

### G3. Akce CMS (26)
| # | Akce | Scénáře |
|---|---|---|
| 1 | Přihlášení „Přihlásit“ (lokální backend) | 08, 09, 10 |
| 2 | Odhlášení | 08, 09, 10 |
| 3 | Přehled kolekcí, popisy kolekcí | 08, 09, 10 |
| 4 | Seznam položek – formát souhrnu | 08, 10 |
| 5 | Řazení (Datum, Nadpis), zapamatování | 08 |
| 6 | Seskupení podle roku | 08 |
| 7 | Přepnutí seznam / mřížka | 08 |
| 8 | Hledání | 08 |
| 9 | Vytvoření záznamu (Nová Aktualita) | 08 |
| 10 | Validace povinných polí | 08, 09, 10 |
| 11 | Zveřejnění změny → přestavba webu → viditelné na webu | 08, 09, 10 |
| 12 | Úprava existujícího záznamu | 08, 09, 10 |
| 13 | Smazání záznamu (a 404 na webu) | 08 |
| 14 | Duplicitní slug | 08 |
| 15 | Varování před neuloženými změnami | 08, 09 |
| 16 | Nahrání obrázku do knihovny médií | 08, 09, 10 |
| 17 | Vložení obrázku z URL / odebrání obrázku | 08, 09, 10 |
| 18 | Smazání souboru v knihovně médií | 08, 09, 10 |
| 19 | Náhled v editoru (živý, styly webu, zapnout/vypnout, synchronní posun) | 08, 09 |
| 20 | Odkaz „Zobrazit na webu“ (preview_path) | 08 |
| 21 | Seznam: přidat / odebrat položku | 08, 10 |
| 22 | Seznam: přetažení pořadí | 08, 10 |
| 23 | Seznam: limit max. 4 (dlaždice) | 10 |
| 24 | Seznam: sbalit / rozbalit, souhrn | 08, 10 |
| 25 | Výběr data v kalendáři (Datum, Do) | 08, 10 |
| 26 | Kolekce bez vytváření/mazání (Stránky, Nastavení) | 08, 09 |

### G4. Ověřené vazby CMS → web (zamýšleno „změna se objeví všude“)
| Údaj | Místa na webu | Scénáře |
|---|---|---|
| Nová / upravená / smazaná aktualita | výpis po školních letech, stránka článku, 5 karet úvodu | 08 |
| Datum aktuality | zařazení do školního roku, pořadí, úvodní stránka | 08 |
| Archiv | výpis, boční menu „Školní roky“ (výpis i články), štítek na mobilu | 08 |
| Pole stránky | H1, drobečky, titulek, meta description, perex, obrázek záhlaví, obsah | 09 |
| Telefon/e-mail/adresa školy | hlavička, patička, rychlý kontakt, /kontakty/, /stiznosti/, /caste-dotazy/, /gdpr/ | 10 (09 krok 5.3) |
| Zvonění | patička, /skolni-rok/, /caste-dotazy/ | 10 |
| Menu | hlavní menu, podmenu, hamburger, boční menu, štítky, drobečky sekce, patička | 10 |
| Termíny, texty úvodu | úvodní stránka | 10 |

## H. Viewporty

| Viewport | Účel | Scénáře |
|---|---|---|
| 1920×1080 | široký monitor | 01 |
| 1440×900 | desktop (hlavní) | 01, 03, 04, 05, 06, 07, 08, 09, 10 |
| 1024×768 | hranice desktopu (boční menu, 3 sloupce) | 01, 10 |
| 1023×768 | těsně pod desktopem | 02 |
| 812×375 | mobil na šířku (tabletové rozložení) | 02 |
| 768×1024 | tablet | 02, 03, 04, 05, 06, 07, 10 |
| 767×1024 | těsně pod tabletem (hamburger) | 02 |
| 640×800 | simulace zvětšení 200 % | 07 |
| 375×812 | mobil | 02, 03, 04, 05, 06, 07, 08 (admin), 10 |
| 320×568 | malý telefon (termíny v 1 sloupci) | 02, 10 |

## I. Omezení – co fyzický test v prohlížeči neověří
- `prefers-reduced-motion` (vyžaduje změnu nastavení systému – zakázáno měnit) – nepokryto.
- Skutečné dotykové gesto / hover na tabletu – jen emulace; postřeh o nedostupnosti podmenu dotykem zapisuje 02.
- Čtečka obrazovky – nepokryto; přístupnost jen klávesnicí, vizuálně a přes `view-source:` (07).
- Produkční nasazení (Netlify Identity, git-gateway, vlastní 404 na hostingu) – testuje se jen lokální backend; chybějící 404 stránka se hlásí z dev serveru (07).
- Systémové dialogy (výběr souboru, potvrzení odchodu) – podle schopností nástroje; jinak BLOCKED s náhradní cestou (08–10).
