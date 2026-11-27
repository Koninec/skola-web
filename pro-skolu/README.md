# Podklady pro školu – vlastnictví webu, GDPR a přístupnost PDF

Tato složka obsahuje podklady k nálezům právní revize `audit/pravni-revize.md` s vysokou závažností:
- **P-07** – kdo web vlastní a licence ke kódu,
- **P-09** – zpracovatelé a GDPR, organizační část,
- **P-10** – přístupnost dokumentů PDF.

Podklady jsou určené vedení školy, správci webu a autorovi webu. **Nejde o právní radu.** Smlouvu a závěry o GDPR nechte zkontrolovat zřizovatelem (ÚMČ Praha 5) a pověřencem pro ochranu osobních údajů.

## Obsah složky

| Soubor | K čemu slouží |
|---|---|
| `predani-webu-skole.md` | Kontrolní seznam převodu webu na účty školy (GitHub organizace, převod repozitáře, Netlify, doména, OAuth, redaktoři, 2FA, zálohy). Na konci je vzor předávacího protokolu. **(P-07)** |
| `licencni-smlouva-navrh.md` | **NÁVRH** bezúplatné nevýhradní licenční smlouvy mezi autorem a školou, s variantou výhradní licence a poznámkami k nezletilému autorovi. **(P-07)** |
| `gdpr-zpracovatele.md` | Zpracovatelé (Netlify, GitHub), jaké údaje zpracovávají, jak přijmout jejich zpracovatelské smlouvy (DPA), kontrola Data Privacy Framework a připravený zápis do záznamu o činnostech zpracování (čl. 30 GDPR) včetně technických a organizačních opatření. **(P-09)** |
| `pristupnost-pdf.md` | Analýza všech 37 PDF (tagy, jazyk, textová vrstva, původ), co z nich je povinné, doporučení ke každému souboru a návod na přístupné PDF z Wordu a LibreOffice, OCR a kontrolu v PAC 2024. **(P-10)** |

## Co udělat před spuštěním – v tomto pořadí

| # | Krok | Kdo | Podklad |
|---|---|---|---|
| 1 | Rozhodnout, že web poběží na Netlify + GitHub (příp. zvážit hosting v EU), a **písemně pověřit správce webu a zástupce** | **ředitel** | `gdpr-zpracovatele.md` kap. 1, 7 |
| 2 | Zřídit funkční školní schránku pro web, ověřit, že doména `podbelohorska.cz` je na školu, připravit trezor přístupů | **správce webu** | `predani-webu-skole.md` kap. 0 |
| 3 | Rozhodnout o typu licence (nevýhradní / výhradní). Nechat návrh zkontrolovat zřizovatelem nebo právníkem, **u nezletilého autora i kvůli § 898 OZ**. Podepsat. | **ředitel** + **autor** (a jeho zákonní zástupci) | `licencni-smlouva-navrh.md` |
| 4 | Založit GitHub organizaci školy (2 vlastníci, vynucená 2FA) | **správce webu** | `predani-webu-skole.md` kap. 1 |
| 5 | Převést repozitář `Koninec/skola-web` do organizace školy a odebrat autorovi přístup | **autor** + **správce webu** | kap. 2 |
| 6 | Upravit `config.yml` na backend `github` s novou cestou k repozitáři a vypnout Netlify Identity a Git Gateway (P-06, P-08) | **autor / vývojář** | kap. 2, 6 |
| 7 | Založit Netlify účet a tým pod školním e-mailem, stáhnout a založit Netlify DPA, propojit repozitář | **správce webu** | kap. 3–4; `gdpr-zpracovatele.md` kap. 3.1 |
| 8 | Zaregistrovat OAuth aplikaci pod organizací školy a nainstalovat provider v Netlify | **správce webu** + **autor / vývojář** | kap. 6 |
| 9 | Pozvat redaktory (tým `redakce`, role Write) a předat jim pokyn pro redaktory | **správce webu** | kap. 7 |
| 10 | Po splnění P-01, P-02, P-03 přepnout doménu a ověřit HTTPS | **správce webu** (+ správce DNS) | kap. 5 |
| 11 | Podepsat předávací protokol a **písemně schválit spuštění** | **ředitel** + **autor** + **správce webu** | kap. 10 |

## Co udělat do 1–2 měsíců po spuštění

