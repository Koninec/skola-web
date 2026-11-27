# E2E testy webu ZŠ Podbělohorská – 10 scénářů pro ruční („lidské“) testování v prohlížeči

Tato složka obsahuje **10 samostatných testovacích scénářů** pro 10 paralelních sezení Claude (doporučený model **Sonnet**), která web otestují **fyzicky v prohlížeči jako člověk** – klikáním, posouváním, psaním, klávesnicí a změnou velikosti okna. Testeři nesmí „ověřovat“ věci přes JavaScript nebo čtení DOM; co neviděli na obrazovce, nemohou označit jako OK.

Testovaný systém:
- **Veřejný web** (verze, která půjde do provozu): Eleventy build ze složky `cms-static` – `http://localhost:8082` (41 stránek: úvod, 13 podstránek, výpis `/aktuality/`, 26 článků).
- **Administrace** Decap CMS 3 (české rozhraní): `http://localhost:8082/admin/` – kolekce Aktuality, Stránky (13), Nastavení (5).
- **Stará statická HTML verze** v kořeni repozitáře – `http://localhost:8080` – jen krátký smoke test ve scénáři 07.

Zamýšlené chování, proti kterému se testuje: **cokoli se změní v CMS, musí se objevit na webu** (všude, kde se údaj zobrazuje).

## Soubory

| Soubor | Obsah |
|---|---|
| `README.md` | tento návod |
| `pokryti.md` | matice pokrytí – každá stránka, odkaz, prvek, funkce CMS a viewport → číslo scénáře |
| `scenar-01.md` … `scenar-10.md` | samostatná zadání (prompty) pro jednotlivá sezení |
| `assets/test-08-obrazek.png`, `test-09-hlavicka.png`, `test-10-logo.png` | testovací obrázky pro nahrávání v CMS (pruhované PNG) |
| `vysledky/scenar-XX.md` | sem testeři ukládají výsledky |

## Rozdělení scénářů

| # | Scénář | Typ | Viewporty | Mění obsah? |
|---|---|---|---|---|
| 01 | Úvodní stránka – desktop (hlavička, menu a všechna podmenu, všechny sekce, patička) | čtení | 1440×900, 1024×768, 1920×1080 | ne |
| 02 | Úvodní stránka – tablet a mobil, hamburger, hranice breakpointů, 26 článků na tabletu | čtení | 768×1024, 1023×768, 767×1024, 375×812, 320×568, 812×375 | ne |
| 03 | O škole + Zaměstnanci (Kontakty, Základní informace, GDPR, Stížnosti, Vedení školy, Pedagogický sbor) | čtení | 1440, 768, 375 | ne |
| 04 | Info pro rodiče (Školní rok, Družina, Kroužky, Jídelna, Časté dotazy – 14 + 2 rozbalovací položky, kotvy) | čtení | 1440, 768, 375 | ne |
| 05 | Dokumenty + Fotogalerie + **všechna externí a PDF** odkazy webu (37 PDF, 12 webů + mapa) | čtení | 1440, 768, 375 | ne |
| 06 | Výpis /aktuality/, archiv (10 let, 275 položek), 26 článků | čtení | 1440, 768 (výpis), 375 | ne |
| 07 | Klávesnice a přístupnost, 404 a nestandardní adresy, historie, smoke test 8080 | čtení | 1440, 768, 375, 640×800 | ne |
| 08 | CMS: Aktuality (vytvořit/upravit/obrázek/náhled/datum/smazat) + **Archiv starších aktualit** + obecné funkce CMS | CMS | 1440 (+375 admin) | nový článek `[TEST-08]`, `archiv.json`, upload |
| 09 | CMS: Stránky (všech 13, každé pole, obrázek v záhlaví, obsah HTML, náhled) | CMS | 1440 | 13 souborů stránek, upload |
| 10 | CMS: Nastavení – kontakty a údaje školy, menu, nejbližší termíny, texty úvodní stránky | CMS | 1440, 768, 375, 320 | `site.json`, `navigation.json`, `terminy.json`, `home.json`, upload |

Pozn.: **Archiv starších aktualit** (`archiv.json`) je kvůli vyrovnání zátěže ve scénáři **08** (souvisí s výpisem aktualit), ne v 10. Soubory, které mění scénáře 08, 09 a 10, jsou navzájem disjunktní, takže mohou běžet současně.

## Předpoklady

