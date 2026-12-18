/* Works gallery: grid, filters and lightbox.
   WordPress sends the data (the "Trabajos" admin menu) as
   window.MNR_WORKS = { base: uploads URL, photos: [{ w, h, category, title,
   color, src (640 variant), large (lightbox variant), srcset (relative) }] }. */
(function () {
  'use strict';

  var DATA = window.MNR_WORKS || {};
  var BASE = DATA.base || '';
  var photos = DATA.photos || [];
  var grid = document.getElementById('works');
  if (!grid) return;

  var empty = document.getElementById('works-empty');
  var lb = document.getElementById('lb');
  var lbImg = document.getElementById('lb-img');
  var lbTitle = document.getElementById('lb-title');
  var lbCount = document.getElementById('lb-count');

  var visible = [];    // photo indexes shown by the current filter (lightbox order)
  var items = [];      // the grid buttons, already rendered
  var current = -1;
  var lastFocus = null;
  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  function esc(s) {
    return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;')
      .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  /* ---- grid ----
     width/height go in the HTML so the browser reserves the exact height
     before the photo downloads; without them a long gallery jumps around
     while loading. The inline aspect-ratio repeats it because Chrome's audit
     ("Lazy-loaded images should have explicit dimensions") ignores the
     attributes when the CSS sets height:auto, and it flagged all 26 photos. */
  /* While a photo downloads, its slot shows the photo's average color
     (computed by mnr_work_color()). When it arrives it fades in over that color, so
     the load order does not matter: a blank slot never pops into an image.
     The first EAGER photos are already in view on arrival: request them
     right away, together, instead of waiting for lazy loading to find them. */
  var EAGER = 6;

  /* WordPress generates each photo's variants on upload (sizes mnr-240 …
     mnr-1200, see inc/setup.php); the srcset arrives relative to the uploads
     folder (BASE) so the full URL is not repeated for every photo. */
  function url(rel) { return /^https?:/.test(rel) ? rel : BASE + rel; }
  function srcset(d) {
    return (d.srcset || '').split(', ').filter(Boolean).map(function (c) { return url(c); }).join(', ');
  }

  function render() {
    var tmp = document.createElement('div');
    tmp.innerHTML = photos.map(function (d, i) {
      var alt = d.title || 'Trabajo realizado por MNR Computación';
      var loading = i < EAGER
        ? ' loading="eager"' + (i < 3 ? ' fetchpriority="high"' : '')
        : ' loading="lazy"';
      return '<button type="button" class="work" data-i="' + i + '" data-cat="' + d.category + '"' +
        (d.color ? ' style="background:' + d.color + '"' : '') +
        ' aria-label="Ampliar: ' + esc(alt) + '">' +
        '<img class="is-loading" src="' + url(d.src) + '"' +
        ' srcset="' + srcset(d) + '"' +
        ' sizes="(min-width:1240px) 376px, (min-width:961px) 31vw, 46vw"' +
        ' width="' + d.w + '" height="' + d.h + '" style="aspect-ratio:' + d.w + '/' + d.h + '"' +
        loading + ' decoding="async"' +
        ' alt="' + esc(alt) + '"></button>';
    }).join('');
    items = Array.prototype.slice.call(tmp.children);
    items.forEach(function (it) { reveal(it.querySelector('img')); });
  }

  /* ---- columns ----
     Each photo goes into the shortest column, in order: the first row holds
     the first photos in the list and the split stays even. Heights come from
     the aspect ratio already in the data, so nothing needs measuring.
     These are real columns (divs), not CSS columns, so filtering never
     rebalances them on its own in the middle of the animation. */
  var cols = [];
  var mqTwoCols = window.matchMedia('(max-width: 960px)');

  function layout() {
    var n = mqTwoCols.matches ? 2 : 3;
    if (cols.length !== n) {
      grid.textContent = '';
      cols = [];
      for (var c = 0; c < n; c++) {
        var col = document.createElement('div');
        col.className = 'works__col';
        grid.appendChild(col);
        cols.push(col);
      }
    }
    var heights = cols.map(function () { return 0; });
    items.forEach(function (it) {
      if (!it._shown) { cols[0].appendChild(it); return; }  // hidden: position irrelevant
      var d = photos[Number(it.getAttribute('data-i'))];
      var min = 0;
      for (var k = 1; k < n; k++) if (heights[k] < heights[min]) min = k;
      cols[min].appendChild(it);
      heights[min] += d.h / d.w + 0.06;                      // + gap between photos
    });
  }

  function reveal(img) {
    function done() {
      img.removeEventListener('load', done);
      img.removeEventListener('error', done);
      img.classList.remove('is-loading');
    }
    // Already cached (repeat visits): show it without the fade, there was
    // no wait worth animating.
    if (img.complete && img.naturalWidth) {
      img.classList.add('is-instant');
      img.classList.remove('is-loading');
      return;
    }
    img.addEventListener('load', done);
    img.addEventListener('error', done);   // on failure at least the color stays
  }

  /* Filtering uses the same FLIP animation as the home gallery: leaving
     photos fade out, then the remaining ones slide to their new positions
     (First - Last - Invert - Play).

     Hidden with style.display, NOT the `hidden` attribute: the rule
     `.works .work { display: block }` beats [hidden] and the photos stayed
     visible with the attribute set. */
  var timers = [];
  function clearTimers() { timers.forEach(clearTimeout); timers = []; }

  function updateVisible() {
    visible = [];
    items.forEach(function (it) {
      if (it._shown) visible.push(Number(it.getAttribute('data-i')));
    });
    if (empty) empty.hidden = visible.length > 0;
  }

  function filter(cat, animate) {
    clearTimers();

    // FIRST: where each item is now (handles an animation halfway through)
    var before = items.map(function (it) {
      return it.style.display === 'none' ? null : it.getBoundingClientRect();
    });

    items.forEach(function (it) {
      it._shown = cat === 'todos' || it.getAttribute('data-cat') === cat;
    });
    var leaving = items.filter(function (it) { return !it._shown && it.style.display !== 'none'; });
    var entering = items.filter(function (it) { return it._shown && it.style.display === 'none'; });

    if (!animate || reducedMotion.matches) {             // first load or reduced motion
      items.forEach(function (it) {
        it.style.display = it._shown ? '' : 'none';
        it.style.transition = ''; it.style.transform = ''; it.style.opacity = '';
      });
      updateVisible();
      layout();
      return;
    }

    // Leaving items fade out in place
    leaving.forEach(function (it) {
      it.style.transition = 'opacity .3s ease, transform .3s ease';
      it.style.opacity = '0';
      it.style.transform = 'scale(.92)';
    });

    var delay = leaving.length ? 300 : 0;
    timers.push(setTimeout(function () {
      // Clear the transition too: otherwise hidden items keep the fade-out
      // style until they come back in.
      leaving.forEach(function (it) {
        it.style.display = 'none';
        it.style.transition = ''; it.style.transform = ''; it.style.opacity = '';
      });
      entering.forEach(function (it) { it.style.display = ''; it.style.opacity = '0'; it.style.transform = ''; });
      updateVisible();
      layout();

      // no transform applied so the real position can be measured
      items.forEach(function (it) { if (it._shown) { it.style.transition = 'none'; it.style.transform = ''; } });

      // LAST + INVERT: each item starts from where it was.
      // If it changed column or comes from far away it does not travel (it
      // would cross the screen over the others): it fades in in place.
      var far = window.innerHeight * 0.6;
      items.forEach(function (it, i) {
        if (!it._shown) return;
        var now = it.getBoundingClientRect(), f = before[i];
        if (f) {
          var dx = f.left - now.left, dy = f.top - now.top;
          if (Math.abs(dx) > 2 || Math.abs(dy) > far) {
            it.style.opacity = '0';
            it.style.transform = 'scale(.96)';
          } else if (dx || dy) {
            it.style.transform = 'translate(' + dx + 'px,' + dy + 'px)';
          }
        }
      });

      // PLAY
      requestAnimationFrame(function () {
        items.forEach(function (it) {
          if (!it._shown) return;
          it.style.transition = 'transform .5s cubic-bezier(.22,1,.36,1), opacity .5s ease';
          it.style.transform = '';
          it.style.opacity = '1';
        });
      });

      // hand control back to the CSS (hover, etc.)
      timers.push(setTimeout(function () {
        items.forEach(function (it) {
          if (it._shown) { it.style.transition = ''; it.style.transform = ''; it.style.opacity = ''; }
        });
      }, 560));
    }, delay));
  }

  /* ---- lightbox ---- */
  function open(photoIndex) {
    var pos = visible.indexOf(photoIndex);
    if (pos < 0) return;
    current = pos;
    lastFocus = document.activeElement;
    show();
    lb.hidden = false;
    // force a reflow so the transition starts from the initial state
    void lb.offsetWidth;
    lb.classList.add('is-open');
    document.documentElement.classList.add('lb-open');
    document.getElementById('lb-close').focus();
  }

  function close() {
    lb.classList.remove('is-open');
    document.documentElement.classList.remove('lb-open');
    var end = function () { lb.hidden = true; lb.removeEventListener('transitionend', end); };
    lb.addEventListener('transitionend', end);
    setTimeout(end, 300);                       // in case transitionend never fires
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }

  /* The large lightbox photo (1200 px variant) is slow to download,
     especially on phones. So the lightbox is never empty meanwhile:
     1. the grid thumbnail, already in memory, shows instantly and is swapped
        for the large one once it has downloaded and decoded (the swap is
        invisible: same photo, same size);
     2. the large one is requested before the click: on touch/mouse down,
        and on hover on desktop. */
  var ready = {};      // large URL -> downloaded and decoded
  var pending = {};    // large URL -> callbacks to run when ready

  function preload(u, cb) {
    if (ready[u]) { if (cb) cb(); return; }
    if (pending[u]) { if (cb) pending[u].push(cb); return; }
    pending[u] = cb ? [cb] : [];
    var img = new Image();
    var end = function () {
      ready[u] = true;
      var cbs = pending[u]; delete pending[u];
      cbs.forEach(function (f) { f(); });
    };
    img.onload = function () {
      // decode() keeps the thumbnail-to-large swap from stalling the animation
      if (img.decode) img.decode().then(end, end); else end();
    };
    img.onerror = function () { delete pending[u]; };
    img.src = u;
  }

  function preloadItem(btn) {
    if (btn) preload(url(photos[Number(btn.getAttribute('data-i'))].large));
  }

  function show() {
    var i = visible[current];
    var d = photos[i];
    var large = url(d.large);
    lbImg.width = d.w; lbImg.height = d.h;
    if (ready[large]) {
      lbImg.src = large;
    } else {
      var thumb = items[i] && items[i].querySelector('img');
      // no loaded thumbnail (rare: it is the photo just tapped): use the large one directly
      lbImg.src = thumb && thumb.complete && thumb.naturalWidth ? (thumb.currentSrc || thumb.src) : large;
      preload(large, function () {
        // if the user moved to another photo meanwhile, do not overwrite it
        if (visible[current] === i) lbImg.src = large;
      });
    }
    lbImg.alt = d.title || 'Trabajo realizado por MNR Computación';
    lbTitle.textContent = d.title || '';
    lbCount.textContent = (current + 1) + ' / ' + visible.length;
    // preload the next and previous photos so navigating has no wait
    [current + 1, current - 1].forEach(function (p) {
      if (p >= 0 && p < visible.length) preload(url(photos[visible[p]].large));
    });
  }

  function step(delta) {
    if (visible.length < 2) return;
    current = (current + delta + visible.length) % visible.length;
    show();
  }

  /* ---- events ---- */
  grid.addEventListener('click', function (e) {
    var b = e.target.closest('.work');
    if (b) open(Number(b.getAttribute('data-i')));
  });
  // 100–200 ms pass between finger down and release: the large photo
  // starts downloading already. On desktop, also on hover.
  grid.addEventListener('pointerdown', function (e) {
    preloadItem(e.target.closest('.work'));
  }, { passive: true });
  // The mouse has to rest for a moment: sweeping across the grid does not
  // trigger downloads of photos nobody will open.
  var hoverTimer = null;
  grid.addEventListener('mouseover', function (e) {
    var b = e.target.closest('.work');
    clearTimeout(hoverTimer);
    if (b) hoverTimer = setTimeout(function () { preloadItem(b); }, 120);
  });
  grid.addEventListener('mouseleave', function () { clearTimeout(hoverTimer); });

  document.querySelectorAll('.works-filter').forEach(function (b) {
    b.addEventListener('click', function () {
      document.querySelectorAll('.works-filter').forEach(function (o) {
        var on = o === b;
        o.classList.toggle('is-active', on);
        o.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      filter(b.getAttribute('data-cat'), true);
    });
  });

  document.getElementById('lb-close').addEventListener('click', close);
  document.getElementById('lb-prev').addEventListener('click', function () { step(-1); });
  document.getElementById('lb-next').addEventListener('click', function () { step(1); });
  lb.addEventListener('click', function (e) {
    if (e.target === lb || e.target.classList.contains('lb__figure')) close();
  });

  document.addEventListener('keydown', function (e) {
    if (lb.hidden) return;
    if (e.key === 'Escape') { close(); }
    else if (e.key === 'ArrowRight') { step(1); }
    else if (e.key === 'ArrowLeft') { step(-1); }
    else if (e.key === 'Tab') {                  // keep focus inside the lightbox
      var f = lb.querySelectorAll('button');
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  // Swipe to change photo on phones
  var x0 = null, y0 = null;
  lb.addEventListener('touchstart', function (e) {
    x0 = e.touches[0].clientX; y0 = e.touches[0].clientY;
  }, { passive: true });
  lb.addEventListener('touchend', function (e) {
    if (x0 === null) return;
    var dx = e.changedTouches[0].clientX - x0;
    var dy = e.changedTouches[0].clientY - y0;
    // only clearly horizontal gestures, so vertical scrolling is not hijacked
    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) step(dx < 0 ? 1 : -1);
    x0 = y0 = null;
  }, { passive: true });

  render();
  filter('todos', false);
  // 3 <-> 2 columns when the phone rotates or the window shrinks
  var onChange = function () { layout(); };
  if (mqTwoCols.addEventListener) mqTwoCols.addEventListener('change', onChange);
  else if (mqTwoCols.addListener) mqTwoCols.addListener(onChange);
  if (window.mnrDrawIcons) window.mnrDrawIcons(0);
})();
