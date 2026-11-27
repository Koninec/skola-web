# GDPR – zpracovatelé webu a záznam o činnostech zpracování (nález P-09, organizační část)

**Pro koho:** ředitel, pověřenec pro ochranu osobních údajů (pověřenec MČ Praha 5), správce webu.
**Stav ověření:** všechny odkazy a podmínky služeb jsem zkontroloval 27. 11. 2026. Smluvní podmínky se mění, proto si v den přijetí stáhněte aktuální PDF a založte je.

> Nejde o právní radu. Závěry o dostatečnosti smluvních záruk a o předání do USA projednejte s pověřencem.

---

## 1. Kdo je kdo

- **Správce osobních údajů:** škola (Základní škola Praha 5 - Smíchov, Podbělohorská 26/720, příspěvková organizace, IČ 69781885). Za obsah webu i za výběr služeb odpovídá škola, ne autor webu.
- **Zpracovatelé** (čl. 28 GDPR): poskytovatelé, kteří osobní údaje zpracovávají **pro školu a podle jejích pokynů**:
  - **Netlify, Inc.** (USA) – hosting a sestavení webu, přihlašovací OAuth prostředník administrace,
  - **GitHub, Inc.** (USA) – úložiště zdrojového kódu a obsahu webu (repozitář) a účty redaktorů v organizaci školy.
- **Nejde o zpracovatele, ale o příjemce, kterým web předává IP adresu návštěvníka** (pokud se služby načítají z cizích serverů):
  - **Google** (písmo Noto Sans z `fonts.googleapis.com` a `fonts.gstatic.com`),
  - **Unsplash** (fotografie z `images.unsplash.com`),
  - **OpenStreetMap Foundation** (Spojené království; mapa na `/kontakty/`).

  **Doporučení:** písmo i fotografie **hostovat přímo na webu školy** (P-04, P-05) a mapu načítat až po kliknutí nebo nahradit obrázkem (P-23). Tito příjemci pak z obou seznamů úplně vypadnou a odpadne i jejich zmínka v informacích na `/gdpr/`. *Ověřte, zda vývojář tyto úpravy už provedl.* Pro Spojené království platí rozhodnutí Komise o odpovídající ochraně, obnovené v prosinci 2025 do 27. 12. 2031.
- **Netlify Identity / Git Gateway:** podle plánu (Decap s přihlášením přes GitHub) se **nepoužije**. Pokud by zůstala, Netlify by navíc zpracovával účty redaktorů (e-mail, jméno, hash hesla, IP adresy). Doporučuji Identity v nastavení Netlify vypnout.

## 2. Jaké osobní údaje který zpracovatel zpracovává

| Zpracovatel | Subjekty údajů | Osobní údaje | Odkud se berou |
|---|---|---|---|
| **Netlify, Inc.** | návštěvníci webu | IP adresa, údaje o prohlížeči (user-agent), požadovaná adresa, referer, čas (provozní logy požadavků) | každé zobrazení stránky |
| | zaměstnanci a členové školské rady uvedení na webu | jméno, funkce, pracovní e-mail a telefon, případně fotografie | obsah webu (texty a PDF) nahraný do hostingu |
| | správci Netlify účtu školy | jméno, e-mail, IP adresy přihlášení, aktivita v účtu | účet školy na Netlify |
| | redaktoři | GitHub přihlašovací token (prochází OAuth výměnou přes `api.netlify.com`), jméno autora změny v logu nasazení | přihlášení do `/admin/` |
| **GitHub, Inc.** | zaměstnanci a členové školské rady uvedení na webu | jako výše | obsah repozitáře |
| | redaktoři a správci | uživatelské jméno, jméno, e-mail (v historii commitů – trvale), časy změn, členství v organizaci, IP adresy a bezpečnostní záznamy (audit log) | účty redaktorů, historie Gitu |
| | žáci, rodiče | **nemají tu být**: web podle auditu jména žáků neobsahuje, fotografie žáků nejsou na webu hostované. Redaktoři je nesmí nahrávat bez souhlasu (P-14, P-15). | – |

