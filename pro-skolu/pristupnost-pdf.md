# Přístupnost dokumentů PDF (nález P-10)

**Rozsah:** všech **37 PDF** ve složce `cms-static/src/ke-stazeni/`, stav k 27. 11. 2026. Soubory jsem neměnil.
**Pro koho:** ředitel (rozhoduje, co ponechat), autoři dokumentů (kancelář, vedení, ŠD, ŠJ), správce webu.

---

## 1. Shrnutí

| Ukazatel | Počet z 37 |
|---|---|
| **Tagované** (mají strukturu `StructTreeRoot` a `/MarkInfo /Marked true`) | **6** |
| **S nastaveným jazykem** dokumentu (`/Lang`) | **6** (stejné soubory: 3× `cs-CZ`, 3× `cs`) |
| Označené jako PDF/UA (`pdfuaid`) | **0** |
| **S textovou vrstvou** (písma + textové operátory + mapování na Unicode) | **34** |
| **Bez textové vrstvy – skeny** (jen obrázky, žádné písmo) | **3** – `minimalni_preventivni_program_2024_2025.pdf`, `svp_pro_sd.pdf`, `vyrocni_zprava2223.pdf` (vše z multifunkční tiskárny RICOH IM 2702) |
| Nepřístupné (netagované) | **31** |

**Podle nástroje, ve kterém soubory vznikly:**

| Nástroj | Počet | Výsledek |
|---|---|---|
| „Microsoft: Print To PDF“ (tisk do PDF z Windows) | 10 | vždy bez tagů a bez jazyka |
| PDFCreator 5.0.1 / GPL Ghostscript 9.55 | 10 | vždy bez tagů |
| PDFCreator Free 3.5.1 | 6 | vždy bez tagů |
| sken RICOH IM 2702 | 3 | bez textu |
| Microsoft Word 2019 / 2007 (Uložit jako PDF) | 3 | tagované, `cs-CZ` |
| iText 7 pdfHTML (výroční zprávy 2023/24–2025/26) | 3 | tagované, `cs` |
| Adobe Illustrator | 1 | bez tagů |
| neznámý nástroj („3.0.24 (5.1.10)“) | 1 | bez tagů |

**Hlavní příčina:** dokumenty se **tisknou do PDF**, místo aby se **ukládaly jako PDF** z Wordu nebo Excelu. Tiskové ovladače (Microsoft Print to PDF, PDFCreator) strukturu dokumentu vždy zahodí. Stejné dokumenty uložené přímo z Wordu jsou tagované a mají jazyk.

**Oprava oproti auditu:** audit (P-10) považoval `kriteria_prijeti_do_prvnich_trid.pdf` za sken bez písma. Podle úplné analýzy, která rozbalila i komprimované objekty, soubor **obsahuje 2 písma a 47 textových operátorů s mapováním na Unicode a žádný obrázek**. Má tedy textovou vrstvu, jen není tagovaný. Skutečné skeny jsou výše uvedené 3 soubory.

## 2. Jak jsem analyzoval

Skript v Pythonu (`python -I`, bez knihovny pypdf, jen standardní knihovna) přečetl surová data každého PDF a **rozbalil všechny proudy FlateDecode a objektové proudy**, protože u PDF 1.5+ jsou značky schované uvnitř komprese. V datech hledal:
- `/StructTreeRoot` a `/MarkInfo /Marked true` → tagované PDF,
- `/Lang` → jazyk dokumentu,
- `/BaseFont`, `/ToUnicode` a textové operátory `BT … Tj/TJ … ET` v obsahu stránek → textová vrstva,
- `/Subtype /Image` → obrázky; stránka s obrázkem a bez textových operátorů = sken,
- `/Producer`, `/Creator`, `/CreationDate` (i v metadatech XMP), `pdfuaid`, `pdfaid` → původ, datum vytvoření, PDF/UA a PDF/A.

Pro každou stránku zvlášť ověřil, zda obsahuje text. Šifrování nemá žádný soubor.

