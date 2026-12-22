/* ÉLAN — Official Instagram Reels Horizontal Carousel
 * - Lazy-initializes official Instagram Reel embeds on demand or as cards scroll into view
 * - Never downloads/scrapes Instagram media; always keeps a working "Open on Instagram" fallback
 * - Continuous wrap-around navigation, Prev/Next buttons, touch swipe, pointer drag, keyboard arrows, hover pause
 */
(function () {
  var viewport = document.querySelector('[data-moments-viewport]');
  var track = document.querySelector('[data-moments-track]');
  if (!viewport || !track) return;

  var cards = [].slice.call(track.querySelectorAll('.moment-card'));
  if (!cards.length) return;

  var prevBtn = document.querySelector('[data-moments-prev]');
  var nextBtn = document.querySelector('[data-moments-next]');

  function cardStep() {
    var c = cards[0];
    if (!c) return 320;
    var gap = parseFloat(getComputedStyle(track).gap || '18') || 18;
    return c.getBoundingClientRect().width + gap;
  }

  function scrollByCard(dir) {
    var step = cardStep();
    var maxScroll = viewport.scrollWidth - viewport.clientWidth;
    if (dir > 0 && viewport.scrollLeft >= maxScroll - 8) {
      viewport.scrollTo({ left: 0, behavior: 'smooth' });
    } else if (dir < 0 && viewport.scrollLeft <= 8) {
      viewport.scrollTo({ left: maxScroll, behavior: 'smooth' });
    } else {
      viewport.scrollBy({ left: dir * step, behavior: 'smooth' });
    }
  }

  if (prevBtn) prevBtn.addEventListener('click', function () { scrollByCard(-1); });
  if (nextBtn) nextBtn.addEventListener('click', function () { scrollByCard(1); });

  viewport.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowRight') { e.preventDefault(); scrollByCard(1); }
    if (e.key === 'ArrowLeft') { e.preventDefault(); scrollByCard(-1); }
  });

  // Gentle auto-advance on desktop (pauses on hover, focus, drag, or active embed interaction)
  var still = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var paused = false;
  viewport.addEventListener('mouseenter', function () { paused = true; });
  viewport.addEventListener('mouseleave', function () { paused = false; });
  viewport.addEventListener('focusin', function () { paused = true; });
  viewport.addEventListener('focusout', function () { paused = false; });

  if (!still) {
    setInterval(function () {
      if (!paused && !document.hidden) scrollByCard(1);
    }, 6500);
  }

  // Pointer drag scrolling for desktop mice
  var dragging = false, startX = 0, startLeft = 0;
  viewport.addEventListener('pointerdown', function (e) {
    if (e.target.closest('button,a,iframe')) return;
    dragging = true;
    startX = e.clientX;
    startLeft = viewport.scrollLeft;
    viewport.classList.add('dragging');
  });
  viewport.addEventListener('pointermove', function (e) {
    if (!dragging) return;
    viewport.scrollLeft = startLeft - (e.clientX - startX);
  });
  function stopDrag() {
    dragging = false;
    viewport.classList.remove('dragging');
  }
  viewport.addEventListener('pointerup', stopDrag);
  viewport.addEventListener('pointercancel', stopDrag);

  // Lazy-load official Instagram Reel embed iframe (on click OR when near viewport, capped to avoid loading all 10 at once)
  function mountEmbed(card) {
    if (!card || card.dataset.mounted === '1') return;
    var code = card.getAttribute('data-reel-code');
    if (!code) return;
    var slot = card.querySelector('[data-reel-slot]');
    if (!slot) return;
    card.dataset.mounted = '1';
    var iframe = document.createElement('iframe');
    iframe.src = 'https://www.instagram.com/reel/' + encodeURIComponent(code) + '/embed/';
    iframe.title = card.getAttribute('data-reel-title') || 'ÉLAN Instagram Reel';
    iframe.loading = 'lazy';
    iframe.allow = 'autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share';
    iframe.setAttribute('allowfullscreen', '');
    iframe.setAttribute('frameborder', '0');
    iframe.setAttribute('scrolling', 'no');
    iframe.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;border:0;background:#262522';
    slot.innerHTML = '';
    slot.appendChild(iframe);
  }

  // Click button to load embed immediately
  track.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-load-reel]');
    if (!btn) return;
    paused = true;
    mountEmbed(btn.closest('.moment-card'));
  });

  // Lazily initialize embeds as they enter the visible carousel viewport
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          mountEmbed(entry.target);
          io.unobserve(entry.target);
        }
      });
    }, { root: viewport, rootMargin: '80px', threshold: 0.2 });
    cards.forEach(function (card) { io.observe(card); });
  }
})();
