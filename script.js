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