**Omezení:** automatická kontrola zjistí, **jestli** tagy existují, ale ne, **jestli jsou správně** (pořadí čtení, nadpisy, tabulky, alternativní texty obrázků). Těch 6 tagovaných souborů je proto nutné ještě zkontrolovat v PAC 2024 (kap. 6).

## 3. Co zákon vyžaduje a jaké výjimky existují

Ověřeno v úplném znění zákona č. 99/2019 Sb. (https://www.zakonyprolidi.cz/cs/2019-99) a v *Metodickém pokynu k zákonu č. 99/2019 Sb.*, verze 1.7, revize 16. 7. 2025, Digitální a informační agentura (https://www.dia.gov.cz/media/2134/download/Metodick%C3%BD%20pokyn%20%E2%80%93%20p%C5%99%C3%ADstupnost%20internetov%C3%BDch%20str%C3%A1nek%20a%20mobiln%C3%ADch%20aplikac%C3%AD%20v_1_7.docx).

- **§ 3 odst. 3:** škola je povinným subjektem *jen* pro obsah, který musí zveřejňovat podle jiného předpisu (na úseku školství nebo podle zákona o svobodném přístupu k informacím). Metodika DIA sem výslovně řadí i informace podle GDPR (informace o zpracování osobních údajů). **Ostatní dokumenty** (formuláře, letáky, staré aktuality) zákon nepokrývá. Přístupné je mít vhodné, ale ne povinné.
- **Podle čeho poznat povinné dokumenty** (ověřeno v aktuálním znění):
  - ŠVP: zákon č. 561/2004 Sb. **§ 5 odst. 3** – „zveřejní způsobem umožňujícím dálkový přístup“,
  - výroční zpráva o činnosti školy: **§ 10 odst. 3**,
  - školní řád včetně pravidel hodnocení a vnitřní řády školských zařízení (ŠD, ŠJ): **§ 30 odst. 2 a 4**,
  - rozpočet a střednědobý výhled: zákon č. 250/2000 Sb. **§ 28a odst. 1 a 2**. Zveřejnění musí trvat **jen do zveřejnění nového rozpočtu nebo výhledu**,
  - sazebník úhrad: zákon č. 106/1999 Sb. **§ 5 odst. 1 písm. e)**,
  - místo a způsob podání stížnosti: **§ 5 odst. 1 písm. b)**.
- **Výjimka pro dokumenty zveřejněné před 23. 9. 2018 v českém zákoně NENÍ.** Směrnice (EU) 2016/2102 sice v čl. 1 odst. 4 umožňuje vyjmout kancelářské soubory zveřejněné před tímto datem, ale zákon č. 99/2019 Sb. ji **nepřevzal**:
  - § 1 odst. 3 vyjímá jen mapy, položky sbírek kulturního dědictví, **archiválie** a živé vysílání,
  - § 1 odst. 4 vyjímá obsah převzatý z jiného zdroje,
  - přechodný § 13 vyjímá jen předtočená média zveřejněná před 23. 9. 2020 (odst. 4) a neveřejné stránky zveřejněné před 23. 9. 2019 (odst. 5).

  Datum vytvoření dokumentu proto výjimku nezakládá. Pro úplnost: jediný soubor vytvořený před 23. 9. 2018 je `odhlaseni-ze-skoly.pdf` (2012), a ten je tagovaný.
- **„Archiválie“** podle § 1 odst. 3 písm. c) je dokument vybraný k trvalému uchování a vzatý do evidence archiválií (zákon č. 499/2004 Sb., **§ 2 písm. f)**). **Na starší dokumenty na webu školy se nevztahuje.** Rubrika „Archiv“ na webu z nich archiválie nedělá.
- **§ 1 odst. 4 – obsah převzatý z jiného zdroje**, pokud ho škola nefinancuje, nevytváří ani nemá pod kontrolou. Může se týkat dokumentů, které vydal zřizovatel (např. usnesení Rady MČ Praha 5 o výši úplaty nebo leták „Pětka dětem z Ukrajiny“). *Nejistý výklad.* Pokud škola takový dokument povinně zveřejňuje, je bezpečnější požádat zřizovatele o přístupnou verzi nebo na ni odkázat na webu zřizovatele.
- **§ 7 – nepřiměřená zátěž:** škola ji musí sama posoudit a **odůvodnit v prohlášení o přístupnosti** (velikost, zdroje, náklady a přínos, četnost užití). Pokud je to možné, nabídne **náhradní řešení** (odst. 4). Metodika DIA doporučuje uvést telefon na osobu, která obsah zprostředkuje. Lze ji použít třeba u starých naskenovaných výročních zpráv, ne plošně.
- Zákon nemá pokuty. Dozor vykonává DIA a může uložit nápravu (audit P-02).

