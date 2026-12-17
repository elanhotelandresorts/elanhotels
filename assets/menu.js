/* Mobile menu + WhatsApp bar. Works on any page that has the ÉLAN header nav. */
function elanMobileUI(root, waHref) {
  var nav = root.querySelector('header nav');
  if (nav && !nav.querySelector('.m-menu-btn')) {
    var b = document.createElement('button');
    b.className = 'm-menu-btn'; b.type = 'button'; b.setAttribute('aria-label', 'Open menu');
    b.innerHTML = '<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 8h16M4 16h16"/></svg>';
    b.addEventListener('click', function () { openMenu(true); });
    nav.appendChild(b);
  }
  var m = document.getElementById('m-menu');
  if (!m) {
    m = document.createElement('div'); m.id = 'm-menu'; m.setAttribute('role', 'dialog'); m.setAttribute('aria-label', 'Menu');
    var links = nav ? nav.querySelectorAll('.hide-sm a') : [];
    var main = '', home = nav ? nav.querySelector('a').getAttribute('href') : '#';
    main += '<a href="' + home + '">Home</a>';
    links.forEach(function (a) { main += '<a href="' + a.getAttribute('href') + '">' + a.textContent.toLowerCase().replace(/(^|\s)\S/g, function (c) { return c.toUpperCase(); }) + '</a>'; });
    var sub = '', foot = document.querySelectorAll('footer a[href]'), seen = {};
    foot.forEach(function (a) { var h = a.getAttribute('href'); if (h.length > 1 && !seen[h] && !a.querySelector('img')) { seen[h] = 1; sub += '<a href="' + h + '">' + a.textContent + '</a>'; } });
    m.innerHTML = '<div class="top"><img src="assets/elan-logo-white.png" alt="ÉLAN"><button type="button" aria-label="Close menu">×</button></div>' +
      '<nav>' + main + '</nav><div class="sub">' + sub + '</div><a class="wa" href="' + waHref + '">WhatsApp us to book</a>';
    document.body.appendChild(m);
    m.querySelector('.top button').addEventListener('click', function () { openMenu(false); });
    m.addEventListener('click', function (e) { if (e.target.closest('a')) openMenu(false); });
  }
  var bar = document.getElementById('m-bar');
  if (!bar) {
    bar = document.createElement('div'); bar.id = 'm-bar';
    bar.innerHTML = '<a href="' + waHref + '"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M21 12a8.5 8.5 0 0 1-12.6 7.4L3 21l1.6-5.2A8.5 8.5 0 1 1 21 12z"/></svg>WhatsApp us to book</a>';
    document.body.appendChild(bar);
  } else bar.querySelector('a').href = waHref;
  function openMenu(on) {
    m.classList.toggle('open', on);
    document.documentElement.style.overflow = on ? 'hidden' : '';
    if (on) m.querySelector('.top button').focus();
  }
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') openMenu(false); });
}
