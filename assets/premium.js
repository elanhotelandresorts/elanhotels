/* ÉLAN — premium motion layer: word-by-word headlines, image reveals, gentle parallax,
   a bar that returns when you scroll up, a gold reading line and soft page transitions.
   Everything stops for visitors who ask their device to reduce motion. */
(function () {
  var still = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var spa = !!document.querySelector('.route');
  function active() { return spa ? document.querySelector('.route:not([hidden])') : document; }
  if (still) { document.documentElement.classList.add('still'); }

  /* gold reading line */
  var line = document.createElement('div'); line.id = 'elan-line'; line.setAttribute('aria-hidden', 'true');
  document.body.appendChild(line);

  /* bar that comes back on scroll-up */
  var nav = document.querySelector('header nav[aria-label="Main"]');
  var bar = null;
  if (nav) {
    bar = document.createElement('div'); bar.id = 'elan-bar';
    var home = nav.querySelector('a').getAttribute('href');
    var links =
      '<a href="resorts.html">Resorts</a>' +
      '<a href="experiences.html">Experiences</a>' +
      '<a href="experience-gallery.html">Gallery</a>' +
      '<a href="journal.html">Journal</a>' +
      '<a href="dsr-group.html">DSR Group</a>' +
      '<a href="investors.html">Investors</a>' +
      '<a href="contact.html">Contact</a>';
    var wa = nav.querySelector('a.pill');
    bar.innerHTML = '<a class="bar-logo" href="' + home + '" aria-label="ÉLAN home"><img src="assets/elan-logo-navy.png" alt="ÉLAN"></a><nav aria-label="Quick">' + links + '</nav>' +
      '<a class="bar-wa" href="' + (wa ? wa.getAttribute('href') : '#') + '">Enquire Now</a><button type="button" class="bar-menu" aria-label="Open menu"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 8h16M4 16h16"/></svg></button>';
    document.body.appendChild(bar);
    bar.querySelector('.bar-menu').addEventListener('click', function () {
      var b = active().querySelector('.m-menu-btn'); if (b) b.click();
    });
  }
  var lastY = window.scrollY, ticking = false;
  function onScroll() {
    var y = window.scrollY, page = active();
    var h = document.documentElement.scrollHeight - innerHeight;
    line.style.transform = 'scaleX(' + (h > 0 ? Math.min(1, y / h) : 0) + ')';
    if (bar) {
      var head = page.querySelector('header'), past = head ? y > head.offsetHeight - 40 : y > 400;
      /* appears full width once the page moves, then shrinks into a centred pill */
      bar.classList.toggle('show', y > 120);
      bar.classList.toggle('tight', past);
      var wa = page.querySelector('[data-wa-dyn]') || page.querySelector('header a.pill');
      if (wa) bar.querySelector('.bar-wa').href = wa.href;
    }
    if (!still) page.querySelectorAll('[data-parallax] img').forEach(function (img) {
      var r = img.parentNode.getBoundingClientRect();
      if (r.bottom < 0 || r.top > innerHeight) return;
      img.style.transform = 'translate3d(0,' + ((r.top + r.height / 2 - innerHeight / 2) * -0.08).toFixed(1) + 'px,0) scale(1.14)';
    });
    lastY = y; ticking = false;
  }
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });

  /* word-by-word headline */
  function words(el) {
    if (!el || el.getAttribute('data-words')) return;
    el.setAttribute('data-words', '1');
    var i = 0;
    (function walk(node) {
      [].slice.call(node.childNodes).forEach(function (n) {
        if (n.nodeType === 3) {
          var frag = document.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach(function (part) {
            if (!part) return;
            if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
            var o = document.createElement('span'); o.className = 'w';
            var s = document.createElement('span'); s.textContent = part; s.style.animationDelay = (0.25 + i++ * 0.08) + 's';
            o.appendChild(s); frag.appendChild(o);
          });
          node.replaceChild(frag, n);
        } else if (n.nodeType === 1) walk(n);
      });
    })(el);
  }

  /* image wipe-in */
  var io = ('IntersectionObserver' in window && !still) ? new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { var im = e.target.__img || e.target; im.classList.add('in'); io.unobserve(e.target); } });
  }, { threshold: 0.15 }) : null;

  function decorate(page) {
    page = page || document;
    var title = page.querySelector('header .display') || page.querySelector('header h1:not(.kicker)');
    if (!still) words(title);
    // full-bleed photos inside sections drift a little
    page.querySelectorAll('section [data-picture-slot][style*="inset:0"], section div[style*="min-height:520px"] [data-picture-slot]').forEach(function (s) {
      if (s.querySelector('img')) s.setAttribute('data-parallax', '');
    });
    if (io) page.querySelectorAll('section [data-picture-slot] img, .gal-tile img').forEach(function (img) {
      if (img.closest('[data-parallax]') || img.classList.contains('wipe')) return;
      img.classList.add('wipe'); var box = img.parentNode; box.__img = img; io.observe(box);
    });
    onScroll();
  }
  window.elanPremium = decorate;
  decorate(active());

  /* soft page transitions (multi-page site) */
  if (!spa && !still) {
    document.documentElement.classList.add('pt-in');
    document.addEventListener('click', function (e) {
      var a = e.target.closest('a[href]');
      if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || a.target || a.hasAttribute('download')) return;
      var href = a.getAttribute('href');
      if (!/^[\w\-]+\.html(#.*)?$/.test(href)) return;
      e.preventDefault();
      document.documentElement.classList.add('pt-out');
      setTimeout(function () { location.href = href; }, 320);
    });
    window.addEventListener('pageshow', function (e) { if (e.persisted) document.documentElement.classList.remove('pt-out'); });
  }
})();