## 4. Tabulka všech 37 PDF

Vysvětlivky ke sloupci **Povinné?**:
- **ANO** – zveřejnění ukládá předpis (kap. 3), takže dokument musí být přístupný,
- **N** – nejisté, rozhodne škola,
- **ne** – mimo § 3 odst. 3, přístupnost je doporučená, ne povinná.

Sloupec **Vznik** je datum `CreationDate` v souboru, ne datum zveřejnění.

Sloupec **Doporučení**:
- **OK** – jen ověřit v PAC 2024,
- **Re-export** – znovu uložit z Wordu nebo Excelu s tagy a jazykem (kap. 5.1),
- **HTML** – nahradit textem přímo na stránce webu,
- **Originál / OCR** – najít původní Word, jinak OCR (kap. 5.3),
- **Archiv** – už není povinné, stáhnout z webu nebo ponechat v archivu a uvést v prohlášení.

| # | Soubor | Str. | Tagovaný | Jazyk | Textová vrstva | Producent | Vznik | Povinné? | Doporučení |
|---|---|---|---|---|---|---|---|---|---|
| 1 | `kriteria_prijeti_do_prvnich_trid.pdf` | 1 | ne | – | ano | „3.0.24 (5.1.10)“ (neznámý) | 24. 3. 2025 | N (organizace zápisu, vyhl. 48/2005 Sb. § 3a odst. 7 podle metodiky DIA) | **HTML** na stránce Zápis / Dokumenty; jinak re-export |
| 2 | `kriteria_prijimani_do_sd.pdf` | 1 | ne | – | ano | Microsoft: Print To PDF | 14. 2. 2023 | ne | **HTML** (krátký text) |
| 3 | `minimalni_preventivni_program_2024_2025.pdf` | 4 | ne | – | **ne – sken** | RICOH IM 2702 | 31. 3. 2025 | ne (zastaralý, P-18 c) | nahradit aktuálním programem 2025/26 **re-exportem z Wordu**; starý stáhnout |
| 4 | `odhlaseni-ze-skoly.pdf` | 1 | **ano** | cs-CZ | ano | Microsoft Office Word 2007 (PDF/A-1) | 30. 12. 2012 | ne (formulář) | **OK**; obsah z roku 2012 zkontrolovat a případně aktualizovat |
| 5 | `petka detem z ukrajiny 13. 4. 2022.pdf` | 1 | ne | – | ano | Adobe Illustrator 26.1 | 5. 4. 2022 | ne (leták zřizovatele, archiv) | **Archiv** – odstranit, nebo nahradit textem aktuality; případně § 1 odst. 4 |
| 6 | `pokyn_reditele_k_uplate_skolni_druzina.pdf` | 2 | ne | – | ano | PDFCreator 5.0.1 / Ghostscript 9.55 | 19. 1. 2026 | N | **HTML** nebo re-export |
| 7 | `pravidla_pro_hodnoceni_vysledku_vzdelavani.pdf` | 18 | ne | – | ano | Microsoft: Print To PDF | 19. 9. 2022 | **ANO** (součást školního řádu, § 30 odst. 2 a 4) | **Re-export** – priorita 1 |
| 8 | `prohlaseni - pouceni o zpracovani osobnich udaju.pdf` | 8 | ne | – | ano | PDFCreator Free 3.5.1 | 11. 10. 2019 | **ANO** (informace podle GDPR – metodika DIA) | **HTML** na `/gdpr/` – priorita 1 |
| 9 | `rad_sd.pdf` | 3 | ne | – | ano | PDFCreator 5.0.1 / Ghostscript 9.55 | 15. 5. 2023 | **ANO** (vnitřní řád, § 30 odst. 4) | **Re-export** – priorita 1 |
| 10 | `rad_sj.pdf` | 4 | ne | – | ano | Microsoft: Print To PDF | 15. 4. 2025 | **ANO** (vnitřní řád, § 30 odst. 4) | **Re-export** – priorita 1 |
| 11 | `rozpocet_2023.pdf` | 1 | ne | – | ano | Microsoft: Print To PDF | 21. 12. 2022 | ne (nahrazen, § 28a odst. 2) | **Archiv** |
| 12 | `rozpocet_2024.pdf` | 1 | ne | – | ano | PDFCreator 5.0.1 / Ghostscript 9.55 | 16. 1. 2024 | ne (nahrazen) | **Archiv** |
| 13 | `rozpocet_2025.pdf` | 1 | ne | – | ano | PDFCreator 5.0.1 / Ghostscript 9.55 | 19. 12. 2024 | ne (nahrazen) | **Archiv** |
| 14 | `rozpocet_2026.pdf` | 1 | ne | – | ano | PDFCreator 5.0.1 / Ghostscript 9.55 | 19. 11. 2025 | **ANO** (aktuální, § 28a odst. 2) | **Re-export z Excelu** nebo **HTML tabulka** – priorita 1 |
| 15 | `Sazebnik uhrad za poskytovani informaci a k vyrizeni stiznosti.pdf` | 1 | ne | – | ano | Microsoft: Print To PDF | 14. 8. 2020 | **ANO** (InfZ § 5 odst. 1 písm. e)) | **HTML** v sekci Povinně zveřejňované informace (bod 12.1) – priorita 1 |
| 16 | `skolni-rad.pdf` | 3 | ne | – | ano | Microsoft: Print To PDF | 19. 9. 2022 | **ANO** (§ 30 odst. 4) | **Re-export** – priorita 1 |
| 17 | `skolni_vzdelavaci_program.pdf` | 125 | ne | – | ano | PDFCreator 5.0.1 / Ghostscript 9.55 | 30. 10. 2023 | **ANO** (§ 5 odst. 3) | **Re-export** z Wordu se styly nadpisů – priorita 1 (rozsáhlý, počítejte s kontrolou tabulek) |
| 18 | `Stanoveni_vyse_uplaty_za_predskolni_gvzdelavani_26_27.pdf` | 1 | **ano** | cs-CZ | ano | Microsoft Word 2019 (PDF/A-3) | 25. 5. 2026 | N (úplata za ŠD; dokument zřizovatele?) | **OK**; přejmenovat a ověřit, že jde o ŠD (P-18 b) |
| 19 | `strednedoby_vyhled_2024_2025.pdf` | 1 | ne | – | ano | Microsoft: Print To PDF | 21. 12. 2022 | ne (nahrazen, § 28a odst. 1) | **Archiv** |
| 20 | `strednedoby_vyhled_2025_2026.pdf` | 1 | ne | – | ano | PDFCreator 5.0.1 / Ghostscript 9.55 | 16. 1. 2024 | ne (nahrazen) | **Archiv** |
| 21 | `strednedoby_vyhled_2026_2027.pdf` | 1 | ne | – | ano | PDFCreator 5.0.1 / Ghostscript 9.55 | 19. 12. 2024 | ne (nahrazen) | **Archiv** |
| 22 | `strednedoby_vyhled_2027_2028.pdf` | 1 | ne | – | ano | PDFCreator 5.0.1 / Ghostscript 9.55 | 19. 11. 2025 | **ANO** (aktuální, § 28a odst. 1) | **Re-export z Excelu** nebo **HTML tabulka** – priorita 1 |
| 23 | `svp_pro_sd.pdf` | 11 | ne | – | **ne – sken** | RICOH IM 2702 | 31. 3. 2025 | **ANO** (ŠVP školského zařízení, § 5 odst. 3) | **Originál → re-export**; když originál není, OCR + ruční kontrola – priorita 1 |
| 24 | `Usneseni - vyse uplaty 25-26.pdf` | 1 | **ano** | cs-CZ | ano | Microsoft Word 2019 (PDF/A-3) | 27. 5. 2025 | ne (prošlý školní rok, archiv) | **OK** / Archiv |
| 25 | `vyhonoceni 1.7.2021.pdf` | 2 | ne | – | ano (+29 obrázků) | PDFCreator Free 3.5.1 | 1. 7. 2021 | ne (stará aktualita, archiv) | **Archiv** – odstranit, nebo nahradit textem aktuality |
| 26 | `Vyrizovani stiznosti.pdf` | 13 | ne | – | ano | PDFCreator Free 3.5.1 | 30. 8. 2021 | **ANO** částečně (InfZ § 5 odst. 1 písm. b) – kde a jak podat stížnost) | **HTML** shrnutí postupu na `/stiznosti/` + **re-export** celé směrnice |
| 27 | `Vyse uplaty za predskovlni vzdelavani25-26.pdf` | 1 | ne | – | ano | PDFCreator 5.0.1 / Ghostscript 9.55 | 3. 6. 2025 | ne (prošlý školní rok, archiv) | **Archiv** |
| 28 | `Vyse_uplaty_za_predskolni_vzdelavani_26_27.pdf` | 1 | ne | – | ano | Microsoft: Print To PDF | 29. 5. 2026 | N (úplata za ŠD) | **HTML** (výše úplaty jako tabulka) nebo re-export; přejmenovat (P-18 b) |
| 29 | `vyrocni_zprava2021.pdf` | 32 | ne | – | ano (+144 obrázků, 33 MB) | Microsoft: Print To PDF (Windows Photo Editor) | 25. 10. 2021 | N (§ 10 odst. 3 dobu zveřejnění neuvádí) | starší ročník: **Archiv**, nebo re-export z originálu; v prohlášení uvést jako nepřístupný |
| 30 | `vyrocni_zprava2122.pdf` | 14 | ne | – | ano | Microsoft: Print To PDF | 19. 9. 2022 | N (starší ročník) | dtto |
| 31 | `vyrocni_zprava2223.pdf` | 13 | ne | – | **ne – sken** | RICOH IM 2702 | 29. 3. 2025 | N (starší ročník) | **Originál → re-export**, jinak OCR; nejhorší z výročních zpráv |
| 32 | `vyrocni_zprava2324.pdf` | 13 | **ano** | cs | ano | iText 7.2.0 pdfHTML (PDF/A-3) | 31. 10. 2024 | N (starší ročník) | **OK** – ověřit v PAC |
| 33 | `vyrocni_zprava2425.pdf` | 15 | **ano** | cs | ano | iText 7.2.0 pdfHTML (PDF/A-3) | 29. 10. 2025 | N (předchozí ročník) | **OK** – ověřit v PAC |
| 34 | `vyrocni_zprava2526.pdf` | 15 | **ano** | cs | ano | iText 7.2.0 pdfHTML (PDF/A-3) | 23. 10. 2026 | **ANO** (aktuální, § 10 odst. 3) | **OK** – ověřit v PAC |
| 35 | `zadost-o-prijeti.pdf` | 1 | ne | – | ano | PDFCreator Free 3.5.1 | 1. 2. 2022 | ne (formulář) | re-export z Wordu (ideálně i jako .docx ke stažení) |
| 36 | `zadost-o-uvolneni-ze-skolni-druziny.pdf` | 1 | ne | – | ano | PDFCreator Free 3.5.1 | 1. 2. 2022 | ne (formulář) | dtto |
| 37 | `zadost-o-uvolneni.pdf` | 1 | ne | – | ano | PDFCreator Free 3.5.1 | 1. 2. 2022 | ne (formulář) | dtto |

