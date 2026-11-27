#!/usr/bin/env python3
"""
Sestaví šablonu Podbělohorská a zabalí ji do ZIPu pro nahrání do WordPressu.

Spuštění:
    python -I wordpress-theme/tools/build_zip.py

1. podbelohorska/style.css   = hlavička šablony WordPress + celý zdrojový ../style.css
2. podbelohorska/assets/js/script.js = kopie zdrojového ../script.js
3. wordpress-theme/podbelohorska.zip (složka podbelohorska/ v kořeni archivu)
"""

from __future__ import annotations

import sys
import zipfile
from pathlib import Path

HERE = Path(__file__).resolve().parent
THEME_ROOT = HERE.parent
SOURCE = THEME_ROOT.parent
THEME = THEME_ROOT / "podbelohorska"
ZIP_PATH = THEME_ROOT / "podbelohorska.zip"

HEADER = """/*
Theme Name: Podbělohorská
Theme URI: https://www.podbelohorska.cz/
Author: ZŠ Podbělohorská
Description: Klasická šablona webu Základní školy Praha 5 - Smíchov, Podbělohorská 26/720. Převod statického webu bez nutnosti pluginů – menu, Přizpůsobit (kontakty, úvodní stránka, nejbližší termíny), widgety v patičce.
Version: 1.0
Requires at least: 6.0
Requires PHP: 7.4
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: podbelohorska
Tags: education, one-column, two-columns, custom-menu, custom-logo, featured-images, translation-ready
*/

"""

SKIP_NAMES = {".DS_Store", "Thumbs.db"}


def main() -> int:
    css = (SOURCE / "style.css").read_text(encoding="utf-8")
    (THEME / "style.css").write_text(HEADER + css, encoding="utf-8", newline="\n")

    js_dir = THEME / "assets" / "js"
    js_dir.mkdir(parents=True, exist_ok=True)
    (js_dir / "script.js").write_text((SOURCE / "script.js").read_text(encoding="utf-8"), encoding="utf-8", newline="\n")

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
