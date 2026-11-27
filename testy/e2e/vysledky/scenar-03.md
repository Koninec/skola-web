# Výsledky – Scénář 03: Sekce „O škole“ a „Zaměstnanci“ (6 stránek × 3 šířky)
- Tester: Claude Sonnet, 27. 11. 2026 (čas začátku/konce nebyl k dispozici; běh cca 1 h souběžně s dalšími 9 sezeními)
- Prohlížeč a nástroj: vestavěný prohlížeč aplikace Claude (`mcp__Claude_Browser__*`), vlastní záložka; viewporty 1440×900, 768×1024, 375×812. Ovládání jen kliknutím / kolečkem / klávesou / změnou velikosti okna, hodnoceno ze screenshotů.
- Souhrn: kroků celkem 56 · OK 49 · FAIL 4 · BLOCKED 3 · chyby: Kritická 0 · Vysoká 0 · Střední 2 · Nízká 4

**Omezení nástroje:** screenshot vestavěného prohlížeče nezachycuje stavový řádek vlevo dole, proto nešlo ověřit cíle odkazů najetím (kroky 1.5, 1.6, 2.3 = BLOCKED). Svislé tažení myší nescrolluje pruh štítků (dotykové gesto není dostupné) – pruh jsem posouval vodorovným kolečkem. Screenshot v dávce někdy zobrazil stav o krok starší; kritické kroky jsem proto ověřoval i po prodlevě.

