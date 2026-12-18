/* MNR Computación step-by-step quote wizard */
(function () {
  'use strict';

  var PHONE = (window.MNR_SITE && window.MNR_SITE.wa) || '5493430000000';

  var DEVICES = [
    { key: 'pc', label: 'PC de escritorio', icon: 'monitor' },
    { key: 'notebook', label: 'Notebook', icon: 'laptop' },
    { key: 'phone', label: 'Celular', icon: 'smartphone' },
    { key: 'cameras', label: 'Cámaras', icon: 'cctv' }
  ];

  var PROBLEMS = {
    pc: [
      { label: 'Mantenimiento completo', icon: 'wrench' }, { label: 'Instalación de Windows', icon: 'settings' },
      { label: 'Flasheo de BIOS', icon: 'cpu' }, { label: 'No enciende', icon: 'power' },
      { label: 'Está lenta', icon: 'gauge' }, { label: 'Se reinicia', icon: 'refresh-cw' },
      { label: 'Pantalla azul', icon: 'monitor-x' }, { label: 'Virus', icon: 'shield-alert' },
      { label: 'Quiero mejorarla', icon: 'trending-up' }, { label: 'Otro problema', icon: 'help-circle' }
    ],
    notebook: [
      { label: 'Mantenimiento completo', icon: 'wrench' }, { label: 'Instalación de Windows', icon: 'settings' },
      { label: 'Flasheo de BIOS', icon: 'cpu' }, { label: 'No enciende', icon: 'power' },
      { label: 'Está lenta', icon: 'gauge' }, { label: 'Se reinicia', icon: 'refresh-cw' },
      { label: 'Pantalla azul', icon: 'monitor-x' }, { label: 'Virus', icon: 'shield-alert' },
      { label: 'Quiero mejorarla', icon: 'trending-up' }, { label: 'Otro problema', icon: 'help-circle' }
    ],
    phone: [
      { label: 'No enciende', icon: 'power' }, { label: 'Pantalla rota', icon: 'smartphone' },
      { label: 'No carga', icon: 'battery-charging' }, { label: 'Batería', icon: 'battery-low' },
      { label: 'Software / virus', icon: 'shield-alert' }, { label: 'Otro problema', icon: 'help-circle' }
    ],
    cameras: [
      { label: 'No graban', icon: 'video-off' }, { label: 'Sin acceso remoto', icon: 'wifi-off' },
      { label: 'Instalación nueva', icon: 'plus' }, { label: 'Ampliar sistema', icon: 'layers' },
      { label: 'Otro problema', icon: 'help-circle' }
    ]
  };

  var BRANDS = {
    notebook: ['Lenovo', 'HP', 'Dell', 'Asus', 'Acer', 'Otro'],
    phone: ['Samsung', 'Motorola', 'Apple', 'Xiaomi', 'Otro'],
    // The shop works with EZVIZ and TP-Link Tapo; "Otro" is for customers who
    // already have another brand installed (they type it in a text field).
    cameras: ['EZVIZ', 'TP-Link Tapo', 'Otro']
  };

  var PLACEHOLDERS = {
    pc: 'Ej: Ryzen 5 / Core i5', notebook: 'Ej: IdeaPad 3',
    phone: 'Ej: Galaxy A54', cameras: 'Ej: 4 cámaras exterior'
  };

  // Fallback prices: [min, max, time, optional note]. min === max means a fixed price.
  var PRICES = {
    pc: {
      'Mantenimiento completo': [50000, 50000, '24-48 hs'], 'Instalación de Windows': [40000, 40000, '24 hs'], 'Flasheo de BIOS': [60000, 60000, '48-72 hs'],
      'No enciende': [25000, 45000, '48-72 hs'], 'Está lenta': [20000, 38000, '24-48 hs'], 'Se reinicia': [25000, 42000, '48-72 hs'], 'Pantalla azul': [22000, 40000, '48-72 hs'], 'Virus': [15000, 26000, '24 hs'], 'Quiero mejorarla': [30000, 95000, '48-72 hs']
    },
    notebook: {
      'Mantenimiento completo': [50000, 50000, '24-48 hs'], 'Instalación de Windows': [40000, 40000, '24 hs'], 'Flasheo de BIOS': [60000, 60000, '48-72 hs'],
      'No enciende': [28000, 55000, '48-72 hs'], 'Está lenta': [22000, 40000, '24-48 hs'], 'Se reinicia': [26000, 46000, '48-72 hs'], 'Pantalla azul': [24000, 44000, '48-72 hs'], 'Virus': [15000, 26000, '24 hs'], 'Quiero mejorarla': [32000, 110000, '48-72 hs']
    },
    // Phones: the price comes from the detected tier (see estimate()).
    phone: { 'Software / virus': [12000, 22000, '24 hs'] },
    cameras: { 'No graban': [15000, 32000, '48-72 hs'], 'Sin acceso remoto': [12000, 24000, '24-48 hs'], 'Instalación nueva': [60000, 60000, '3-5 días', '+ materiales'], 'Ampliar sistema': [30000, 95000, '2-4 días'] }
  };

  // Caveats shown with the result, for reasons whose range needs explaining: the
  // real cause changes the quote a lot, so say it before the customer anchors on
  // a number. Keyed by reason label; applies to any device.
  var CAVEATS = {
    'Está lenta': 'Hay que revisar el equipo para confirmar la causa: no es lo mismo que esté lento por temperatura que por un disco dañado, poca memoria o software. El presupuesto final depende de eso.'
  };

  // Phone tiers: labour + part. The low tier is labour plus a cheap part and it
  // goes up from there. The customer never picks the tier: it is detected from
  // the model they type.
  var PHONE_TIERS = {
    'Gama baja/entrada': [40000, 75000, '24-48 hs'],
    'Gama media': [70000, 120000, '24-48 hs'],
    'Gama alta': [110000, 190000, '48-72 hs']
  };

  // Per-device caveats from WordPress. They take priority over CAVEATS.
  var DEVICE_CAVEATS = {};

  /* Prices from WordPress (the "Precios del cotizador" admin page), passed as
     window.MNR_PRICES = { devices: { pc: [{label, icon, min, max, time, note,
     caveat}], …, phone: [{label, icon} without min/max = priced by tier] },
     tiers: { 'Gama media': [min, max, time], … } }.
     If missing (or malformed), the fallback values above stay. */
  (function applyPrices(P) {
    if (!P || !P.devices) return;
    try {
      Object.keys(PROBLEMS).forEach(function (k) {
        var rows = P.devices[k];
        if (!rows || !rows.length) return;
        PROBLEMS[k] = rows.map(function (r) { return { label: r.label, icon: r.icon || 'wrench' }; });
        PROBLEMS[k].push({ label: 'Otro problema', icon: 'help-circle' });
        PRICES[k] = {}; DEVICE_CAVEATS[k] = {};
        rows.forEach(function (r) {
          if (typeof r.min === 'number' && typeof r.max === 'number') {
            PRICES[k][r.label] = r.note ? [r.min, r.max, r.time, r.note] : [r.min, r.max, r.time];
          }
          if (r.caveat) DEVICE_CAVEATS[k][r.label] = r.caveat;
        });
      });
      CAVEATS = {};
      if (P.tiers) Object.keys(PHONE_TIERS).forEach(function (t) { if (P.tiers[t]) PHONE_TIERS[t] = P.tiers[t]; });
    } catch (e) {}
  })(window.MNR_PRICES);
  function caveat(device, problem) { return (DEVICE_CAVEATS[device] && DEVICE_CAVEATS[device][problem]) || CAVEATS[problem] || ''; }

  // Guesses the phone tier from brand + typed model. Only a guide: the final
  // price is confirmed at diagnosis. No model -> base tier.
  function detectTier(brand, model) {
    var m = (model || '').toLowerCase().replace(/[\s\-_]/g, '');
    if (!m) return 'Gama baja/entrada';
    var b = (brand || '').toLowerCase();
    // Infer the brand from the model when it is unclear
    if (!b || b === 'otro') {
      if (/iphone/.test(m)) b = 'apple';
      else if (/redmi|poco|xiaomi|^mi\d/.test(m)) b = 'xiaomi';
      else if (/moto|motorola|^edge/.test(m)) b = 'motorola';
      else if (/galaxy|^a\d|^m\d|^s\d|note|fold|flip/.test(m)) b = 'samsung';
    }
    // High-end markers shared by every brand
    if (/(ultra|fold|flip|promax)/.test(m)) return 'Gama alta';

    // Strip brand words so anchored patterns still match input such as
    // "Galaxy S23" or "Moto E13".
    var mm = m.replace(/(galaxy|motorola|moto|samsung|apple)/g, '');

    if (b === 'apple') {
      if (/iphone(se|[678])|^(se|[678])(plus|s)?$/.test(mm)) return 'Gama media';
      return 'Gama alta';
    }
    if (b === 'samsung') {
      if (/(^s\d|note|fold|flip|ultra|^a[789]\d)/.test(mm)) return 'Gama alta';
      if (/^a[2-6]\d/.test(mm)) return 'Gama media';
      if (/(^a[01]\d?|^m[012]\d?|^j\d)/.test(mm)) return 'Gama baja/entrada';
      return 'Gama media';
    }
    if (b === 'xiaomi') {
      if (/(^mi\d|xiaomi1[2-9]|pocof|^1[2-9])/.test(mm)) return 'Gama alta';
      if (/(note|pocox|pocom|poco)/.test(mm)) return 'Gama media';
      if (/redmi(9|10|11|12|13|a)/.test(mm) || /^redmi\d?[ac]?$/.test(mm)) return 'Gama baja/entrada';
      return 'Gama media';
    }
    if (b === 'motorola') {
      if (/(edge|^g[789]\d|^g8\d)/.test(mm)) return 'Gama alta';
      if (/^g\d/.test(mm)) return 'Gama media';
      if (/(^e\d|^c\d)/.test(mm)) return 'Gama baja/entrada';
      return 'Gama media';
    }
    return 'Gama media'; // unknown brand/model, but something was typed -> mid tier
  }

  // Steps depend on the device: desktop PCs skip "Marca" (they are custom
  // builds with parts from different brands). Step names are shown to users.
  var STEPS_FULL = ['Equipo', 'Motivo', 'Marca', 'Modelo', 'Resultado'];
  var STEPS_PC = ['Equipo', 'Motivo', 'Modelo', 'Resultado'];
  // "Otro problema" cuts the flow short: with no listed reason there is no
  // price to estimate, so asking for brand and model is pointless. It goes
  // straight to messaging the technician on WhatsApp.
  var STEPS_OTHER = ['Equipo', 'Motivo', 'Consulta'];
  var OTHER = 'Otro problema';
  function isOther() { return state.problem === OTHER; }
  // Step 1 always shows the full bar; the flow is only fixed once a device is
  // chosen (PC skips "Marca"). Going back to step 1 shows the full bar again
  // without a reload.
  function activeSteps() {
    if (state.step <= 1) return STEPS_FULL;
    if (isOther()) return STEPS_OTHER;
    return state.device !== 'pc' ? STEPS_FULL : STEPS_PC;
  }
  function total() { return activeSteps().length; }

  var DEVICE_LABELS = { pc: 'PC de escritorio', notebook: 'Notebook', phone: 'Celular', cameras: 'Cámaras' };

  var state = { step: 1, device: '', deviceLabel: '', problem: '', brand: '', brandOther: false, model: '' };

  function esc(s) { return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
  function fmt(n) { return '$' + n.toLocaleString('es-AR'); }
  function estimate() {
    var e, tierLabel = '';
    if (state.device === 'phone') {
      // Reasons with their own price (e.g. "Software / virus"); the rest go by tier.
      if (PRICES.phone && PRICES.phone[state.problem]) {
        e = PRICES.phone[state.problem];
      } else {
        tierLabel = detectTier(state.brand, state.model);
        e = PHONE_TIERS[tierLabel];
      }
    } else {
      var map = PRICES[state.device];
      e = (map && map[state.problem]) || [15000, 45000, '48-72 hs'];
    }
    return { low: fmt(e[0]), high: fmt(e[1]), time: e[2], note: e[3] || '', fixed: e[0] === e[1], tierLabel: tierLabel };
  }

  // Hash and query values are public URLs, so they stay Spanish and map to
  // the internal device keys.
  function deviceFromHash() {
    var h = (location.hash || '').replace('#', '').toLowerCase();
    if (!h) return null;
    var map = { 'reparacion-pc': 'pc', 'pc': 'pc', 'armado': 'pc', 'recuperacion': 'pc', 'insumos': 'pc', 'instalacion-windows': 'pc', 'reparacion-notebook': 'notebook', 'notebook': 'notebook', 'celulares': 'phone', 'celular': 'phone', 'camaras': 'cameras' };
    // Some shortcuts also preselect the reason.
    var problemByHash = { 'instalacion-windows': 'Instalación de Windows' };
    var key = map[h];
    if (!key) return null;
    return { key: key, label: DEVICE_LABELS[key], problem: problemByHash[h] || '' };
  }

  // Normalizes for comparison: lowercase, no accents, no punctuation.
  function norm(t) {
    return String(t || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, ' ').trim();
  }
  // Preselection by query: /cotizar/?equipo=notebook&motivo=lenta
  // "equipo" takes device aliases; "motivo" is matched against the PROBLEMS
  // labels (a fragment is enough: "lenta" -> "Está lenta").
  function preFromQuery() {
    var q;
    try { q = new URLSearchParams(location.search); } catch (e) { return null; }
    var param = norm(q.get('equipo')).replace(/ /g, '-');
    if (!param) return null;
    var alias = { 'pc': 'pc', 'reparacion-pc': 'pc', 'notebook': 'notebook', 'reparacion-notebook': 'notebook', 'celular': 'phone', 'celulares': 'phone', 'camaras': 'cameras', 'camara': 'cameras' };
    var key = alias[param];
    if (!key) return null;
    var wanted = norm(q.get('motivo')), problem = '';
    if (wanted) {
      (PROBLEMS[key] || []).some(function (p) {
        if (norm(p.label).indexOf(wanted) >= 0) { problem = p.label; return true; }
        return false;
      });
    }
    return { key: key, label: DEVICE_LABELS[key], problem: problem };
  }

  // Saved progress: if the customer closes the tab, they resume where they
  // left off. All in try/catch because localStorage can throw in private mode.
  // v2: state keys changed, so progress saved by v1 is ignored.
  var STORE = 'mnr-quote:v2';
  function save() {
    try { localStorage.setItem(STORE, JSON.stringify({ t: Date.now(), s: state })); } catch (e) {}
  }
  function restore() {
    try {
      var d = JSON.parse(localStorage.getItem(STORE) || 'null');
      if (!d || !d.s || !d.s.device || !DEVICE_LABELS[d.s.device]) return false;
      if (Date.now() - d.t > 7 * 24 * 3600 * 1000) return false;      // one week
      ['step', 'device', 'deviceLabel', 'problem', 'brand', 'brandOther', 'model'].forEach(function (k) {
        if (typeof d.s[k] === typeof state[k]) state[k] = d.s[k];
      });
      state.step = Math.max(1, Math.min(total(), state.step));
      return true;
    } catch (e) { return false; }
  }
  function forget() { try { localStorage.removeItem(STORE); } catch (e) {} }

  var lastStep = 0;      // tells which direction to animate the transition
  var moveFocus = false; // focus moves to the heading only on user-driven changes
  function goto(step) { state.step = step; moveFocus = true; render(); }

  /* ---- Building blocks ---- */
  /* Continuous progress bar. The markup is created once and only the width
     and texts are updated afterwards, so progress animates. */
  function updateProgress() {
    var box = document.getElementById('wiz-progress');
    var names = activeSteps(), tot = names.length, step = state.step;
    if (!box.firstChild) {
      box.innerHTML = '<div class="wiz-progress__head"><span class="wiz-progress__step"></span><span class="wiz-progress__title"></span></div>' +
        '<div class="wiz-bar" role="progressbar" aria-label="Avance de la cotización" aria-valuemin="1"><i></i></div>' +
        '<ol class="wiz-progress__labels"></ol>';
    }
    box.querySelector('.wiz-progress__step').textContent = 'Paso ' + step + ' de ' + tot;
    box.querySelector('.wiz-progress__title').textContent = names[step - 1];
    var bar = box.querySelector('.wiz-bar');
    bar.setAttribute('aria-valuemax', tot); bar.setAttribute('aria-valuenow', step);
    bar.setAttribute('aria-valuetext', 'Paso ' + step + ' de ' + tot + ': ' + names[step - 1]);
    bar.firstChild.style.transform = 'scaleX(' + (step / tot) + ')';
    box.querySelector('.wiz-progress__labels').innerHTML = names.map(function (l, i) {
      var n = i + 1;
      return '<li class="' + (n < step ? 'done' : n === step ? 'now' : '') + '"' + (n === step ? ' aria-current="step"' : '') + '>' + l + '</li>';
    }).join('');
  }

  function paneHtml() {
    var s = state;
    var name = activeSteps()[s.step - 1];

    if (name === 'Equipo') {
      var opts = DEVICES.map(function (e) {
        var on = s.device === e.key;
        return '<button type="button" class="wiz-opt wiz-opt--big' + (on ? ' on' : '') + '" aria-pressed="' + on + '" data-device="' + e.key + '">' +
          (on ? '<span class="wiz-opt__check"><i data-lucide="check"></i></span>' : '') +
          '<span class="wiz-opt__ic"><i data-lucide="' + e.icon + '"></i></span>' +
          '<span class="wiz-opt__label">' + e.label + '</span></button>';
      }).join('');
      return '<div class="wiz-pane"><h2 tabindex="-1">Elegí tu equipo o servicio</h2><p>Seleccioná una opción para empezar.</p>' +
        '<div class="wiz-grid">' + opts + '</div></div>';
    }

    if (name === 'Motivo') {
      var problemButtons = (PROBLEMS[s.device] || []).map(function (p) {
        var on = s.problem === p.label;
        return '<button type="button" class="wiz-opt' + (on ? ' on' : '') + '" aria-pressed="' + on + '" data-problem="' + esc(p.label) + '">' +
          (on ? '<span class="wiz-opt__check"><i data-lucide="check"></i></span>' : '') +
          '<span class="wiz-opt__ic"><i data-lucide="' + p.icon + '"></i></span>' +
          '<span class="wiz-opt__label">' + esc(p.label) + '</span></button>';
      }).join('');
      var heading, sub;
      if (s.device === 'phone') { heading = '¿Qué le pasa a tu celular?'; sub = 'Elegí la opción que mejor describa lo que pasa.'; }
      else if (s.device === 'cameras') { heading = '¿Qué necesitás?'; sub = 'Elegí la opción que corresponda.'; }
      else { heading = '¿Qué necesitás para tu ' + (s.deviceLabel || 'equipo').toLowerCase() + '?'; sub = 'Elegí un servicio o el problema que tenés.'; }
      return '<div class="wiz-pane"><h2 tabindex="-1">' + heading + '</h2><p>' + sub + '</p>' +
        '<div class="wiz-grid wiz-grid--rows">' + problemButtons + '</div></div>';
    }

    if (name === 'Marca') {
      var brandButtons = (BRANDS[s.device] || []).map(function (b) {
        var on = s.brandOther ? (b === 'Otro') : (s.brand === b);
        return '<button type="button" class="wiz-opt wiz-opt--brand' + (on ? ' on' : '') + '" aria-pressed="' + on + '" data-brand="' + esc(b) + '">' +
          (on ? '<span class="wiz-opt__check"><i data-lucide="check"></i></span>' : '') +
          '<span class="wiz-opt__label">' + b + '</span></button>';
      }).join('');
      var otherField = s.brandOther
        ? '<label class="wiz-label" for="wiz-brand-other" style="margin-top:18px">Escribí la marca de tu cámara</label>' +
          '<input class="wiz-field" id="wiz-brand-other" type="text" value="' + esc(s.brand) + '" placeholder="Ej: Hikvision, Dahua, Imou…">' +
          '<button type="button" class="wiz-btn" data-next>Continuar <i data-lucide="arrow-right"></i></button>'
        : '';
      var sub = s.device === 'cameras'
        ? 'Trabajamos con EZVIZ y TP-Link Tapo. Si ya tenés otra marca instalada, elegí “Otro”.'
        : 'Nos ayuda a estimar mejor los repuestos.';
      return '<div class="wiz-pane"><h2 tabindex="-1">¿Cuál es la marca?</h2><p>' + sub + '</p>' +
        '<div class="wiz-grid wiz-grid--sm">' + brandButtons + '</div>' + otherField + '</div>';
    }

    if (name === 'Modelo') {
      var ph = PLACEHOLDERS[s.device] || 'Ej: modelo del equipo';
      if (s.device === 'phone') {
        return '<div class="wiz-pane"><h2 tabindex="-1">¿Qué modelo de celular es?</h2>' +
          '<p>Con el modelo detectamos la gama del equipo y ajustamos mejor el precio.</p>' +
          '<label class="wiz-label" for="wiz-model">Modelo del celular</label>' +
          '<input class="wiz-field" id="wiz-model" type="text" value="' + esc(s.model) + '" placeholder="' + esc(ph) + '">' +
          '<button type="button" class="wiz-btn" data-next>Ver mi presupuesto <i data-lucide="arrow-right"></i></button>' +
          '<button type="button" class="wiz-skip" data-skip>No sé el modelo (precio base)</button></div>';
      }
      return '<div class="wiz-pane"><h2 tabindex="-1">¿Qué modelo es?</h2><p>Opcional, pero nos permite afinar el presupuesto.</p>' +
        '<label class="wiz-label" for="wiz-model">Modelo del equipo</label>' +
        '<input class="wiz-field" id="wiz-model" type="text" value="' + esc(s.model) + '" placeholder="' + esc(ph) + '">' +
        '<button type="button" class="wiz-btn" data-next>Ver mi presupuesto <i data-lucide="arrow-right"></i></button>' +
        '<button type="button" class="wiz-skip" data-next>Prefiero no indicarlo</button></div>';
    }

    // "Otro problema": no estimate; close straight to WhatsApp with what we
    // already know prefilled in the message.
    if (name === 'Consulta') {
      var known = [];
      if (s.deviceLabel) known.push(['Equipo', s.deviceLabel]);
      if (s.brand) known.push(['Marca', s.brand]);
      if (s.model.trim()) known.push(['Modelo', s.model.trim()]);
      var chips = known.map(function (r) {
        return '<div class="wiz-known__row"><small>' + r[0] + '</small><b>' + esc(r[1]) + '</b></div>';
      }).join('');
      return '<div class="wiz-pane">' +
        '<h2 tabindex="-1">Contanos qué le pasa</h2>' +
        '<p>Como el problema no está en la lista, preferimos que nos cuentes antes de darte un número. ' +
        'Escribinos por WhatsApp y te respondemos. El diagnóstico y el presupuesto son sin cargo.</p>' +
        (chips ? '<div class="wiz-known">' + chips + '</div>' : '') +
        '<p class="wiz-note"><i data-lucide="info"></i><span>El mensaje ya va armado con estos datos: solo agregá qué le pasa al equipo.</span></p>' +
        '<button type="button" class="wiz-btn wiz-btn--wa" style="margin-top:0" data-wa>' + waSvg(20) + ' Consultar por WhatsApp</button>' +
        '<button type="button" class="wiz-skip" data-restart>Empezar de nuevo</button></div>';
    }

    // Result: big price, time, warranty, editable summary and a single CTA.
    var est = estimate();
    var priceRow = est.fixed
      ? '<b>' + est.low + '</b>' + (est.note ? '<span class="wiz-result__plus">' + esc(est.note) + '</span>' : '')
      : '<b>' + est.low + ' – ' + est.high + '</b>';
    var steps = activeSteps();
    var edit = [['Equipo', s.deviceLabel, 1], ['Motivo', s.problem, 2]];
    if (steps.indexOf('Marca') >= 0) edit.push(['Marca', s.brand || 'Sin indicar', steps.indexOf('Marca') + 1]);
    if (steps.indexOf('Modelo') >= 0) edit.push(['Modelo', s.model.trim() || 'Sin indicar', steps.indexOf('Modelo') + 1]);
    var editRows = edit.map(function (r) {
      return '<div class="wiz-edit__row"><dt>' + r[0] + '</dt><dd>' + esc(r[1]) + '</dd>' +
        '<button type="button" class="wiz-edit__btn" data-goto="' + r[2] + '" aria-label="Cambiar ' + r[0].toLowerCase() + '">Cambiar</button></div>';
    }).join('');
    return '<div class="wiz-pane">' +
      '<h2 tabindex="-1">Tu presupuesto estimado</h2>' +
      '<div class="wiz-result"><div class="wiz-result__price"><small>Precio estimado</small>' +
      '<div class="wiz-result__price-row">' + priceRow + '</div></div>' +
      '<div class="wiz-result__metrics">' +
      '<div class="wiz-metric"><div class="wiz-metric__label">Tiempo estimado</div><b>' + esc(est.time) + '</b></div>' +
      '<div class="wiz-metric"><div class="wiz-metric__label">Garantía</div><b>30 días</b></div>' +
      '<div class="wiz-metric"><div class="wiz-metric__label">Diagnóstico</div><b>Incluido</b></div>' +
      '</div></div>' +
      (est.tierLabel ? '<p class="wiz-note wiz-note--tier"><i data-lucide="smartphone"></i><span>Estimado para <strong>' + est.tierLabel + '</strong>' + (state.model.trim() ? ' (según el modelo).' : ' (precio base sin modelo).') + '</span></p>' : '') +
      (caveat(s.device, s.problem) ? '<div class="wiz-caveat"><i data-lucide="search-check"></i><p>' + esc(caveat(s.device, s.problem)) + '</p></div>' : '') +
      '<p class="wiz-note"><i data-lucide="info"></i><span>Este valor es orientativo y puede variar luego del diagnóstico del equipo.</span></p>' +
      '<div class="wiz-edit"><p class="wiz-edit__t">Esto es lo que vamos a enviar</p><dl>' + editRows + '</dl></div>' +
      '<button type="button" class="wiz-btn wiz-btn--wa" data-wa>' + waSvg(20) + ' Enviar por WhatsApp</button>' +
      '<button type="button" class="wiz-skip" data-restart>Empezar de nuevo</button></div>';
  }

  var summaryNow = '';
  function summaryHtml() {
    var steps = activeSteps();
    var hasBrand = steps.indexOf('Marca') >= 0;
    // The "Otro problema" flow never asks for the model, so the summary leaves
    // it out instead of showing it as pending.
    var hasModel = steps.indexOf('Modelo') >= 0;
    var rows = [
      ['Equipo', state.deviceLabel, !!state.device, false],
      ['Motivo', state.problem, !!state.problem, false]
    ];
    if (hasBrand) rows.push(['Marca', state.brand, !!state.brand, false]);
    if (hasModel) rows.push(['Modelo', state.model, !!state.model, true]);

    var list = rows.map(function (r) {
      var done = r[2];
      var value = r[1] || (r[3] ? 'Pendiente (opcional)' : 'Pendiente');
      return '<div class="quote-summary__row' + (done ? ' is-done' : '') + '"><span class="quote-summary__mark" aria-hidden="true"></span>' +
        '<div><small>' + r[0] + '</small><b>' + esc(value) + '</b></div></div>';
    }).join('');

    var fields = [state.device, state.problem];
    if (hasBrand) fields.push(state.brand);
    if (hasModel) fields.push(state.model);
    var filled = fields.filter(Boolean).length;
    var pct = state.step >= total() ? 100 : Math.round(filled / fields.length * 100);
    summaryNow = filled + ' de ' + fields.length + ' datos';
    return '<h3>Resumen de tu cotización</h3><div class="quote-summary__list">' + list + '</div>' +
      '<div class="quote-summary__rule"></div>' +
      '<div class="quote-summary__pct"><span>Completado</span><b>' + pct + '%</b></div>';
  }

  function waSvg(w) {
    return '<svg viewBox="0 0 24 24" width="' + w + '" height="' + w + '" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12.05 21.785h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.999-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path></svg>';
  }

  function sendWhatsApp() {
    var lines;
    // "Otro problema": there is no estimate to send. Send what we know and
    // leave the message open so the customer types the problem right after it
    // (WhatsApp puts the cursor at the end of the text).
    if (isOther()) {
      lines = ['¡Hola MNR Computación! Tengo un problema que no aparece en el cotizador.', ''];
      if (state.deviceLabel) lines.push('• Equipo: ' + state.deviceLabel);
      if (state.brand) lines.push('• Marca: ' + state.brand);
      if (state.model.trim()) lines.push('• Modelo: ' + state.model.trim());
      lines.push('');
      lines.push('Lo que le pasa es: ');
      window.open('https://wa.me/' + PHONE + '?text=' + encodeURIComponent(lines.join('\n')), '_blank');
      return;
    }

    var est = estimate();
    lines = ['¡Hola MNR Computación! Quiero solicitar un presupuesto.', ''];
    if (state.deviceLabel) lines.push('• Equipo: ' + state.deviceLabel);
    if (state.problem) lines.push('• Motivo: ' + state.problem);
    if (state.brand) lines.push('• Marca: ' + state.brand);
    if (state.model.trim()) lines.push('• Modelo: ' + state.model.trim());
    if (est.tierLabel) lines.push('• Gama estimada: ' + est.tierLabel);
    if (state.device && state.problem) {
      var priceText = est.fixed ? (est.low + (est.note ? ' ' + est.note : '')) : (est.low + ' a ' + est.high);
      lines.push('');
      lines.push('Estimación orientativa: ' + priceText + ' (' + est.time + ')');
    }
    window.open('https://wa.me/' + PHONE + '?text=' + encodeURIComponent(lines.join('\n')), '_blank');
  }

  function render() {
    updateProgress();
    var body = document.getElementById('wiz-body');
    body.innerHTML = paneHtml();
    // Step transition: slides in from the right going forward and from the
    // left going back (CSS disables it under prefers-reduced-motion).
    var pane = body.firstChild;
    if (pane && lastStep && lastStep !== state.step) pane.classList.add(state.step > lastStep ? 'wiz-pane--fwd' : 'wiz-pane--back');
    lastStep = state.step;

    var sum = summaryHtml();
    document.getElementById('wiz-summary').innerHTML = sum;
    var sumM = document.getElementById('wiz-summary-m');
    if (sumM) sumM.innerHTML = sum;
    var nowM = document.getElementById('wiz-summary-m-now');
    if (nowM) nowM.textContent = summaryNow;

    // "Atrás" is always visible; it is disabled on the first step.
    var back = document.getElementById('wiz-back');
    back.disabled = state.step <= 1;
    // On the result, the wizard's own WhatsApp button carries the quote; the floating one would lose it.
    document.documentElement.classList.toggle('wiz-done', state.step === total());

    bind();
    if (window.mnrDrawIcons) window.mnrDrawIcons(0);
    save();
    if (moveFocus) {
      moveFocus = false;
      var h = body.querySelector('h2');
      if (h) { try { h.focus({ preventScroll: true }); } catch (e) { h.focus(); } }
      // On mobile, scroll so the new step starts in view.
      var box = document.querySelector('.wiz-box');
      if (box && box.getBoundingClientRect().top < 0) {
        var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
        try { box.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' }); } catch (e) { box.scrollIntoView(); }
      }
    }
  }

  function bind() {
    document.querySelectorAll('[data-device]').forEach(function (el) {
      el.addEventListener('click', function () {
        var k = el.getAttribute('data-device');
        state.device = k; state.deviceLabel = DEVICE_LABELS[k];
        state.problem = ''; state.brand = ''; state.brandOther = false; goto(2);
      });
    });
    document.querySelectorAll('[data-problem]').forEach(function (el) {
      el.addEventListener('click', function () { state.problem = el.getAttribute('data-problem'); goto(3); });
    });
    document.querySelectorAll('[data-brand]').forEach(function (el) {
      el.addEventListener('click', function () {
        var v = el.getAttribute('data-brand');
        if (v === 'Otro') {
          state.brandOther = true; state.brand = ''; render();
          var f = document.getElementById('wiz-brand-other'); if (f) f.focus();
        }
        else { state.brandOther = false; state.brand = v; goto(state.step + 1); }
      });
    });
    function next() { goto(Math.min(total(), state.step + 1)); }
    var brandOther = document.getElementById('wiz-brand-other');
    if (brandOther) {
      brandOther.addEventListener('input', function () { state.brand = brandOther.value; save(); });
      brandOther.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); next(); } });
    }
    var model = document.getElementById('wiz-model');
    if (model) {
      model.addEventListener('input', function () { state.model = model.value; save(); });
      model.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); next(); } });
    }
    document.querySelectorAll('[data-next]').forEach(function (el) { el.addEventListener('click', next); });
    // "No sé el modelo": clears the model and uses the base price.
    document.querySelectorAll('[data-skip]').forEach(function (el) {
      el.addEventListener('click', function () { state.model = ''; next(); });
    });
    // Editable result summary: each "Cambiar" jumps back to that step.
    document.querySelectorAll('[data-goto]').forEach(function (el) {
      el.addEventListener('click', function () { goto(parseInt(el.getAttribute('data-goto'), 10) || 1); });
    });
    var restart = document.querySelector('[data-restart]');
    if (restart) restart.addEventListener('click', function () {
      state.device = ''; state.deviceLabel = ''; state.problem = ''; state.brand = ''; state.brandOther = false; state.model = '';
      forget(); goto(1);
    });
    document.querySelectorAll('[data-wa]').forEach(function (el) {
      el.addEventListener('click', function (e) { e.preventDefault(); sendWhatsApp(); });
    });
  }

  function init() {
    function applyPre(p) {
      state.device = p.key; state.deviceLabel = p.label; state.brand = ''; state.brandOther = false; state.model = '';
      if (p.problem) { state.problem = p.problem; state.step = 3; }
      else { state.problem = ''; state.step = 2; }
    }
    // The URL (query or hash) wins; otherwise restore saved progress.
    var pre = preFromQuery() || deviceFromHash();
    if (pre) applyPre(pre); else restore();
    var back = document.getElementById('wiz-back');
    if (back) back.addEventListener('click', function () { goto(Math.max(1, state.step - 1)); });
    render();
    window.addEventListener('hashchange', function () {
      var p = deviceFromHash();
      if (p) { applyPre(p); render(); }
    });
    // WhatsApp buttons outside the wizard (help box + final CTA)
    document.querySelectorAll('[data-wa-static]').forEach(function (el) {
      el.addEventListener('click', function (e) { e.preventDefault(); sendWhatsApp(); });
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
