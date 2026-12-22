/* ÉLAN — "Moments at ÉLAN" Infinite Horizontal 9:16 Video Showcase
 * Features:
 * - Continuous seamless infinite loop (RAF-driven, zero blank gaps)
 * - Manual pointer/touch drag + Prev/Next controls
 * - Pauses on hover, focus, or active video interaction
 * - Respects prefers-reduced-motion
 * - Lazy video loading via IntersectionObserver (never loads all videos at startup)
 * - Muted inline autoplay + single-active-audio control + accessible play/pause & mute/unmute
 */
(function () {
  var viewport = document.querySelector('[data-moments-viewport]');
  var track = document.querySelector('[data-moments-track]');
  if (!viewport || !track) return;

  var origCards = [].slice.call(track.children);
  if (origCards.length < 2) return;

  var still = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var prevBtn = document.querySelector('[data-moments-prev]');
  var nextBtn = document.querySelector('[data-moments-next]');

  // Duplicate card set once for seamless infinite wrap-around
  origCards.forEach(function (card) {
    var clone = card.cloneNode(true);
    clone.setAttribute('aria-hidden', 'true');
    clone.setAttribute('data-moment-clone', '1');
    track.appendChild(clone);
  });

  var offset = 0;
  var speed = 0.45; // px per frame (~27px/sec at 60fps)
  var paused = false;
  var interacting = false;
  var dragging = false;
  var dragStartX = 0;
  var dragStartOffset = 0;
  var halfWidth = 0;

  function measure() {
    var gap = parseFloat(getComputedStyle(track).gap || '18') || 18;
    var w = 0;
    origCards.forEach(function (c) { w += c.getBoundingClientRect().width + gap; });
    halfWidth = w;
  }
  measure();
  window.addEventListener('resize', measure, { passive: true });

  function wrap() {
    if (halfWidth <= 0) return;
    while (offset >= halfWidth) offset -= halfWidth;
    while (offset < 0) offset += halfWidth;
  }

  function render() {
    track.style.transform = 'translate3d(' + (-offset).toFixed(2) + 'px,0,0)';
  }

  function tick() {
    if (!still && !paused && !interacting && !dragging && halfWidth > 0) {
      offset += speed;
      wrap();
      render();
    }
    requestAnimationFrame(tick);
  }
  requestAnimationFrame(tick);

  // Hover & focus pause
  viewport.addEventListener('mouseenter', function () { paused = true; });
  viewport.addEventListener('mouseleave', function () { paused = false; });
  viewport.addEventListener('focusin', function () { paused = true; });
  viewport.addEventListener('focusout', function () { paused = false; });

  // Pointer drag support
  viewport.addEventListener('pointerdown', function (e) {
    if (e.target.closest('button,a')) return;
    dragging = true;
    dragStartX = e.clientX;
    dragStartOffset = offset;
    viewport.classList.add('dragging');
    try { viewport.setPointerCapture(e.pointerId); } catch (err) {}
  });
  viewport.addEventListener('pointermove', function (e) {
    if (!dragging) return;
    offset = dragStartOffset - (e.clientX - dragStartX);
    wrap();
    render();
  });
  function endDrag() {
    if (!dragging) return;
    dragging = false;
    viewport.classList.remove('dragging');
  }
  viewport.addEventListener('pointerup', endDrag);
  viewport.addEventListener('pointercancel', endDrag);

  // Prev / Next step buttons
  function stepBy(dir) {
    var cardW = (origCards[0] ? origCards[0].getBoundingClientRect().width : 280) + 18;
    offset += dir * cardW;
    wrap();
    render();
  }
  if (prevBtn) prevBtn.addEventListener('click', function () { stepBy(-1); });
  if (nextBtn) nextBtn.addEventListener('click', function () { stepBy(1); });

  // Lazy video loader + playback controls
  var allVideos = [].slice.call(track.querySelectorAll('video[data-src]'));
  function loadVideo(v) {
    if (v.dataset.loaded) return;
    v.dataset.loaded = '1';
    v.src = v.getAttribute('data-src');
    v.load();
    if (!still) {
      var p = v.play();
      if (p && p.catch) p.catch(function () {});
    }
  }

  if ('IntersectionObserver' in window && allVideos.length) {
    var vio = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        var v = entry.target;
        if (entry.isIntersecting) {
          loadVideo(v);
          if (!still && v.paused && v.dataset.userPaused !== '1') {
            var p = v.play();
            if (p && p.catch) p.catch(function () {});
          }
        } else if (!v.paused) {
          v.pause();
        }
      });
    }, { root: viewport, rootMargin: '120px', threshold: 0.15 });
    allVideos.forEach(function (v) { vio.observe(v); });
  }

  // Play/Pause and Mute/Unmute controls (ensures only one video is unmuted at a time)
  track.addEventListener('click', function (e) {
    var playBtn = e.target.closest('[data-moment-play]');
    var muteBtn = e.target.closest('[data-moment-mute]');
    if (!playBtn && !muteBtn) return;

    var card = e.target.closest('.moment-card');
    var v = card ? card.querySelector('video') : null;
    if (!v) return;

    interacting = true;
    loadVideo(v);

    if (playBtn) {
      if (v.paused) {
        v.dataset.userPaused = '0';
        v.play().catch(function () {});
        playBtn.setAttribute('aria-label', 'Pause video');
        playBtn.textContent = '❚❚';
      } else {
        v.dataset.userPaused = '1';
        v.pause();
        playBtn.setAttribute('aria-label', 'Play video');
        playBtn.textContent = '▶';
      }
    }

    if (muteBtn) {
      var wantUnmute = v.muted;
      if (wantUnmute) {
        track.querySelectorAll('video').forEach(function (other) {
          if (other !== v) other.muted = true;
        });
        track.querySelectorAll('[data-moment-mute]').forEach(function (b) {
          b.setAttribute('aria-label', 'Unmute video');
          b.textContent = '🔇';
        });
      }
      v.muted = !wantUnmute;
      muteBtn.setAttribute('aria-label', v.muted ? 'Unmute video' : 'Mute video');
      muteBtn.textContent = v.muted ? '🔇' : '🔊';
    }
  });
})();
