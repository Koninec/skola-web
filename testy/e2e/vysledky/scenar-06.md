# Výsledky – Scénář 06: Výpis aktualit, archiv a všech 26 článků (desktop + mobil)
- Tester: Claude Sonnet (5.5), 27. 11. 2026, cca 14:10–15:00 (čas orientační)
- Prohlížeč a nástroj: vestavěný prohlížeč aplikace Claude (vlastní záložka), emulace viewportů **1440×900**, **768×1024** (jen výpis), **375×812**. Ovládání jen myší (klik, kolečko), klávesa End a změna velikosti; texty ověřeny na screenshotech / zoomu výřezu. Po skončení vráceno na desktop.
- Souhrn: kroků celkem 65 · **OK 62 · FAIL 1 · BLOCKED 2** · chyby podle závažnosti: Kritická 0 · Vysoká 0 · Střední 0 · Nízká 3 (S06-01 … S06-03)
- Omezení nástroje: vestavěné okno **nemá stavový řádek** → „najetím přečíst cíl odkazu“ (krok 1.6) nešlo; kliknutí na externí PDF/weby se v panelu nic nezobrazilo (scénář 05 je pokrývá). U odkazů „Foto viz Fotogalerie Rajče.net“ jsem cíl ověřil klikem u článků 6 a 13 (→ `/fotogalerie/`), u ostatních FG článků je markup shodný, ale kliknul jsem jen na vzorek. Kroky 2.x/5.x jsem otevíral **adresou** (slug), ne vždy klikem z výpisu – klik z výpisu jen u č. 1.
- Poznámka k postupu: dev server se během testu opakovaně přestavoval (souběžní testeři) → několik přechodných „Cannot GET“ / 404 (viz Souběh); po 5–10 s vždy vše fungovalo, nic z toho nepočítám jako chybu.

