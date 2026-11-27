# Právní a compliance revize nového webu ZŠ Podbělohorská

**Předmět:** nový web Základní školy Praha 5 - Smíchov, Podbělohorská 26/720, příspěvková organizace (IČ 69781885) – verze `cms-static/` (Eleventy + Decap CMS, hosting Netlify), pro srovnání statická verze v kořeni repozitáře, WordPress šablona `wordpress-theme/` a současný web https://www.podbelohorska.cz/.
**Datum revize:** 27. 11. 2026 · **Stav kódu:** pracovní kopie větve `main` (commit `ff8a826` + neuložené změny jiných agentů v `cms-static/`).

**Jak jsem postupoval:** četl jsem kód a obsah, vykreslil web na http://localhost:8082 a http://localhost:8080 a v prohlížeči změřil síťové požadavky, cookies a localStorage. Automaticky jsem zkontroloval kontrast a strukturu nadpisů. Ověřil jsem, že všech 44 odkazovaných PDF na původním webu je dostupných, a u vzorku 9 PDF jsem zkontroloval technickou přístupnost (tagy, jazyk). Obsah jsem porovnal s původním webem a dohledal aktuální znění předpisů na zakonyprolidi.cz, dia.gov.cz, uoou.gov.cz a eur-lex.europa.eu.

> **Upozornění:** Tento dokument je technická a compliance revize, kterou nepřipravila advokátní kancelář. **Nejde o právní radu advokáta** ani o závazný výklad. Nálezy jsou rozdělené na **jisté porušení** (z textu předpisu jasně plyne povinnost, kterou web neplní) a **nejistý výklad** (záleží na výkladu, na faktech, která z webu nejdou ověřit, nebo na praxi úřadů). Nejisté body doporučuji probrat s pověřencem pro ochranu osobních údajů (pověřenec MČ Praha 5), s právním oddělením zřizovatele (ÚMČ Praha 5), případně s advokátem.
>
> **Důležité změny oproti zadání:** Vyhláška č. 442/2006 Sb. je od 26. 12. 2020 **zrušena**. Strukturu povinně zveřejňovaných informací dnes stanoví **vyhláška č. 515/2020 Sb.** a revize se řídí jí. Paragrafy zákona č. 99/2019 Sb. jsou citovány podle skutečného číslování (povinné subjekty jsou v § 3, prohlášení o přístupnosti v § 8). Doslovné znění ustanovení doporučuji před přijetím opatření ještě zkontrolovat v e-Sbírce (e-sbirka.gov.cz).

---

## 1. Shrnutí pro ředitele

**Web lze spustit, ale až po odstranění 3 blokujících nálezů. Odstranění je otázkou dnů, ne týdnů.** Revize našla celkem 30 nálezů: **3 blokující, 5 vysokých, 9 středních a 13 nízkých**.

1. **Dokumenty zmizí s přepnutím domény (P-01).** Nový web na všechny dokumenty (ŠVP, školní řád, výroční zprávy, rozpočty, střednědobé výhledy, sazebník…) a na logo jen odkazuje na starý server www.podbelohorska.cz. Až doména začne směřovat na Netlify, přestanou všechny fungovat. Škola tím poruší povinnost zveřejňovat je dálkovým přístupem podle školského zákona, InfZ a rozpočtových pravidel. Soubory je nutné před spuštěním převést na nový web.
2. **Chybí prohlášení o přístupnosti (P-02)** podle § 8 zákona č. 99/2019 Sb. a **chybí sekce povinně zveřejňovaných informací (P-03)** ve struktuře vyhlášky č. 515/2020 Sb. Obojí chybí už na dnešním webu. U nového webu je to ale jisté porušení, které jde odstranit za jeden až dva dny práce. Návrhy textů jsou v kap. 6, kontrolní seznam v kap. 4.
3. Z vysokých rizik je nejdůležitější **správa webu (P-07)**: web, repozitář i hosting jsou zatím na osobních účtech autora a škola nemá doloženou licenci ke kódu. Před spuštěním je potřeba převést je na účty školy a podepsat krátký předávací protokol. Dále: administrace stojí na službě Netlify Git Gateway, kterou Netlify označuje za ukončovanou (P-08); se službami Netlify a GitHub chybí zpracovatelské smlouvy (P-09); většina PDF je nepřístupná pro nevidomé (P-10); chybí výroční zpráva podle InfZ (P-12).
4. **Cookie lišta není potřeba**, web návštěvníky nesleduje (ověřeno). Načítá ale zbytečně písmo od Googlu a fotky z Unsplash (USA). Doporučuji je hostovat přímo na webu školy (P-04, P-05).
5. **Ochrana oznamovatelů** se na školu s méně než 50 zaměstnanci pravděpodobně nevztahuje; škola ověří počet zaměstnanců (P-11). **Podobnost s webem Harley-Davidson** je právně nevýznamná (P-25).
6. Pokuty za samotné nedostatky webu jsou omezené. Zákon o přístupnosti pokuty nezná a ÚOOÚ veřejné škole pokutu podle GDPR neuloží (§ 62 odst. 5 zák. 110/2019 Sb.). Hlavní rizika jsou proto **nápravná opatření dozorových orgánů** (DIA, ÚOOÚ, zřizovatel), stížnosti rodičů, nároky na náhradu újmy a reputace školy. Pokuta by hrozila jen podle zákona o ochraně oznamovatelů, a to jen pokud by škola měla 50 a více zaměstnanců.

**Doporučené pořadí:** P-01 → P-03 → P-02 → P-07 → P-19 (smazat testovací článek) → spuštění → P-08, P-09, P-10, P-12 do 1–2 měsíců (zprávu podle § 18 InfZ zveřejnit nejpozději do 1. 3. 2027) → ostatní.

---

## 2. Stupnice závažnosti

| Závažnost | Význam |
|---|---|
| **BLOKUJÍCÍ** | Jisté porušení zákona nebo výpadek povinně zveřejňovaných informací, který spuštění způsobí nebo zachová. Vyřešit **před přepnutím domény**; oprava zabere dny, ne týdny. |
| **VYSOKÁ** | Jisté porušení, které má dnes už i původní web, nebo vysoké provozní či bezpečnostní riziko. Vyřešit před spuštěním, případně hned po něm podle termínu v tabulce. |
| **STŘEDNÍ** | Pravděpodobné porušení (nejistý výklad) nebo riziko, které lze snadno odstranit. Do 1–3 měsíců. |
| **NÍZKÁ** | Doporučení, dobrá praxe, kosmetika. |

---

## 3. Tabulka nálezů

Sloupec **Jistota:** **J** = jisté porušení nebo ověřený fakt; **N** = nejistý výklad nebo nutné ověření faktů.

### 3.1 Blokující