**Souhrn doporučení:**
- **OK** – jen ověřit: **6** (č. 4, 18, 24, 32, 33, 34)
- **Priorita 1 – povinné a nepřístupné:** **11** (č. 7, 8, 9, 10, 14, 15, 16, 17, 22, 23, 26). Opravit do 1–2 měsíců od spuštění.
- **Archiv / stáhnout z webu:** **9** (č. 5, 11, 12, 13, 19, 20, 21, 25, 27). Č. 24 je technicky v pořádku, obsahově ale také patří do archivu. Pokud tyto dokumenty na webu zůstanou, uveďte je v prohlášení o přístupnosti jako nepřístupný obsah, který zákon nepokrývá nebo který je převzatý.
- **Starší výroční zprávy 2020/21–2022/23** (č. 29–31): rozhodnutí školy. Buď ponechat jen 2–3 poslední ročníky, nebo je re-exportovat. Ponechané nepřístupné uvést v prohlášení s náhradním řešením (zaslání v přístupné podobě na vyžádání).
- **Ostatní** (č. 1, 2, 3, 6, 28, 35–37): převést na HTML nebo re-exportovat při nejbližší aktualizaci.

## 5. Návod: jak vytvořit přístupné PDF

### 5.1 Microsoft Word (doporučený postup)