1. Node.js 18+ a jednou `npm install` ve složce `cms-static`.
2. **Terminál 1** – ve složce `cms-static`: `npm start` → web na `http://localhost:8082` (sám se přestaví po každé změně).
3. **Terminál 2** – ve složce `cms-static`: `npm run cms` → proxy Decap CMS na portu 8081 (spouští se z kořene repozitáře; `http://localhost:8081` sám ukáže „Cannot GET /“ – to je v pořádku).
4. **Terminál 3** (jen pro scénář 07, část 8) – v kořeni repozitáře `skola-web`: `python -m http.server 8080` (nebo konfigurace „skola-web“ v `.claude/launch.json`).
5. Prohlížeč: **Chrome s rozšířením Claude in Chrome** nebo **vestavěný prohlížeč** aplikace Claude. Každé sezení musí mít **vlastní okno / panel** (změna velikosti okna v jednom sezení nesmí ovlivnit jiné). Při sdíleném Chromu proto doporučujeme vestavěný prohlížeč pro každé sezení, nebo samostatná okna.
6. Viewporty: hlavní **1440×900** (desktop), **768×1024** (tablet), **375×812** (mobil); některé scénáře navíc hranice 1024, 1023, 767, 320 a 1920 px.
7. Internet (fonty Google, fotky Unsplash, PDF na podbelohorska.cz, mapa OSM).

### Před spuštěním – zkontrolujte výchozí stav obsahu
- `git status --short` v kořeni repozitáře. **Pozor:** ve složce `cms-static/src` mohou být **neuložené (necommitnuté) změny vývojáře** – v době přípravy testů byl upravený `cms-static/src/admin/config.yml` (cesty `cms-static/…` nutné pro proxy). Tyto změny si commitněte nebo zálohujte dřív, než budete cokoli vracet přes git (viz Reset).
- V `cms-static/src/aktuality/` byl v době přípravy **nezaverzovaný soubor `test.md`** (článek s nadpisem „TEST“, datum 27. 11. 2026). Na webu by byl druhou kartou na úvodní stránce. Rozhodněte, zda ho před testy smažete; scénáře s ním počítají („zapomenutý testovací obsah“ → chyba Vysoká, počty +1).
- Očekávané texty a počty ve scénářích odpovídají obsahu ke dni přípravy (27. 11. 2026). Pokud mezitím jiný vývojář obsah změnil, testeři to zapíší jako FAIL – při slučování výsledků ověřte, zda nejde o záměrnou změnu.

## Jak spustit 10 sezení

1. Spusťte servery (předpoklady 2–4) a ověřte, že `http://localhost:8082/` i `http://localhost:8082/admin/` se načtou.
2. Otevřete **10 nových sezení** Claude, model **Sonnet**, každé s přístupem k prohlížeči a k zápisu souborů (kvůli výsledkům).
3. Do každého sezení vložte jako první zprávu **celý obsah** jednoho souboru `scenar-XX.md` (nic dalšího není potřeba – soubory jsou samostatné). Případně: „Přečti soubor `C:\Users\david\Desktop\projects\skola-web\testy\e2e\scenar-XX.md` a proveď ho přesně podle zadání.“
4. Všech 10 sezení lze spustit **současně**. Pokud je počítač pomalý: nejdřív 01–07 (jen čtení), pak 08–10 (CMS) – nebo naopak; scénáře 01–07 tolerují souběžný testovací obsah `[TEST-xx]`.
5. Délka: scénáře 02, 05 a 06 jsou nejdelší (desítky stránek / odkazů) – počítejte s delším během.

## Pravidla pro testery (shrnutí – plné znění je v každém scénáři)
- Jen fyzické ovládání prohlížeče; žádný JavaScript, čtení DOM/stromu přístupnosti, síťové logy. `view-source:` jen tam, kde to krok výslovně povoluje (meta description, alt texty).
- Každou stránku v rozsahu posunout **až dolů** po obrazovkách; kliknout na **každý** odkaz v rozsahu; externí odkazy jen ověřit (otevřou se, správný cíl); `mailto:`/`tel:` nedokončovat.
- Scénáře 01–07 nic nemění. Scénáře 08–10 mění obsah **jen přes CMS**, každý jen „své“ soubory, vše značí `[TEST-08]`, `[TEST-09]`, `[TEST-10]` a na konci **vše vrátí přes CMS** a vrácení ověří na webu.
- Cizí `[TEST-xx]` obsah není chyba – zapisuje se do sekce „Souběh“.
- Každý krok: očekáváno / skutečnost / OK | FAIL | BLOCKED / poznámka ke screenshotu; chyby se závažností Kritická / Vysoká / Střední / Nízká.

