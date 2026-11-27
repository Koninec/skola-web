# 001 — Mobilní menu: plynulé otevření a zavření

- **Status**: DONE (2026-11-27). Úprava podle plánu, kopie pro WordPress a ZIP přegenerované, zatím necommitnuto. V prohlížeči ověřeno: otevření ~190 ms, zavření ~150 ms, desktop beze změny. Omezený pohyb a skutečný iPhone neověřeny.
- **Commit**: c6139fc
- **Severity**: LOW
- **Category**: Missed opportunities (8), s dopadem na Accessibility (6) a Cohesion & tokens (7)
- **Estimated scope**: 1 ručně upravený soubor (~25 řádků CSS) + 2 soubory, které vygeneruje skript (kopie pro WordPress a ZIP)

## Problem

Na šířce pod 768 px se hlavní menu po klepnutí na hamburger objeví a zmizí naráz
(`display: none` → `display: block`). Ikona hamburgeru se přitom 300 ms plynule
mění v křížek, takže se hýbe jen ikona a panel s 18 řádky (6 položek + 12 podpoložek,
po 48 px, zaplní skoro celou obrazovku) „vyskočí“. Krátké prolnutí se sjetím o pár
pixelů ukáže, že panel patří k hlavičce, a odstraní skokovou změnu.

Frekvence: rodič otevře menu párkrát za návštěvu, návštěvy jsou občasné. Patří tedy
do pásma „občas“, kde je běžná animace v pořádku. Menu se ovládá dotykem, ne klávesovou
zkratkou (Escape ho jen zavírá).

```css
/* cms-static/src/assets/style.css:173 — current */
/* Menu – mobil */
.main-nav {
  display: none;
  background: var(--nav);
  border-top: 1px solid var(--border);
  max-height: calc(100vh - 64px);
  overflow-y: auto;
}
.main-nav.is-open { display: block; }
```

```css
/* cms-static/src/assets/style.css:499 — current (od 768 px je menu vždy vidět) */
  .main-nav {
    display: block;
    max-height: none;
    overflow: visible;
  }
```

```js
// cms-static/src/assets/script.js:7 — current (třídu přepíná JS; NEMĚNIT)
  function setOpen(open) {
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    nav.classList.toggle('is-open', open);
  }
```

```css
/* cms-static/src/assets/style.css:600 — current (globální vypnutí přechodů; NEMĚNIT) */
@media (prefers-reduced-motion: reduce) {
  html { scroll-behavior: auto; }
  *, *::before, *::after { transition: none !important; }
}
```

```css
/* cms-static/src/assets/style.css:18 — current (jediný easing token) */
  --ease: cubic-bezier(.77, 0, .175, 1);
```

`--ease` je silná křivka ease-in-out. Ta je správná pro pohyb na místě (morfování
hamburgeru), ne pro objevení a zmizení. Pro ty je potřeba ease-out a v repu zatím chybí.

## Target

1. Nový token v `:root` hned pod `--ease`:

```css
  --ease-out: cubic-bezier(0.23, 1, 0.32, 1);   /* objevení a zmizení (mobilní menu) */
```

2. Nový blok hned pod `.main-nav.is-open { display: block; }`:

```css
/* Mobilní menu (pod 768 px): otevření 200 ms (prolnutí + sjetí o 8 px), zavření 150 ms stejnou cestou zpět.
   Prohlížeče bez @starting-style / přechodu display otevřou a zavřou naráz jako dřív. */
@media (max-width: 47.99em) {
  .main-nav {
    opacity: 0;
    transform: translateY(-8px);
    transition: opacity 150ms var(--ease-out), transform 150ms var(--ease-out), display 150ms allow-discrete;
  }
  .main-nav:not(.is-open) { pointer-events: none; } /* zavírající se menu už nechytá klepnutí */
  .main-nav.is-open {
    opacity: 1;
    transform: none;
    transition-duration: 200ms;
  }
  @starting-style {
    .main-nav.is-open { opacity: 0; transform: translateY(-8px); }
  }
}
/* Omezený pohyb: bez posunu, jen prolnutí 150 ms oběma směry.
   !important + vyšší specificita (.main-nav) přebije globální „*, *::before, *::after { transition: none !important; }“. */
@media (max-width: 47.99em) and (prefers-reduced-motion: reduce) {
  .main-nav,
  .main-nav.is-open {
    transform: none;
    transition: opacity 150ms var(--ease-out), display 150ms allow-discrete !important;
  }
}
```