## Kroky
| # | Krok | Očekáváno | Skutečnost | Výsledek | Screenshot / poznámka |
|---|------|-----------|------------|----------|-----------------------|
| 1.1-A | /kontakty/ – hlavička, drobečky, H1, perex, menu (1440) | „Úvod › O škole › Kontakty“, perex, fotka, „O škole“ zvýrazněno | Titulek „Kontakty – ZŠ Podbělohorská“, drobečky OK, H1 KONTAKTY, perex OK, fotka třídy načtená, „O ŠKOLE“ červeně | OK | foto: tmavý pruh s fotkou učebny |
| 1.1-B | /zakladni-informace/ | totéž, perex o škole I. stupně | Titulek, drobečky, H1, perex OK, fotka dětí ve třídě, „O ŠKOLE“ červeně | OK | foto OK |
| 1.1-C | /gdpr/ | totéž | OK; fotka pastelek, perex „Oznámení o jmenování pověřence…“ | OK | foto OK |
| 1.1-D | /stiznosti/ | totéž | OK; fotka kalendáře s připínáčkem | OK | foto OK |
| 1.1-E | /vedeni-skoly/ | „Úvod › Zaměstnanci › Vedení školy“, „Zaměstnanci“ zvýrazněno | OK; fotka učebny, perex OK | OK | foto OK |
| 1.1-F | /pedagogicky-sbor/ | totéž | OK; fotka dětí, perex „… ve školním roce 2026/27 …“ | OK | foto OK |
| 1.2-A | Boční menu O škole + kliknutí; drobečky „O škole“, „Úvod“ | 4 položky, aktuální s čárkou; odkazy vedou správně | Nadpis O ŠKOLE + 4 položky, aktuální podbarvená + červená čárka; Kontakty/Základní informace/GDPR/Stížnosti klikl → správné stránky; drobeček „O škole“ → /zakladni-informace/, „Úvod“ → `/` | OK | |
| 1.2-B | Boční menu na /zakladni-informace/ | totéž | Aktuální položka zvýrazněná, klik na Kontakty OK, sloupec se lepí pod hlavičkou | OK | |
| 1.2-C | Boční menu na /gdpr/ | totéž | OK, zvýrazněno GDPR | OK | |
| 1.2-D | Boční menu na /stiznosti/ | totéž | OK, zvýrazněno Stížnosti | OK | |
| 1.2-E | Boční menu Zaměstnanci + drobeček „Zaměstnanci“ | 2 položky; drobeček → /vedeni-skoly/ | Nadpis ZAMĚSTNANCI + Vedení školy (aktuální) / Pedagogický sbor; drobeček „Zaměstnanci“ zůstal na /vedeni-skoly/ (správně) | OK | položku „Pedagogický sbor“ v bočním menu jsem neklikl, jen přes odkaz v textu a štítek |
| 1.2-F | Boční menu na /pedagogicky-sbor/ | totéž | Zvýrazněn Pedagogický sbor, lepí se | OK | |
| 1.3-A | /kontakty/ dolů: 6 karet, tabulka Telefony 9 řádků, adresa, mapa, odkazy, patička | dle popisu | 6 karet (3×2), Telefony 9 řádků s tmavým záhlavím, široká karta Adresa a IČ, mapa, tlačítko, odkazy; patička 3 sloupce, zvonění 5 řádků, řádek ©… Sidebar se lepí a nepřekrývá patičku. **Vada:** e-maily „vedoucidruziny@podbelohorska.cz“ a „levickova.sarka@podbelohorska.cz“ se v kartě zalomí – „cz“ je na samostatném řádku. Patička je světle šedá, ne tmavá jak popis. | FAIL | S03-03, S03-04; foto: karty + tabulka |
| 1.3-B | /zakladni-informace/ dolů | tabulky 3 a 6 řádků, 19 PDF, 4 obrázky EU | Vedení školy 3 řádky, Školská rada 6 řádků; PDF: ŠVP 2, výroční zprávy 6, rozpočty 4, výhledy 4, MPP 1, úplata 2 = 19; 2 rámečky EU, 4 obrázky EU načtené a nepřetékají; 2 odrážky s fajfkou | OK | foto: tabulky + EU rámečky |
| 1.3-C | /gdpr/ dolů | 4 odstavce, PDF, 2 rámečky vedle sebe (9 řádků správce) | 4 odstavce, PDF „Prohlášení – poučení…“, rámečky Správce (9 řádků s fajfkou) a Pověřenec vedle sebe | OK | foto OK |
| 1.3-D | /stiznosti/ dolů | úvod, 2 PDF, rámeček s kontakty | OK | OK | |
| 1.3-E | /vedeni-skoly/ dolů | 4 karty | 4 karty (3+1), jména, e-maily, telefony odpovídají. Stejná vada lámání „.cz“ u levickova.sarka@ a vedoucidruziny@ | FAIL | S03-03 |
| 1.3-F | /pedagogicky-sbor/ dolů | 11 / 7 / 9 / 5 řádků | Třídní učitelé 11 (1. A … 5. B Levíčková), Další vyučující 7 (poslední „neuvedeno“), Asistenti 9, Školní družina 5; záhlaví tmavé, nic useknuté | OK | foto: všechny 4 tabulky |
| 1.4-A | Odkazy v textu /kontakty/: Vedení školy, Školní družina, Školní jídelna | cíle /vedeni-skoly/, /druzina/, /jidelna/; Zpět vrátí místo | Vedení školy → H1 Vedení školy, družina → H1 Školní družina; Zpět vrátilo scroll. Jídelna napoprvé **404 „Cannot GET /jidelna/“** (souběžné přestavění webu kvůli cizí změně z CMS), po ~10 s a reloadu stránka Školní jídelna OK | OK | viz Souběh |
| 1.4-B | /zakladni-informace/: Vedení školy, Kontakty | OK | Vedení školy → /vedeni-skoly/ (napoprvé 404 při přestavbě, po chvíli OK); Kontakty → /kontakty/; Zpět drží pozici | OK | |
| 1.4-D | /stiznosti/: Kontakty | → /kontakty/ | OK, Zpět OK | OK | |
| 1.4-E | /vedeni-skoly/: Pedagogický sbor, Kontakty | OK | OK / OK | OK | |
| 1.4-F | /pedagogicky-sbor/: Školní družina, Vedení školy | OK | OK / OK | OK | |
| 1.4-bc | Drobečky „Zaměstnanci“, „O škole“, „Úvod“ | OK | OK (viz 1.2) | OK | |
| 1.5 | Najetím ověřit cíle PDF a externích odkazů | stavový řádek ukazuje URL | Stavový řádek se na screenshotu vůbec nezobrazuje, cíle odkazů nelze přečíst | BLOCKED | nástroj; PDF počty a popisky viz 1.3-B |
| 1.6 | Najetím ověřit tel:/mailto: | cíl = text | Stejný důvod; vizuálně shodné pouze zobrazené texty | BLOCKED | nástroj |
| 2.1 | Mapa se načte, značka u Podbělohorské | dlaždice + značka | Po několika sekundách dlaždice OSM, zelená značka u Podbělohorské, 360 px vysoká, plná šířka obsahu | OK | foto mapa. Prvních ~5 s je rámeček prázdně šedý |
| 2.2 | Tažení, +/−, kolečko | mapa reaguje | Tlačítko + přiblížilo, tažení posunulo, kolečko nad mapou **zoomuje mapu** a stránka se neposouvá | OK | S03-06 (postřeh) |
| 2.3 | „Zobrazit na mapě“ → mapy.cz | cíl mapy.cz | Tlačítko vidět, cíl nelze přečíst (viz 1.5) | BLOCKED | nástroj |
| 3.1-A | Tablet: /kontakty/ štítky | pruh 4 štítků, aktuální tmavý, nadpis skrytý | 4 štítky, Kontakty tmavý s bílým textem, nadpis sekce skrytý; klik na všechny štítky OK | OK | foto |
| 3.1-B | /zakladni-informace/ | totéž | OK | OK | |
| 3.1-C | /gdpr/ | totéž | OK | OK | |
| 3.1-D | /stiznosti/ | totéž | OK | OK | |
| 3.1-E | /vedeni-skoly/ | 2 štítky | OK, klik na „Pedagogický sbor“ → správná stránka | OK | |
| 3.1-F | /pedagogicky-sbor/ | 2 štítky | OK, klik na „Vedení školy“ OK | OK | |
| 3.2 | Karty 2 sloupce, adresa přes šířku, GDPR vedle sebe, bez vodorovného posuvníku | OK | Kontaktní karty 2 sloupce, adresní karta celá šířka, GDPR rámečky vedle sebe, tabulky se vejdou, bez vodorovného posuvníku | OK | |
| 3.3-A | Kontakty dolů | OK | OK, patička 2 sloupce | OK | foto |
| 3.3-B | Základní informace dolů | OK | OK, EU obrázky přes šířku rámečku | OK | |
| 3.3-C | GDPR dolů | OK | OK | OK | |
| 3.3-D | Stížnosti dolů | OK | OK | OK | |
| 3.3-E | Vedení školy dolů | OK | 4 karty ve 2 sloupcích, OK | OK | |
| 3.3-F | Pedagogický sbor dolů, tabulka Třídní učitelé | 11 řádků, vejde se | Všechny 4 sloupce čitelné na jednom řádku, e-maily celé | OK | foto: tabulka Třídní učitelé |
| 4.1-A | Mobil: /kontakty/ štítky | pruh se posouvá, lze dojet na Stížnosti | Viditelné 3 štítky, pruh má lištu; vodorovné kolečko odkrylo „Stížnosti“. Tažení myší nefunguje (nástroj) | OK | foto |
| 4.1-B | /zakladni-informace/ dolů | OK | OK | OK | |
| 4.1-C | /gdpr/ dolů | OK | OK | OK | |
| 4.1-D | /stiznosti/ dolů | OK | Aktivní štítek „Stížnosti“ je za okrajem pruhu (viz S03-05), po posunu tmavý | OK | S03-05 |
| 4.1-E | /vedeni-skoly/ dolů | OK | OK | OK | |
| 4.1-F | /pedagogicky-sbor/ dolů | OK | viz 4.3 | OK | |
| 4.2 | Karty pod sebou, čísla a e-maily bez nesmyslného lámání | OK | Karty na /kontakty/ a /vedeni-skoly/ pod sebou, e-maily a čísla v kartách celé, nepřetékají | OK | |
| 4.3-K | Tabulka „Telefony“ na /kontakty/ | vejde se/posouvá uvnitř rámečku, číslo nelámat | Tabulka se vejde, ale **telefonní číslo se láme na 2 řádky** („774 873 / 763“) ve všech 9 řádcích; vodorovný posun není | FAIL | S03-01; foto |
| 4.3-F | Tabulky na /pedagogicky-sbor/ | totéž | Tabulky se zmáčknou do šířky bez vodorovného posunu; **e-maily se lámou po 3–6 znacích na 5–6 řádků** (vetrovc/ova.ha/na@po/dbeloh/orska.c/z) – řádky jsou 150–200 px vysoké | FAIL | S03-02; foto |
| 4.4 | Mapa plná šířka, tlačítko vidět | OK | Mapa přes celou šířku, tlačítko „Zobrazit na mapě“ celé | OK | |
| 4.5 | Obrázky EU se zmenší | OK | Všechny 4 obrázky se vejdou do šířky, nepřetékají | OK | foto |
| 4.6 | GDPR rámečky pod sebou, zalamování | OK | Rámečky pod sebou, „Webové stránky: www.podbelohorska.cz“ se zalomí | OK | |
| 4.7 | Hamburger, zvýraznění sekce | „Zaměstnanci“ zvýrazněno | Menu otevřeno, „ZAMĚSTNANCI“ a „PEDAGOGICKÝ SBOR“ červeně; po kliknutí na X se zavře | OK | foto |
| 4.8 | Vrátit viewport na desktop | – | Vráceno na desktop | OK | |

