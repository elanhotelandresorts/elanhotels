/* ÉLAN — resort gallery + lightbox, brochure download, and article table of contents.
   Content comes from window.ELAN_RESORTS (assets/data/resorts.js). Values are treated as text, never HTML. */
(function () {
  var NS = window.ELAN_RESORTS || {};
  function el(tag, attrs, text) {
    var e = document.createElement(tag);
    for (var k in attrs || {}) { if (k === 'class') e.className = attrs[k]; else e.setAttribute(k, attrs[k]); }
    if (text != null) e.textContent = text;
    return e;
  }
  function safeUrl(u) {
    u = String(u || '').trim();
    if (!u) return '';
    if (/^(https?:)?\/\//i.test(u) || /^[\w\-./%]+$/.test(u)) return u;   // http(s) or a plain relative path
    return '';
  }

  /* ---------- lightbox (one for the whole site) ---------- */
  var box, img, cap, count, list = [], at = 0, lastFocus;
  function buildBox() {
    if (box) return;
    box = el('div', { 'class': 'lb', role: 'dialog', 'aria-modal': 'true', 'aria-label': 'Photo viewer', hidden: '' });
    var close = el('button', { 'class': 'lb-close', type: 'button', 'aria-label': 'Close' }, '×');
    var prev = el('button', { 'class': 'lb-nav lb-prev', type: 'button', 'aria-label': 'Previous photo' }, '‹');
    var next = el('button', { 'class': 'lb-nav lb-next', type: 'button', 'aria-label': 'Next photo' }, '›');
    var fig = el('figure', { 'class': 'lb-fig' });
    img = el('img', { alt: '' }); cap = el('figcaption'); count = el('div', { 'class': 'lb-count' });
    fig.appendChild(img); fig.appendChild(cap);
    [close, prev, fig, next, count].forEach(function (n) { box.appendChild(n); });
    document.body.appendChild(box);
    close.addEventListener('click', hide);
    prev.addEventListener('click', function () { go(-1); });
    next.addEventListener('click', function () { go(1); });
    box.addEventListener('click', function (e) { if (e.target === box) hide(); });
    document.addEventListener('keydown', function (e) {
      if (box.hidden) return;
      if (e.key === 'Escape') hide(); else if (e.key === 'ArrowLeft') go(-1); else if (e.key === 'ArrowRight') go(1);
    });
    var x0 = null;
    box.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    box.addEventListener('touchend', function (e) { if (x0 == null) return; var dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) go(dx < 0 ? 1 : -1); x0 = null; });
  }
  function render() {
    var p = list[at];
    img.src = safeUrl(p.src); img.alt = p.alt || '';
    cap.textContent = (p.category ? p.category + ' · ' : '') + (p.alt || '');
    count.textContent = (at + 1) + ' / ' + list.length;
  }
  function show(items, i) {
    buildBox(); list = items; at = i || 0; render();
    lastFocus = document.activeElement; box.hidden = false;
    document.documentElement.style.overflow = 'hidden';
    box.querySelector('.lb-close').focus();
  }
  function hide() { box.hidden = true; document.documentElement.style.overflow = ''; if (lastFocus) lastFocus.focus(); }
  function go(d) { at = (at + d + list.length) % list.length; render(); }
  window.elanLightbox = show;

  /* ---------- resort gallery ---------- */
  function gallery(host) {
    if (host.getAttribute('data-ready')) return;
    var key = host.getAttribute('data-resort-gallery'), r = NS[key];
    if (!r || !r.gallery || !r.gallery.length) { host.hidden = true; return; }
    host.setAttribute('data-ready', '1');
    var photos = r.gallery.filter(function (p) { return safeUrl(p.src); });
    var cats = ['All'];
    photos.forEach(function (p) { if (p.category && cats.indexOf(p.category) < 0) cats.push(p.category); });
    var chips = el('div', { 'class': 'gal-chips', role: 'group', 'aria-label': 'Filter photos' });
    var grid = el('div', { 'class': 'gal-grid' });
    var more = el('button', { 'class': 'pill gal-more', type: 'button' });
    var current = 'All', MAX = 9;
    function shown() { return current === 'All' ? photos : photos.filter(function (p) { return p.category === current; }); }
    function draw() {
      var set = shown(); grid.textContent = '';
      set.slice(0, MAX).forEach(function (p, i) {
        var b = el('button', { type: 'button', 'class': 'gal-tile' + (i === 0 ? ' big' : ''), 'aria-label': 'Open photo: ' + (p.alt || 'photo ' + (i + 1)) });
        var im = el('img', { src: safeUrl(p.src), alt: p.alt || '', loading: 'lazy', decoding: 'async' });
        b.appendChild(im);
        if (i === MAX - 1 && set.length > MAX) b.appendChild(el('span', { 'class': 'gal-plus' }, '+' + (set.length - MAX)));
        b.addEventListener('click', function () { show(set, i); });
        grid.appendChild(b);
      });
      more.textContent = 'View all ' + set.length + ' photos';
      more.hidden = set.length <= 1;
    }
    cats.forEach(function (c) {
      var n = c === 'All' ? photos.length : photos.filter(function (p) { return p.category === c; }).length;
      var b = el('button', { type: 'button', 'class': 'gal-chip', 'aria-pressed': c === 'All' ? 'true' : 'false' }, c + ' (' + n + ')');
      b.addEventListener('click', function () {
        current = c; chips.querySelectorAll('.gal-chip').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); }); draw();
      });
      chips.appendChild(b);
    });
    more.addEventListener('click', function () { show(shown(), 0); });
    host.appendChild(chips); host.appendChild(grid); host.appendChild(more);
    draw();

    // fill the hero slider from the first photos, and wire "View all photos"
    var page = host.closest('.route') || document;
    page.querySelectorAll('header [data-slide][data-picture-slot]').forEach(function (slot, i) {
      if (slot.querySelector('img') || !photos[i]) return;
      slot.textContent = '';
      slot.appendChild(el('img', { src: safeUrl(photos[i].src), alt: photos[i].alt || '', loading: i ? 'lazy' : 'eager', decoding: 'async' }));
    });
    var rooms = photos.filter(function (p) { return /room/i.test(p.category || ''); }), ri = 0;
    page.querySelectorAll('[data-picture-slot]').forEach(function (slot) {
      if (slot.textContent.trim() !== 'Room photo' || slot.querySelector('img') || !rooms[ri]) return;
      var p = rooms[ri++]; slot.textContent = '';
      slot.appendChild(el('img', { src: safeUrl(p.src), alt: p.alt || '', loading: 'lazy', decoding: 'async' }));
    });
    page.querySelectorAll('[data-open-gallery="' + key + '"]').forEach(function (b) { b.addEventListener('click', function () { show(photos, 0); }); });
  }

  /* ---------- brochure ---------- */
  var dlCache = {};
  function brochure(host) {
    if (host.getAttribute('data-ready')) return;
    host.setAttribute('data-ready', '1');
    var r = NS[host.getAttribute('data-resort-brochure')], b = r && r.brochure, url = b && safeUrl(b.url);
    var name = (r && r.name) || 'resort';
    var icon = '<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg>';
    var waHref = 'https://wa.me/' + (window.ELAN_WHATSAPP || '') + '?text=' + encodeURIComponent('Hi ÉLAN team,\n\nCould you send me the ' + name + ' brochure?\n\nThanks!');
    var note = el('p', { 'class': 'brochure-note', 'aria-live': 'polite' });
    if (url) {
      var file = url.split('/').pop().split('?')[0] || 'brochure.pdf';
      var a = el('a', { 'class': 'pill brochure-btn', href: url, download: file, type: 'application/pdf' });
      a.innerHTML = icon; a.appendChild(document.createTextNode(' Download brochure (PDF)')); if (b.size) a.title = 'PDF, ' + b.size;
      host.appendChild(a);
      // Inside Claude's artifact viewer, files are saved through the downloads capability.
      if (window.claude && typeof window.claude.use === 'function') {
        var getBlob = function () { return dlCache[url] || (dlCache[url] = fetch(url).then(function (res) { if (!res.ok) throw new Error('missing'); return res.blob(); })); };
        a.addEventListener('mouseenter', getBlob, { once: true });
        a.addEventListener('click', function (e) {
          e.preventDefault(); note.textContent = 'Preparing your brochure…';
          Promise.all([window.claude.use('downloads'), getBlob()]).then(function (v) {
            if (!v[0]) { note.textContent = 'Downloads are not available in this view. Ask us on WhatsApp and we will send the brochure.'; return; }
            return v[0].save({ filename: file, data: v[1] }).then(function () { note.textContent = 'Brochure saved.'; }, function (err) {
              note.textContent = err && err.code === 'declined' ? '' : 'The download did not start. Ask us on WhatsApp and we will send the brochure.';
            });
          }).catch(function () { note.textContent = 'The brochure could not be loaded. Ask us on WhatsApp and we will send it.'; });
        });
      }
      var alt = el('a', { 'class': 'brochure-alt', href: waHref }, 'or get it on WhatsApp');
      host.appendChild(alt);
    } else {
      var c = el('a', { 'class': 'pill brochure-btn', href: waHref });
      c.innerHTML = icon; c.appendChild(document.createTextNode(' Ask for the brochure on WhatsApp'));
      host.appendChild(c);
    }
    host.appendChild(note);
  }

  /* ---------- article table of contents ---------- */
  function toc(nav) {
    if (nav.getAttribute('data-ready')) return;
    nav.setAttribute('data-ready', '1');
    var details = nav.closest('details');
    if (details && window.matchMedia('(min-width: 1001px)').matches) details.open = true;
    var links = [].slice.call(nav.querySelectorAll('a[href^="#"]'));
    var page = nav.closest('.route') || document;
    var heads = links.map(function (a) { return page.querySelector('[id="' + a.getAttribute('href').slice(1) + '"]'); }).filter(Boolean);
    function mark(id) { links.forEach(function (a) { a.classList.toggle('on', a.getAttribute('href') === '#' + id); }); }
    function spy() {
      if (page.hidden) return;
      var cur = heads[0];
      heads.forEach(function (h) { if (h.getBoundingClientRect().top <= 140) cur = h; });
      if (cur) mark(cur.id);
    }
    window.addEventListener('scroll', spy, { passive: true }); spy();
    links.forEach(function (a) {
      a.addEventListener('click', function () { if (details && !window.matchMedia('(min-width: 1001px)').matches) details.open = false; });
    });
    var bar = nav.closest('.art-toc') && nav.closest('.art-toc').querySelector('.toc-bar i');
    var body = page.querySelector('.art-main');
    if (bar && body) {
      var onScroll = function () {
        if (page.hidden) return;
        var r = body.getBoundingClientRect(), total = r.height - window.innerHeight;
        bar.style.width = Math.max(0, Math.min(100, total > 0 ? (-r.top / total) * 100 : 100)) + '%';
      };
      window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
    }
  }

  /* ---------- home hero background slider ---------- */
  function hero(box) {
    if (box.getAttribute('data-ready')) return;
    box.setAttribute('data-ready', '1');
    var head = box.closest('header'), slides = [].slice.call(box.querySelectorAll('.hero-slide'));
    var dots = [].slice.call(head.querySelectorAll('.hero-dot')), ctrl = head.querySelector('.hero-ctrl');
    var num = head.querySelector('.hero-count b'), cap = head.querySelector('.hero-cap');
    var MS = 6000, at = 0, timer = null, still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var page = head.closest('.route');
    head.style.setProperty('--hero-ms', MS + 'ms');
    function show(i) {
      at = (i + slides.length) % slides.length;
      slides.forEach(function (s, k) { s.classList.toggle('on', k === at); });
      dots.forEach(function (d, k) { d.classList.toggle('done', k < at); if (k === at) { d.setAttribute('aria-current', 'true'); var b = d.firstElementChild; b.replaceWith(b.cloneNode()); } else d.removeAttribute('aria-current'); });
      if (num) num.textContent = ('0' + (at + 1)).slice(-2);
      if (cap) cap.textContent = slides[at].getAttribute('data-caption') || '';
      var img = slides[(at + 1) % slides.length].querySelector('img'); if (img) img.loading = 'eager';
    }
    function play() { stop(); if (still) return; timer = setInterval(function () { if (!document.hidden && !(page && page.hidden)) show(at + 1); }, MS); if (ctrl) ctrl.classList.remove('paused'); }
    function stop() { clearInterval(timer); timer = null; if (ctrl) ctrl.classList.add('paused'); }
    dots.forEach(function (d, k) { d.addEventListener('click', function () { show(k); play(); }); });
    head.addEventListener('focusin', stop); head.addEventListener('focusout', play);
    var x0 = null;
    head.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    head.addEventListener('touchend', function (e) { if (x0 == null) return; var dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 50 && !e.target.closest('form')) { show(at + (dx < 0 ? 1 : -1)); play(); } x0 = null; });
    play();
  }

  /* ---------- group page portfolio (one card per resort in ELAN_RESORTS) ---------- */
  function portfolio(host) {
    if (host.getAttribute('data-ready')) return;
    var keys = Object.keys(NS); if (!keys.length) return;
    host.setAttribute('data-ready', '1');
    var spa = !!document.querySelector('.route');
    host.textContent = '';
    keys.forEach(function (k) {
      var r = NS[k], cover = r.cover || (r.gallery && r.gallery[0] && r.gallery[0].src);
      var href = safeUrl(r.url || (k + '.html')); if (spa) href = '#' + href.replace(/\.html$/, '');
      var a = el('a', { 'class': 'gp-card', href: href });
      var box = el('div', { 'data-picture-slot': '', style: 'aspect-ratio:4 / 3;border-radius:12px;background:#EAE4E6' });
      if (cover && safeUrl(cover)) box.appendChild(el('img', { src: safeUrl(cover), alt: r.name || '', loading: 'lazy' }));
      a.appendChild(box);
      a.appendChild(el('div', { 'class': 'lbl', style: 'margin-top:16px;font-size:12px' }, (r.location || '').toUpperCase()));
      a.appendChild(el('h3', { 'class': 'serif', style: 'margin:6px 0 0;font-size:32px;color:#641B32' }, r.name || k));
      a.appendChild(el('span', { 'class': 'gp-more' }, 'Visit the resort →'));
      host.appendChild(a);
    });
  }

  window.elanExtras = function (root) {
    root.querySelectorAll && root.querySelectorAll('[data-group-portfolio]').forEach(portfolio);
    root.querySelectorAll && root.querySelectorAll('[data-inv-scroll]').forEach(function (a) {
      if (a.getAttribute('data-ready')) return; a.setAttribute('data-ready', '1');
      a.addEventListener('click', function (e) {
        var t = (a.closest('.route') || document).querySelector('#inv-contact'); if (!t) return;
        e.preventDefault(); t.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });
    root.querySelectorAll && root.querySelectorAll('[data-hero]').forEach(hero);
    root = root || document;
    root.querySelectorAll('[data-resort-gallery]').forEach(gallery);
    root.querySelectorAll('[data-resort-brochure]').forEach(brochure);
    root.querySelectorAll('.art-toc nav').forEach(toc);
  };
})();