Proč takhle:
- Hodnoty jsou z rozpočtu pro rozbalovací panely (150–250 ms) a z pravidla „objevení
  a zmizení = ease-out“. Zavření je rychlejší (150 ms) než otevření (200 ms).
- Pro otevření se použije `transition-duration` stavu `.is-open`, pro zavření základní
  hodnota z `.main-nav`.
- Jsou to přechody, ne `@keyframes`. Při rychlém opakovaném klepání se proto animace
  plynule obrátí z aktuálního stavu a nezačne znovu od nuly. `@starting-style` platí
  jen tehdy, když bylo menu předtím `display: none`.
- Animují se jen `opacity` a `transform`.
- Při omezeném pohybu zůstane prolnutí, protože jen pomáhá pochopit změnu (snížit, ne
  vypnout). Posun se ruší.

## Repo conventions to follow

- Tokeny jsou v `:root` na začátku `cms-static/src/assets/style.css` (řádky 5–20), komentáře jsou česky a krátce na konci řádku. Vzor: `--accent-btn: #920000;      /* tlačítka – bílý text 9,4 : 1 */` (style.css:7).
- CSS je psané od mobilu (mobile-first): základní pravidla platí pro mobil, `@media (min-width: 48em)` pro tablet. Opačný dotaz `@media (max-width: 63.99em)` už v repu je (style.css:851), stejně se tu použije `max-width: 47.99em`.
- Přechody se v repu zapisují s výčtem vlastností, nikdy `transition: all`. Vzor: `transition: opacity .3s var(--ease), transform .3s var(--ease), visibility .3s;` (style.css:535).
- `wordpress-theme/podbelohorska/assets/style.css` je **přesná kopie** souboru `cms-static/src/assets/style.css`. Ručně se nemění, generuje ji `wordpress-theme/tools/build_zip.py` (viz `wordpress-theme/README-WORDPRESS.md:224`).

## Steps

1. **Token.** V `cms-static/src/assets/style.css` za řádek 18 (`  --ease: cubic-bezier(.77, 0, .175, 1);`) vlož nový řádek:
   ```css
     --ease-out: cubic-bezier(0.23, 1, 0.32, 1);   /* objevení a zmizení (mobilní menu) */
   ```
   `--ease` ani žádný jiný token neměň.
2. **Přechod menu.** Ve stejném souboru najdi řádek `.main-nav.is-open { display: block; }` (po kroku 1 je to řádek 182) a hned pod něj vlož oba bloky z části *Target*, bod 2, přesně jak jsou, včetně komentářů.
3. **Kontrola rozsahu.** `git diff cms-static/src/assets/style.css` smí ukázat jen přidané řádky z kroků 1 a 2, žádný smazaný ani změněný.
4. **Kopie pro WordPress.** Z kořene repa spusť `python -I wordpress-theme/tools/build_zip.py`. Skript zkopíruje `style.css` a `script.js` do `wordpress-theme/podbelohorska/assets/` a přegeneruje `wordpress-theme/podbelohorska.zip`. Očekávaný výstup: `Hotovo: …podbelohorska.zip (N souborů)`.
5. **Ověření kopie.** `git diff --stat wordpress-theme/` musí ukázat změnu v `podbelohorska/assets/style.css` (stejné řádky jako v kroku 3) a v `podbelohorska.zip`. `assets/script.js` se měnit nesmí. Pokud se změní, zdroj a kopie se rozešly už dřív, a pak STOP a nahlásit.

## Boundaries