| ID | Oblast | Předpis + paragraf | Co je špatně / chybí | Záv. | Jistota | Doporučené řešení | Kdo |
|---|---|---|---|---|---|---|---|
| P-01 | Dostupnost povinných dokumentů po spuštění | z. 106/1999 Sb. § 5 odst. 1 a 4; z. 250/2000 Sb. § 28a odst. 1 a 2; z. 561/2004 Sb. § 5 odst. 3 (ŠVP), § 10 odst. 3 (výroční zpráva), § 30 odst. 4 (školní řád) – vše „způsobem umožňujícím dálkový přístup“ | Všechny dokumenty jsou jen odkazy na **starý server**: 44 PDF (ŠVP, výroční zprávy, rozpočty, střednědobé výhledy, školní řád, sazebník, poučení GDPR, řády ŠD a ŠJ, kritéria přijetí…) na `https://www.podbelohorska.cz/ke-stazeni/…` a logo školy `https://www.podbelohorska.cz/pic/logo_2026.png` (`cms-static/src/_data/site.json`, `zakladni-informace.md`, `gdpr.md`, `stiznosti.md`, `dokumenty.md`, `_data/archiv.json`). Podle `cms-static/README-CMS.md` (krok 5 „Doména“) se doména přesměruje na Netlify. **Po přepnutí DNS přestanou fungovat všechny odkazy na dokumenty i logo** (Netlify vrátí 404). ŠVP, výroční zpráva a školní řád se přitom podle školského zákona musí zveřejňovat dálkovým přístupem. Rozpočet a střednědobý výhled musí zůstat zveřejněné, dokud se nezveřejní nové, pokud je nezveřejňuje zřizovatel na svém webu. Navíc přestanou fungovat staré adresy `kontakty.php`, `zakladni-informace.php` apod., na které odkazují vyhledávače a jiné úřady. | **BLOKUJÍCÍ** | J | Před přepnutím DNS stáhnout celý obsah `/ke-stazeni/` a `/pic/` do `cms-static/src/ke-stazeni/` a `cms-static/src/pic/` a přidat je jako passthrough copy. Cesty se tím nezmění a staré odkazy budou fungovat dál. Pak přepsat absolutní URL na relativní (`/ke-stazeni/…`). Do `netlify.toml` nebo `_redirects` doplnit 301 přesměrování `/kontakty.php → /kontakty/`, `/zakladni-informace.php → /zakladni-informace/`, `/ke-stazeni.php → /dokumenty/`, `/galerie.php → /fotogalerie/`, `/index.php → /` atd. Po spuštění projít kontrolou rozbitých odkazů. | vývojář |
| P-02 | Přístupnost – prohlášení | z. 99/2019 Sb. § 3 odst. 3, § 4, § 8; prov. rozhodnutí Komise (EU) 2018/1523 (vzor) | **Chybí prohlášení o přístupnosti** (na novém webu ani na dnešním). Odkaz na ně chybí i v patičce (`_includes/base.njk`). Škola je povinný subjekt podle § 3. U škol se povinnost přístupnosti podle § 3 odst. 3 omezuje na **obsah, který musí zveřejňovat podle jiného předpisu**: povinné informace podle z. 106/1999, ŠVP, školní řád, výroční zprávy, rozpočet, zápis. Prohlášení podle § 8 musí mít. Zákon nemá přestupky ani pokuty. Dozor vykonává Digitální a informační agentura (DIA), která podle § 11 může uložit nápravu ve lhůtě až 6 měsíců. | **BLOKUJÍCÍ** | J | Vytvořit stránku `/prohlaseni-o-pristupnosti/` podle vzoru (návrh textu v kap. 6.1) a odkaz dát do patičky každé stránky (`navigation.footer`). Přidat ji do CMS (`config.yml` → `stranky`). Vzor DIA: dia.gov.cz (Vzorové prohlášení o přístupnosti). | škola (obsah, datum posouzení) + vývojář |
| P-03 | Povinně zveřejňované informace | z. 106/1999 Sb. § 5 odst. 1 písm. a)–i) a odst. 4, § 21 odst. 3; vyhl. č. 515/2020 Sb. § 1 odst. 2 a příloha č. 1 | Web nezveřejňuje informace podle § 5 odst. 1 InfZ ve **struktuře, pořadí a s označením podle přílohy č. 1 vyhlášky 515/2020** (to nedělá ani dnešní web). Název rubriky vyhláška nepředepisuje, v praxi se používá „Povinně zveřejňované informace“. Část informací je roztroušená (kontakty, IČ, sazebník, rozpočet), řada bodů **úplně chybí**. Patří sem důvod a způsob založení (zřizovací listina), organizační struktura, úřední hodiny podatelny, bankovní spojení pro platby, postup při podávání žádostí o informace a opravné prostředky, přehled nejdůležitějších předpisů, licenční smlouvy a výroční zpráva podle § 18, a také elektronická adresa podatelny podle § 5 odst. 1 písm. i). Viz kontrolní seznam v kap. 4. | **BLOKUJÍCÍ** | J | Vytvořit stránku `/povinne-zverejnovane-informace/` s **přesným pořadím, číslováním a uvozovacím textem bodů 1–14 přílohy č. 1 vyhlášky 515/2020**. U každého bodu uvést text nebo odkaz, a pokud bod škole nepřísluší, uvést to výslovně (např. 11.2 Vydané právní předpisy: „Škola nevydává právní předpisy.“). Odkaz dát do hlavního menu nebo patičky. Podklady (zřizovací listinu, organizační řád, bankovní účet, úřední hodiny) dodá škola. Kontrolní seznam s aktuálním stavem je v kap. 4.1. | škola (podklady) + vývojář (stránka) |

### 3.2 Vysoká