| # | Krok | Kdo | Podklad |
|---|---|---|---|
| 12 | Rozhodnout o GitHub DPA: tarif **Team**, nebo zdokumentované posouzení u Free | **ředitel** + **pověřenec** | `gdpr-zpracovatele.md` kap. 3.2 |
| 13 | Ověřit Netlify a GitHub v seznamu DPF a výsledek založit do spisu | **správce webu** | kap. 4 |
| 14 | Zapsat agendu „Webové stránky školy“ do záznamů o činnostech zpracování | **pověřenec** + **správce webu** | kap. 5–6 |
| 15 | Písmo, fotografie a mapu nenačítat z cizích serverů (P-04, P-05, P-23), pak upravit `/gdpr/` (P-16) | **autor / vývojář** | `gdpr-zpracovatele.md` kap. 3.3 |
| 16 | Znovu vytvořit **11 povinných dokumentů s prioritou 1** jako přístupná PDF nebo HTML (školní řád, pravidla hodnocení, řády ŠD a ŠJ, ŠVP, ŠVP ŠD, rozpočet 2026, střednědobý výhled 2027–2028, sazebník, vyřizování stížností, poučení GDPR) | **autoři dokumentů** (vedení, kancelář, ŠD, ŠJ); **správce webu** nahraje | `pristupnost-pdf.md` kap. 4–5 |
| 17 | Stáhnout z webu 9 neplatných dokumentů (staré rozpočty a výhledy, prošlé aktuality) a rozhodnout o starých výročních zprávách | **ředitel** | `pristupnost-pdf.md` kap. 4 |
| 18 | Nepřístupné dokumenty, které zůstanou, uvést v prohlášení o přístupnosti s termínem nápravy a náhradním řešením | **ředitel** + **správce webu** | `pristupnost-pdf.md` kap. 6 |
| 19 | Pravidelně: zálohy repozitáře (měsíčně), revize redaktorů (pololetně), kontrola DPF a prohlášení o přístupnosti (ročně) | **správce webu** | `predani-webu-skole.md` kap. 7–8 |

## Upřesnění oproti auditu

- **Licence:** licenční smlouvu dnes upravuje **občanský zákoník, § 2358–2383** (zvláštní ustanovení pro autorská díla v § 2371 an.). Audit cituje „z. 121/2000 Sb. § 46 an.“, ale současný § 46 autorského zákona upravuje služby pro sdílení obsahu online, ne licenci. Pro školu je navíc důležitý § 60 AZ (školní dílo) a u nezletilého autora § 892 a § 898 OZ.
- **PDF:** `kriteria_prijeti_do_prvnich_trid.pdf` **není sken**. Má textovou vrstvu, jen není tagovaný. Skeny bez textu jsou tři jiné soubory: `minimalni_preventivni_program_2024_2025.pdf`, `svp_pro_sd.pdf` a `vyrocni_zprava2223.pdf`. Výjimku pro dokumenty zveřejněné před 23. 9. 2018 (čl. 1 odst. 4 směrnice 2016/2102) český zákon č. 99/2019 Sb. **nepřevzal**. Ověřeno v úplném znění § 1 a § 13.
- **GitHub DPA:** podle GitHubu se vztahuje na Enterprise, Team a Copilot. Bezplatná organizace v tomto výčtu není (viz krok 12).
- **Rozpočet a střednědobý výhled** stačí podle § 28a zákona č. 250/2000 Sb. mít zveřejněné do zveřejnění dalšího. Starší ročníky proto nemusí být přístupné a lze je z webu stáhnout.

## Co zůstává nejisté (projednat)

1. Zda bezúplatná licence nezletilého autora na dobu trvání autorských práv vyžaduje **souhlas soudu** (§ 898 OZ). Projednat s právníkem.
2. Zda web vznikl jako **školní dílo** této školy nebo jako dílo zaměstnanecké (mění to výchozí postavení školy).
3. Zda pro GitHub Free organizaci stačí bez DPA posouzení pověřence, nebo je nutný tarif Team.
4. Kolik vlastníků dovoluje bezplatný tarif Netlify. Délka uchovávání provozních logů na Netlify.
5. Zda se na dokumenty zřizovatele (usnesení o úplatě, leták) vztahuje výjimka pro převzatý obsah (§ 1 odst. 4 zákona č. 99/2019 Sb.).
6. Aktuální stav certifikace Netlify a GitHub v seznamu DPF (ověřit ručně) a výsledek odvolání C-703/25 P.
