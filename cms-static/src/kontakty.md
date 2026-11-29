---
layout: page.njk
title: Kontakty
description: 'Kontakty na ZŠ Podbělohorská: telefony na vedení školy, kancelář, školní družinu a jídelnu, adresa, IČ, IZO a datová schránka.'
lead: Telefony, e-maily, adresa a identifikační údaje Základní školy Praha 5 - Smíchov, Podbělohorská 26/720.
section: O škole
image: https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1800&q=60
permalink: /kontakty/
blocks:
  - type: text
    body: '## Kontaktní osoby'
  - type: contacts
    items:
      - role: Ředitel školy
        name: Mgr. Martin Krupa
        body: |-
          {{ site.phoneDirector | odkaz }}\
          {{ site.email | odkaz }}
      - role: Zástupkyně ředitele školy
        name: Mgr. Šárka Levíčková
        body: |-
          {{ site.phoneDeputy | odkaz }}\
          {{ site.emailDeputy | odkaz }}
      - role: Kancelář / hospodářka školy
        name: Alena Dvořáková
        body: |-
          {{ site.phoneOffice | odkaz }}\
          {{ site.emailOffice | odkaz }}
      - role: Vedoucí vychovatelka ŠD
        name: Jitka Fleková
        body: |-
          {{ site.phoneSdHead | odkaz }}\
          {{ site.emailSdHead | odkaz }}
      - role: Školní družina – oddělení
        name: ŠD I., II., IV. a V. oddělení
        body: |-
          ŠD I.: {{ site.phoneSd1 | odkaz }}\
          ŠD II.: {{ site.phoneSd2 | odkaz }}\
          ŠD IV.: {{ site.phoneSd4 | odkaz }}\
          ŠD V.: {{ site.phoneSd5 | odkaz }}
      - role: Hospodář ŠJ (MŠ Pod Lipkami)
        name: L. Vocelka
        body: |-
          {{ site.phoneKitchen | odkaz }}\
          {{ site.emailKitchen | odkaz }}
  - type: text
    body: '## Telefony'
  - type: table
    row_headers: 1
    data: |-
      Kontakt | Telefon
      Ředitel | {{ site.phoneDirector | odkaz }}
      Zástupkyně ředitele školy | {{ site.phoneDeputy | odkaz }}
      Kancelář (hospodářka školy) | {{ site.phoneOffice | odkaz }}
      ŠD I. oddělení | {{ site.phoneSd1 | odkaz }}
      ŠD II. oddělení | {{ site.phoneSd2 | odkaz }}
      ŠD III. oddělení (vedoucí vychovatelka) | {{ site.phoneSdHead | odkaz }}
      ŠD IV. oddělení | {{ site.phoneSd4 | odkaz }}
      ŠD V. oddělení | {{ site.phoneSd5 | odkaz }}
      Hospodář ŠJ (MŠ Pod Lipkami) | {{ site.phoneKitchen | odkaz }}
  - type: text
    body: '## Adresa a identifikační údaje'
  - type: contacts
    items:
      - role: Škola
        name: '{{ site.fullName }}'
        body: |-
          {{ site.street }}\
          {{ site.city }}

          E-mail: [{{ site.email }}](<mailto:{{ site.email }}>)

          IČ: {{ site.ico }}\
          IZO: {{ site.izo }}\
          Datová schránka: {{ site.datovaSchranka }}
        wide: true
  - type: text
    body: '## Kde nás najdete'
  - type: html
    code: <iframe class="embed" title="Mapa – Podbělohorská 26/720, Praha 5" loading="lazy" src="https://www.openstreetmap.org/export/embed.html?bbox=14.3875%2C50.0680%2C14.3995%2C50.0730&amp;layer=mapnik&amp;marker=50.0705%2C14.3935"></iframe>
  - type: button
    text: Zobrazit na mapě
    url: https://mapy.cz/?q=Podb%C4%9Blohorsk%C3%A1%2026%2C%20Praha%205
  - type: text
    body: Další kontakty najdete na stránkách [Vedení školy](/vedeni-skoly/), [Školní družina](/druzina/) a [Školní jídelna](/jidelna/).
---
