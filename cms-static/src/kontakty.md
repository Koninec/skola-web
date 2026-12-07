---
layout: page.njk
title: Kontakty
description: "Kontakty na ZŠ Podbělohorská: telefony na vedení školy, kancelář,
  školní družinu a jídelnu, adresa, IČ, IZO a datová schránka."
lead: Telefony, e-maily, adresa a identifikační údaje Základní školy Praha 5 -
  Smíchov, Podbělohorská 26/720.
section: O škole
image: /assets/uploads/img_20250821_100719.jpg
permalink: /kontakty/
blocks:
  - type: text
    body: "## Kontaktní osoby"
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
        name: ŠD I., II., III., IV. a V. oddělení
        body: |-
          ŠD I.: {{ site.phoneSd1 | odkaz }}\
          ŠD II.: {{ site.phoneSd2 | odkaz }}\
          ŠD III.: {{ site.phoneSd3 | odkaz }}\
          ŠD IV.: {{ site.phoneSd4 | odkaz }}\
          ŠD V.: {{ site.phoneSd5 | odkaz }}
      - role: Hospodář ŠJ (MŠ Pod Lipkami)
        name: L. Vocelka
        body: |-
          {{ site.phoneKitchen | odkaz }}\
          {{ site.emailKitchen | odkaz }}
  - type: text
    body: "## Telefony"
  - type: table
    row_headers: 1
    data: |-
      Kontakt | Telefon
      Ředitel | {{ site.phoneDirector | odkaz }}
      Zástupkyně ředitele školy | {{ site.phoneDeputy | odkaz }}
      Kancelář (hospodářka školy) | {{ site.phoneOffice | odkaz }}
      Vedoucí vychovatelka ŠD | {{ site.phoneSdHead | odkaz }}
      ŠD I. oddělení | {{ site.phoneSd1 | odkaz }}
      ŠD II. oddělení | {{ site.phoneSd2 | odkaz }}
      ŠD III. oddělení | {{ site.phoneSd3 | odkaz }}
      ŠD IV. oddělení | {{ site.phoneSd4 | odkaz }}
      ŠD V. oddělení | {{ site.phoneSd5 | odkaz }}
      Hospodář ŠJ (MŠ Pod Lipkami) | {{ site.phoneKitchen | odkaz }}
  - type: text
    body: "## Adresa a identifikační údaje"
  - type: contacts
    items:
      - role: Škola
        name: "{{ site.fullName }}"
        body: |-
          {{ site.street }}\
          {{ site.city }}

          E-mail: [{{ site.email }}](<mailto:{{ site.email }}>)

          IČ: {{ site.ico }}\
          IZO: {{ site.izo }}\
          Datová schránka: {{ site.datovaSchranka }}
        wide: true
  - type: text
    body: "## Kde nás najdete"
  - type: embed
    url: https://www.openstreetmap.org/export/embed.html?bbox=14.3721%2C50.0707%2C14.3842%2C50.0757&layer=mapnik&marker=50.0732%2C14.3782
    title: Mapa – Podbělohorská 26/720, Praha 5
  - type: button
    text: Zobrazit na mapě
    url: https://mapy.cz/?q=Podb%C4%9Blohorsk%C3%A1%2026%2C%20Praha%205
  - type: text
    body: Další kontakty najdete na stránkách [Vedení školy](/vedeni-skoly/),
      [Školní družina](/druzina/) a [Školní jídelna](/jidelna/).
---
