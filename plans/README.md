# Plány animací

Plány vznikly skillem `improve-animations`. Každý obsahuje všechno, co spouštějící agent
potřebuje: přesné hodnoty, soubory a kontrolu výsledku.

| # | Plán | Severity | Status |
|---|---|---|---|
| 001 | [Mobilní menu: plynulé otevření a zavření](001-mobilni-menu-prechod.md) | LOW | DONE |

## Pořadí a závislosti

1. **001** nemá žádné závislosti. Přidává token `--ease-out` do `:root` v `cms-static/src/assets/style.css`,
   na který budou navazovat další plány z průzkumu (rozbalovací bloky `.faq`, reakce tlačítek na stisk).
   Pokud se některý z nich spustí dřív, musí token přidat sám a 001 ho pak jen použije.

Po úpravě `cms-static/src/assets/style.css` vždy spusť `python -I wordpress-theme/tools/build_zip.py`,
aby kopie pro WordPress zůstala shodná se zdrojem.