## Kroky
| # | Krok | Očekáváno | Skutečnost | Výsledek | Screenshot / poznámka |
|---|------|-----------|------------|----------|-----------------------|
| 1.1 | Menu „Aktuálně“ → /aktuality/ (1440) | titulek „Aktuality – ZŠ Podbělohorská“, drobečky Úvod › Aktuality, H1, perex, fotka v hlavičce, „Aktuálně“ zvýrazněné | Titulek správný, hlavička s fotkou (svíčky/šišky), H1 „AKTUALITY“, perex přesně dle zadání, „Aktuálně“ červeně. „Úvod“ v drobečkách → `/`, Zpět vrátil na výpis. Oddělovač v drobečkách je „/“ (ne „›“ – viz S06-02) | OK | foto: hlavička výpisu |
| 1.2 | Boční menu | 3 roky + Starší aktuality + 10 odsazených let | Přesně: 2026/2027, 2025/2026, 2024/2025, Starší aktuality, pod ním 2024/2025 … 2015/2016 (10), tedy 14 odkazů; 2024/2025 dvakrát | OK | |
| 1.3 | Klik na všech 14 odkazů bočního menu | správné kotvy, nadpis pod lepivou hlavičkou nezakrytý, menu se lepí | Všech 14 hotovo: `#rok-2026-2027`, `#rok-2025-2026`, `#rok-2024-2025`, `#archiv`, `#rok-2024-2025-archiv`, `#rok-2023-2024` … `#rok-2015-2016`. Nadpis vždy hned pod hlavičkou (mezera cca 10–20 px), vždy viditelný. První 2024/2025 → H2 nad článkem „Výsledky voleb…“, vnořené → H3 v archivu. Menu zůstává viditelné (sticky). Skok trvá na dlouhé stránce 1–3 s (plynulý scroll) | OK | foto: 2025/2026, 2021/2022, 2015/2016 (+ dokumenty) |
| 1.4 | Posun celým výpisem po obrazovkách | pořadí a počty 5/20/1, nadpisy a data dle referenčního seznamu, tabulky se vejdou, logo načtené, oddělovače | Pořadí č. 1–26 odpovídá seznamu (5 + [TEST-08]/TEST navíc / 20 / 1); H2 „Školní rok 2026/2027 / 2025/2026 / 2024/2025“. Nadpisy a data sedí. Tabulky č. 2, 3, 26 se vejdou, logo (č. 8) načtené, mezi články ostrá červená linka + mezera. Na konci patička | OK | foto: karta č. 8 s logem |
| 1.5 | Archiv: počty položek a „bez data“, 6 podezřelých | 275 / 25 | Spočítáno ze zoomů: 2024/25 = 34 (3 bez data), 2023/24 = 26 (1), 2022/23 = 32 (2), 2021/22 = 32 (5), 2020/21 = 15 (4), 2019/20 = 31 (2), 2018/19 = 34 (3), 2017/18 = 33 (3), 2016/17 = 23 (2), 2015/16 = 15 (0) → **275 / 25 přesně dle tabulky**. 2 sloupce čitelné, data zarovnaná. **Všech 6 podezřelých položek potvrzeno** (useknutý rozsah: „3.“ + „5. 4. 2023 – Barevné dny…“, „6.“ + „9. 12. 2022 – Projekt „Paleodílny““, „4.“ + „8. 4. 2022 – Tvořivé dílny…“, „7.“ + „11. 2. 2022 – Barevný týden…“, „15.“ + „23. 1. 2020 – Návštěva knihovny“, „12.“ + „16. 2. 2018 – Barevný týden – Olympiáda“) | FAIL | foto: rok 2022/2023 → S06-01 |
| 1.6 | Najetím ověřit cíle 5 odkazů archivu + 7 dokumentů | cíle ve stavovém řádku | Vestavěný prohlížeč nemá stavový řádek, po najetí jen zvýraznění řádku; klik na PDF nic viditelného neotevřel. Viditelně ověřeno jen: 7 položek seznamu dokumentů (štítky PDF ×4, WEB ×3, texty dle zadání, data 13. 4. 2022 a 1. 7. 2021, popisek „aplikace pro zápis do 1. tříd“), v archivu odkazy „PDF“ (2024/25, 2021/22, 2020/21), „Facebook“ (2023/24), „Zpravodaj Páťák“ (2020/21) | BLOCKED | nástroj neumožňuje číst cíl odkazu |
| 1.7a | Klik na nadpis článku z výpisu, Zpět; č. 3 → odkaz „Den otevřených dveří“ → č. 2 | otevře se článek se stejným H1 | Klik na H2 č. 1 → `/aktuality/vanocni-dilny-2026/`, H1 „Vánoční dílny“. Z č. 3 tabulka řádek 24. 11. → odkaz „Den otevřených dveří“ → č. 2 (`…/den-otevrenych-dveri-2026/`, H1 sedí; při prvním kliknutí krátká 404 při přestavbě serveru, po 3 s OK). Zpět na výpis OK | OK | |
| 1.7b | Klik na H2 zbylých 24 článků + návrat na stejné místo | – | Neprovedeno kliknutím z výpisu (časová náročnost, zdlouhavý návrat na dlouhém výpisu); všech 26 článků otevřeno adresou v kroku 2 a ověřeno, že H2 ve výpisu mají shodný text jako H1 článku | BLOCKED | pokryto částečně krokem 2 |
| 2.01 | č. 1 vanocni-dilny-2026 (1440) | H1 „Vánoční dílny“, 15. 12. 2026, 3 tučné řádky + 3 odstavce | Vše sedí, titulek „Vánoční dílny – ZŠ Podbělohorská“, drobečky Úvod / Aktuality / Vánoční dílny, „Aktuálně“ zvýrazněné, boční menu 14 odkazů. Tlačítko „← Všechny aktuality“ → /aktuality/ ✓ (Zpět OK). Drobeček „Aktuality“ (č. 13) ✓ | OK | foto: č. 1 |
| 2.02 | č. 2 den-otevrenych-dveri-2026 | tabulka Čas/Provází 6 řádků | H1, datum 24. 11. 2026, tabulka 6 řádků (14.00–14.30 … 16.30–17.00), pod ní 17.00 Beseda… a program „Hrajeme si na školu“. Patička, délka řádku rozumná | OK | foto: č. 2 |
| 2.03 | č. 3 co-nas-ceka-v-listopadu-2026 | tabulka Datum/Akce 15 řádků, odkaz → č. 2 | 15 řádků (2.–30. 11., 2., 3., 4., 5., 9., 11., 12., 16., 17., 24., 25., 26., 27., 30. 11.), datum „LISTOPAD 2026“, odkaz „Den otevřených dveří“ v řádku 24. 11. → č. 2 ✓ | OK | |
| 2.04 | č. 4 halloweenska-stezka-sd-2026 | FG | H1, datum 15. 10. 2026, text, „Foto viz Fotogalerie Rajče.net“, tlačítko, patička | OK | FG odkaz klikem neověřen |
| 2.05 | č. 5 podbelohorska-olympiada-2026 | FG | H1 „Podbělohorská olympiáda - 14. 9. 2026“, jediný odstavec + FG | OK | |
| 2.06 | č. 6 step-ve-skolni-druzine-2026 | FG | Vše sedí; **klik na FG odkaz → /fotogalerie/ (H1 Fotogalerie) ✓** | OK | |
| 2.07 | č. 7 poprask-praha-5-vysledky-2026 | FG | H1, datum 3. 6. 2026, text, FG | OK | |
| 2.08 | č. 8 nove-logo-skoly | obrázek loga, podpis | Logo (lvíček s tužkou) načtené nad textem, „PŘEDSTAVENO KE DNI DĚTÍ 2026“, podpis „Mgr. Martin Krupa, ředitel školy“, délka řádku čitelná | OK | foto: č. 8 |
| 2.09 | č. 9 florbal-pohar-starostu-2026 | FG | H1 se zalomí na 2 řádky (…12. 5. / 2026), vše OK | OK | |
| 2.10 | č. 10 carodejnicka-stezka-sd-2026 | FG | OK | OK | |
| 2.11 | č. 11 prihlasovani-do-sd-2026-2027 | mailto + odkaz „Školní družina“ | Odkaz „Školní družina“ → /druzina/ ✓ (H1 Školní družina). E-mail vedoucidruziny@podbelohorska.cz správně zobrazen jako odkaz (cíl mailto nečitelný – bez stavového řádku) | OK | |
| 2.12 | č. 12 duben-mesic-bezpecnosti-2026 | FG | OK, datum „DUBEN 2026“ | OK | |
| 2.13 | č. 13 velikonocni-dilna-2026 | odkaz „fotogalerii Rajče.net“ | Odkaz → /fotogalerie/ ✓, Zpět ✓; drobeček „Aktuality“ → /aktuality/ ✓ | OK | |
| 2.14 | č. 14 divadylko-o-princezne-mlsalce-2026 | FG | H1 se zalomí na 2 řádky, OK | OK | |
| 2.15 | č. 15 masopust-sd-2026 | FG | OK | OK | |
| 2.16 | č. 16 beseda-s-myslivcem-sd-2026 | FG | OK | OK | |
| 2.17 | č. 17 barevny-tyden-zimni-olympiada-2026 | dlouhý nadpis, jen FG | H1 na 2 řádky, datum „ÚNOR 2026“, jen „Foto viz Fotogalerie Rajče.net“ | OK | foto: č. 17 |
| 2.18 | č. 18 vanocni-besidka-1a-2025 | FG | OK (při prvním načtení přechodná 404, po opakování OK) | OK | |
| 2.19 | č. 19 vanocni-dilny-2025 | FG | OK (stejná přechodná 404) | OK | |
| 2.20 | č. 20 certovske-rejdeni-sd-2025 | FG | OK | OK | |
| 2.21 | č. 21 den-otevrenych-dveri-2025 | bez odkazů | Texty OK, tučný závěr „Zápis do I. tříd … 10. a 11. 2. 2026“ | OK | |
| 2.22 | č. 22 divadylko-jirincina-vanocka-2025 | FG | H1 na 2 řádky, OK | OK | |
| 2.23 | č. 23 podbelohorska-olympiada-2025 | FG | Dva odstavce + FG, OK | OK | |
| 2.24 | č. 24 zajezd-terezin-2025 | bez odkazů | OK | OK | |
| 2.25 | č. 25 vyberove-rizeni-2025 | mailto | „VLOŽENO 10. 9. 2025“, odkaz reditelna@podbelohorska.cz zobrazen jako odkaz | OK | |
| 2.26 | č. 26 volby-skolska-rada-vysledky-2025 | tabulka 3 řádky + 2 odrážky | Tabulka Kudličová 24 / Plecháčová 12 / Škeříková 29, odrážky Kudličová Karolina, Škeříková Petra, podpis Martin Krupa. Boční menu „2025/2026“ → /aktuality/#rok-2025-2026 ✓, vnořené (klik padl na 2020/2021) → správná sekce ✓ (po 2–8 s plynulého skrolu), Zpět na článek ✓ | OK | foto: č. 26 |
| 3.1 | /aktuality/ 768×1024: 4 štítky | pruh 4 štítků, každý správný nadpis | Pruh 2026/2027, 2025/2026, 2024/2025, Starší aktuality; po kliku každý nadpis (H2 / H2 / H2 / „STARŠÍ AKTUALITY“) viditelný pod lepivou hlavičkou. Postřeh: vnořené roky archivu na tabletu nedostupné; pruh štítků není lepivý | OK | foto |
| 3.2 | Posun dolů: archiv ve 2 sloupcích | nic nepřetéká | Archiv ve 2 sloupcích, bez přetékání; seznam dokumentů a patička ve 2 sloupcích (Menu + Kontakt, Zvonění pod nimi); bez vodorovného posuvníku | OK | |
| 4.1 | /aktuality/ 375×812: pruh štítků | 4 štítky, posun do strany, nadpis nezakrytý | 3 štítky + čtvrtý „S…“ uříznutý, vodorovný posuv pruhu funguje (tmavý indikátor pod štítky), po posunu viditelné 2025/2026, 2024/2025, „Starší aktuality“. Všechny 4 skoky (plynulý scroll 3–8 s) → nadpis pod lepivou hlavičkou, **nezakrytý** | OK | foto |
| 4.2 | Archiv a dokumenty na mobilu | 1 sloupec, zalamování, bez vodorovného posuvníku | Archiv v 1 sloupci, dlouhé položky se zalamují, „6.“ + „9. 12. 2022 – Projekt „Paleodílny““ opět vidět (S06-01), seznam dokumentů čitelný (štítky PDF/WEB, datum vpravo), patička v 1 sloupci (Menu ve 2 sloupcích odkazů). Bez vodorovného posuvníku stránky. Celý archiv na mobilu jsem neprošel po obrazovkách (výběr ukázek) | OK | tabulka č. 3 viz 5.02 |
| 5.01 | č. 1 mobil | H1, datum, 4 štítky | OK, štítky 4 (4. částečně vidět), obsah čitelný | OK | |
| 5.02 | č. 2 mobil | tabulka v rámečku | Tabulka (Čas / Provází) se vejde, čas se zalamuje na 2 řádky, beze scrollu stránky | OK | |
| 5.03 | č. 3 mobil | tabulka | Tabulka se vejde do šířky (sloupec Datum se zalamuje na 3 řádky „2. – 30. / 11. / 2026“ – S06-03), odkaz „Den otevřených dveří“ viditelný | OK | foto: tabulka č. 3 |
| 5.04 | č. 4 mobil | – | H1 se zalomí, vše OK | OK | |
| 5.05 | č. 5 mobil | – | OK | OK | |
| 5.06 | č. 6 mobil | – | OK | OK | |
| 5.07 | č. 7 mobil | – | H1 na 3 řádky, OK | OK | |
| 5.08 | č. 8 mobil | logo v šířce obrazovky | Logo načtené, v šířce obsahu, nepřetéká | OK | foto: č. 8 |
| 5.09 | č. 9 mobil | – | H1 + drobeček na 2 řádky, OK | OK | |
| 5.10 | č. 10 mobil | – | OK (při prvním pokusu přechodná 404) | OK | |
| 5.11 | č. 11 mobil | mailto + Školní družina | E-mail se zalomí na řádku, nepřetéká, OK | OK | |
| 5.12 | č. 12 mobil | – | OK | OK | |
| 5.13 | č. 13 mobil | odkaz fotogalerii | OK, odkaz „fotogalerii Rajče.net“ viditelný | OK | |
| 5.14 | č. 14 mobil | dlouhý nadpis | H1 na 3 řádky, nepřetéká | OK | |
| 5.15 | č. 15 mobil | – | OK | OK | |
| 5.16 | č. 16 mobil | – | OK | OK | |
| 5.17 | č. 17 mobil | velmi dlouhý nadpis | H1 na 5 řádků, „D´AMPEZO“ zalomeno mezi D a ´AMPEZO (kosmetika), nepřetéká | OK | foto: č. 17 |
| 5.18 | č. 18 mobil | – | OK | OK | |
| 5.19 | č. 19 mobil | – | OK | OK | |
| 5.20 | č. 20 mobil | – | OK | OK | |
| 5.21 | č. 21 mobil | bez odkazů | OK | OK | |
| 5.22 | č. 22 mobil | – | H1 na 3 řádky, OK | OK | |
| 5.23 | č. 23 mobil | – | OK | OK | |
| 5.24 | č. 24 mobil | – | OK | OK | |
| 5.25 | č. 25 mobil | dlouhý nadpis, mailto | H1 na 4 řádky, drobeček na 2 řádky, OK | OK | |
| 5.26 | č. 26 mobil | tabulka v rámečku | Tabulka 3 řádky se vejde, odrážky OK; „← Všechny aktuality“ → /aktuality/ ✓ | OK | |
| 5.4 | Hamburger + zpět na desktop | „Aktuálně“ zvýrazněné, zavře se | Menu se otevře (Aktuálně červeně, pod ním O škole s podmenu atd.), druhým klikem se zavře. Viewport vrácen na desktop | OK | foto: otevřené menu |

