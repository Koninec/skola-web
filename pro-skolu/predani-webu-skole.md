# Předání webu škole – kontrolní seznam (nález P-07)

**Cíl:** Oficiální web Základní školy Praha 5 - Smíchov, Podbělohorská 26/720, příspěvková organizace (IČ 69781885) musí být na **účtech, které vlastní a ovládá škola**: repozitář s kódem, hosting, přihlašování do administrace i doména. Autor webu (student) po předání nemá žádný přístup, případně má jen právo čtení. Škola má podepsanou licenci ke kódu a designu (viz `licencni-smlouva-navrh.md`).

**Výchozí stav:** kód je v soukromém repozitáři `Koninec/skola-web` na osobním GitHub účtu autora. Plánovaný provoz je statický hosting Netlify a administrace Decap CMS s přihlášením přes GitHub (OAuth přes Netlify). Web nepoužívá analytiku.

**Role v tomto dokumentu:**
- **ředitel** – statutární orgán školy. Rozhoduje, podepisuje a za školu přijímá smluvní podmínky služeb.
- **správce webu** – zaměstnanec školy pověřený správou webu. Zakládá účty, spravuje přístupy a zálohy.
- **zástupce správce** – druhý zaměstnanec (např. zástupkyně ředitele) se stejnými právy vlastníka. Je to pojistka pro případ nemoci nebo odchodu správce.
- **autor** – student, který web vytvořil. Předá repozitář a pomůže s technickým nastavením.

> Účty na GitHubu i Netlify jsou vždy účty konkrétních osob, ale ty osoby jednají za školu. Proto je zakládejte na **školní e-maily** (`…@podbelohorska.cz`), nikdy na soukromé, a vždy mějte **dva vlastníky**.

---

## 0. Příprava (ředitel, správce webu)