1. **Pište strukturovaně:**
   - nadpisy přes **styly** *Nadpis 1, Nadpis 2…* (ne tučným písmem a větší velikostí),
   - seznamy tlačítkem pro odrážky a číslování,
   - tabulky s **řádkem záhlaví**: *Vlastnosti tabulky → Řádek → Opakovat jako řádek záhlaví*. Tabulky nepoužívejte k rozvržení stránky.
2. **Obrázky:** *pravé tlačítko → Zobrazit alternativní text* a napište krátký popis. Čistě dekorativní obrázky označte jako „Dekorativní“.
3. **Jazyk:** *Revize → Jazyk → Nastavit jazyk kontroly pravopisu → čeština*, pro celý dokument (Ctrl+A). Z jazyka Wordu se vezme `/Lang` v PDF.
4. **Název dokumentu:** *Soubor → Informace → Vlastnosti → Název*, např. „Školní řád ZŠ Podbělohorská, platný od 1. 9. 2026“.
5. **Kontrola:** *Revize → Zkontrolovat přístupnost* a opravte nalezené chyby.
6. **Uložení:** **Soubor → Uložit jako → PDF → Možnosti…** a zaškrtněte:
   - **„Značky struktury dokumentu pro usnadnění přístupu“** (anglicky *Document structure tags for accessibility*),
   - **„Vytvořit záložky pomocí: Nadpisy“**,
   - volitelně „Kompatibilní se standardem PDF/A“.

   Přesné znění položek se může lišit podle verze Wordu.
