---
layout: page.njk
title: "Kontakty"
description: "Kontakty na ZŠ Podbělohorská: telefony na vedení školy, kancelář, školní družinu a jídelnu, adresa, IČ, IZO a datová schránka."
lead: "Telefony, e-maily, adresa a identifikační údaje Základní školy Praha 5 - Smíchov, Podbělohorská 26/720."
section: "O škole"
image: "https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1800&q=60"
permalink: /kontakty/
---
<h2>Kontaktní osoby</h2>
<div class="contact-grid">
  <div class="contact-card">
    <p class="contact-role">Ředitel školy</p>
    <h3>Mgr. Martin Krupa</h3>
    <p>{{ site.phoneDirector | odkaz }}<br>{{ site.email | odkaz }}</p>
  </div>
  <div class="contact-card">
    <p class="contact-role">Zástupkyně ředitele školy</p>
    <h3>Mgr. Šárka Levíčková</h3>
    <p>{{ site.phoneDeputy | odkaz }}<br>{{ site.emailDeputy | odkaz }}</p>
  </div>
  <div class="contact-card">
    <p class="contact-role">Kancelář / hospodářka školy</p>
    <h3>Alena Dvořáková</h3>
    <p>{{ site.phoneOffice | odkaz }}<br>{{ site.emailOffice | odkaz }}</p>
  </div>
  <div class="contact-card">
    <p class="contact-role">Vedoucí vychovatelka ŠD</p>
    <h3>Jitka Fleková</h3>
    <p>{{ site.phoneSdHead | odkaz }}<br>{{ site.emailSdHead | odkaz }}</p>
  </div>
  <div class="contact-card">
    <p class="contact-role">Školní družina – oddělení</p>
    <h3>ŠD I., II., IV. a V. oddělení</h3>
    <p>ŠD I.: {{ site.phoneSd1 | odkaz }}<br>
      ŠD II.: {{ site.phoneSd2 | odkaz }}<br>
      ŠD IV.: {{ site.phoneSd4 | odkaz }}<br>
      ŠD V.: {{ site.phoneSd5 | odkaz }}</p>
  </div>
  <div class="contact-card">
    <p class="contact-role">Hospodář ŠJ (MŠ Pod Lipkami)</p>
    <h3>L. Vocelka</h3>
    <p>{{ site.phoneKitchen | odkaz }}<br>{{ site.emailKitchen | odkaz }}</p>
  </div>
</div>
<h2>Telefony</h2>
<div class="table-wrap">
  <table class="data-table">
    <thead>
      <tr><th scope="col">Kontakt</th><th scope="col">Telefon</th></tr>
    </thead>
    <tbody>
      <tr><th scope="row">Ředitel</th><td>{{ site.phoneDirector | odkaz }}</td></tr>
      <tr><th scope="row">Zástupkyně ředitele školy</th><td>{{ site.phoneDeputy | odkaz }}</td></tr>
      <tr><th scope="row">Kancelář (hospodářka školy)</th><td>{{ site.phoneOffice | odkaz }}</td></tr>
      <tr><th scope="row">ŠD I. oddělení</th><td>{{ site.phoneSd1 | odkaz }}</td></tr>
      <tr><th scope="row">ŠD II. oddělení</th><td>{{ site.phoneSd2 | odkaz }}</td></tr>
      <tr><th scope="row">ŠD III. oddělení (vedoucí vychovatelka)</th><td>{{ site.phoneSdHead | odkaz }}</td></tr>
      <tr><th scope="row">ŠD IV. oddělení</th><td>{{ site.phoneSd4 | odkaz }}</td></tr>
      <tr><th scope="row">ŠD V. oddělení</th><td>{{ site.phoneSd5 | odkaz }}</td></tr>
      <tr><th scope="row">Hospodář ŠJ (MŠ Pod Lipkami)</th><td>{{ site.phoneKitchen | odkaz }}</td></tr>
    </tbody>
  </table>
</div>
<h2>Adresa a identifikační údaje</h2>
<div class="contact-grid">
  <div class="contact-card contact-card-wide">
    <p class="contact-role">Škola</p>
    <h3>{{ site.fullName }}</h3>
    <p>{{ site.street }}<br>{{ site.city }}</p>
    <p>E-mail: <a href="mailto:{{ site.email }}">{{ site.email }}</a></p>
    <p>IČ: {{ site.ico }}<br>IZO: {{ site.izo }}<br>Datová schránka: {{ site.datovaSchranka }}</p>
  </div>
</div>
<h2>Kde nás najdete</h2>
<iframe class="embed" title="Mapa – Podbělohorská 26/720, Praha 5" loading="lazy"
  src="https://www.openstreetmap.org/export/embed.html?bbox=14.3875%2C50.0680%2C14.3995%2C50.0730&amp;layer=mapnik&amp;marker=50.0705%2C14.3935"></iframe>
<p><a class="btn" href="https://mapy.cz/?q=Podb%C4%9Blohorsk%C3%A1%2026%2C%20Praha%205">Zobrazit na mapě</a></p>
<p>Další kontakty najdete na stránkách <a href="/vedeni-skoly/">Vedení školy</a>, <a href="/druzina/">Školní družina</a> a <a href="/jidelna/">Školní jídelna</a>.</p>
