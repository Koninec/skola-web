// Přepínání mobilního menu (hamburger)
(function () {
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('hlavni-menu');
  if (!toggle || !nav) return;

  function setOpen(open) {
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    nav.classList.toggle('is-open', open);
  }

  toggle.addEventListener('click', function () {
    setOpen(toggle.getAttribute('aria-expanded') !== 'true');
  });

  // Zavřít menu po kliknutí na odkaz
  nav.addEventListener('click', function (e) {
    if (e.target.closest('a')) setOpen(false);
  });

  // Zavřít klávesou Escape
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
      setOpen(false);
      toggle.focus();
    }
  });
})();

// Výška lepivé hlavičky → --header-h (odsazení kotev pod hlavičku, scroll-padding-top v CSS)
(function () {
  var header = document.querySelector('.site-header');
  if (!header) return;
  var root = document.documentElement;
  function update() {
    root.style.setProperty('--header-h', Math.round(header.getBoundingClientRect().height) + 'px');
  }
  update();
  if ('ResizeObserver' in window) new ResizeObserver(update).observe(header, { box: 'border-box' });
  else window.addEventListener('resize', update);
})();

// Pruh štítků podmenu (mobil/tablet): posunout aktivní štítek doprostřed
(function () {
  var lists = document.querySelectorAll('.subnav > ul');
  for (var i = 0; i < lists.length; i++) {
    var ul = lists[i];
    if (ul.scrollWidth <= ul.clientWidth) continue;
    var a = ul.querySelector('a[aria-current="page"]');
    if (!a) continue;
    // vnořené položky jsou na mobilu skryté – použít štítek rodiče
    if (!a.offsetWidth) a = a.closest('.subnav > ul > li').querySelector('a');
    var ar = a.getBoundingClientRect();
    var ur = ul.getBoundingClientRect();
    ul.scrollLeft += ar.left - ur.left - (ul.clientWidth - ar.width) / 2;
  }
})();

// Tabulky: krátké údaje (data, časy, čísla) nezalamovat; e-maily v kartách lámat přednostně před „@“
(function () {
  var cells = document.querySelectorAll('.data-table td');
  for (var i = 0; i < cells.length; i++) {
    if (cells[i].textContent.trim().length <= 20) cells[i].classList.add('is-short');
  }
  var mails = document.querySelectorAll('.contact-card a[href^="mailto:"], .panel a[href^="mailto:"], .contact-strip a[href^="mailto:"]');
  for (var j = 0; j < mails.length; j++) {
    var m = mails[j];
    if (m.childNodes.length !== 1 || m.firstChild.nodeType !== 3) continue;
    var parts = m.textContent.split(/(?=@)/);
    if (parts.length < 2) continue;
    m.textContent = '';
    for (var k = 0; k < parts.length; k++) {
      if (k) m.appendChild(document.createElement('wbr'));
      m.appendChild(document.createTextNode(parts[k]));
    }
  }
})();

// Odkaz na rozbalovací blok (<details>) ho otevře – při načtení, změně kotvy i kliknutí
(function () {
  function targetOf(hash) {
    if (!hash || hash.length < 2) return null;
    try { return document.getElementById(decodeURIComponent(hash.slice(1))); } catch (e) { return null; }
  }
  // otevře <details> cíle i všech nadřazených; vrací true, pokud něco otevřel
  function reveal(el) {
    var opened = false;
    for (var d = el && el.closest('details'); d; d = d.parentElement && d.parentElement.closest('details')) {
      if (!d.open) { d.open = true; opened = true; }
    }
    return opened;
  }
  function show(instant) {
    var el = targetOf(location.hash);
    if (!reveal(el)) return;
    var root = document.documentElement;
    var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (instant || reduce) root.style.scrollBehavior = 'auto';
    el.scrollIntoView({ block: 'start' });
    if (instant || reduce) root.style.scrollBehavior = '';
  }
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href*="#"]');
    if (a && a.pathname === location.pathname && a.host === location.host) reveal(targetOf(a.hash));
  });
  window.addEventListener('hashchange', function () { show(false); });
  show(true);
})();

// Odkazy na jiné weby (EduPage, strava.cz, Facebook, mapy…) otevřít v novém okně.
// Čtečkám obrazovky to oznámí skrytý text „(otevře se v novém okně)“ (WCAG 3.2.5, technika G201).
(function () {
  var links = document.querySelectorAll('a[href^="http://"], a[href^="https://"]');
  for (var i = 0; i < links.length; i++) {
    var a = links[i];
    if (a.host === location.host || /(^|\.)podbelohorska\.cz$/.test(a.hostname) || a.hasAttribute('target')) continue;
    a.target = '_blank';
    a.rel = (a.rel ? a.rel + ' ' : '') + 'noopener';
    var note = document.createElement('span');
    note.className = 'visually-hidden';
    note.textContent = ' (otevře se v novém okně)';
    a.appendChild(note);
  }
})();