7. **Nikdy nepoužívejte *Tisk → Microsoft Print to PDF* ani *PDFCreator*.** Právě tak vzniklo 26 z 31 nepřístupných souborů.

**Excel (rozpočet, střednědobý výhled):**
- list pojmenujte,
- tabulku vložte jako *Vložení → Tabulka* se záhlavím,
- nepoužívejte sloučené buňky,
- uložte přes *Soubor → Uložit jako → PDF → Možnosti* se zapnutými značkami struktury dokumentu.

U krátkých tabulek je lepší **HTML tabulka** přímo na webu (kap. 5.4).

### 5.2 LibreOffice Writer

1. Stejná pravidla pro styly nadpisů, seznamy, tabulky a alternativní text (*pravé tlačítko na obrázek → Vlastnosti → Možnosti → Alternativní text*).
2. Jazyk: *Nástroje → Jazyk → Pro všechen text → čeština*.
3. Název: *Soubor → Vlastnosti → Popis → Název*.
4. *Nástroje → Kontrola přístupnosti* (od LibreOffice 7.5).
5. **Soubor → Exportovat jako → Exportovat jako PDF**, karta *Obecné*: zaškrtněte **„Univerzální přístupnost (PDF/UA)“**, tím se zapne i **„Tagované PDF“**. Ponechte „Exportovat obrysy“ (záložky). Názvy položek se mohou podle verze mírně lišit.

### 5.3 Skeny – OCR

Nejlepší cesta je **najít originál** (Word) a uložit ho znovu podle 5.1. Pokud originál neexistuje:
1. Naskenujte znovu v rozlišení **300 dpi**, ve stupních šedi, rovně.
2. Spusťte **OCR s češtinou**:
   - **Adobe Acrobat Pro**: *Nástroje → Skenovat a OCR → Rozpoznat text* a potom *Přístupnost → Automaticky přidat značky (Autotag)*,
   - nebo **ABBYY FineReader**: export do Wordu, kontrola, uložení podle 5.1.