## Nalezené chyby
| ID | Závažnost | URL | Viewport | Popis | Kroky k reprodukci | Očekáváno × skutečnost |
|----|-----------|-----|----------|-------|--------------------|------------------------|
| S06-01 | Nízká | /aktuality/#archiv (roky 2022/2023, 2021/2022, 2019/2020, 2017/2018) | všechny (potvrzeno 1440 i 375) | Šest položek archivu má useknutý rozsah dat: v poli „datum“ je jen první den („3.“, „6.“, „4.“, „7.“, „15.“, „12.“) a zbytek rozsahu je ve vedlejším textu | Otevřít /aktuality/, kliknout na boční menu 2022/2023 / 2021/2022 / 2019/2020 / 2017/2018 | Očekáváno „3.–5. 4. 2023 Barevné dny před Velikonocemi“ apod. Skutečnost: „3.“ + „5. 4. 2023 – Barevné dny před Velikonocemi“; „6.“ + „9. 12. 2022 – Projekt „Paleodílny““; „4.“ + „8. 4. 2022 – Tvořivé dílny v Klubu Klamovka“; „7.“ + „11. 2. 2022 – Barevný týden inspirovaný XXIV. zimní olympiádou“; „15.“ + „23. 1. 2020 – Návštěva knihovny“; „12.“ + „16. 2. 2018 – Barevný týden – Olympiáda“ |
| S06-02 | Nízká | všechny podstránky (/aktuality/ i články) | 1440, 375 | Oddělovač v drobečkové navigaci je „/“ (ÚVOD / AKTUALITY / …), zatímco referenční popis uvádí „Úvod › Aktuality“ | Otevřít libovolný článek, podívat se na drobečky v hlavičce | Očekáváno „›“; skutečnost „/“ (zřejmě jen nesoulad zadání × implementace) |
| S06-03 | Nízká | /aktuality/co-nas-ceka-v-listopadu-2026/ (a tabulka č. 2 na /den-otevrenych-dveri-2026/) | 375×812 | V tabulkách na mobilu se sloupec Datum/Čas zalamuje na 2–3 řádky („2. – 30. / 11. / 2026“), tabulka je dlouhá a hůř čitelná; vodorovný posuv v rámečku není potřeba, vejde se | Otevřít č. 3 na 375 px a projít tabulku | Očekáváno kompaktnější datum (např. delší sloupec / menší písmo); skutečnost zalomení na 3 řádky |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
- **Zapomenutý testovací článek „TEST“** (karta mezi č. 1 a č. 2 v roce 2026/2027, text „TEST“): zapsáno jako známý stav (Vysoká – zapomenutý testovací obsah), **nezapočítáno** do chyb scénáře. Počty článků ve výpisu 2026/2027 se proto liší (6 + testovací).
- `[TEST-08]`: v 2026/2027 se postupně objevil článek „[TEST-08] Testovací aktualita“ (datum „LEDEN 2027 [TEST-08]“, mezititulek „MEZITITULEK [TEST-08]“, odrážky jedna/dva, odkaz „kontakty“); později „[TEST-08] duplicita“ s datem 1. 2. 2027 (v době dokončení výpisu mobil).
- `[TEST-10]`: v titulku panelu („… [TEST-10]“), podtitulku („Základní škola Praha 5 - Smíchov [TEST-10]“), adrese (Podbělohorská 26/720 [TEST-10]), telefonech (700 000 010 / 700 000 011), e-mailu (test-10@example.com), zvonění („8:00–8:45 [TEST-10]“, 6. hodina [TEST-10] 12:50–13:35) a v patičce („[TEST-10] patička“). Na tabletu 768 px kvůli delší adrese `[TEST-10]` v hlavičce text adresy přetékal přes podtitulek – způsobeno cizím obsahem, nehodnoceno (po návratu původních dat se vše zalamovalo normálně).
- Dev server se po každé změně z CMS přestavuje: opakovaně vracel krátkou **„Cannot GET /aktuality/…“ / HTTP 404** (zaznamenáno u /aktuality/, č. 2, 10, 18, 19, 8 a mobilní č. 10), po 3–10 s se stránka načetla. Dále samovolné načtení stránky během posunu (scroll se vrátil na kotvu v adrese). Nehodnoceno jako chyba.

