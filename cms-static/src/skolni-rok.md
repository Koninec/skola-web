---
layout: page.njk
title: Školní rok
description: 'Organizace školního roku 2026/27 na ZŠ Podbělohorská: prázdniny, třídní schůzky a zvonění.'
lead: Organizace školního roku 2026/27, plán třídních schůzek a rozpis zvonění.
section: Info pro rodiče
image: https://images.unsplash.com/photo-1633526543814-9718c8922b7a?auto=format&fit=crop&w=1800&q=60
permalink: /skolni-rok/
blocks:
  - type: text
    body: '## Organizace školního roku 2026/27 {#organizace}'
  - type: table
    caption: Organizace školního roku 2026/27
    row_headers: 1
    data: "Období | Od | Do | Dny\nZačátek vyučování |  | 1.\_9.\_2026 | út\nPodzimní prázdniny | 29.\_10.\_2026 | 30.\_10.\_2026 | čt–⁠pá\nVánoční prázdniny | 23.\_12.\_2026 | 3.\_1.\_2027 | st–⁠ne\nPololetní prázdniny |  | 29.\_1.\_2027 | pá\nJarní prázdniny | 22.\_2.\_2027 | 28.\_2.\_2027 | po–⁠ne\nVelikonoční prázdniny |  | 25.\_3.\_2027 | čt\nKonec vyučování |  | 30.\_6.\_2027 | st\nHlavní prázdniny | 1.\_7.\_2027 | 31.\_8.\_2027 | čt–⁠út"
  - type: notice
    body: Vyučování ve školním roce 2027/2028 začíná ve středu **1\. 9. 2027**.
  - type: text
    body: '## Plán třídních schůzek {#tridni-schuzky}'
  - type: dates
    items:
      - date: '2026-09-01'
        text: Úvodní třídní schůzky – I. třídy
      - date: '2026-09-03'
        text: Úvodní třídní schůzky II.–V. tříd
      - date: '2026-11-12'
        text: Čtvrtletní třídní schůzky I.–V. tříd
      - date: '2027-01-14'
        text: Pololetní třídní schůzky I.–V. tříd
      - date: '2027-04-08'
        text: Tříčtvrtletní třídní schůzky I.–V. tříd
      - date: '2027-06-17'
        text: Závěrečné třídní schůzky I.–V. tříd
  - type: text
    body: |-
      ## Zvonění ve škole a přestávky {#zvoneni}

      Dopolední vyučování:
  - type: html
    code: |-
      <div class="table-wrap">
        <table class="data-table">
          <caption class="visually-hidden">Zvonění – dopolední vyučování</caption>
          <thead>
            <tr><th scope="col">Hodina</th><th scope="col">Čas</th></tr>
          </thead>
          <tbody>
            {{ site.zvoneni | radky }}
          </tbody>
        </table>
      </div>
  - type: text
    body: '## Další informace pro rodiče'
  - type: links
    items:
      - title: Školní družina
        text: Provoz, platby a oddělení ŠD
        url: /druzina/
      - title: Školní jídelna
        text: Ceny obědů, platby a odhlašování
        url: /jidelna/
      - title: Zájmové kroužky
        text: Přehled kroužků 2026/2027
        url: /krouzky/
---