Část údajů zpracovávají Netlify i GitHub **jako samostatní správci**: údaje o účtu, fakturační údaje, bezpečnostní data a údaje proti zneužití. Výslovně to uvádí Netlify DPA (čl. 3.3 „Service Data“) i GitHub DPA (oddíl 3.C). Na tyto údaje se vztahují jejich vlastní zásady ochrany soukromí.

## 3. Zpracovatelské smlouvy (DPA) – jak je přijmout

### 3.1 Netlify – přijímá se automaticky s účtem

| | |
|---|---|
| Dokument | **Netlify Data Processing Agreement**, „Last Updated: November 13, 2026“ – https://www.netlify.com/pdf/netlify-dpa.pdf |
| Jak je součástí smlouvy | Podle textu DPA je jeho součástí *Self-Serve Subscription Agreement* (a *Enterprise Master Subscription Agreement*). Self-Serve Subscription Agreement („Last Updated: November 4, 2026“, https://www.netlify.com/legal/self-serve-subscription-agreement/) DPA výslovně definuje odkazem na výše uvedenou adresu. Smlouvu přijímá ten, kdo založí účet (*„Create Account“*). Smlouva výslovně počítá i s bezplatným tarifem (*Free Usage Tier*). Netlify to potvrzuje i na stránce https://www.netlify.com/gdpr-ccpa/ („Our DPA is incorporated by reference in Netlify's terms and conditions“). |
| Co udělat | 1) Účet založit **za školu** (správce webu z pověření ředitele, pod školním e-mailem, viz `predani-webu-skole.md` kap. 3). 2) V den založení **stáhnout PDF** DPA i Self-Serve Subscription Agreement a založit je do evidence smluv. Podpis se nevyžaduje. Pokud pověřenec bude chtít podepsanou verzi, lze se obrátit na `privacy@netlify.com` (kontakt uvedený v DPA). 3) Kontaktní e-mail účtu nastavit na sledovanou funkční schránku školy, protože tam přijdou oznámení o incidentech a nových subdodavatelích. |
| Hlavní obsah DPA | předání do USA **na základě EU–US Data Privacy Framework**, záložně standardní smluvní doložky (rozhodnutí Komise (EU) 2021/914); oznámení porušení zabezpečení **bez zbytečného odkladu, nejpozději do 48 hodin**; seznam subdodavatelů v Trust Center https://www.netlify.com/trust-center/ s oznámením nového subdodavatele **30 dní předem**; výmaz dat do **90 dnů** po skončení smlouvy (zálohy a logy v běžném cyklu); technická a organizační opatření v Exhibit II (program bezpečnosti podle SOC 2 Type II a ISO 27001) |
| DPF | Netlify uvádí v Privacy Statement (https://www.netlify.com/privacy/, „Last updated November 4, 2026“), že *„Netlify, Inc. … comply with the EU-U.S. Data Privacy Framework“*. **Ověřit v seznamu**, viz kap. 4. |

### 3.2 GitHub – u bezplatného tarifu DPA výslovně nepokrývá

| | |
|---|---|
| Dokument | **GitHub Data Protection Agreement**, „Version: October 2025“ – https://github.com/customer-terms/github-data-protection-agreement |
| Na co se vztahuje | DPA je součástí *GitHub Customer Agreement*. Stránka https://github.com/customer-terms uvádí, že DPA platí pro zpracování v **GitHub Enterprise Cloud, GitHub Enterprise (Unified), GitHub Teams a GitHub Copilot**. **Bezplatná organizace (GitHub Free) v tomto výčtu není.** |
| Co udělat – doporučená varianta | Organizaci školy převést na tarif **GitHub Team** (podle https://github.com/pricing **4 USD za uživatele měsíčně**; platí se za každého člena s přístupem, tedy i za redaktory). Pak za školu přijmout GitHub Customer Agreement. DPA se tím stane součástí smlouvy. Postup: *Organization settings → Terms of Service → Sign GitHub customer terms → „Yes, I want to sign these terms on behalf of my business“ → název školy → Accept terms* (https://docs.github.com/en/organizations/managing-organization-settings/upgrading-to-the-github-customer-agreement). PDF DPA stáhnout a založit. Kvůli platbě: drobná opakovaná platba kartou školy podle vnitřních pravidel školy; do registru smluv nepatří, viz audit P-28. |
| Alternativa A | Zůstat na **GitHub Free**, přijmout Customer Agreement (pokud jej GitHub pro Free organizaci nabídne) a s pověřencem **zdokumentovat posouzení**: v repozitáři je jen obsah, který je stejně veřejný na webu, a pracovní údaje redaktorů. GitHub je certifikovaný v DPF. Riziko spočívá v tom, že pro tuto službu nemáte smlouvu podle čl. 28 odst. 3 GDPR. *Toto rozhodnutí patří pověřenci, ne technikovi.* |
| Alternativa B | Úložiště kódu v EU (např. GitLab provozovaný v EU nebo jiná služba s DPA). Decap CMS podporuje i jiné backendy, ale změnu musí udělat vývojář. |
| Hlavní obsah DPA | GitHub je zpracovatelem pro zákaznická data a samostatným správcem pro účet, fakturaci, bezpečnost a zneužití (oddíl 3); předání do USA **na základě self-certifikace GitHubu v EU–US DPF a/nebo standardních smluvních doložek** (oddíl 7.B); subdodavatelé na https://github.com/subprocessors s oznámením **30 dní předem**; incidenty hlásí **bez zbytečného odkladu** (bez pevné hodinové lhůty) |
| DPF | GitHub General Privacy Statement (https://docs.github.com/en/site-policy/privacy-policies/github-general-privacy-statement, účinnost 27. 4. 2026): *„GitHub has certified to the U.S. Department of Commerce that it adheres to the EU-U.S. Data Privacy Framework Principles“*. **Ověřit v seznamu**, viz kap. 4. |

### 3.3 Google Fonts, Unsplash, OpenStreetMap

S těmito službami škola zpracovatelskou smlouvu neuzavírá. Návštěvník jim předává IP adresu přímo ze svého prohlížeče. Nejčistší řešení je **přestat je načítat z cizích serverů**:
- písmo a fotografie uložit přímo na web (licence OFL 1.1 a Unsplash to dovolují),
- mapu načítat až po kliknutí.

Dokud to není hotové, uveďte je v informaci o zpracování na `/gdpr/` (audit kap. 6.2).

## 4. Kontrola certifikace v Data Privacy Framework

Předání do USA k certifikovaným firmám stojí na prováděcím rozhodnutí Komise **(EU) 2023/1795** o odpovídající ochraně (čl. 45 GDPR). Tribunál zamítl žalobu na jeho zrušení (věc **T-553/23 Latombe**, rozsudek z 3. 9. 2025). Proti rozsudku bylo podáno **odvolání C-703/25 P** (oznámení v Úř. věst. C/2025/6610 z 22. 12. 2025, https://eur-lex.europa.eu/eli/C/2025/6610/oj), o kterém zatím nebylo rozhodnuto. Do rozhodnutí rámec platí.

**Postup kontroly (při založení a pak jednou ročně, např. v září):**
1. Otevřete seznam účastníků: https://www.dataprivacyframework.gov/list
2. Vyhledejte „**Netlify**“ a „**GitHub**“. U každé firmy ověřte:
   - stav **Active**,
   - že certifikace zahrnuje **EU-U.S. Data Privacy Framework**,
   - že kryje **non-HR data** (údaje mimo personální agendu, kam patří i údaje návštěvníků webu a redaktorů),
   - datum příští recertifikace.
3. Uložte snímek obrazovky nebo PDF výsledku do spisu s datem kontroly.
4. Pokud by firma ze seznamu zmizela nebo by Soudní dvůr rozhodnutí 2023/1795 zrušil, předání by se opíralo o standardní smluvní doložky v DPA (obě DPA s nimi počítají). Projednejte to s pověřencem a zvažte hosting v EU (audit P-09, P-26).

*Ověření stavu v seznamu jsem nemohl provést automaticky (seznam je interaktivní aplikace). Tvrzení o certifikaci výše vycházejí z prohlášení samotných firem.*

---

## 5. Záznam o činnostech zpracování – agenda „Webové stránky školy“ (čl. 30 odst. 1 GDPR)

Vložte jako novou agendu do stávajících záznamů školy. Údaje v hranatých závorkách doplní škola. Oddíly odpovídají písmenům a)–g) čl. 30 odst. 1.

| Položka | Obsah |
|---|---|
| **a) Správce** | Základní škola Praha 5 - Smíchov, Podbělohorská 26/720, příspěvková organizace, Podbělohorská 26/720, 150 00 Praha 5, IČ 69781885, e-mail reditelna@podbelohorska.cz, datová schránka wvsub7w. Zastoupená ředitelem [DOPLNÍ ŠKOLA]. |
| **Pověřenec** | [DOPLNÍ ŠKOLA – jméno, telefon, e-mail, adresa pověřence MČ Praha 5, jak je uvedeno na /gdpr/] |
| **Odpovědná osoba ve škole** | správce webu [DOPLNÍ ŠKOLA] |
| **b) Účely zpracování** | 1. **Provoz a zabezpečení webu** (doručení stránek, ochrana před útoky, řešení chyb). 2. **Zveřejňování povinných a dalších informací o škole**: kontakty, organizační struktura, vedení a pedagogický sbor, školská rada, dokumenty podle zákona č. 106/1999 Sb., školského zákona a zákona č. 250/2000 Sb. 3. **Správa obsahu webu** (účty redaktorů, evidence změn). 4. [*jen pokud se na webu zveřejňují fotografie žáků:*] Informování o akcích školy fotografiemi. |
| Právní základ (nad rámec čl. 30, doporučeno uvést) | Účel 1: čl. 6 odst. 1 písm. e) GDPR (úkol ve veřejném zájmu – informování veřejnosti) ve spojení s čl. 32. Účel 2: čl. 6 odst. 1 písm. c) GDPR (zákonné povinnosti zveřejnění) a písm. e). Účel 3: čl. 6 odst. 1 písm. e), u zaměstnanců i plnění pracovních povinností. Účel 4: čl. 6 odst. 1 písm. a) (souhlas zákonného zástupce). |
| **c) Kategorie subjektů údajů** | návštěvníci webu; zaměstnanci školy; členové školské rady; redaktoři a správci webu (zaměstnanci, případně externí spolupracovníci); [žáci – jen u účelu 4] |
| **Kategorie osobních údajů** | *Návštěvníci:* IP adresa, údaje o prohlížeči a zařízení, navštívená adresa, referer, čas (provozní logy). Web nepoužívá cookies ani analytiku (ověřeno auditem). *Zaměstnanci a školská rada:* jméno, příjmení, titul, funkce, aprobace a třída, pracovní e-mail a telefon, [fotografie – DOPLNÍ ŠKOLA]. *Redaktoři:* jméno, uživatelské jméno, pracovní e-mail, historie provedených změn a časy, IP adresy přihlášení (u poskytovatelů). Zvláštní kategorie údajů (čl. 9) se **nezpracovávají**. |
| **d) Kategorie příjemců** | Zpracovatelé: **Netlify, Inc.**, 101 2nd Street, San Francisco, CA 94105, USA (hosting) a **GitHub, Inc.**, USA (úložiště kódu a obsahu), včetně jejich subdodavatelů (seznamy na https://www.netlify.com/trust-center/ a https://github.com/subprocessors). Veřejnost: zveřejněný obsah (účel 2) je přístupný komukoli. [*Dokud se načítají z cizích serverů:* Google (písmo), Unsplash (fotografie), OpenStreetMap Foundation (mapa) – IP adresa návštěvníka.] Orgány veřejné moci na základě zákona. |
| **e) Předání do třetích zemí** | **USA** – Netlify, Inc. a GitHub, Inc. Záruka: rozhodnutí o odpovídající ochraně (EU) 2023/1795 (EU–US DPF, čl. 45 GDPR) pro certifikované subjekty; záložně standardní smluvní doložky (rozhodnutí (EU) 2021/914, čl. 46 odst. 2 písm. c) GDPR) obsažené v DPA. Kontrola certifikace: [DATUM poslední kontroly]. [*Případně Spojené království* – OSMF, rozhodnutí o odpovídající ochraně.] |
| **f) Lhůty pro výmaz** | *Provozní logy hostingu:* po dobu stanovenou poskytovatelem [DOPLNÍ ŠKOLA po ověření v nastavení Netlify a v dokumentaci tarifu]. *Zveřejněné údaje zaměstnanců:* po dobu trvání pracovního poměru, z webu odstranit do [30] dnů od skončení (P-18 e). *Členové školské rady:* po dobu funkčního období. Výsledky voleb zkrátit nebo odstranit po skončení období (P-21). *Povinně zveřejňované dokumenty:* po dobu stanovenou příslušným předpisem, např. rozpočet a střednědobý výhled do zveřejnění následujícího (§ 28a zákona č. 250/2000 Sb.). *Historie změn v repozitáři (Git):* trvale po dobu provozu webu. Výmaz konkrétního údaje vyžaduje přepis historie (P-14 c). *Účty redaktorů:* zrušit přístup v den skončení role, účet odebrat z organizace do [30] dnů. *Data u Netlify po ukončení služby:* do 90 dnů podle DPA. |
| **g) Technická a organizační opatření (čl. 32)** | viz kap. 6 |