3. **Text po OCR vždy přečtěte a opravte.** OCR dělá chyby v diakritice, číslech a tabulkách. Pro ŠVP ŠD a výroční zprávu 2022/23 je realističtější převést text do Wordu, upravit ho a uložit jako nový přístupný dokument.

**Pozor:** sken s OCR vrstvou bez tagů pořád **není** přístupný dokument. Je jen prohledávatelný.

### 5.4 Kdy místo PDF použít stránku HTML

Krátký obsah (do 1–2 stran) dejte rovnou **na stránku webu** v CMS:
- výše úplaty,
- kritéria přijetí,
- sazebník,
- postup podání stížnosti,
- poučení o zpracování osobních údajů.

Výhody:
- web je už přístupný (správné nadpisy, `lang="cs"`, tabulky se záhlavím),
- obsah je čitelný na mobilu,
- vyhledávače ho najdou,
- úprava se dělá v CMS bez Wordu.

PDF ponechte jen pro **dlouhé dokumenty** (ŠVP, výroční zpráva, školní řád), pro **podepsané úřední dokumenty** a pro **formuláře k tisku**. I tam je dobré dát na stránku krátké shrnutí.

### 5.5 Kontrola hotového PDF

1. **PAC 2024** (PDF Accessibility Checker, zdarma, Windows), https://pac.pdf-accessibility.org/. Otevřete PDF a spusťte kontrolu.
   - Výsledek „PDF/UA“ ukáže technické chyby (chybějící tagy, alternativní texty, jazyk, název).
   - V části *WCAG* uvidíte chyby proti WCAG.
   - V náhledu *Screen reader preview* zkontrolujte pořadí čtení a nadpisy.
2. **Adobe Acrobat Pro:** *Nástroje → Přístupnost → Úplná kontrola*. Opravit lze v panelu *Značky* a pomocí *Pořadí čtení*.
3. **Rychlý ruční test:** v PDF prohlížeči zkuste označit a zkopírovat text. Pokud nejde, jde o sken. V *Vlastnosti dokumentu* ověřte, že je vyplněný Název a jazyk.
4. Volitelně si dokument poslechněte ve čtečce obrazovky **NVDA** (zdarma, https://www.nvaccess.org/).

### 5.6 Pravidla pro redaktory (přidat do návodu CMS)

- Žádný povinný dokument nenahrávejte jako sken ani přes „Tisk do PDF“.
- Před nahráním zkontrolujte PDF v PAC 2024. Pokud neprojde, pošlete ho zpět autorovi dokumentu.
- Názvy souborů pište bez překlepů a výstižně (např. `skolni-rad-2026-09.pdf`). Odkaz na stránce pojmenujte i s formátem a velikostí: „Školní řád (PDF, 280 kB)“.
- Starou verzi povinného dokumentu po zveřejnění nové stáhněte, pokud předpis nestanoví delší dobu (např. rozpočet podle § 28a zákona č. 250/2000 Sb.).

## 6. Návaznost na prohlášení o přístupnosti (P-02)

Do prohlášení uveďte v části „Nepřístupný obsah“:
- seznam dokumentů, které ještě nejsou přístupné, s **termínem nápravy** (č. 7–10, 14–17, 22, 23, 26),
- starší výroční zprávy a archivní dokumenty, které zůstanou nepřístupné, s odůvodněním (mimo § 3 odst. 3 / převzatý obsah podle § 1 odst. 4 / nepřiměřená zátěž podle § 7, pokud ji škola posoudí a odůvodní),
- **náhradní řešení:** „Obsah těchto dokumentů vám na požádání poskytneme v přístupné podobě. Kontakt: [jméno], tel. [telefon], e-mail [e-mail].“

Po každé opravě dokumenty z prohlášení odeberte a aktualizujte datum přezkoumání. Prohlášení se má revidovat nejméně jednou ročně (metodika DIA).
