/* MNR admin: photo/PDF picker, repeaters, icon previews and the price table. */
(function ($) {
  'use strict';

  // ---- Media library picker (photos and PDFs) ----
  $(document).on('click', '.mnr-media__choose', function (e) {
    e.preventDefault();
    var box = $(this).closest('.mnr-media'), type = box.data('type') || 'image';
    var frame = wp.media({
      title: type === 'image' ? 'Elegí una foto' : 'Elegí un archivo PDF',
      button: { text: 'Usar este' },
      library: { type: type },
      multiple: false
    });
    frame.on('select', function () {
      var a = frame.state().get('selection').first().toJSON();
      box.find('input').val(a.id);
      var preview = type === 'image'
        ? '<img src="' + ((a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url) + '" style="max-width:150px;height:auto" alt="">'
        : '<a href="' + a.url + '" target="_blank">' + (a.filename || a.title) + '</a>';
      box.find('.mnr-media__preview').html(preview);
      box.find('.mnr-media__remove').prop('hidden', false);
    });
    frame.open();
  });
  $(document).on('click', '.mnr-media__remove', function (e) {
    e.preventDefault();
    var box = $(this).closest('.mnr-media');
    box.find('input').val('');
    box.find('.mnr-media__preview').empty();
    $(this).prop('hidden', true);
  });

  // ---- Templates: <script type="text/html" id="tmpl-…"> with {{name}} and {{i}} placeholders ----
  function renderTemplate(id, data) {
    var html = $('#tmpl-' + id).html() || '';
    return html.replace(/\{\{(\w+)\}\}/g, function (m, k) { return k in data ? data[k] : m; });
  }
  var nextIndex = 1000;   // new row indexes that cannot collide with existing ones

  // ---- Repeaters (terms of service, a service's FAQs) ----
  $(document).on('click', '.mnr-add', function (e) {
    e.preventDefault();
    var repeater = $(this).closest('.mnr-repeater');
    var row = $(renderTemplate('mnr-' + $(this).data('template'), { name: repeater.data('name'), i: nextIndex++ }));
    $(this).parent().before(row);
    row.find('input,textarea').first().trigger('focus');
  });
  $(document).on('click', '.mnr-remove', function (e) {
    e.preventDefault();
    var row = $(this).closest('.mnr-repeater__row, tr');
    var txt = row.find('input[type=text]').first().val();
    if (txt && !window.confirm('¿Quitar "' + txt + '"?')) return;
    row.remove();
  });
  $(document).on('click', '.mnr-move-up', function (e) {
    e.preventDefault();
    var row = $(this).closest('.mnr-repeater__row, tr'); row.prev('.mnr-repeater__row, tr').before(row);
  });
  $(document).on('click', '.mnr-move-down', function (e) {
    e.preventDefault();
    var row = $(this).closest('.mnr-repeater__row, tr'); row.next('.mnr-repeater__row, tr').after(row);
  });

  // ---- Icons: preview the selected icon ----
  function paintIcon(sel) {
    var n = $(sel).val(), paths = (window.MNR_ADMIN && MNR_ADMIN.icons[n]) || '';
    $(sel).siblings('.mnr-icon__preview').html('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">' + paths + '</svg>');
  }
  $(document).on('change', '.mnr-icon__select', function () { paintIcon(this); });
  $(function () { $('.mnr-icon__select').each(function () { paintIcon(this); }); });

  // ---- Prices ----
  $(document).on('click', '.mnr-add-price', function (e) {
    e.preventDefault();
    var k = $(this).data('device');
    var row = $(renderTemplate('mnr-price-' + k, { i: nextIndex++ }));
    $('.mnr-price-table[data-device="' + k + '"] tbody').append(row);
    row.find('.mnr-icon__select').each(function () { paintIcon(this); });
    row.find('input[type=text]').first().trigger('focus');
  });
  // "Según gama" (priced by tier): min and max are not used, so dim them.
  $(document).on('change', '.mnr-price__tier input', function () {
    $(this).closest('tr').toggleClass('is-tier', this.checked);
  });
  // On blur, format prices with thousands separators (50000 → 50.000).
  $(document).on('blur', '.mnr-price__num input', function () {
    var d = this.value.replace(/\D+/g, '');
    if (d) this.value = Number(d).toLocaleString('es-AR');
  });
  // Flag the row right away when min is greater than max.
  $(document).on('input blur', '.mnr-price__num input', function () {
    var tr = $(this).closest('tr'), ins = tr.find('.mnr-price__num input');
    var a = +ins.eq(0).val().replace(/\D+/g, ''), b = +ins.eq(1).val().replace(/\D+/g, '');
    tr.toggleClass('is-invalid', !!(a && b && a > b));
  });

  // ---- Character counter (Google description) ----
  $('textarea[data-counter]').each(function () {
    var t = $(this), max = +t.data('counter'), c = $('<p class="mnr-counter"></p>').insertAfter(t);
    function update() { var n = t.val().length; c.text(n + ' letras' + (n > max ? ' (Google puede cortarla)' : '')).toggleClass('is-too-long', n > max); }
    t.on('input', update); update();
  });
})(jQuery);