## Nalezené chyby
| ID | Závažnost | URL | Viewport | Popis | Kroky k reprodukci | Očekáváno × skutečnost |
|----|-----------|-----|----------|-------|--------------------|------------------------|
| S03-01 | Střední | /kontakty/ | 375×812 | Tabulka „Telefony“: druhý sloupec je tak úzký, že se telefonní číslo láme uprostřed („774 873 / 763“), u všech 9 řádků | Otevřít /kontakty/ na 375 px, posunout k H2 Telefony | Číslo na jednom řádku (white-space: nowrap) nebo vodorovný posun v rámečku × číslo na 2 řádcích |
| S03-02 | Střední | /pedagogicky-sbor/ | 375×812 | Ve všech 4 tabulkách se e-mail lámá po několika znacích na 5–6 řádků, řádky tabulky jsou velmi vysoké a e-mail je nečitelný; tabulka se nescrolluje vodorovně | Otevřít /pedagogicky-sbor/ na 375 px, posunout po tabulkách | E-mail celý na jednom řádku s vodorovným posunem uvnitř rámečku × rozlámaný e-mail |
| S03-03 | Nízká | /kontakty/, /vedeni-skoly/ | 1440×900 | E-mailové adresy „vedoucidruziny@podbelohorska.cz“ a „levickova.sarka@podbelohorska.cz“ se v kartě zalomí, „cz“ stojí samo na dalším řádku | Otevřít stránky na 1440 px | E-mail na 1 řádku (menší písmo / zalomení za @) × osiřelé „cz“ |
| S03-04 | Nízká | všechny stránky | všechny | Patička je světle šedá se světlým podkladem stránky, zadání popisuje tmavou patičku (možná záměr) | Posunout na konec libovolné stránky | Tmavá patička × světle šedá (kontrast textu je přesto čitelný) |
| S03-05 | Nízká (UX) | /stiznosti/ | 375×812 | Pruh štítků se neposune na aktivní štítek – „Stížnosti“ je za pravým okrajem, uživatel nevidí, kde je | Otevřít /stiznosti/ na 375 px | Aktivní štítek viditelný × skrytý za okrajem |
| S03-06 | Nízká (UX) | /kontakty/ | 1440×900 | Kolečko myši nad mapou zoomuje mapu místo posunu stránky; mapa je přes celou šířku, takže na ni lze „uvíznout“ (zejména na tabletu/mobilu hrozí zachycení gesta) | Najet na mapu a točit kolečkem | Posun stránky (nebo zoom až po kliknutí do mapy) × zoom mapy |