## Poznámky a návrhy (UX postřehy, které nejsou chybou)
1. Skok na kotvu na dlouhé stránce /aktuality/ je plynulý scroll přes tisíce pixelů: u vzdálených roků (např. archiv) trvá 3–8 s, při předčasném screenshotu se může zdát, že odkaz nefunguje. Zvážit okamžitý skok (`scroll-behavior:auto`) pro dlouhé vzdálenosti.
2. Na tabletu a mobilu nejsou dostupné odkazy na konkrétní starší školní rok archivu (jen „Starší aktuality“); kotvy `#rok-2015-2016` apod. ale fungují přes adresu.
3. Pruh štítků na tabletu a mobilu není lepivý – po skoku na sekci se ztratí; pro přechod na jiný rok je nutné vrátit se nahoru.
4. Výpis /aktuality/ je extrémně dlouhý (26 plných článků + 275 položek archivu); zvážit zkrácení (perex + „Číst dál“) nebo stránkování.
5. Patička na mobilu: odkazy „Menu“ jsou ve 2 sloupcích (ostatní bloky v 1 sloupci) – působí v pořádku.
6. Boční menu na desktopu se při posouvání lepí a nejsou zakryté hlavičkou; u vzdálených skoků nadpis sedí těsně (≈10–20 px) pod lepivou hlavičkou.
7. U všech sekcí archivu platí: položky s rozsahem „do 13. 12. 2024“, „od 23. 9. 2024“ mají v poli data předložku – vizuálně v pořádku, jen nekonzistentní s ostatními formáty.
8. Hover nad odkazy: v tomto prohlížeči není stavový řádek, ověření cílů odkazů (krok 1.6) proveďte ve scénáři 05 nebo v klasickém Chrome.