| ID | Oblast | Předpis + paragraf | Co je špatně / chybí | Záv. | Jistota | Doporučené řešení | Kdo |
|---|---|---|---|---|---|---|---|
| P-07 | Kdo je provozovatel webu; vlastnictví účtů a licence | z. 121/2000 Sb. § 12, § 46 an., § 58, § 61; GDPR čl. 5 odst. 2, čl. 24 | Kód je v **soukromém repozitáři na osobním GitHub účtu** (`Koninec/skola-web`). Hosting Netlify i Identity se podle návodu zakládají na účet toho, kdo web nasazuje. Škola tak jako správce osobních údajů a „povinný subjekt“ nemá nad svým oficiálním webem kontrolu, třeba když autor odejde. Chybí také doložená **licence škole ke kódu a designu**. Autorem je student nebo učitel, a pokud nejde o zaměstnanecké dílo podle § 58, škola bez licenční smlouvy nemá jisté právo web užívat a upravovat. Převzaté texty, dokumenty a logo patří škole, takže **web smí spustit jen škola nebo osoba, kterou škola pověří.** Kdyby web spustil kdokoli jiný, šlo by o neoprávněné užití a vydávání se za školu. | **VYSOKÁ** | J (fakta) / N (zda jde o zaměstnanecké dílo) | 1) Převést repozitář do **GitHub organizace školy** (účet na školní e-mail, nejméně 2 vlastníci, 2FA). 2) Netlify **team účet školy** na školní e-mail, 2 správci. 3) Krátká **licenční smlouva / předávací protokol** s autorem: nevýhradní (ideálně výhradní) bezúplatná licence škole k užití, úpravám a sublicenci, předání přístupů. 4) Písemný souhlas ředitele se spuštěním. Úplatná licence by se mohla týkat i registru smluv (P-28). | škola + autor |
| P-08 | Provoz – přihlašování do CMS | – (provozní riziko) | Administrace stojí na **Netlify Git Gateway**, který Netlify v dokumentaci výslovně označuje jako **„deprecated“**. Pro existující weby funguje, nové konfigurace se nedoporučují a Netlify opravuje už jen závažné bezpečnostní chyby. Ověřeno na docs.netlify.com 27. 11. 2026. Hrozí, že škola za čas ztratí možnost web upravovat. | **VYSOKÁ** | J | Před spuštěním zvolit podporovaný backend. Možnosti jsou Decap `backend: github` s OAuth proxy (varianta B je v `config.yml` připravená), Decap s GitHub App, nebo alternativní editor kompatibilní s Decap (např. Sveltia CMS) s přihlášením přes GitHub. Pokud Git Gateway zůstane, sepsat plán přechodu a sledovat oznámení Netlify. | vývojář |
| P-09 | GDPR – zpracovatelé a předání do USA | GDPR čl. 28, čl. 30, čl. 44–46; prov. rozhodnutí Komise (EU) 2023/1795 (EU–US Data Privacy Framework) | Hosting **Netlify, Inc. (USA)**, **Netlify Identity** (účty redaktorů: e-mail, jméno, hash hesla, IP adresy, časy přihlášení) a **GitHub, Inc. (USA)** (repozitář s obsahem webu, v historii commitů jména a e-maily redaktorů) jsou zpracovatelé osobních údajů školy. Chybí doklad o **zpracovatelské smlouvě (DPA)**, o právním titulu pro předání do USA a o zápisu do **záznamů o činnostech zpracování**. | **VYSOKÁ** | J (povinnost DPA) / N (dostatečnost DPF: Tribunál žalobu T-553/23 Latombe 3. 9. 2025 zamítl, odvolání C-703/25 P u Soudního dvora zatím nebylo rozhodnuto) | Uzavřít, respektive přijmout DPA Netlify a GitHub na **účtu školy** (P-07). Ověřit certifikaci obou firem na dataprivacyframework.gov. Doplnit záznamy o činnostech zpracování (agenda „Web školy“). Projednat s pověřencem MČ Praha 5. Pokud zřizovatel vyžaduje hosting v EU, je alternativou statický hosting u českého nebo unijního poskytovatele (web je čisté HTML, přesun je snadný) nebo WordPress varianta na českém hostingu. | škola + pověřenec |
| P-10 | Přístupnost dokumentů PDF | z. 99/2019 Sb. § 3 odst. 3, § 4, § 7 (nepřiměřená zátěž); ČSN EN 301 549 kap. 10 (WCAG 2.1 AA pro dokumenty) | Ve vzorku 9 PDF je **7 nepřístupných**: bez značek struktury (`StructTreeRoot`), bez jazyka, vytvořeno přes „Microsoft: Print To PDF“ nebo Ghostscript (`skolni-rad.pdf`, `skolni_vzdelavaci_program.pdf`, `rozpocet_2026.pdf`, `strednedoby_vyhled_2027_2028.pdf`, sazebník, poučení GDPR). `kriteria_prijeti_do_prvnich_trid.pdf` neobsahuje žádné písmo, takže jde zřejmě o **sken bez textové vrstvy** (ověřit otevřením). Přístupné (tagované, jazyk cs) jsou jen `vyrocni_zprava2526.pdf` a `Stanoveni_vyse_uplaty…pdf`. | **VYSOKÁ** | J (technický stav) / N (rozsah výjimek) | Nové dokumenty exportovat z Wordu přes **Soubor → Uložit jako → PDF → Možnosti → „Značky struktury dokumentu pro přístupnost“**, s nadpisy podle stylů. Skeny nahradit textovými verzemi. Klíčové dokumenty (školní řád, kritéria přijetí, sazebník) zvážit zveřejnit přímo jako HTML stránky. Starší dokumenty uvést v prohlášení o přístupnosti jako nepřístupný obsah s termínem nápravy. Povinnost se týká hlavně **povinně zveřejňovaných** dokumentů (ŠVP, školní řád, výroční zpráva, rozpočet, sazebník). Zákon nemá obecnou výjimku pro dokumenty podle data vzniku; nepřiměřenou zátěž podle § 7 je nutné odůvodnit a nabídnout náhradu, např. text na vyžádání. | škola |
| P-12 | Výroční zpráva o poskytování informací; zveřejňování poskytnutých informací | z. 106/1999 Sb. § 18 odst. 1–3; § 5 odst. 3; vyhl. 515/2020 příloha bod 14 | Na webu chybí **výroční zpráva o činnosti v oblasti poskytování informací** (za předchozí rok zveřejnit do 1. března; počet žádostí, odvolání, rozsudků, sankcí atd.). Chybí i místo pro **informace poskytnuté na žádost**, které je třeba zveřejnit do 15 dnů od poskytnutí a nechat zveřejněné nejméně 6 let. Podle § 18 odst. 2 lze zprávu místo toho zveřejnit v centrálním registru výročních zpráv (MV); pak na webu stačí odkaz. Ověřit, zda údaje podle § 18 nejsou uvnitř výroční zprávy o činnosti školy; i pak musí být z webu dohledatelné (bod 14 přílohy vyhlášky 515/2020). | **VYSOKÁ** | J (chybí na webu) / N (zda existuje v jiném dokumentu) | Do sekce Povinně zveřejňované informace přidat bod 14 „Výroční zpráva podle zákona o svobodném přístupu k informacím“ se zprávami za 2023–2025 (i nulovými, např. „0 žádostí“). Přidat podstránku nebo seznam „Poskytnuté informace na žádost“. Zprávu za rok 2026 zveřejnit do 1. 3. 2027. | škola |

### 3.3 Střední

