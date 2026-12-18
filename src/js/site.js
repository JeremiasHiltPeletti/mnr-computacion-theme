/* Site-wide interactions for MNR Computación */
(function () {
  'use strict';

  // Data passed from WordPress (MNR settings): WhatsApp number, opening hours and
  // service terms. The defaults below apply when something is missing.
  var CFG = window.MNR_SITE || {};
  var WA = CFG.wa || '5493430000000';

  // Static icons are already inline SVG in the HTML; icons inserted at runtime
  // (wizard / service detail) are drawn by js/icons.js.

  // Mobile menu
  // The phone status bar (theme-color) follows the header: white when the header
  // is white (scrolled or menu open), navy over the hero. Otherwise iPhone shows
  // a strip of a different colour at the top.
  function syncTheme() {
    var meta = document.querySelector('meta[name="theme-color"]');
    var header = document.querySelector('.site-header');
    if (!meta) return;
    var white = (header && header.classList.contains('is-scrolled')) ||
      document.documentElement.classList.contains('menu-open');
    meta.setAttribute('content', white ? '#ffffff' : '#0a1238');
  }

  function initMenu() {
    var menu = document.querySelector('[data-mobile-menu]');
    var header = document.querySelector('.site-header');
    if (!menu || !header) return;
    var toggles = document.querySelectorAll('[data-menu-toggle]');
    var isOpen = false;
    // While closed, the menu links must not be focusable or announced.
    function setInert(on) { if ('inert' in menu) menu.inert = on; else menu.setAttribute('aria-hidden', on ? 'true' : 'false'); }
    function setOpen(open) {
      isOpen = open;
      menu.classList.toggle('open', open);
      setInert(!open);
      toggles.forEach(function (b) {
        b.setAttribute('aria-expanded', open ? 'true' : 'false');
        b.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
      });
      // Lock body scroll while the menu is open (class on <html>).
      document.documentElement.classList.toggle('menu-open', open);
      syncTheme();
    }
    setInert(true);
    toggles.forEach(function (b) {
      b.setAttribute('aria-expanded', 'false');
      b.addEventListener('click', function () { setOpen(!isOpen); });
    });
    menu.addEventListener('click', function (e) { if (e.target.closest('a')) setOpen(false); });
    // Focus trap: Tab cycles between the toggle and the panel links.
    function focusables() {
      var list = [];
      toggles.forEach(function (b) { if (b.offsetParent !== null) list.push(b); });
      menu.querySelectorAll('a[href], button:not([disabled])').forEach(function (el) { list.push(el); });
      return list;
    }
    document.addEventListener('keydown', function (e) {
      if (!isOpen) return;
      if (e.key === 'Escape') { setOpen(false); if (toggles[0]) toggles[0].focus(); return; }
      if (e.key !== 'Tab') return;
      var f = focusables(); if (!f.length) return;
      var first = f[0], last = f[f.length - 1], a = document.activeElement;
      if (f.indexOf(a) < 0) { e.preventDefault(); first.focus(); }
      else if (e.shiftKey && a === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && a === last) { e.preventDefault(); first.focus(); }
    });
    // Close the menu if the viewport grows to desktop while it is open.
    var mq = window.matchMedia('(min-width: 1024px)');
    var onMq = function () { if (mq.matches && isOpen) setOpen(false); };
    if (mq.addEventListener) mq.addEventListener('change', onMq); else if (mq.addListener) mq.addListener(onMq);
  }

  // Touch screens with the full nav have no hover, so tapping "Servicios" opens
  // the dropdown (whose first item is "Todos los servicios") instead of navigating.
  function initTouchDropdown() {
    var dd = document.querySelector('.nav__dd');
    if (!dd) return;
    var link = dd.querySelector('a');
    var touch = window.matchMedia('(hover: none)');
    function setOpen(open) {
      dd.classList.toggle('is-open', open);
      if (touch.matches) link.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    link.addEventListener('click', function (e) {
      if (!touch.matches) return;
      e.preventDefault();
      setOpen(!dd.classList.contains('is-open'));
    });
    document.addEventListener('click', function (e) {
      if (!dd.contains(e.target)) setOpen(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && dd.classList.contains('is-open')) { setOpen(false); link.focus(); }
    });
    // Coming back via "back" must not show the dropdown still open.
    window.addEventListener('pageshow', function () { setOpen(false); });
  }

  // The floating WhatsApp button hides while another WhatsApp link is in view.
  function initFab() {
    var fab = document.querySelector('.wa-fab');
    if (!fab) return;
    // The initial state is applied without transition (no-anim class in the HTML);
    // otherwise the fade runs during load and Lighthouse flags it as an animation.
    function enableAnim() {
      requestAnimationFrame(function () {
        requestAnimationFrame(function () { fab.classList.remove('no-anim'); });
      });
    }
    var zones = document.querySelectorAll('[data-fab-hide]');
    // Starts hidden (is-hidden in the HTML, so it does not flash when reloading
    // over a zone where it does not belong). With no hiding zones, show it.
    if (!zones.length || !('IntersectionObserver' in window)) {
      fab.classList.remove('is-hidden'); enableAnim(); return;
    }
    var visible = 0, first = true;
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting && !e.target._fabIn) { e.target._fabIn = true; visible++; }
        if (!e.isIntersecting && e.target._fabIn) { e.target._fabIn = false; visible--; }
      });
      fab.classList.toggle('is-hidden', visible > 0);
      if (first) { first = false; enableAnim(); }
    });
    zones.forEach(function (z) { io.observe(z); });
  }

  /* Opening hours ---------------------------------------------------------------
     Drive the open/closed status and today's highlight. The hours come from the
     theme settings (MNR_SITE.hours); the table below is only a fallback.
     Index = weekday (0 Sunday); [open, close] in decimal hours. */
  var HOURS = CFG.hours || [null, [16, 21], [9, 15], [16, 21], [9, 15], [16, 21], [12, 15]];
  // 21 → "21"; 9.5 → "9:30"
  function formatTime(h) { var m = Math.round((h % 1) * 60); return Math.floor(h) + (m ? ':' + (m < 10 ? '0' : '') + m : ''); }
  var DAYS = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
  // Use the shop's local time (Paraná), not the visitor's device time.
  function localNow() {
    try { return new Date(new Date().toLocaleString('en-US', { timeZone: 'America/Argentina/Cordoba' })); }
    catch (e) { return new Date(); }
  }
  function openStatus() {
    var d = localNow(), day = d.getDay(), h = HOURS[day], t = d.getHours() + d.getMinutes() / 60;
    if (h && t >= h[0] && t < h[1]) return { open: true, text: 'Abierto ahora · cierra ' + formatTime(h[1]) + ' h', day: day };
    if (h && t < h[0]) return { open: false, text: 'Cerrado · abre hoy ' + formatTime(h[0]) + ' h', day: day };
    for (var i = 1; i <= 7; i++) {
      var n = (day + i) % 7;
      if (HOURS[n]) return { open: false, text: 'Cerrado · abre ' + (i === 1 ? 'mañana' : 'el ' + DAYS[n]) + ' ' + formatTime(HOURS[n][0]) + ' h', day: day };
    }
    return { open: false, text: 'Cerrado', day: day };
  }
  // Without JS the generic text from the HTML stays.
  function initToday() {
    var s = openStatus();
    document.querySelectorAll('[data-status]').forEach(function (el) {
      el.classList.add(s.open ? 'is-open' : 'is-closed');
      var t = el.querySelector('[data-status-text]');
      if (t) t.textContent = s.text;
    });
    // Highlight today's row in the hours tables (data-days="1,3,5").
    document.querySelectorAll('[data-days]').forEach(function (row) {
      if ((',' + row.getAttribute('data-days') + ',').indexOf(',' + s.day + ',') >= 0) {
        row.classList.add('is-today');
        var m = row.querySelector('[data-today-mark]');
        if (m) m.hidden = false;
      }
    });
  }

  /* Pending data ----------------------------------------------------------------
     Elements with data-pending contain a {{PLACEHOLDER}} the owner still has to
     fill in. While the placeholder is there the element stays hidden, so the
     site can go live without showing empty data. */
  function initPending() {
    document.querySelectorAll('[data-pending]').forEach(function (el) {
      var txt = el.textContent + ' ' + (el.getAttribute('href') || '');
      if (/\{\{|%7B%7B/i.test(txt)) el.hidden = true;
    });
  }

  /* Counters ---------------------------------------------------------------------
     The scroll reveal ([data-rv]) was removed: all content is visible on load.
     The [data-count] animation stays in case an animated figure is used again. */
  function initMotion() {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var nums = document.querySelectorAll('[data-count]');
    if (reduce || !nums.length || !('IntersectionObserver' in window)) return;

    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        cio.unobserve(e.target);
        var el = e.target, to = parseInt(el.getAttribute('data-count'), 10) || 0, t0 = null, dur = 900;
        if (to < 5) return;
        function step(ts) {
          if (!t0) t0 = ts;
          var p = Math.min(1, (ts - t0) / dur), v = Math.round(to * (1 - Math.pow(1 - p, 3)));
          el.textContent = v;
          if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      });
    }, { threshold: 0.6 });
    nums.forEach(function (el) { cio.observe(el); });
  }

  /* Before/after slider -----------------------------------------------------------
     An invisible <input type="range"> covers the photo: drag with finger or
     mouse, or use the arrow keys. */
  function initCompare() {
    document.querySelectorAll('[data-cmp]').forEach(function (box) {
      var r = box.querySelector('input[type="range"]');
      if (!r) return;
      function set() {
        box.style.setProperty('--pos', r.value + '%');
        r.setAttribute('aria-valuetext', r.value + '% antes, ' + (100 - r.value) + '% después');
      }
      r.addEventListener('input', set);
      set();
    });
  }

  // Immersive header: transparent over the hero, solid once scrolled.
  // Instead of reading window.scrollY on every scroll (and on init, right after
  // touching classes, which forced a reflow), an IntersectionObserver watches a
  // 24px sentinel at the top of the page: when it leaves the view the header turns
  // solid. Same threshold as before (scrollY > 24), with no layout reads in JS.
  function initHeader() {
    var header = document.querySelector('.site-header');
    if (!header) return;
    var solid = null;
    var key = 'mnr-hdr:' + location.pathname;
    function apply(s) {
      if (s === solid) return;
      solid = s;
      header.classList.toggle('is-scrolled', s);
      syncTheme();
      // Read by the inline header script so a reload paints the right state.
      try { sessionStorage.setItem(key, s ? '1' : '0'); } catch (e) {}
    }
    // The initial state is applied without animation: the transition is for scrolling only.
    function settle() {
      requestAnimationFrame(function () {
        requestAnimationFrame(function () { header.classList.remove('no-anim'); });
      });
    }
    // If it started solid after a reload, the browser restores scroll only once the
    // page is tall enough (it may report 0 until load): apply nothing until then,
    // so it does not flicker transparent.
    var ready = !header.classList.contains('is-scrolled') || document.readyState === 'complete';
    if (header.classList.contains('is-scrolled')) solid = true;
    else header.classList.add('no-anim');
    var last = null;

    if (!('IntersectionObserver' in window)) {
      var onScroll = function () { apply(window.scrollY > 24); };
      window.addEventListener('scroll', onScroll, { passive: true });
      window.addEventListener('load', function () { onScroll(); settle(); });
      syncTheme();
      return;
    }
    var sentinel = document.createElement('div');
    sentinel.setAttribute('aria-hidden', 'true');
    sentinel.style.cssText = 'position:absolute;top:0;left:0;width:1px;height:25px;pointer-events:none;visibility:hidden';
    document.body.insertBefore(sentinel, document.body.firstChild);
    var first = true;
    new IntersectionObserver(function (entries) {
      last = !entries[entries.length - 1].isIntersecting;
      if (!ready) return;
      apply(last);
      if (first) { first = false; settle(); }
    }).observe(sentinel);
    if (!ready) {
      window.addEventListener('load', function () {
        requestAnimationFrame(function () {
          ready = true;
          if (last !== null) apply(last);
          first = false; settle();
        });
      });
    }
    syncTheme();
  }

  // --hdr (used by .hero/.page-hero to slide under the header with a negative
  // margin-top) must equal the real header height, which depends on font, logo,
  // etc. If it is smaller, a strip of the body background shows between the
  // transparent header and the hero. ResizeObserver measures it and follows any
  // change (font load, resize, zoom).
  function initHeaderHeight() {
    var header = document.querySelector('.site-header');
    if (!header || !('ResizeObserver' in window)) return;
    // offsetHeight includes the bottom border (contentRect does not), so anchors
    // land just below the header instead of 1px under it.
    var ro = new ResizeObserver(function () {
      var h = header.offsetHeight;
      document.documentElement.style.setProperty('--hdr', h + 'px');
    });
    ro.observe(header);
  }

  /* Service terms ---------------------------------------------------------------
     The same terms the customer signs on the service order when leaving a device.
     "Recepción del equipo" goes last: it says the customer accepts the terms
     above, so they must read those first. The terms come from the theme settings
     (MNR_SITE.terms); the list below is only a fallback. Titles are for skimming;
     each text is the service order wording, unchanged. */
  function esc(t) { return String(t).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
  var TERMS = CFG.terms || [
    ['Trabajos adicionales',
     'Si durante la revisión o reparación se detectaran fallas adicionales o trabajos no contemplados inicialmente, MNR Computación informará al cliente el trabajo a realizar y su costo antes de efectuarlo, requiriendo su autorización.'],
    ['Retiro del equipo',
     'Una vez notificado el cliente de que el equipo se encuentra disponible para su retiro, contará con un plazo de 30 días corridos para retirarlo. Transcurrido dicho plazo, podrá aplicarse un arancel diario en concepto de almacenaje. Pasados 60 días corridos desde la notificación, sin que el equipo haya sido retirado ni el cliente haya establecido comunicación con MNR Computación, la situación podrá ser considerada como abandono del equipo, de conformidad con la normativa vigente.'],
    ['Garantía',
     'Los trabajos realizados cuentan con una garantía de 30 días corridos desde la entrega del equipo, aplicable exclusivamente a la reparación efectuada. La garantía no comprende daños ocasionados por golpes, humedad, manipulación por terceros, mal uso, fallas de otros componentes ni problemas que no guarden relación con el trabajo realizado.'],
    ['Recepción del equipo',
     'El cliente declara entregar el equipo en las condiciones detalladas en esta Orden de Servicio y acepta las condiciones aquí indicadas y los trabajos que posteriormente autorice.']
  ];

  /* Background scroll lock --------------------------------------------------------
     overflow:hidden stops the mouse wheel but not touch scrolling. Pinning the body
     (position:fixed at the current offset) works in every browser; on release it
     returns to exactly the same position. */
  var lockedScroll = null;
  function lockPage(on) {
    var b = document.body, html = document.documentElement;
    if (on && lockedScroll === null) {
      lockedScroll = window.scrollY;
      b.style.position = 'fixed'; b.style.top = -lockedScroll + 'px';
      b.style.left = '0'; b.style.right = '0'; b.style.width = '100%';
    } else if (!on && lockedScroll !== null) {
      var y = lockedScroll; lockedScroll = null;
      b.style.position = b.style.top = b.style.left = b.style.right = b.style.width = '';
      var smooth = html.classList.contains('smooth');
      if (smooth) html.classList.remove('smooth');   // jump back without animation
      window.scrollTo(0, y);
      if (smooth) html.classList.add('smooth');
    }
  }

  function initTerms() {
    var links = document.querySelectorAll('[data-terms]');
    if (!links.length || typeof HTMLDialogElement !== 'function') return;
    var dlg = null, lastFocus = null;

    function build() {
      dlg = document.createElement('dialog');
      dlg.className = 'terms';
      dlg.id = 'condiciones'; // Spanish: public URL hash (#condiciones).
      dlg.setAttribute('aria-labelledby', 'terms-title');
      dlg.innerHTML =
        '<button type="button" class="terms__close" aria-label="Cerrar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button>' +
        '<div class="terms__body">' +
          '<span class="eyebrow">Orden de servicio</span>' +
          // autofocus on the title: on open, focus goes to the dialog and not the X
          // (mobile browsers drew a focus ring around the X).
          '<h2 id="terms-title" tabindex="-1" autofocus>Condiciones de servicio</h2>' +
          '<p class="terms__lead">Al dejar tu equipo en MNR Computación firmás una orden de servicio con estas condiciones. Te las mostramos antes para que sepas cómo trabajamos.</p>' +
          '<ol class="terms__list">' + TERMS.map(function (c, i) {
            return '<li><span class="terms__num" aria-hidden="true">' + (i + 1) + '</span><div><h3>' + esc(c[0]) + '</h3><p>' + esc(c[1]) + '</p></div></li>';
          }).join('') + '</ol>' +
        '</div>' +
        '<div class="terms__foot">' +
          '<p class="terms__note">¿Tenés dudas? <a href="https://wa.me/' + WA + '?text=%C2%A1Hola%20MNR%20Computaci%C3%B3n!%20Tengo%20una%20consulta%20sobre%20las%20condiciones%20de%20servicio." target="_blank" rel="noopener">Consultanos</a> antes de dejar tu equipo.</p>' +
          '<button type="button" class="btn btn--primary" data-terms-close>Entendido</button>' +
        '</div>';
      document.body.appendChild(dlg);

      dlg.querySelector('.terms__close').addEventListener('click', close);
      dlg.querySelector('[data-terms-close]').addEventListener('click', close);
      // Esc: the browser closes it instantly; intercept it to animate.
      dlg.addEventListener('cancel', function (e) { e.preventDefault(); close(); });
      // Click on the backdrop (outside the sheet).
      dlg.addEventListener('click', function (e) {
        if (e.target !== dlg) return;
        var r = dlg.getBoundingClientRect();
        if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) close();
      });
    }

    function open() {
      if (!dlg) build();
      if (dlg.open) return;
      lastFocus = document.activeElement;
      lockPage(true);
      dlg.showModal();
      document.documentElement.classList.add('terms-open');
      dlg.querySelector('.terms__body').scrollTop = 0;
      void dlg.offsetWidth;                 // start the transition from the initial state
      dlg.classList.add('is-open');
    }

    function close() {
      if (!dlg || !dlg.open) return;
      dlg.classList.remove('is-open');
      document.documentElement.classList.remove('terms-open');
      setTimeout(function () {
        dlg.close();
        lockPage(false);
        if (lastFocus && lastFocus.focus && document.contains(lastFocus)) lastFocus.focus({ preventScroll: true });
      }, 200);
      if (location.hash === '#condiciones') history.replaceState(null, '', location.pathname + location.search);
    }

    links.forEach(function (a) {
      a.addEventListener('click', function (e) { e.preventDefault(); open(); });
    });
    // Direct link: any URL ending in #condiciones opens the dialog on load.
    if (location.hash === '#condiciones') open();
  }

  /* Contact map: the static facade image is swapped for the Google map only when
     someone asks for it, so the page does not load ~500 KB of Google Maps on
     every visit. */
  function initMap() {
    var frame = document.querySelector('[data-map]');
    if (!frame) return;
    var button = frame.querySelector('button');
    if (!button) return;
    button.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = frame.getAttribute('data-map');
      f.title = frame.getAttribute('data-map-title') || 'Mapa';
      f.referrerPolicy = 'no-referrer-when-downgrade';
      f.setAttribute('allowfullscreen', '');
      frame.textContent = '';
      frame.appendChild(f);
      f.focus();
    });
  }

  /* Short contact form ------------------------------------------------------------
     Sends nothing to a server: it builds the message and opens WhatsApp. Validates
     on blur (not while typing) and, on submit, focuses the first invalid field. */
  function initContactForm() {
    var form = document.getElementById('cform');
    if (!form) return;
    var fields = Array.prototype.slice.call(form.querySelectorAll('input, select, textarea'));
    function check(f) {
      var ok = f.value.trim().length >= (f.tagName === 'TEXTAREA' ? 4 : 1);
      var err = document.getElementById(f.id + '-e');
      f.setAttribute('aria-invalid', ok ? 'false' : 'true');
      f.closest('.field').classList.toggle('has-error', !ok);
      if (err) err.hidden = ok;
      return ok;
    }
    fields.forEach(function (f) {
      f.addEventListener('blur', function () { check(f); });
      f.addEventListener('input', function () { if (f.getAttribute('aria-invalid') === 'true') check(f); });
    });
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var bad = fields.filter(function (f) { return !check(f); });
      if (bad.length) { bad[0].focus(); return; }
      var v = function (id) { return document.getElementById(id).value.trim(); };
      var msg = ['¡Hola MNR Computación! Soy ' + v('cf-name') + '.', '', '• Equipo o servicio: ' + v('cf-device'), '• Qué necesito: ' + v('cf-problem')].join('\n');
      window.open('https://wa.me/' + WA + '?text=' + encodeURIComponent(msg), '_blank', 'noopener');
    });
  }


  /* FAQ: animated open and close -----------------------------------------------------
     The CSS animation (::details-content) is not yet in Safari or iPhone Chrome,
     so it is done here for everyone. Without JS or with reduced motion, native
     <details> remain. Listens on the document so it also covers FAQs inserted
     by other scripts. */
  function initFaqAnim() {
    if (!('animate' in Element.prototype)) return;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    var EASE = 'cubic-bezier(.2, .8, .2, 1)';
    function body(d) { return d.querySelector('.faq-a'); }
    function run(d, opening) {
      var el = body(d); if (!el) { d.open = opening; return; }
      // Closed: start from 0 (Chrome reports the content height even when hidden).
      // Mid-animation: start from where it is.
      var from = !d.open ? 0 : (d._anim ? el.getBoundingClientRect().height : el.scrollHeight);
      if (d._anim) { d._anim.oncancel = null; d._anim.cancel(); }
      if (opening) d.open = true;
      var to = opening ? el.scrollHeight : 0;
      el.style.overflow = 'hidden';
      d.classList.toggle('is-closing', !opening);
      var a = el.animate(
        [{ height: from + 'px', opacity: opening ? (from ? 1 : 0) : 1 }, { height: to + 'px', opacity: opening ? 1 : 0 }],
        { duration: opening ? 280 : 220, easing: EASE }
      );
      d._anim = a;
      a.onfinish = function () {
        d._anim = null; el.style.overflow = ''; d.classList.remove('is-closing');
        if (!opening) d.open = false;
      };
      a.oncancel = function () { el.style.overflow = ''; };
    }
    document.addEventListener('click', function (e) {
      var sum = e.target.closest && e.target.closest('summary.faq-q');
      if (!sum || reduce.matches) return;
      var d = sum.parentElement;
      if (!d || d.tagName !== 'DETAILS') return;
      e.preventDefault();
      // The native name attribute (one open at a time) snaps the others shut:
      // move it to data-name and handle it here, animated.
      if (d.hasAttribute('name')) { d.dataset.name = d.getAttribute('name'); d.removeAttribute('name'); }
      var opening = !d.open || d.classList.contains('is-closing');
      if (opening && d.dataset.name) {
        document.querySelectorAll('details.faq-item').forEach(function (o) {
          if (o === d) return;
          var n = o.getAttribute('name') || o.dataset.name;
          if (n !== d.dataset.name) return;
          if (o.hasAttribute('name')) { o.dataset.name = n; o.removeAttribute('name'); }
          if (o.open && !o.classList.contains('is-closing')) run(o, false);
        });
      }
      run(d, opening);
    });
  }


  /* Home works: balanced masonry ------------------------------------------------
     With CSS columns the portrait photos bunched on one side, leaving a big gap on
     the other. Try every possible split (there are 8 photos) and keep the one with
     the most even columns, without changing photo order within each column. */
  function initHomeWorks() {
    var grid = document.querySelector('.works--home');
    if (!grid) return;
    var items = Array.prototype.slice.call(grid.querySelectorAll('.work'));
    if (items.length < 3 || items.length > 10) return;
    var ratios = items.map(function (a) {
      var img = a.querySelector('img');
      var w = +img.getAttribute('width') || 1, h = +img.getAttribute('height') || 1;
      return h / w + 0.05;   // + the gap between photos
    });
    var mq = window.matchMedia('(min-width: 768px)');
    var current = 0;

    function best(n) {
      var total = Math.pow(n, items.length), pick = null, bestScore = Infinity;
      for (var code = 0; code < total; code++) {
        var c = code, h = [], used = [];
        for (var k = 0; k < n; k++) { h.push(0); used.push(0); }
        var assign = [];
        for (var i = 0; i < items.length; i++) { var col = c % n; c = (c - col) / n; assign.push(col); h[col] += ratios[i]; used[col]++; }
        if (used.some(function (u) { return !u; })) continue;
        var max = Math.max.apply(null, h), min = Math.min.apply(null, h);
        // Even columns first; on a tie, keep the first photos at the top.
        var score = (max - min) * 1000;
        for (var t = 0; t < items.length; t++) score += assign[t] * 0.0001 * (items.length - t);
        if (score < bestScore) { bestScore = score; pick = assign; }
      }
      return pick;
    }
    function layout() {
      var n = mq.matches ? 4 : 2;
      if (n === current) return;
      current = n;
      var assign = best(n);
      grid.textContent = '';
      var cols = [];
      for (var k = 0; k < n; k++) { var d = document.createElement('div'); d.className = 'works__col'; grid.appendChild(d); cols.push(d); }
      items.forEach(function (it, i) { cols[assign[i]].appendChild(it); });
      grid.classList.add('works--js');
    }
    layout();
    if (mq.addEventListener) mq.addEventListener('change', layout); else mq.addListener(layout);
  }

  function init() {
    initHeader();
    initHeaderHeight();
    initMenu();
    initTouchDropdown();
    initFab();
    initToday();
    initPending();
    initMotion();
    initCompare();
    initContactForm();
    initMap();
    initTerms();
    initFaqAnim();
    initHomeWorks();
    // Enable smooth scrolling only after load, so loading and scroll restoration
    // between pages are not animated.
    window.addEventListener('load', function () { document.documentElement.classList.add('smooth'); });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