## Souběh (cizí [TEST-xx] obsah, samovolná obnovení stránky)
- `[TEST-10]` v celém webu: podtitul hlavičky („Základní škola Praha 5 - Smíchov [TEST-10]“), adresa „Podbělohorská 26/720 [TEST-10]“, telefon „700 000 010“, e-mail „test-10@example.com“ v hlavičce a patičce (Ředitel 700 000 011, Kancelář 700 000 010), titulky panelu „… – ZŠ Podbělohorská [TEST-10]“, adresní karta na /kontakty/ („příspěvková organizace [TEST-10]“, IČ/IZO/datová schránka s [TEST-10]) a v patičce dodatečný 6. řádek zvonění „6. hodina [TEST-10]“ (12:50–13:35), 1. hodina „8:00–8:45 [TEST-10]“ a copyright „… patička [TEST-10]“. Později zmizelo (viz poslední části testu – patička bez [TEST-10] u adresy, ale s řádkem zvonění).
- `[TEST-09]`: perex na /kontakty/ („… 26/720. [TEST-09]“), na /stiznosti/ H1 „Stížnosti [TEST-09]“ a dva odstavce „[TEST-09] HTML odstavec“, „[TEST-09] tučný text a odkaz na kontakty“, perex na /pedagogicky-sbor/ („… [TEST-09]“); později zmizely.
- Samovolné přestavby webu vyvolaly **dočasné 404 „Cannot GET …“** (/jidelna/, /vedeni-skoly/ dvakrát, /gdpr/); při opakování po ~10 s vše fungovalo. Nepovažuji za chybu scénáře, ale dev server při rebuildu na pár sekund smaže stránky (pro produkci irelevantní).
- Článek „TEST“ (27. 11. 2026) jsem v tomto scénáři neviděl (aktuality nejsou v rozsahu).
- Hlavička na 768 px: kvůli delšímu textu adresy s [TEST-10] se řádek adresy zalamuje do 2 řádků a částečně zasahuje nad horní okraj hlavičky – vlivem souběhu, nehodnoceno.
- Footer menu na mobilu a tabletu je ve 2 sloupcích (odpovídá popisu 1 sloupec pro celou patičku; samotný seznam odkazů je ve 2 sloupcích).

## Poznámky a návrhy (UX postřehy, které nejsou chybou)
- Sloupec „Místnost“ v tabulce Třídní učitelé na desktopu: některé hodnoty (např. „1. A“, „1. B“) vypadají jako duplicita třídy – možná chyba v datech (místnost = třída). Doporučuji ověřit obsah.
- Mapa se zobrazí až po několika sekundách (prázdný šedý rámeček s tlačítky +/−); zvážit placeholder / lazy load.
- Dlouhé stránky (Základní informace) by na mobilu ocenily odkaz „nahoru“.
- Jednotlivé PDF odkazy a externí odkazy jsem neotvíral (zadání – scénář 05).