| ID | Oblast | Předpis + paragraf | Co je špatně / chybí | Záv. | Jistota | Doporučené řešení | Kdo |
|---|---|---|---|---|---|---|---|
| P-04 | GDPR – Google Fonts | GDPR čl. 5 odst. 1 písm. a) a c), čl. 6, čl. 44 an.; srov. LG München I, 20. 1. 2022, 3 O 17493/20 | Písmo Noto Sans se načítá z `fonts.googleapis.com` a `fonts.gstatic.com` na **každé stránce** všech tří verzí (`cms-static/src/_includes/base.njk:8–10`, `*.html` v kořeni, `wordpress-theme/podbelohorska/functions.php:70–96`). IP adresa každého návštěvníka tak jde společnosti Google LLC (USA), přestože to není nutné a návštěvník o tom není informován. Německý soud za to přiznal náhradu nemajetkové újmy. Pro orgán veřejné moci je to zbytečné riziko. | STŘEDNÍ | N (judikatura není česká; Google LLC je certifikována v DPF, takže samotné předání do USA je méně sporné. Sporné zůstává, zda je zpřístupnění IP adresy třetí straně nezbytné. Pokutu ÚOOÚ škole uložit nemůže, § 62 odst. 5 z. 110/2019 Sb., ale může nařídit nápravu, a subjekt údajů se může domáhat náhrady újmy podle čl. 82 GDPR.) | **Hostovat písmo lokálně.** Licence OFL 1.1 to dovoluje. Stáhnout woff2 (latin + latin-ext, řezy 400/700/900) do `src/assets/fonts/`, do `style.css` dát `@font-face`, odstranit `<link>` a `preconnect`. Ve WordPressu nahradit `podbelohorska_fonts_url()` lokálním souborem. | vývojář |
| P-05 | GDPR + provoz – obrázky z Unsplash | GDPR čl. 5 odst. 1 písm. c), čl. 44 an. | 12 ilustračních fotografií se načítá přímo z `images.unsplash.com` (28 odkazů v `cms-static/src`, 13 ve WP šabloně; na úvodní stránce 10 požadavků). Každé zobrazení posílá IP adresu a referer společnosti Unsplash (USA). Web navíc závisí na cizí službě: když se změní URL, obrázky zmizí. | STŘEDNÍ | N | Fotografie stáhnout, zmenšit (např. 1800 px, WebP) a uložit do `src/assets/img/`. Licence Unsplash stažení a úpravy dovoluje. Dlouhodobě nahradit vlastními fotkami školy (budova, zahrada, třídy bez dětí). | vývojář |
| P-06 | GDPR + bezpečnost – Netlify Identity na veřejném webu | GDPR čl. 5 odst. 1 písm. c), čl. 25 | Skript `https://identity.netlify.com/v1/netlify-identity-widget.js` se načítá **na každé veřejné stránce** (`_includes/base.njk:12` a obsluha `:103–112`), ne jen v administraci. Je to zbytečný JavaScript třetí strany pro všechny návštěvníky a přenos jejich IP adresy. Cookies nepřihlášeným nenastavuje (ověřeno). | STŘEDNÍ | J (fakt) / N (míra rizika) | Skript ponechat jen v `/admin/index.html`. V Netlify → Identity → Emails upravit šablony pozvánky, potvrzení a obnovy hesla tak, aby odkaz vedl na `{{ .SiteURL }}/admin/#invite_token={{ .Token }}` (obdobně `recovery_token`). Poté odstranit skript a obsluhu z `base.njk`. Pokud se kvůli P-08 přejde na GitHub backend, odpadne Identity úplně. | vývojář |
| P-13 | Bezpečnost administrace – CDN | GDPR čl. 32 | `src/admin/index.html:12` načítá `https://unpkg.com/decap-cms@^3.0.0/dist/decap-cms.js`, tedy **plovoucí verzi bez kontroly integrity (SRI)**. Kompromitace balíčku na npm nebo CDN by útočníkovi dala token redaktora s právem zápisu do repozitáře, a tím i kontrolu nad obsahem oficiálního webu školy (podvržené dokumenty, phishing na rodiče). | STŘEDNÍ | J | Připnout přesnou verzi (`decap-cms@3.x.y`) s atributem `integrity="sha384-…" crossorigin="anonymous"`, nebo soubor hostovat lokálně (`npm i decap-cms` → zkopírovat `dist/decap-cms.js` do `admin/`). Do `/admin/*` přidat hlavičku `Content-Security-Policy`. | vývojář |
| P-14 | Správa redaktorů, oprávnění, výmaz | GDPR čl. 5 odst. 1 písm. e) a f), čl. 17, čl. 32 | a) Netlify Identity / Decap nemá role: **každý pozvaný redaktor může měnit vše**, včetně menu, kontaktů, patičky (pole `footerNote` přijímá HTML) a nahrávání souborů. Vše nahrané je okamžitě veřejné. b) Pozvaní uživatelé se po odchodu ze školy sami neodeberou. c) Smazaný soubor nebo text s osobními údaji **zůstává v historii Gitu** i ve starších deployích na Netlify, takže výmaz podle čl. 17 vyžaduje přepis historie. d) Deploy previews a branch deploys na `*.netlify.app` jsou veřejné. e) `local_backend: true` v `config.yml` se uplatní jen na localhost, je neškodné. | STŘEDNÍ | J | Registrace jen na pozvánku (README to uvádí, ověřit v nastavení). Zapnout 2FA u účtů Netlify a GitHub. Vést seznam redaktorů a revidovat ho každé pololetí. Zvážit `publish_mode: editorial_workflow` (schvalování před zveřejněním). Krátký **pokyn pro redaktory**: nenahrávat dokumenty s rodnými čísly, adresami ani zdravotními údaji, u fotek dětí jen se souhlasem. Postup výmazu: `git filter-repo` + smazání starých deployů. Na `*.netlify.app` nastavit `X-Robots-Tag: noindex` nebo přesměrování na hlavní doménu. | škola + vývojář |
| P-15 | Fotografie dětí (Rajče.net, Facebook) | GDPR čl. 6 odst. 1 písm. a), čl. 7, čl. 26; z. 89/2012 Sb. § 84–90 (podobizna); srov. SDEU C-210/16 | Web odkazuje na veřejnou fotogalerii na Rajče.net a na Facebook školy s fotkami ze školních akcí. Zveřejnění podobizny dítěte vyžaduje **souhlas zákonného zástupce**. U Facebookové stránky je škola **společným správcem** s Meta. Z webu nelze ověřit, zda škola souhlasy má. ÚOOÚ (Q&A „Školství“ a „Obrazové a zvukové záznamy“) uvádí, že ke zveřejnění podobizny je **vždy nezbytné svolení** zákonného zástupce podle § 84–90 OZ (s výjimkami podle § 88–89). Zveřejňování na sociálních sítích úřad nedoporučuje. | STŘEDNÍ | N | Ověřit, že škola má aktuální písemné souhlasy (rozlišit web, Rajče, Facebook, tisk) a vede evidenci odvolání. Alba na Rajčeti zvážit jako neveřejná nebo pod heslem, které dostanou rodiče. Na /gdpr/ doplnit informaci o zveřejňování fotografií. | škola |
| P-16 | Informace o zpracování údajů návštěvníků webu | GDPR čl. 12 a 13 | Stránka /gdpr/ informuje jen obecně o škole jako správci a o pověřenci. Chybí informace o zpracování **při návštěvě webu** (hosting a logy, externí služby, účty redaktorů, technické úložiště, odkazy na sociální sítě). | STŘEDNÍ | J | Doplnit odstavec „Osobní údaje na tomto webu“ (návrh v kap. 6.2). | škola + vývojář |
| P-18 | Zastaralý a nesprávný obsah | z. 106/1999 Sb. § 5 (aktuálnost); obecně GDPR čl. 5 odst. 1 písm. d) (přesnost) | a) /gdpr/ uvádí tel. **257 211 633**, jinde všude 774 115 292, což je třeba ověřit. **DIČ „--“** a **Elektronická podatelna „--“** jsou matoucí. b) Sekce „Stanovení výše úplaty … ve školních družinách 2026/2027“ (`zakladni-informace.md`) odkazuje na soubory **`Stanoveni_vyse_uplaty_za_predskolni_gvzdelavani_26_27.pdf`** (překlep „gvzdelavani“, „předškolní“) a `Vyse_uplaty_za_predskolni_vzdelavani_26_27.pdf`. Je třeba ověřit, že jde o správné usnesení RMČ pro ŠD a ne o dokument pro MŠ, a soubory přejmenovat. c) **Minimální preventivní program** je jen pro 2024/2025. d) Aktualita **„Výběrové řízení“ z 10. 9. 2025** („nástup ihned, nejpozději říjen 2025“) je prošlý inzerát. e) /pedagogicky-sbor/ (2026/27): u Mgr. Marie Štolcové je „neuvedeno“; u všech osob ověřit, že stále pracují ve škole (bývalí zaměstnanci nemají být zveřejněni). f) Vedoucí ŠD je v tabulce telefonů vedená jako „ŠD III. oddělení“, v kartě oddělení III. chybí. g) Zvonění v patičce končí 5. hodinou. h) Odkaz EduPage vede na obecný `portal.edupage.org`, ne na subdoménu školy. | STŘEDNÍ | J (rozpory) | Škola projde texty a aktualizuje je. Prošlé inzeráty a staré programy přesunout do archivu nebo smazat. Do CMS přidat u stránek pole „Naposledy aktualizováno“. | škola |
| P-20 | Přístupnost webu – zbývající body | z. 99/2019 Sb.; WCAG 2.1 AA (2.4.2, 2.1.1, 4.1.2, 1.1.1, 3.2.5) | a) Během revize měla **úvodní stránka a /aktuality/ titulek „– ZŠ Podbělohorská“**, tedy bez názvu stránky (WCAG 2.4.2). Jde zřejmě o rozpracovanou změnu jiného agenta v `index.njk` / `aktuality.njk`, ověřit po dokončení. b) Podmenu se otevírá přes `:hover` a `:focus-within`. Klávesnicí funguje (ověřeno tabulátorem na /kontakty/), ale položky s podmenu nemají `aria-expanded` ani jiné oznámení pro čtečku, takže je ještě potřeba test s NVDA. c) Odkaz „Unsplash“ v patičce otevírá nové okno bez upozornění. d) Obsah stránek je ručně psané HTML v CMS, takže redaktor může snadno rozbít hierarchii nadpisů nebo tabulky. e) Pole „Popis obrázku“ u aktuality je nepovinné, i když obrázek vyplněný je. f) Automaticky jsem ověřil jen úvodní stránku a 5 podstránek. | STŘEDNÍ | J (a, c, e) / N (b – čtečka) | Před spuštěním udělat audit WCAG 2.1 AA (WAVE nebo axe + ruční test klávesnicí a NVDA na všech šablonách) a výsledek uvést v prohlášení. V `config.yml` nastavit `image_alt` jako povinné s nápovědou. Do README pro redaktory přidat pravidla (nadpisy h2/h3, alt texty, žádné „klikněte zde“, PDF jen přístupné). | vývojář + škola |

### 3.4 Nízká

