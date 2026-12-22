/* ÉLAN — shared site script */
/* 1. WhatsApp number (populated from MySQL site_settings via window.ELAN_WHATSAPP; resort-specific numbers preserved). */
var ELAN_WHATSAPP = (document.body && document.body.getAttribute('data-wa-num')) || window.ELAN_WHATSAPP || '917737759884';

(function () {
  // Replace only placeholder wa.me links; preserve explicit resort-specific WhatsApp numbers
  function fixNumber(a) {
    if (/wa\.me\/\d{10,15}(\?|$)/.test(a.href)) return;
    a.href = a.href.replace(/wa\.me\/\d+X*|wa\.me\/[^?]*/, 'wa.me/' + ELAN_WHATSAPP);
  }
  document.querySelectorAll('a[href*="wa.me/"]').forEach(fixNumber);

  // Toggle groups: filter chips, tabs, slider dots
  function activate(btn) {
    var grp = btn.getAttribute('data-grp');
    var cur = document.querySelector('[data-grp="' + grp + '"][data-active]');
    if (!cur || cur === btn) return;
    var s = cur.getAttribute('style'); cur.setAttribute('style', btn.getAttribute('style')); btn.setAttribute('style', s);
    var a = cur.firstElementChild, b = btn.firstElementChild;
    if (a && b && a.hasAttribute('style')) { var t = a.getAttribute('style'); a.setAttribute('style', b.getAttribute('style')); b.setAttribute('style', t); }
    cur.removeAttribute('data-active'); btn.setAttribute('data-active', '1');
    if (cur.hasAttribute('aria-pressed')) { cur.setAttribute('aria-pressed', 'false'); btn.setAttribute('aria-pressed', 'true'); }
    if (grp === 'dots') showSlide(+btn.getAttribute('data-i'));
  }
  document.querySelectorAll('[data-grp]').forEach(function (b) { b.addEventListener('click', function () { activate(b); }); });

  // Photo slider
  var slides = document.querySelectorAll('[data-slide]');
  function showSlide(i) { slides.forEach(function (s) { s.style.opacity = (+s.getAttribute('data-slide') === i) ? 1 : 0; }); }
  function step(d) {
    var dots = document.querySelectorAll('[data-grp="dots"]'); if (!dots.length) return;
    var cur = +(document.querySelector('[data-grp="dots"][data-active]') || dots[0]).getAttribute('data-i');
    activate(dots[(cur + d + dots.length) % dots.length]);
  }
  document.querySelectorAll('[data-act="prev"]').forEach(function (b) { b.addEventListener('click', function () { step(-1); }); });
  document.querySelectorAll('[data-act="next"]').forEach(function (b) { b.addEventListener('click', function () { step(1); }); });

  // Booking fields -> WhatsApp message
  var page = document.body.getAttribute('data-page');
  var fields = document.querySelectorAll('[data-field]');
  if (!fields.length) return;
  function val(n) { var f = document.querySelector('[name="' + n + '"]'); return f ? f.value : ''; }
  function message() {
    if (page === 'home') {
      var r = val('resort');
      return 'Hi ÉLAN team,\n\nI\'m looking at ' + (r === 'Either resort' ? 'a stay with you' : r) + ' in Jawai.\nArriving: ' + (val('checkIn') || 'dates flexible') +
        '\nWho\'s coming: ' + val('guests') + '\n\nCould you share availability, room options and prices?\n\nThanks!';
    }
    return 'Hi ÉLAN team,\n\nI\'m looking at ' + page + ' in Jawai.\n\nCheck-in: ' + (val('checkIn') || '[flexible]') + '\nCheck-out: ' + (val('checkOut') || '[flexible]') +
      '\nGuests: ' + val('guests') + '\nRooms: ' + val('rooms') + '\n\nCould you share availability, room options and prices?\n\nThanks!';
  }
  function update() {
    var activeNum = (document.body && document.body.getAttribute('data-wa-num')) || ELAN_WHATSAPP;
    var href = 'https://wa.me/' + activeNum + '?text=' + encodeURIComponent(message());
    document.querySelectorAll('[data-wa-dyn]').forEach(function (a) { a.href = href; });
  }
  fields.forEach(function (f) { f.addEventListener('input', update); f.addEventListener('change', update); });
  update();
})();

/* ---------- Ambience ---------- */
(function () {
  var still = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Opening curtain: once per visit
  try {
    if (!still && !sessionStorage.getItem('elanSeen')) {
      sessionStorage.setItem('elanSeen', '1');
      var c = document.createElement('div'); c.id = 'elan-curtain';
      c.innerHTML = '<img src="assets/elan-logo-white.png" alt="">';
      document.body.appendChild(c);
      setTimeout(function () { c.classList.add('out'); }, 1400);
      setTimeout(function () { c.remove(); }, 2700);
    }
  } catch (e) {}

  // Sections rise into view
  var secs = document.querySelectorAll('body > div > section, body > div > footer');
  if ('IntersectionObserver' in window && !still) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
    }, { threshold: 0.12 });
    secs.forEach(function (s) { s.classList.add('reveal'); io.observe(s); });
  }

  // "Sound of Jawai": plays assets/ambience.mp3 if you add one (birds, breeze, dusk).
  var audio = new Audio('assets/ambience.mp3');
  audio.loop = true; audio.preload = 'metadata'; audio.volume = 0;
  audio.addEventListener('loadedmetadata', function () {
    var b = document.createElement('button'); b.id = 'elan-sound'; b.type = 'button';
    b.setAttribute('aria-pressed', 'false');
    b.innerHTML = '<span class="bars" aria-hidden="true"><i></i><i></i><i></i></span><span>Sound of Jawai</span>';
    document.body.appendChild(b);
    var timer;
    function fade(to, done) {
      clearInterval(timer);
      timer = setInterval(function () {
        var v = audio.volume + (to > audio.volume ? 0.04 : -0.04);
        if ((to > audio.volume && v >= to) || (to < audio.volume && v <= to)) { audio.volume = to; clearInterval(timer); if (done) done(); }
        else audio.volume = Math.max(0, Math.min(1, v));
      }, 60);
    }
    b.addEventListener('click', function () {
      var on = b.classList.toggle('on'); b.setAttribute('aria-pressed', on);
      try { localStorage.setItem('elanSound', on ? '1' : '0'); } catch (e) {}
      if (on) { audio.play(); fade(0.35); } else fade(0, function () { audio.pause(); });
    });
  });
  audio.addEventListener('error', function () {}); // no file yet: no button
})();

/* Mobile menu + WhatsApp bar */
(function () {
  var wa = document.querySelector('[data-wa-dyn]') || document.querySelector('a[href*="wa.me/"]');
  elanMobileUI(document, wa ? wa.href : 'https://wa.me/' + ELAN_WHATSAPP);
  elanExtras(document);
})();