## Kam patří výsledky
Každé sezení uloží výsledek do **`testy/e2e/vysledky/scenar-XX.md`** (tabulka kroků, seznam chyb, souběh, poznámky; scénáře 08–10 navíc „Původní hodnoty“ a „Obnovení“). Pokud sezení nemůže zapisovat soubory, vypíše výsledek jako poslední zprávu – uložte ho ručně.

## Reset obsahu po CMS testech (08–10)

Scénáře mají vše vrátit přes CMS. Po jejich doběhnutí zkontrolujte:

```bash
cd C:\Users\david\Desktop\projects\skola-web
git status --short cms-static/src
grep -rl "TEST-0[89]\|TEST-10" cms-static/src        # nemá najít nic
```

Pokud něco zůstalo:

- **Bezpečná varianta (doporučeno, pokud jsou v `cms-static/src` necommitnuté změny vývojáře):** vraťte jen soubory, na které testy sahaly a které ukazuje `git diff`:
  ```bash
  git diff --stat cms-static/src
  git checkout -- cms-static/src/_data/archiv.json cms-static/src/_data/site.json cms-static/src/_data/navigation.json cms-static/src/_data/terminy.json cms-static/src/_data/home.json
  git checkout -- cms-static/src/<stranka>.md            # jen stránky změněné scénářem 09
  ```
- **Hrubá varianta (jen pokud v `cms-static/src` nejsou žádné jiné necommitnuté změny):**
  ```bash
  git checkout -- cms-static/src
  ```
  Pozor: vrátí i neuložené úpravy vývojáře (např. `src/admin/config.yml`) – zkontrolujte `git status` předem.
- **Smažte testovací soubory, které git checkout neodstraní** (nezaverzované):
  ```bash
  rm -f cms-static/src/aktuality/test-08-*.md
  rm -f cms-static/src/assets/uploads/test-08-* cms-static/src/assets/uploads/test-09-* cms-static/src/assets/uploads/test-10-*
  git status --short cms-static/src                      # zůstat smí jen to, co tam bylo před testy
  ```
- `npm start` (skript `cms-static/scripts/dev.mjs`) sestavuje web po každé změně načisto, smazané stránky tedy zmizí samy. Pokud by se web choval podezřele, ukončete `npm start` (Ctrl+C) a spusťte ho znovu.

## Checklist sloučení výsledků
- [ ] Ve `vysledky/` je 10 souborů `scenar-01.md` … `scenar-10.md`; u každého je vyplněný souhrn (OK / FAIL / BLOCKED).
- [ ] Každý řádek kroků má konkrétní „Skutečnost“; BLOCKED mají důvod. Kroky BLOCKED kvůli nástroji (dialog souboru, systémové dialogy) zopakovat ručně nebo v dalším kole.
- [ ] Scénáře 08–10: sekce **Obnovení** potvrzuje vrácení všech změn; `git status` a grep na `[TEST-` jsou čisté (viz Reset).
- [ ] Sloučit chyby do jednoho seznamu, **deduplikovat** (stejná chyba z více scénářů, např. chybějící stránka 404, nadpis schovaný pod hlavičkou na mobilu, nekonzistentní kontakty), u každé ponechat odkazy na ID z jednotlivých scénářů.
- [ ] Odfiltrovat falešné FAIL způsobené souběhem (`[TEST-xx]` obsah, samovolné obnovení stránky) – porovnat čas s výsledky 08–10.
- [ ] Ověřit FAIL, které mohou být jen artefaktem dev serveru (zastaralý `_site`), čistým `npm run build`.
- [ ] Vyznačit chyby „pole v CMS se na webu neprojeví / projeví jen někde“ (scénář 10, poznámka 5.5; scénář 09 krok 5.3) – podklad pro napojení CMS → web.
- [ ] Projít `pokryti.md`: každá řádka musí mít ve výsledcích příslušného scénáře OK / FAIL / BLOCKED; nepokryté (BLOCKED) řádky naplánovat do dalšího kola.
- [ ] Seřadit podle závažnosti (Kritická → Nízká) a předat vývojáři.