| ID | Oblast | Předpis + paragraf | Co je špatně / chybí | Záv. | Jistota | Doporučené řešení | Kdo |
|---|---|---|---|---|---|---|---|
| P-11 | Ochrana oznamovatelů (whistleblowing) | z. 171/2023 Sb. § 8 odst. 1 písm. a) bod 2, § 8 odst. 2 a 3, § 9 odst. 2 písm. b), § 26 | Web **neobsahuje informaci o vnitřním oznamovacím systému** (nemá ji ani dnešní web). Povinným subjektem je veřejný zadavatel, ale § 8 odst. 1 písm. a) bod 2 vyjímá právnické osoby převážně financované nebo ovládané obcí či krajem, které mají **méně než 50 zaměstnanců** (průměr k 1. 1.). Podle stránky /pedagogicky-sbor/ má škola zhruba 30 pedagogických pracovníků, a i s provozními zaměstnanci je **pravděpodobně pod hranicí 50**. Povinnost pak nemá. | NÍZKÁ | N (rozhoduje skutečný průměrný počet zaměstnanců) | Škola ověří průměrný počet zaměstnanců k 1. 1. 2026. **Pod 50:** nic se nezveřejňuje; volitelně lze uvést odkaz na externí oznamovací systém Ministerstva spravedlnosti (oznamovatel.justice.cz). **50 a více:** zavést vnitřní oznamovací systém. Jeho vedením lze podle § 8 odst. 2 pověřit např. zřizovatele, ale sdílet systém jiného subjektu podle § 8 odst. 3 nelze. Na web pak doplnit informace podle § 9 odst. 2 písm. b) (text v kap. 6.3). Za nezveřejnění hrozí pokuta až 400 000 Kč (§ 26). | škola |
| P-17 | Cookies / ePrivacy | z. 127/2005 Sb. § 89 odst. 3 | **Cookie lišta není potřeba.** Měřeno: veřejné stránky pro nepřihlášené nevytvářejí cookies ani localStorage. Po přihlášení redaktora ukládá Netlify Identity token (`gotrue.user` v localStorage, cookie `nf_jwt`). To je technicky nezbytné úložiště pro službu, o kterou si uživatel výslovně požádal, takže souhlas není třeba. Platí jen, dokud se nepřidá analytika (Google Analytics, Matomo s cookies), Facebook pixel nebo vložená videa či příspěvky z YouTube a Facebooku. | NÍZKÁ | J | Do návodu pro správce uvést, že vložení měření návštěvnosti nebo embedů vyžaduje souhlasovou lištu (nebo použít analytiku bez cookies a bez osobních údajů, případně embedy načítat až po kliknutí). Informaci o technickém úložišti uvést v kap. 6.2. | vývojář |
| P-19 | Testovací obsah | – | Netrackovaný soubor `cms-static/src/aktuality/test.md` (titulek „TEST“, datum 27. 11. 2026) by se po commitu zobrazil jako **nejnovější aktualita na úvodní stránce** oficiálního webu. | NÍZKÁ | J | Smazat před nasazením a necommitovat. | vývojář |
| P-21 | Zveřejnění zaměstnanců, školské rady a výsledků voleb | GDPR čl. 5 odst. 1 písm. c), čl. 6 odst. 1 písm. e); z. 561/2004 Sb. § 167 | Jména a pracovní e-maily všech pedagogů, asistentů pedagoga a vychovatelek, jména členů školské rady. **Obecně přípustné**: veřejná instituce, kontakt pro rodiče, pracovní (ne soukromé) kontakty. Dvě citlivější místa: a) **přiřazení asistentů pedagoga ke konkrétním třídám** (`pedagogicky-sbor.md`) nepřímo prozrazuje, že ve třídě je žák s podpůrným opatřením. Riziko je nízké, protože nejde o identifikaci konkrétního žáka. b) Aktualita `volby-skolska-rada-vysledky-2025.md` trvale zveřejňuje jméno **neúspěšné kandidátky** a počty hlasů. | NÍZKÁ | N | Zaměstnance informovat o zveřejnění (stačí interní pokyn). U asistentů zvážit, zda stačí „asistenti pedagoga 1. stupně“ bez tříd. Výsledky voleb po skončení funkčního období (3 roky) zkrátit jen na zvolené členy, nebo aktualitu odstranit. | škola |
| P-22 | Autorské právo – fotografie Unsplash | z. 121/2000 Sb. § 12, § 46; licence Unsplash | Licence Unsplash dovoluje bezplatné užití včetně úprav bez uvedení autora. Nedovoluje prodej neupravených kopií ani vytvoření konkurenční služby a **nezahrnuje práva vyobrazených osob**. Ilustrační fotky dětí ve třídě, které nejsou žáky školy, mohou působit jako fotky školy. Patička uvádí „Ilustrační fotografie: Unsplash“, to stačí. Všechny použité URL jsou volné fotky (`images.unsplash.com/photo-…`), ne prémiové Unsplash+. | NÍZKÁ | N | Ponechat zdroj v patičce. U fotek s dětmi zvážit náhradu za fotky budovy nebo předmětů, případně za vlastní fotky se souhlasy. | škola + vývojář |
| P-23 | Mapa OpenStreetMap | GDPR čl. 5 odst. 1 písm. c) | `/kontakty/` vkládá iframe `openstreetmap.org` (OSMF, Spojené království, pro které platí rozhodnutí o odpovídající ochraně). Při načtení stránky se předává IP adresa, ale bez cookies. Atribuce © OpenStreetMap je v iframe. | NÍZKÁ | N | Volitelně nahradit statickým obrázkem mapy s odkazem na Mapy.cz/OSM, nebo načítat až po kliknutí. | vývojář |
| P-24 | Licence písma | SIL Open Font License 1.1 | Noto Sans je pod OFL 1.1. Užití na webu i lokální hostování (P-04) je dovolené. Při lokálním hostování je vhodné přiložit `OFL.txt`. | NÍZKÁ | J | K souborům písma přidat `OFL.txt`. | vývojář |
| P-25 | Podobnost designu s webem Harley-Davidson Praha | z. 121/2000 Sb. § 2 odst. 6; z. 89/2012 Sb. § 2976 an. (nekalá soutěž); z. 441/2003 Sb. | Inspirace barevností a rozložením. Styl, myšlenka a postup nejsou podle § 2 odst. 6 AZ chráněny. Nekalá soutěž předpokládá soutěžní vztah, který mezi školou a prodejcem motocyklů není. Ochranné známky (název, logo) nejsou použity a akcent je změněný na #920000. **Riziko je velmi nízké.** Zbylé riziko by vzniklo, jen kdyby byl doslova převzatý zdrojový kód, CSS nebo grafika z cizího webu. To nelze z repozitáře vyloučit. | NÍZKÁ | N | Autor písemně potvrdí (stačí v předávacím protokolu P-07), že kód a grafika jsou původní nebo pod volnou licencí. | autor |
| P-26 | WordPress varianta | GDPR čl. 32 | Pokud se zvolí WordPress, odpadá předání do USA (pokud je hosting v ČR/EU), ale přibývá údržba: aktualizace jádra a PHP, zálohy, 2FA, správa administrátorů, riziko zranitelných pluginů. Šablona sama načítá Google Fonts (P-04) a obrázky z Unsplash (P-05). Import `podbelohorska-obsah.xml` nese stejný obsah včetně P-18 a P-21. `wordpress-theme/podbelohorska.zip` je verzovaný v repozitáři (není to chyba, jen pozor na aktuálnost). | NÍZKÁ | J | Postupovat podle bezpečnostní kapitoly `README-WORDPRESS.md` (automatické aktualizace, minimum pluginů, 2FA, zálohy, WAF). Před importem opravit P-18 a P-21. Dva weby souběžně neprovozovat. | vývojář + škola |
| P-27 | Identifikace provozovatele; elektronická podatelna; datová schránka | z. 106/1999 Sb. § 5 odst. 1 písm. i); vyhl. 515/2020 příloha body 4.6–4.8; z. 300/2008 Sb. § 5 (pro srovnání z. 480/2004 Sb., který na školu nedopadá) | Název, sídlo, IČ, e-mail a ID datové schránky na webu jsou. **Elektronická podatelna** je uvedena jako „--“ a úřední hodiny pro příjem podání chybí. | NÍZKÁ | J (povinnost uvést e-podatelnu) / N (480/2004 povinnost identifikace na webu neukládá) | V sekci povinných informací uvést bod 4.6 (adresa podatelny), 4.7 (elektronická adresa podatelny, např. reditelna@podbelohorska.cz, nebo samostatná podatelna) a 4.8 (datová schránka wvsub7w). Úřední hodiny jsou bod 4.3. Na /gdpr/ nahradit „--“ skutečnými údaji. | škola |
| P-28 | Registr smluv | z. 340/2015 Sb. § 2 odst. 1 písm. g), § 3 odst. 2 písm. h), § 5 odst. 2, § 6, § 7 | Nejde o povinnost webu, ale souvisí se spuštěním: případná úplatná smlouva s autorem nebo dodavatelem webu či hostingu nad 50 000 Kč bez DPH podléhá uveřejnění v registru smluv. | NÍZKÁ | J (škola je povinná osoba) / N (zda taková smlouva vznikne) | Bezúplatná licence ani bezplatný tarif Netlify do registru nepatří. Úplatnou smlouvu nad 50 000 Kč bez DPH uveřejnit v registru smluv do 30 dnů; bez uveřejnění nenabude účinnosti a po 3 měsících se ruší od počátku. | škola |
| P-29 | Provoz Netlify – tarif a dostupnost | – | Bezplatný tarif Netlify má limity (build minuty, přenos, kredity). Při překročení může být web pozastaven nebo zpoplatněn a v bezplatném tarifu nejsou SLA ani podpora. Náhledy na `*.netlify.app` jsou veřejné (P-14 d). | NÍZKÁ | N | Ověřit aktuální podmínky tarifu na účtu školy, nastavit upozornění na limity a mít zdokumentovaný postup přesunu jinam (statický web lze přesunout během hodiny). | vývojář |
| P-30 | Repozitář a metadata | GDPR čl. 5 odst. 1 písm. c) | Repozitář je soukromý a neobsahuje tajné údaje (ověřeno). Historie commitů obsahuje jméno a osobní e-mail autora a s Git Gateway bude obsahovat i jména a e-maily redaktorů. Kdyby se repozitář zveřejnil, byla by tato data veřejná. | NÍZKÁ | J | Repozitář ponechat soukromý, nebo před zveřejněním nastavit `noreply` e-maily v commitech. Po převodu na účet školy (P-07) odebrat přístupy osob, které je nepotřebují. | vývojář |

