/* ÉLAN — tracking layer: Google Consent Mode v2, GTM / GA4 / Google Ads, Meta Pixel, Microsoft Clarity.
   Sends the same events to every tool: WhatsApp lead, brochure download, phone and email clicks, resort views.
   Also remembers where a visitor came from (utm / gclid / fbclid) and adds a short "Ref" line to WhatsApp messages,
   so the team can see the source of each lead in the admin panel. */
(function () {
  var S = window.ELAN_SETTINGS || {};
  var spa = !!document.querySelector('.route');
  function store(k, v) { try { if (v === undefined) return localStorage.getItem(k); localStorage.setItem(k, v); } catch (e) { return null; } }
  function sess(k, v) { try { if (v === undefined) return sessionStorage.getItem(k); sessionStorage.setItem(k, v); } catch (e) { return null; } }

  /* ---- where the visitor came from (first touch in this visit) ---- */
  (function () {
    if (sess('elan_ref')) return;
    var q = new URLSearchParams(location.search), src = q.get('utm_source'), med = q.get('utm_medium'), camp = q.get('utm_campaign');
    if (q.get('gclid') || q.get('gbraid') || q.get('wbraid')) { src = src || 'google'; med = med || 'cpc'; }
    if (q.get('fbclid')) { src = src || 'meta'; med = med || 'paid-social'; }
    if (!src && document.referrer) {
      try { var h = new URL(document.referrer).hostname.replace(/^www\./, '');
        if (h !== location.hostname.replace(/^www\./, '')) { src = h.split('.').slice(-2, -1)[0] || h; med = /google|bing|duckduckgo|yahoo/.test(h) ? 'organic' : /instagram|facebook|fb|t\.co|linkedin/.test(h) ? 'social' : 'referral'; } } catch (e) {}
    }
    if (src) sess('elan_ref', [src, med, camp].filter(Boolean).join(' / ').replace(/[^\w .\/-]/g, '').slice(0, 60));
  })();

  var any = S.gtm || S.ga4 || S.googleAds || S.metaPixel || S.clarity;
  window.dataLayer = window.dataLayer || [];
  function gtag() { window.dataLayer.push(arguments); }
  window.gtag = window.gtag || gtag;

  function load(src) { var s = document.createElement('script'); s.async = true; s.src = src; document.head.appendChild(s); }
  var choice = store('elan_consent'); // 'granted' | 'denied' | null

  if (any) {
    /* Consent Mode v2: everything off until the visitor chooses */
    gtag('consent', 'default', { ad_storage: 'denied', analytics_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', wait_for_update: 500 });
    if (choice === 'granted') gtag('consent', 'update', { ad_storage: 'granted', analytics_storage: 'granted', ad_user_data: 'granted', ad_personalization: 'granted' });
    gtag('js', new Date());
    if (S.gtm) { window.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' }); load('https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(S.gtm)); }
    if (S.ga4 || S.googleAds) load('https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(S.ga4 || S.googleAds));
    if (S.ga4) gtag('config', S.ga4, spa ? { send_page_view: false } : {});
    if (S.googleAds) gtag('config', S.googleAds);
  }

  /* Meta Pixel and Clarity load only after consent */
  var metaOn = false;
  function startMarketing() {
    if (S.metaPixel && !metaOn) {
      metaOn = true;
      !function (f, b, e, v, n, t, s) { if (f.fbq) return; n = f.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments); };
        if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0'; n.queue = []; t = b.createElement(e); t.async = !0; t.src = v;
        s = b.getElementsByTagName(e)[0]; s.parentNode.insertBefore(t, s); }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
      window.fbq('init', S.metaPixel); window.fbq('track', 'PageView');
    }
    if (S.clarity && !window.clarity) {
      (function (c, l, a, r, i) { c[a] = c[a] || function () { (c[a].q = c[a].q || []).push(arguments); }; var t = l.createElement(r); t.async = 1; t.src = 'https://www.clarity.ms/tag/' + i; l.head.appendChild(t); })(window, document, 'clarity', 'script', S.clarity);
    }
  }
  if (any && choice === 'granted') startMarketing();

  /* ---- cookie choice banner ---- */
  function banner() {
    if (!any || !S.consentBanner || choice) { if (any && !S.consentBanner && !choice) accept(); return; }
    var b = document.createElement('div'); b.id = 'elan-consent'; b.setAttribute('role', 'region'); b.setAttribute('aria-label', 'Cookie choices');
    b.innerHTML = '<p>We use cookies to see how guests find us and to show relevant ads. <a href="' + (spa ? '#privacy-policy' : (S.privacyUrl || 'privacy-policy.html')) + '">Privacy policy</a></p>' +
      '<div><button type="button" data-c="no">Only necessary</button><button type="button" data-c="yes">Accept all</button></div>';
    document.body.appendChild(b);
    requestAnimationFrame(function () { b.classList.add('show'); });
    b.addEventListener('click', function (e) { var c = e.target.getAttribute('data-c'); if (!c) return; c === 'yes' ? accept() : decline(); b.classList.remove('show'); setTimeout(function () { b.remove(); }, 400); });
  }
  function accept() { choice = 'granted'; store('elan_consent', 'granted'); gtag('consent', 'update', { ad_storage: 'granted', analytics_storage: 'granted', ad_user_data: 'granted', ad_personalization: 'granted' }); startMarketing(); }
  function decline() { choice = 'denied'; store('elan_consent', 'denied'); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', banner); else banner();

  /* ---- one event, sent to every connected tool ---- */
  var META = { generate_lead: 'Lead', phone_click: 'Contact', email_click: 'Contact', view_resort: 'ViewContent' };
  function pageName() { return spa ? (location.hash.slice(1) || 'home') : (location.pathname.split('/').pop() || 'index.html').replace('.html', ''); }
  function track(name, params) {
    params = params || {}; params.page = params.page || pageName();
    var ref = sess('elan_ref'); if (ref) params.lead_source = ref;
    window.dataLayer.push(Object.assign({ event: name }, params));       // for GTM triggers
    if (S.ga4) gtag('event', name, params);
    if (name === 'generate_lead' && S.googleAds && S.googleAdsLead) gtag('event', 'conversion', { send_to: S.googleAds + '/' + S.googleAdsLead });
    if (window.fbq && metaOn) { if (META[name]) window.fbq('track', META[name], params); else window.fbq('trackCustom', name, params); }
  }
  window.elanTrack = track;

  function resortBySlug(slug) {
    var map = window.ELAN_RESORTS || {};
    if (slug && map[slug] && map[slug].name) return map[slug].name;
    var keys = Object.keys(map);
    for (var i = 0; i < keys.length; i++) {
      if (slug && slug.indexOf(keys[i]) >= 0 && map[keys[i]].name) return map[keys[i]].name;
    }
    return '';
  }
  function resortOf(el) {
    var r = spa && el.closest('.route'), n = (r && r.getAttribute('data-route')) || pageName();
    return resortBySlug(n);
  }
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href]'); if (!a) return;
    var h = a.getAttribute('href') || '';
    if (/wa\.me|api\.whatsapp\.com/.test(h)) {
      var ref = sess('elan_ref');
      if (ref && h.indexOf('Ref%3A') < 0 && h.indexOf('text=') > 0) a.setAttribute('href', h + encodeURIComponent('\n\nRef: ' + ref));
      var rName = resortOf(a);
      track('generate_lead', { method: 'whatsapp', resort: rName, button: (a.textContent || '').trim().slice(0, 40) });
      try {
        var ci = document.querySelector('[name="checkIn"]'), co = document.querySelector('[name="checkOut"]');
        var gs = document.querySelector('[name="guests"]'), rm = document.querySelector('[name="rooms"]'), rs = document.querySelector('[name="resort"]');
        var payload = JSON.stringify({
          source: ci ? (document.body.getAttribute('data-page') === 'home' ? 'home_planner' : 'whatsapp_click') : 'whatsapp_click',
          resort: rName || (rs ? rs.value : ''),
          check_in: ci ? ci.value : '',
          check_out: co ? co.value : '',
          guests: gs ? gs.value : '',
          rooms: rm ? rm.value : '',
          page_url: location.pathname,
          lead_source_ref: ref || '',
          message: 'WhatsApp CTA: ' + (a.textContent || '').trim().slice(0, 60)
        });
        if (navigator.sendBeacon) navigator.sendBeacon('api/lead.php', new Blob([payload], { type: 'application/json' }));
      } catch (err) {}
    } else if (a.hasAttribute('download') || /\.pdf($|\?)/.test(h)) track('file_download', { file_name: h.split('/').pop(), resort: resortOf(a) });
    else if (h.indexOf('tel:') === 0) track('phone_click', { resort: resortOf(a) });
    else if (h.indexOf('mailto:') === 0) track('email_click', {});
  }, true);
  document.addEventListener('elan:brochure', function (e) { track('file_download', { file_name: (e.detail && e.detail.file) || 'brochure', resort: (e.detail && e.detail.resort) || '' }); });

  /* page views for the one-page artifact, resort views everywhere */
  function view() {
    var p = pageName();
    if (spa && S.ga4) gtag('event', 'page_view', { page_title: document.title, page_location: location.href });
    if (spa && window.fbq && metaOn) window.fbq('track', 'PageView');
    var rName = resortBySlug(p);
    if (rName) track('view_resort', { resort: rName, content_name: p });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', view); else view();
  if (spa) window.addEventListener('hashchange', function () { setTimeout(view, 0); });
})();