- Ručně měň jen `cms-static/src/assets/style.css`. Kopii pro WordPress a ZIP vytvoří jen skript z kroku 4.
- NEMĚŇ `cms-static/src/assets/script.js`, protože přepínání třídy `is-open` už funguje.
- NEMĚŇ animaci ikony hamburgeru (style.css:155–171), rozbalovací podmenu na tabletu a desktopu (style.css:524–542), hodnotu `--ease` ani globální blok pro omezený pohyb (style.css:600–603).
- NEMĚŇ starý mock-up v kořeni repa (`style.css`, `script.js`, `*.html`). Netlify ho nenasazuje.
- NESAHEJ na rozpracované soubory, které nejsou v gitu nebo nejsou commitnuté: `wordpress-theme/README-WORDPRESS.md`, `wordpress-theme/docker/*`, `cms-static/src/aktuality/test.md`.
- Žádné změny HTML/šablon (`*.njk`, `*.php`), žádné nové závislosti, žádný commit.
- Pokud kód neodpovídá výňatkům výše (změnil se od commitu c6139fc), **STOP** a nahlas rozdíl, neimprovizuj.

## Verification

- **Mechanical**:
  - `cd cms-static` a `npm run build`. Eleventy doběhne bez chyby a `_site/assets/style.css` obsahuje `@starting-style` i `--ease-out`.
  - `git diff --stat` ukáže změny jen v `cms-static/src/assets/style.css`, `wordpress-theme/podbelohorska/assets/style.css` a `wordpress-theme/podbelohorska.zip` (plus rozpracované soubory, které tam byly už předtím).
  - Kopie je shodná se zdrojem: `git diff --no-index cms-static/src/assets/style.css wordpress-theme/podbelohorska/assets/style.css` nevypíše nic.
- **Feel check** (Chrome; `cd cms-static` a `npm start`, pak `http://localhost:8082/`. Pozor, konfigurace `skola-web` v `.claude/launch.json` obsluhuje starý mock-up na :8080, ne tenhle web):
  - DevTools → přepínač zařízení → 375×812, F5. Klepni na hamburger: panel se prolne a sjede o 8 px dolů a do 200 ms je v klidu. Žádná prodleva před prvním snímkem (ease-out začíná rychle).
  - Klepni znovu: menu zmizí rychleji (150 ms) stejnou cestou nahoru. Ikona dál morfuje do křížku a zpět jako dřív.
  - DevTools → Animations → rychlost 10 %: průhlednost i posun začnou hned v prvním snímku. Na začátku otevírání nesmí být vidět šedý pruh menu přes spodek řádku s logem (8px překryv při téměř nulové průhlednosti má být neviditelný). Když je vidět, nahlas to, neopravuj.
  - Rychle klepni na hamburger 5× za sebou: animace se plynule obrací z rozpracovaného stavu, nikdy nebliká ani nezačíná od nuly. Výsledný stav sedí s `aria-expanded` na tlačítku.
  - Escape (s otevřeným menu): menu se zavře s prolnutím a fokus se vrátí na hamburger.
  - Klepnutí na odkaz v menu: normálně přejde na stránku.
  - DevTools → Rendering → „Emulate CSS media feature prefers-reduced-motion: reduce“: oběma směry jen prolnutí 150 ms, žádný posun.
  - 768×1024 a 1440×900, F5: vodorovné menu je vidět hned, nic se neprolíná, podmenu po najetí myší funguje jako dřív.
  - Zmenšení okna z 1024 na 767 px bez F5 smí vodorovné menu nanejvýš krátce (150 ms) prolnout pryč. Po F5 nesmí být žádné mezistavy, viz `testy/e2e/scenar-02.md` krok 2.2.
  - Pokud je po ruce iPhone (Safari 17.5+), ověř otevření a zavření na skutečném zařízení. Ve Firefoxu jen ověř, že se nic nerozbilo (zavření může být bez prolnutí, to je v pořádku).
  - Regrese: projdi část „hamburger“ ve `testy/e2e/scenar-02.md` (viewporty 767×1024, 375×812, 320×568, 812×375).
- **Done when**: Pod 768 px se menu otevírá za 200 ms (prolnutí + 8 px) a zavírá za 150 ms. Od 768 px je chování beze změny. Při omezeném pohybu zbývá jen prolnutí. Kopie pro WordPress je shodná se zdrojem. Diff obsahuje jen přidané řádky z kroků 1 a 2.