---

## 4. Povinně zveřejňované informace – kontrolní seznam

### 4.1 Struktura podle vyhlášky č. 515/2020 Sb. (příloha č. 1) – § 5 odst. 1 a 4 zákona č. 106/1999 Sb.

Vyhláška 515/2020 Sb. (účinná od 26. 12. 2020, nahradila zrušenou 442/2006 Sb.) v § 1 odst. 2 ukládá zveřejnit informace **v pořadí, s označením a uvozovacím textem** podle přílohy č. 1. Stav: **ANO** = na webu je, **ČÁST.** = částečně nebo roztroušeně (ne ve struktuře vyhlášky), **NE** = chybí. Cesty platí pro `cms-static` (/…/).

| Bod | Informace | Stav | Kde / poznámka |
|---|---|---|---|
| 1 | Název | ANO | /kontakty/ („Základní škola Praha 5 - Smíchov, Podbělohorská 26/720, příspěvková organizace“). Pozor, /gdpr/ uvádí název bez „příspěvková organizace“. |
| 2 | Důvod a způsob založení | **NE** | Jen věta „Od 1. 1. 2000 jsme v právní subjektivitě“ (/zakladni-informace/). Chybí zřizovatel (MČ Praha 5), právní forma, zřizovací listina (odkaz nebo PDF) a hlavní účel. |
| 3 | Organizační struktura | ČÁST. | Vedení, pedagogický sbor a ŠD jsou (/vedeni-skoly/, /pedagogicky-sbor/), chybí přehled útvarů nebo organizační schéma. |
| 4.1 | Kontaktní poštovní adresa | ANO | /kontakty/, patička |
| 4.2 | Adresa úřadovny pro osobní návštěvu | ČÁST. | Adresa školy ano, chybí upřesnění (kancelář, budova). |
| 4.3 | Úřední hodiny | **NE** | Nikde. |
| 4.4 | Telefonní čísla | ANO | /kontakty/ (rozpor s /gdpr/, viz P-18) |
| 4.5 | Adresa internetové stránky | ČÁST. | jen /gdpr/ |
| 4.6 | Adresa podatelny | **NE** | Výslovně neuvedena (pravděpodobně kancelář školy). |
| 4.7 | Elektronická adresa podatelny | **NE** | /gdpr/ „Elektronická podatelna: --“. Povinné i podle § 5 odst. 1 písm. i) InfZ (P-27). |
| 4.8 | Datová schránka | ANO | `wvsub7w` (/kontakty/, /gdpr/, /stiznosti/) |
| 5 | Případné platby lze poukázat | **NE** | Chybí číslo účtu (úplata ŠD, škola v přírodě apod.). |
| 6 | IČO | ANO | /kontakty/, /gdpr/ |
| 7 | Plátce daně z přidané hodnoty | ČÁST. | /gdpr/ „DIČ: --“. Uvést „Škola není plátcem DPH.“ nebo DIČ. |
| 8.1 | Seznamy hlavních dokumentů | ČÁST. | /dokumenty/, /zakladni-informace/ (ŠVP, VZ, řády). Uvést přehledně v sekci, včetně koncepce nebo strategie, pokud existuje. |
| 8.2 | Rozpočet | ANO | /zakladni-informace/ (2023–2026) + střednědobé výhledy (riziko P-01) |
| 9 | Žádosti o informace | **NE** | Chybí, kde, jak a komu podat žádost podle InfZ, lhůty a postup. |
| 10 | Příjem podání a podnětů | **NE** | Chybí místo a způsob podávání podání, podnětů a stížností (osobně, poštou, e-mailem, datovou schránkou). /stiznosti/ to řeší jen odkazem na PDF. |
| 11.1 | Nejdůležitější používané předpisy | **NE** | Uvést např. z. 561/2004 Sb., vyhl. 48/2005 Sb., 27/2016 Sb., 74/2005 Sb., 107/2005 Sb., z. 106/1999 Sb., z. 500/2004 Sb., z. 250/2000 Sb., GDPR. |
| 11.2 | Vydané právní předpisy | **NE** | Uvést „Škola nevydává právní předpisy.“ |
| 12.1 | Sazebník úhrad za poskytování informací | ANO | /stiznosti/ (PDF; nepřístupné, P-10) |
| 12.2 | Rozhodnutí nadřízeného orgánu o úhradě nákladů | **NE** | Uvést „Nebylo vydáno.“ nebo odkaz. |
| 13.1 | Vzory licenčních smluv | **NE** | Uvést „Škola neposkytuje.“ nebo vzor. |
| 13.2 | Výhradní licence | **NE** | Uvést „Nebyla poskytnuta.“ |
| 14 | Výroční zpráva podle zákona o svobodném přístupu k informacím | **NE** | Viz P-12. |

Opravné prostředky (§ 5 odst. 1 písm. c) InfZ) a postup žádosti se v praxi uvádějí pod bodem 9.

### 4.2 Další povinně zveřejňované informace