## 6. Technická a organizační opatření (TOMs) – k záznamu

**Organizační**
- [ ] Správce webu a zástupce jsou písemně pověření ředitelem. Všechny účty jsou na školní e-maily a mají dva vlastníky (`predani-webu-skole.md`).
- [ ] Vede se seznam redaktorů, revize se dělá každé pololetí a přístupy se při odchodu odebírají týž den.
- [ ] Redaktoři mají pokyn: nevkládat rodná čísla, adresy, zdravotní údaje ani fotografie dětí bez souhlasu, kontrolovat PDF před nahráním (P-14).
- [ ] Zpracovatelské smlouvy (Netlify DPA, GitHub DPA) jsou stažené a založené. Kontrola DPF se dělá jednou ročně.
- [ ] Rozšíření webu o analytiku, vložená videa nebo formuláře se nejdřív projedná s pověřencem (P-17).

**Technické**
- [ ] Dvoufázové ověření je vynucené v GitHub organizaci a zapnuté u účtu Netlify a funkční schránky.
- [ ] Redaktoři mají jen roli Write k jednomu repozitáři. Vlastníky jsou jen dva zaměstnanci.
- [ ] Repozitář je soukromý a v commitech se používají e-maily `noreply` (P-30).
- [ ] Web běží na HTTPS (certifikát spravuje Netlify). Administrace je dostupná jen po přihlášení přes GitHub OAuth. OAuth secret je uložený jen v Netlify.
- [ ] Skript administrace se načítá v připnuté verzi, s kontrolou integrity nebo lokálně (P-13).
- [ ] Na web se nenačítají žádné zdroje třetích stran (písmo, fotografie, mapa jsou lokální nebo se načtou až po kliknutí) (P-04, P-05, P-23).
- [ ] Zálohy repozitáře se dělají měsíčně a ukládají na úložiště školy s omezeným přístupem.
- [ ] Veřejné náhledy na `*.netlify.app` jsou vypnuté nebo mají `noindex` (P-14 d).

## 7. Co udělat – shrnutí

1. **Ředitel** schválí použití Netlify a GitHub a pověří správce webu. Kdo: ředitel. Kdy: před spuštěním.
2. **Správce webu** založí účty za školu a stáhne a založí DPA Netlify. Kdo: správce webu. Kdy: při zakládání účtů.
3. **Rozhodnutí o GitHub DPA**: tarif Team, nebo zdokumentované posouzení u Free. Kdo: ředitel + pověřenec. Kdy: do 1 měsíce od spuštění (audit: P-09 do 1–2 měsíců).
4. **Kontrola DPF** a uložení výsledku do spisu. Kdo: správce webu. Kdy: při založení, pak ročně.
5. **Zápis agendy** do záznamů o činnostech zpracování (kap. 5). Kdo: pověřenec + správce webu. Kdy: do 1 měsíce.
6. **Lokální písmo, fotografie a mapa**. Kdo: vývojář. Kdy: ideálně před spuštěním. Potom aktualizovat `/gdpr/` (P-16).
