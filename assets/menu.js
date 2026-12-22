/* Mobile menu + WhatsApp bar + Accessible Resorts Dropdown */
function elanMobileUI(root, waHref) {
  var nav = root.querySelector('header nav');

  // Keyboard toggle support for desktop Resorts dropdown
  if (nav) {
    var dd = nav.querySelector('.nav-dd');
    var ddBtn = dd ? dd.querySelector('.nav-dd-btn') : null;
    if (dd && ddBtn && !ddBtn.dataset.bound) {
      ddBtn.dataset.bound = '1';
      ddBtn.addEventListener('click', function () {
        var open = dd.classList.toggle('open');
        ddBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      document.addEventListener('click', function (e) {
        if (!dd.contains(e.target)) {
          dd.classList.remove('open');
          ddBtn.setAttribute('aria-expanded', 'false');
        }
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          dd.classList.remove('open');
          ddBtn.setAttribute('aria-expanded', 'false');
        }
      });
    }
  }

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
    var main =
      '<a href="index.html">Home</a>' +
      '<a href="resorts.html">Our Resorts</a>' +
      '<a href="elan-luxuria.html" style="font-size:22px;padding-left:16px;color:#DFD7CE">ÉLAN Luxuria — Jawai</a>' +
      '<a href="elan-vanya.html" style="font-size:22px;padding-left:16px;color:#DFD7CE">ÉLAN Vanya — Jawai</a>' +
      '<a href="elan-kadambagh.html" style="font-size:22px;padding-left:16px;color:#DFD7CE">ÉLAN Kadambagh — Sariska</a>' +
      '<a href="experiences.html">Experiences</a>' +
      '<a href="experience-gallery.html">Experience Gallery</a>' +
      '<a href="journal.html">Journal</a>' +
      '<a href="dsr-group.html">DSR Hotels &amp; Group</a>' +
      '<a href="investors.html">Investor Relations</a>' +
      '<a href="contact.html">Contact</a>';
    var sub = '<a href="gallery.html">Gallery</a><a href="faqs.html">FAQs</a><a href="about.html">About</a><a href="explore-jawai.html">Explore Jawai</a>';
    m.innerHTML = '<div class="top"><img src="assets/elan-logo-white.png" alt="ÉLAN"><button type="button" aria-label="Close menu">×</button></div>' +
      '<nav>' + main + '</nav><div class="sub">' + sub + '</div><a class="wa" href="' + waHref + '">Enquire Now</a>';
    document.body.appendChild(m);
    m.querySelector('.top button').addEventListener('click', function () { openMenu(false); });
    m.addEventListener('click', function (e) { if (e.target.closest('a')) openMenu(false); });
  }
  var bar = document.getElementById('m-bar');
  if (!bar) {
    bar = document.createElement('div'); bar.id = 'm-bar';
    bar.innerHTML = '<a href="' + waHref + '"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M21 12a8.5 8.5 0 0 1-12.6 7.4L3 21l1.6-5.2A8.5 8.5 0 1 1 21 12z"/></svg>Enquire Now</a>';
    document.body.appendChild(bar);
  } else bar.querySelector('a').href = waHref;
  function openMenu(on) {
    m.classList.toggle('open', on);
    document.documentElement.style.overflow = on ? 'hidden' : '';
    if (on) m.querySelector('.top button').focus();
  }
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') openMenu(false); });
}