| Informace | Předpis | Stav | Kde / poznámka |
|---|---|---|---|
| Prohlášení o přístupnosti | z. 99/2019 Sb. § 8 | **NE** | P-02 |
| Kontakt na pověřence pro ochranu osobních údajů | GDPR čl. 37 odst. 7 | ANO | /gdpr/ |
| Informace o zpracování osobních údajů (čl. 13) | GDPR čl. 13 | ČÁST. | /gdpr/ + PDF poučení. Chybí informace o webu (P-16). |
| Schválený rozpočet + střednědobý výhled PO | z. 250/2000 Sb. § 28a odst. 1 a 2 (do 30 dnů od schválení; na webu PO nebo zřizovatele) | ANO | /zakladni-informace/ (hrozí výpadek, P-01) |
| Výroční zpráva o činnosti školy | z. 561/2004 Sb. § 10 odst. 3 (dálkový přístup) | ANO | 2020/21–2025/26 (P-01) |
| Místo a doba zápisu do 1. ročníku | z. 561/2004 Sb. § 46 odst. 1 (i dálkovým přístupem) | ČÁST. | /skolni-rok/ a /caste-dotazy/ + odkaz na zapisdozs-praha5.praha.eu. Před zápisem ověřit aktuální termín (§ 36 odst. 4 byl v roce 2025 novelizován). |
| Seznam přijatých uchazečů pod registračními čísly | z. 561/2004 Sb. § 183 odst. 2 (u ZŠ i dálkovým přístupem, nejméně 15 dnů) | – | Sezónní povinnost (duben–květen). Do CMS doplnit návod, kam seznam vložit (aktualita), a nezveřejňovat jména. |
| Volební řád školské rady | z. 561/2004 Sb. § 167 | **NE** | Ředitel zveřejní dálkovým přístupem (přesný odstavec ověřit). |
| Školní vzdělávací program (ZŠ i ŠD) | z. 561/2004 Sb. § 5 odst. 3 (dálkový přístup) | ANO | /zakladni-informace/ (PDF nepřístupné, P-10; výpadek, P-01) |
| Školní řád, vnitřní řád ŠD a ŠJ | z. 561/2004 Sb. § 30 odst. 4 (dálkový přístup) | ANO | /dokumenty/ (P-01, P-10) |
| Kritéria přijetí do 1. tříd a do ŠD | zákon zveřejnění u ZŠ výslovně neukládá (jen u MŠ, § 34 odst. 8); dobrá praxe | ANO | /dokumenty/ (kritéria pro 1. třídy jsou pravděpodobně sken, P-10) |
| Úplata za ŠD (stanovení výše) | z. 561/2004 Sb. § 123; vyhl. 74/2005 Sb. § 11 | ČÁST. | /zakladni-informace/ + /dokumenty/ (podivně pojmenované PDF, P-18 b) |
| Vnitřní oznamovací systém | z. 171/2023 Sb. § 9 odst. 2 písm. b) | **NE** | Jen pokud má škola 50 a více zaměstnanců (P-11) |
| Výroční zpráva o poskytování informací | z. 106/1999 Sb. § 18 | **NE** | P-12 |
| Informace poskytnuté na žádost | z. 106/1999 Sb. § 5 odst. 3 (do 15 dnů, nejméně 6 let) | **NE** | P-12 |
| Vyřizování stížností | (dobrá praxe; z. 500/2004 Sb. § 175) | ANO | /stiznosti/ |
| Povinná publicita EU (OP JAK) | pravidla OP JAK pro publicitu | ANO | /zakladni-informace/ (loga a plakáty publicity) |
| Seznam členů školské rady | z. 561/2004 Sb. § 167 (zveřejnění není výslovně uloženo) | ANO | /zakladni-informace/ |

---

## 5. Co je v pořádku (ověřeno)

- **Cookies:** veřejné stránky `cms-static` nenastavují nepřihlášenému návštěvníkovi žádné cookies ani localStorage nebo sessionStorage (měřeno v prohlížeči na http://localhost:8082/). Nejsou tam analytické ani reklamní skripty ani vložený Facebook nebo YouTube. **Cookie lišta proto není potřeba** (podrobnosti viz P-17).
- **Základ přístupnosti** je u šablon dobrý: `lang="cs"`, odkaz „Přeskočit na obsah“, viditelné `:focus-visible`, všechny obrázky mají `alt`, tabulky mají `<th scope>` a `<caption>`, je ošetřené `prefers-reduced-motion`, mobilní menu má `aria-expanded` a zavírá se klávesou Escape. Na každé stránce je jeden `h1`. Automatická kontrola kontrastu na úvodní stránce nenašla chybu (červená #920000 na bílé má kontrast přibližně 10 : 1).
- **Identifikace školy** (úplný název, adresa, IČ, IZO, ID datové schránky, e-mail, telefony) je na stránce /kontakty/ a v patičce.
- **Pověřenec pro ochranu osobních údajů** je zveřejněný se jménem, telefonem, e-mailem a adresou (/gdpr/). Tím je splněn čl. 37 odst. 7 GDPR.
- **Rozpočet a střednědobý výhled** (2023–2026, respektive 2024–2028), **ŠVP**, **výroční zprávy o činnosti školy** (2020/21–2025/26), **školní řád**, **pravidla hodnocení**, **sazebník úhrad**, **vyřizování stížností** a **řády ŠD/ŠJ** jsou odkazované. Dnes (27. 11. 2026) všech 44 odkazů vrací HTTP 200. Pozor ale na P-01.
- **Ochranné známky a design:** v kódu ani obsahu jsem nenašel žádný název, logo, text ani obrázek Harley-Davidson. Prohledal jsem celý repozitář a historii Gitu (shoda v jednom zkomprimovaném objektu Gitu byla falešná).
- **Tajné údaje v repozitáři:** celá historie Gitu neobsahuje hesla, tokeny ani API klíče. Jediné shody jsou prázdná pole `wp:post_password` v importu WordPressu. `.env` je v `.gitignore`.
- **WordPress šablona** obsahuje rozumné zabezpečení (`inc/security.php`): vypíná XML-RPC a pingback, skrývá verzi, blokuje zjišťování uživatelských jmen přes `?author=` a REST a zobrazuje obecné chybové hlášky při přihlášení. Komentáře jsou vypnuté (`functions.php:145`), takže odpadají komentářové cookies i spam.
- **Fotografie dětí** nový web sám nehostuje. Odkazuje na Rajče.net a Facebook (viz P-15). Aktuality ani archiv neobsahují jména žáků.

---

## 6. Návrhy textů k doplnění

### 6.1 Prohlášení o přístupnosti (nová stránka `/prohlaseni-o-pristupnosti/`, odkaz v patičce každé stránky)

Struktura odpovídá vzoru z prováděcího rozhodnutí Komise (EU) 2018/1523. Údaje v hranatých závorkách doplní škola.

> **Prohlášení o přístupnosti**
>
> Základní škola Praha 5 - Smíchov, Podbělohorská 26/720, příspěvková organizace, se zavazuje zpřístupnit své internetové stránky v souladu se zákonem č. 99/2019 Sb., o přístupnosti internetových stránek a mobilních aplikací. Toto prohlášení se vztahuje na internetové stránky https://www.podbelohorska.cz/.
>
> **Stav souladu:** Tyto internetové stránky jsou **částečně v souladu** s normou ČSN EN 301 549 V3.2.1 (úroveň AA pravidel WCAG 2.1), a to kvůli níže uvedeným nedostatkům.
>
> **Nepřístupný obsah:**
> - Některé dokumenty ve formátu PDF (např. školní řád, ŠVP, rozpočty, sazebník) nejsou technicky přístupné (chybí struktura a značky pro čtečky). Nahradíme je přístupnými verzemi do [datum]. Na vyžádání poskytneme obsah v přístupné podobě.
> - Odkazované fotogalerie na serverech třetích stran (Rajče.net, Facebook) nespravujeme a jejich přístupnost neovlivníme.
> - [případně další nedostatky z auditu]
>
> **Vypracování prohlášení:** Prohlášení bylo vypracováno dne [datum] na základě [vlastního posouzení / auditu provedeného …]. Naposledy bylo přezkoumáno dne [datum].
>
> **Zpětná vazba a kontakt:** Nedostatky v přístupnosti nám můžete oznámit, nebo požádat o informace a obsah, který není přístupný, na e-mailu reditelna@podbelohorska.cz, telefonu 774 115 292 nebo poštou na adrese Podbělohorská 26/720, 150 00 Praha 5. Odpovíme do [30] dnů.
>
> **Vymáhání:** Pokud nebudete s vyřízením spokojeni, můžete podat podnět podle § 9 zákona č. 99/2019 Sb. orgánu dohledu, kterým je Digitální a informační agentura, e-mail pristupnost@dia.gov.cz.
>
> _Pozn.: Podle § 3 odst. 3 zákona se povinnost přístupnosti u škol vztahuje na obsah, který škola musí zveřejňovat podle jiných předpisů. Prohlášení lze tomu přizpůsobit, například: „Prohlášení se vztahuje na povinně zveřejňovaný obsah těchto stránek.“ Aktuální vzor je na dia.gov.cz._

### 6.2 Doplnění stránky /gdpr/ – „Osobní údaje na tomto webu“

> **Zpracování osobních údajů při návštěvě webu**
>
> Web nepoužívá analytické ani reklamní cookies a nesleduje návštěvníky. Při zobrazení stránky se zpracovává IP adresa a technické údaje prohlížeče v provozních záznamech poskytovatele hostingu [Netlify, Inc., USA – na základě smlouvy o zpracování; předání do USA na základě rámce EU–USA pro ochranu osobních údajů / standardních smluvních doložek]. Účelem je zajištění provozu a bezpečnosti webu (čl. 6 odst. 1 písm. e) GDPR). Záznamy se uchovávají nejvýše [doplnit podle smlouvy s Netlify].
>
> Redaktoři webu se přihlašují do administrace. Pro jejich účty zpracováváme e-mail a jméno a pro technicky nezbytné přihlášení se v prohlížeči ukládá token. Souhlas k tomu není potřeba.
>
> Odkazy na Facebook, Rajče.net, EduPage a další weby vedou na stránky jiných provozovatelů, kteří zpracovávají údaje podle vlastních pravidel.
>
> Na webu zveřejňujeme jména a pracovní kontakty zaměstnanců školy a členů školské rady v rozsahu nezbytném pro komunikaci s rodiči a veřejností (čl. 6 odst. 1 písm. e) GDPR). Fotografie žáků zveřejňujeme jen se souhlasem zákonných zástupců.