- [ ] **Ředitel písemně pověří** správce webu a zástupce správce (stačí krátký pokyn ředitele nebo e-mail do spisu). Ve stejném pokynu ředitel schválí, že web poběží na službách Netlify a GitHub (viz `gdpr-zpracovatele.md`).
- [ ] Zřiďte **funkční schránku** pro web, např. `web@podbelohorska.cz` [DOPLNÍ ŠKOLA]. Bude sloužit jako kontaktní a obnovovací e-mail účtů. Schránka musí patřit škole a mít aspoň dva lidi s přístupem. Zapněte u ní dvoufázové ověření.
- [ ] Ověřte, **kdo je držitelem domény `podbelohorska.cz`** a kdo spravuje DNS (whois na https://www.nic.cz/whois/). Držitelem má být škola. Pokud doménu drží soukromá osoba nebo dřívější dodavatel, nejdřív ji převeďte na školu. [DOPLNÍ ŠKOLA: registrátor, přihlašovací účet, kdo k němu má přístup]
- [ ] Připravte **trezor přístupů**: zalepenou obálku nebo šifrovaný správce hesel ve vlastnictví školy. Patří do něj záložní kódy 2FA ke všem účtům níže.
- [ ] Podepište **licenční smlouvu s autorem**, nebo aspoň dohodněte její znění (`licencni-smlouva-navrh.md`). Bez ní škola nemá jisté právo kód užívat a upravovat.

## 1. GitHub organizace školy (správce webu)

- [ ] Správce webu a zástupce si každý založí **osobní GitHub účet na školní e-mail**: https://github.com/signup.
- [ ] U obou účtů hned zapněte **dvoufázové ověření (2FA)**: *Settings → Password and authentication → Two-factor authentication*. Záložní kódy uložte do trezoru přístupů.
- [ ] Správce založí **organizaci**: ikona **+** → *New organization* → tarif **Free** (k placenému tarifu Team viz `gdpr-zpracovatele.md`, kap. 3.2).
  - Název např. `zs-podbelohorska` [DOPLNÍ ŠKOLA]. Kontaktní e-mail: funkční schránka školy.
  - Pokud formulář nabídne volbu „This organization belongs to: **A business or institution**“, vyberte ji a vyplňte úplný název školy. Tím přijmete podmínky jménem školy, ne své osobní.
- [ ] Zástupce správce přidejte jako **druhého vlastníka (Owner)**: *Organization → People → Invite member → role Owner*.
- [ ] **Vynuťte 2FA** pro všechny členy: *Organization settings → Authentication security → Require two-factor authentication*.
- [ ] Nastavte **výchozí oprávnění** členů na *No permission* nebo *Read*: *Organization settings → Member privileges → Base permissions*. Zakažte zakládání veřejných repozitářů a forkování soukromých repozitářů.
- [ ] Založte tým **`redakce`** (*Teams → New team*). Repozitáři webu mu později přidělíte roli **Write**.
- [ ] Volitelně přijměte za školu **GitHub Customer Agreement**: *Organization settings → Terms of Service → Sign GitHub customer terms*, postup je na https://docs.github.com/en/organizations/managing-organization-settings/upgrading-to-the-github-customer-agreement. K tomu, zda to stačí pro zpracovatelskou smlouvu, viz `gdpr-zpracovatele.md`.

## 2. Převod repozitáře `Koninec/skola-web` (autor + správce webu)

GitHub umožňuje repozitář převést (*Transfer ownership*). Přenese se celá historie, issues a nastavení a staré odkazy se přesměrují. Do organizace může repozitář převést jen ten, kdo v ní smí zakládat repozitáře. Zdroj: https://docs.github.com/en/repositories/creating-and-managing-repositories/transferring-a-repository

- [ ] **Autor před převodem** zkontroluje:
  - že repozitář neobsahuje hesla, tokeny ani soukromá data (podle auditu je čistý),
  - že `cms-static/src/aktuality/test.md` není commitnutý (P-19),
  - že v organizaci ještě neexistuje repozitář se stejným názvem.
- [ ] Správce dočasně pozve autora do organizace jako *Member* s právem zakládat repozitáře.
- [ ] Autor převede repozitář: *Settings → General → Danger Zone → Transfer* → nový vlastník `zs-podbelohorska` → potvrdí název.
- [ ] Repozitář nechte **soukromý** (*Private*). Historie commitů obsahuje jména a e-maily (P-30).
- [ ] **Hned po převodu** správce:
  - odebere autora z organizace (*People → Remove from organization*),
  - zkontroluje *Repository → Settings → Collaborators and teams*. GitHub po převodu **přidá původního vlastníka jako collaboratora**. Odeberte ho, nebo mu nastavte jen roli **Read**, pokud se tak se školou dohodne (viz kap. 9).
- [ ] Autor (nebo jiný vývojář) upraví v kódu cestu k repozitáři. V `cms-static/src/admin/config.yml` přepne backend na `github` s `repo: zs-podbelohorska/skola-web` a `branch: main`. Viz také audit P-08: Git Gateway je ukončovaný.
- [ ] Všichni, kdo mají lokální kopii, si přesměrují remote: `git remote set-url origin https://github.com/zs-podbelohorska/skola-web.git`.
- [ ] Na repozitáři zapněte ochranu větve `main` (*Settings → Branches → Add rule*). U tarifu Free a soukromého repozitáře nemusí být dostupná. Pak spoléhejte na zálohy (kap. 8).

## 3. Netlify účet a tým školy (správce webu)

- [ ] Správce založí účet Netlify **pod školním e-mailem**: https://app.netlify.com/signup, volba *Sign up with email*. Nezakládejte ho přes přihlášení GitHubem. Přístup k hostingu tak nebude záviset na jednom GitHub účtu.
- [ ] Zapněte **2FA** v uživatelském nastavení Netlify (sekce zabezpečení). Záložní kódy uložte do trezoru.
- [ ] Tým (*Team*) pojmenujte podle školy. Fakturační a kontaktní e-mail nastavte na funkční schránku školy.
- [ ] Do týmu pozvěte **zástupce správce** jako druhého vlastníka. *Ověřte v aktuálním tarifu, kolik členů bezplatný tarif dovoluje.* Pokud jen jednoho, dejte přihlašovací údaje a záložní kódy hlavního účtu do trezoru přístupů a sepište, kdo je smí použít.
- [ ] Přijetím podmínek při registraci přijímá škola i **Self-Serve Subscription Agreement** a jeho součást, zpracovatelskou smlouvu **Netlify DPA**. Obě PDF stáhněte a založte (viz `gdpr-zpracovatele.md`).
- [ ] Pokud autor už web na Netlify nasadil pod svým účtem:
  - doporučeno: založte web **nově v týmu školy**. Autorův web po přepnutí domény smaže autor,
  - alternativa: autor ho převede do týmu školy funkcí pro převod projektu mezi týmy.
  - Doménu ani OAuth nenechávejte navázané na autorův účet.

## 4. Propojení repozitáře s Netlify (správce webu + vývojář)

- [ ] V Netlify: *Add new project → Import an existing project → GitHub*. Netlify požádá o instalaci své GitHub aplikace. Nainstalujte ji **do organizace školy** a povolte **jen repozitář `skola-web`** (*Only select repositories*).
- [ ] Nastavení buildu převezměte z `netlify.toml` v repozitáři (vývojář zkontroluje podle `cms-static/README-CMS.md`). Produkční větev je `main`.
- [ ] Ověřte první nasazení na adrese `*.netlify.app` a zkontrolujte, že se načítají dokumenty z `/ke-stazeni/` (P-01).
- [ ] Zvažte vypnutí veřejných náhledů větví (*Deploy previews / Branch deploys*), případně je chraňte (P-14 d).

## 5. Doména (správce webu + ten, kdo spravuje DNS)

- [ ] V Netlify: *Domain management → Add a domain* → `www.podbelohorska.cz` (a `podbelohorska.cz` s přesměrováním na `www`, nebo obráceně, podle dohody).
- [ ] U správce DNS nastavte záznamy přesně podle pokynů, které Netlify v tomto kroku zobrazí. Hodnoty sem neopisujeme, protože se mohou měnit.
- [ ] **Před přepnutím DNS** musí být splněno P-01: dokumenty a logo jsou na novém webu a funguje přesměrování starých adres `*.php`.
- [ ] Po přepnutí ověřte, že se automaticky vydal certifikát HTTPS a že funguje přesměrování z `http` na `https`.
- [ ] Zapište si, kdo a kdy DNS změnil [DOPLNÍ ŠKOLA].

## 6. Přihlašování do administrace – OAuth aplikace organizace školy (správce webu + vývojář)

Decap CMS s backendem `github` přihlašuje redaktory jejich GitHub účtem. Výměnu tokenu zajišťuje Netlify. Zdroje: https://decapcms.org/docs/github-backend/ a https://docs.netlify.com/manage/security/secure-access-to-sites/oauth-provider-tokens/

- [ ] OAuth aplikaci zaregistrujte **pod organizací školy**, ne pod osobním účtem: *Organization settings → Developer settings → OAuth Apps → New OAuth App*.
  - *Application name:* „Administrace webu ZŠ Podbělohorská“
  - *Homepage URL:* `https://www.podbelohorska.cz`
  - *Authorization callback URL:* `https://api.netlify.com/auth/done`
- [ ] Vygenerujte **Client secret** a hned ho vložte do Netlify: *Project configuration → Security → OAuth → Authentication providers → Install provider → GitHub* (Client ID + Client secret). Secret nikam jinam neukládejte. Při podezření na únik ho vygenerujte znovu.
- [ ] Vývojář nastaví v `config.yml` backend `github` (viz kap. 2), vypne Netlify Identity a Git Gateway (P-06, P-08) a ověří přihlášení na `/admin/`.

## 7. Redaktoři (správce webu)

- [ ] Každý redaktor si založí GitHub účet, **pokud možno na školní e-mail**, a zapne 2FA (organizace ji vynucuje).
- [ ] Správce ho pozve do organizace a do týmu `redakce`. Tým má k repozitáři roli **Write**. Decap vyžaduje, aby redaktor měl k repozitáři právo zápisu (push).
- [ ] Doporučte redaktorům nastavit v GitHubu skrytý e-mail (*Settings → Emails → Keep my email addresses private*). Do historie commitů se pak ukládá adresa `noreply` (P-30).
- [ ] Veďte **seznam redaktorů** (jméno, GitHub účet, od kdy, kdo schválil) a revidujte ho každé pololetí. Při odchodu zaměstnance ho **týž den odeberte** z organizace.
- [ ] Redaktorům předejte krátký pokyn (P-14): nenahrávat dokumenty s rodnými čísly, adresami ani zdravotními údaji, fotky dětí jen se souhlasem a PDF jen přístupná (`pristupnost-pdf.md`).

## 8. Zálohy (správce webu)

- [ ] **Jednou měsíčně a po každé větší změně** stáhněte úplnou kopii repozitáře a uložte ji na úložiště školy [DOPLNÍ ŠKOLA: kam]:
  - jednoduše: na stránce repozitáře *Code → Download ZIP*. Stáhne jen aktuální stav, bez historie,
  - úplně: `git clone --mirror https://github.com/zs-podbelohorska/skola-web.git` a výsledek zabalit do ZIP. Stáhne i celou historii.
- [ ] Uchovávejte aspoň **posledních 6 záloh**. Kontrolujte, že se ze zálohy dá web sestavit (`npm ci && npm run build` v `cms-static/`).
- [ ] Zálohy obsahují jména a e-maily redaktorů. Ukládejte je jen na úložiště školy s omezeným přístupem.
- [ ] Web je statický, takže ho lze v případě potřeby během hodin přesunout k jinému hostingu (P-29). Postup přesunu si sepište.

## 9. Kdo má po předání jaký přístup

| Systém | Správce webu | Zástupce správce | Redaktoři | Autor po předání |
|---|---|---|---|---|
| GitHub organizace `zs-podbelohorska` | Owner | Owner | Member, tým `redakce` | **žádný** (doporučeno), nebo Read jen k repozitáři |
| Repozitář `skola-web` | Admin | Admin | Write | **žádný** / Read |
| Netlify tým | Owner | Owner (pokud tarif dovolí) | žádný | **žádný** |
| OAuth aplikace (GitHub org) | spravuje | spravuje | – | **žádný** |
| Doména / DNS | dle školy | dle školy | – | **žádný** |
| Funkční schránka `web@…` | ano | ano | – | **žádný** |

**Co si autor ponechá:** podle licenční smlouvy (nevýhradní licence) **jen svá autorská práva a kopii vlastního kódu bez obsahu školy** (bez textů, dokumentů, loga, fotografií, jmen a kontaktů), např. pro portfolio. Případnou pozdější pomoc s webem poskytne autor na pozvání správce s dočasným přístupem, který se po skončení práce odebere.

## 10. Uzavření předání (autor + správce webu + ředitel)

- [ ] Autor odebere ze svých účtů vše, co se týká webu školy:
  - vlastní kopii webu na Netlify (po přepnutí domény),
  - osobní přístupové tokeny (*GitHub → Settings → Developer settings → Personal access tokens*) a deploy keys,
  - lokální kopie dat s osobními údaji, které nepotřebuje (záložky, exporty, PDF).
- [ ] Správce ověří v auditním logu organizace (*Organization settings → Audit log*), že autor nemá aktivní přístup.
- [ ] Všichni podepíší **předávací protokol** (níže).
- [ ] **Ředitel písemně schválí spuštění webu** (P-07, bod 4).

---

## Předávací protokol (vzor)

> **Předávací protokol – webové stránky školy**
>
> **Předávající (autor):** [jméno a příjmení], nar. [datum], [u nezletilého: zastoupen zákonným zástupcem/zástupci (jméno a příjmení)]
> **Přebírající:** Základní škola Praha 5 - Smíchov, Podbělohorská 26/720, příspěvková organizace, IČ 69781885, zastoupená ředitelem [jméno]
> **Převzal za školu (správce webu):** [jméno]
>
> | # | Předmět předání | Stav / identifikace | Datum |
> |---|---|---|---|
> | 1 | Repozitář převeden do organizace školy | `github.com/zs-podbelohorska/skola-web`, poslední commit [hash] | |
> | 2 | Dokumentace (README-CMS.md, README-WORDPRESS.md, návod pro redaktory) | součást repozitáře | |
> | 3 | Netlify projekt v týmu školy, doména nastavena | [název projektu], `www.podbelohorska.cz` | |
> | 4 | OAuth aplikace pod organizací školy, provider v Netlify | Client ID [doplnit] | |
> | 5 | Autor odebrán z organizace / ponechán s právem Read | [vybrat] | |
> | 6 | Autor nemá přístup k Netlify, doméně, schránce | ověřil [jméno] | |
> | 7 | Autorovy tokeny, deploy keys a kopie webu na jeho účtech zrušeny | prohlášení autora | |
> | 8 | Licenční smlouva podepsána | ze dne [datum] | |
> | 9 | První záloha repozitáře uložena | [umístění] | |
>
> **Prohlášení autora:** Předávám veškeré přístupy, které jsem k webu školy měl. Kód a grafika jsou mým původním dílem nebo jsou převzaté pod licencemi uvedenými v licenční smlouvě (P-25). Neponechávám si osobní údaje z obsahu webu.
>
> V Praze dne [datum]
> Autor: ……………………  [zákonný zástupce: ……………………]
> Za školu: …………………… (ředitel)  Správce webu: ……………………
