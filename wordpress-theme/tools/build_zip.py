#!/usr/bin/env python3
"""
Sestaví šablonu Podbělohorská a zabalí ji do ZIPu pro nahrání do WordPressu.

Spuštění (z libovolné složky):
    python -I wordpress-theme/tools/build_zip.py

1. podbelohorska/assets/style.css  = přesná kopie cms-static/src/assets/style.css (web Eleventy)
2. podbelohorska/assets/script.js  = přesná kopie cms-static/src/assets/script.js
3. podbelohorska/style.css         = jen hlavička šablony WordPress (styl se načítá z assets/style.css)
4. wordpress-theme/podbelohorska.zip (složka podbelohorska/ v kořeni archivu)
"""

from __future__ import annotations

import shutil
import sys
import zipfile
from pathlib import Path

HERE = Path(__file__).resolve().parent
THEME_ROOT = HERE.parent                                   # .../wordpress-theme
ASSETS_SRC = THEME_ROOT.parent / "cms-static" / "src" / "assets"
THEME = THEME_ROOT / "podbelohorska"
ZIP_PATH = THEME_ROOT / "podbelohorska.zip"

HEADER = """/*
Theme Name: Podbělohorská
Theme URI: https://www.podbelohorska.cz/
Author: ZŠ Podbělohorská
Description: Klasická šablona webu Základní školy Praha 5 - Smíchov, Podbělohorská 26/720. Stejný vzhled a značkování jako web Eleventy + Decap CMS, bez nutnosti pluginů – menu, Přizpůsobit (kontakty, zvonění, úvodní stránka, nejbližší termíny), přesměrování starých adres.
Version: 2.0
Requires at least: 6.0
Requires PHP: 7.4
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: podbelohorska
Tags: education, one-column, two-columns, custom-menu, custom-logo, featured-images, translation-ready
*/

/* Vlastní styl webu je v assets/style.css (kopie cms-static/src/assets/style.css, viz tools/build_zip.py),
   doplňky pro WordPress v assets/css/wordpress.css. */
"""

SKIP_NAMES = {".DS_Store", "Thumbs.db"}


def main() -> int:
    for name in ("style.css", "script.js"):
        src = ASSETS_SRC / name
        if not src.is_file():
            print(f"Chybí zdrojový soubor: {src}", file=sys.stderr)
            return 1
        (THEME / "assets").mkdir(parents=True, exist_ok=True)
        shutil.copyfile(src, THEME / "assets" / name)

    (THEME / "style.css").write_text(HEADER, encoding="utf-8", newline="\n")

    count = 0
    with zipfile.ZipFile(ZIP_PATH, "w", compression=zipfile.ZIP_DEFLATED) as zf:
        for path in sorted(THEME.rglob("*")):
            if path.is_dir() or path.name in SKIP_NAMES:
                continue
            arcname = "podbelohorska/" + path.relative_to(THEME).as_posix()
            zf.write(path, arcname)
            count += 1

    with zipfile.ZipFile(ZIP_PATH) as zf:
        bad = zf.testzip()
        if bad:
            print("Poškozený soubor v ZIPu:", bad, file=sys.stderr)
            return 1

    print(f"Hotovo: {ZIP_PATH} ({count} souborů)")
    return 0


if __name__ == "__main__":
    sys.exit(main())