_Pokud se provede P-04 až P-06 (fonty, obrázky a skript Identity přesunuté k vlastnímu webu), odpadne potřeba zmiňovat Google, Unsplash a Netlify Identity jako příjemce údajů o návštěvnících._

### 6.3 Oznamování protiprávního jednání (whistleblowing) – patička nebo stránka „Povinné informace“

_Doplnit **jen pokud má škola 50 a více zaměstnanců** (P-11). Jinak lze sekci vynechat, nebo uvést jen odkaz na externí systém Ministerstva spravedlnosti._

> **Oznamování protiprávního jednání**
>
> Základní škola Praha 5 - Smíchov, Podbělohorská 26/720, zavedla vnitřní oznamovací systém podle zákona č. 171/2023 Sb., o ochraně oznamovatelů.
>
> **Příslušná osoba:** [jméno a příjmení], tel. [telefon], e-mail [oznameni@…].
> **Způsoby podání oznámení:** písemně na adrese školy v obálce označené „Neotvírat – k rukám příslušné osoby“, elektronicky na výše uvedený e-mail, telefonicky, nebo na požádání osobně do 14 dnů.
> **Oznámení od osob mimo školu:** škola [ne]přijímá oznámení od osob, které pro ni nevykonávají práci nebo jinou obdobnou činnost (§ 9 odst. 2 písm. b) bod 3).
> **Externí oznámení** lze podat také **Ministerstvu spravedlnosti** prostřednictvím jeho oznamovacího systému: https://oznamovatel.justice.cz/.

---

## 7. Zdroje

Předpisy (aktuální znění ověřeno na zakonyprolidi.cz k 27. 11. 2026; doslovné znění doporučuji zkontrolovat v https://www.e-sbirka.gov.cz/):

- Zákon č. 99/2019 Sb., o přístupnosti internetových stránek a mobilních aplikací – https://www.zakonyprolidi.cz/cs/2019-99
- Vzorové prohlášení o přístupnosti a metodika DIA – https://www.dia.gov.cz/wp-content/uploads/2023/03/Vzorove_prohlaseni_o_pristupnosti.pdf
- Zákon č. 424/2023 Sb., o požadavcích na přístupnost výrobků a služeb (na informační web školy nedopadá) – https://www.zakonyprolidi.cz/cs/2023-424
- Zákon č. 106/1999 Sb., o svobodném přístupu k informacím – https://www.zakonyprolidi.cz/cs/1999-106
- Vyhláška č. 515/2020 Sb., o struktuře informací zveřejňovaných o povinném subjektu – https://www.zakonyprolidi.cz/cs/2020-515 (zrušená 442/2006 Sb.: https://www.zakonyprolidi.cz/cs/2006-442)
- Zákon č. 561/2004 Sb., školský zákon – https://www.zakonyprolidi.cz/cs/2004-561
- Zákon č. 250/2000 Sb., o rozpočtových pravidlech územních rozpočtů – https://www.zakonyprolidi.cz/cs/2000-250
- Zákon č. 340/2015 Sb., o registru smluv – https://www.zakonyprolidi.cz/cs/2015-340
- Zákon č. 171/2023 Sb., o ochraně oznamovatelů – https://www.zakonyprolidi.cz/cs/2023-171
- Zákon č. 127/2005 Sb., o elektronických komunikacích – https://www.zakonyprolidi.cz/cs/2005-127
- Zákon č. 110/2019 Sb., o zpracování osobních údajů – https://www.zakonyprolidi.cz/cs/2019-110
- Nařízení (EU) 2016/679 (GDPR) – https://eur-lex.europa.eu/eli/reg/2016/679/oj
- Prováděcí rozhodnutí Komise (EU) 2023/1795 (EU–US Data Privacy Framework); stav sporu T-553/23 / C-703/25 P – https://curia.europa.eu, https://eur-lex.europa.eu/eli/C/2025/6610/oj
- Zákon č. 480/2004 Sb., o některých službách informační společnosti – https://www.zakonyprolidi.cz/cs/2004-480
- Zákon č. 300/2008 Sb., o elektronických úkonech a autorizované konverzi dokumentů – https://www.zakonyprolidi.cz/cs/2008-300
- Zákon č. 121/2000 Sb., autorský zákon – https://www.zakonyprolidi.cz/cs/2000-121
- Zákon č. 89/2012 Sb., občanský zákoník (§ 84–90 podobizna; § 2976 an. nekalá soutěž)

Stanoviska a další:

- ÚOOÚ – Q&A Školství: https://uoou.gov.cz/verejnost/qa-otazky-a-odpovedi/skolstvi
- ÚOOÚ – Q&A Obrazové a zvukové záznamy: https://uoou.gov.cz/verejnost/qa-otazky-a-odpovedi/obrazove-a-zvukove-zaznamy
- ÚOOÚ – rozhodnutí k cookies (příklad vymáhání § 89 odst. 3 ZEK): https://uoou.gov.cz/media/poskytnute-informace/2023/1892023/2-cj-uoou-0248422-13-dokument-c-2.pdf
- LG München I, rozsudek z 20. 1. 2022, sp. zn. 3 O 17493/20 (Google Fonts) – neověřeno v primárním zdroji
- SDEU C-210/16 Wirtschaftsakademie Schleswig-Holstein (společná správa fanouškovské stránky na Facebooku)
- Netlify Docs – Git Gateway (označení „deprecated“, ověřeno 27. 11. 2026): https://docs.netlify.com/manage/security/secure-access-to-sites/git-gateway/
- Netlify Docs – Identity: https://docs.netlify.com/manage/security/secure-access-to-sites/identity/overview/
- Licence Unsplash: https://unsplash.com/license; pravidla API (hotlinking povinný jen při užití přes API): https://help.unsplash.com/en/articles/2511245-unsplash-api-guidelines
- SIL Open Font License 1.1 (Noto Sans): https://openfontlicense.org/
- Externí oznamovací systém Ministerstva spravedlnosti: https://oznamovatel.justice.cz/

**Co jsem neověřil:** úplný ruční audit WCAG všech stránek se čtečkou; obsah jednotlivých PDF (jen technické vlastnosti vzorku 9 souborů); skutečný počet zaměstnanců školy; existenci smluv, souhlasů a záznamů o činnostech zpracování ve škole; certifikaci Netlify a GitHub v DPF; aktuální podmínky bezplatného tarifu Netlify; přesné znění § 36 odst. 4 a § 167 školského zákona po novelách z roku 2025.
