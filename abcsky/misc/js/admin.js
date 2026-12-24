jQuery(function ($) {
  const imgUrl = (base, k) => !k ? '' : /^(https?:)?\/\//.test(k) || k[0] === '/' ? k : base + (/\.(?:jpe?g|png|webp|gif|svg|avif)$/i.test(k) ? k : k + '.webp');
  const esc = s => String(s ?? '').replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
  function pickMedia(cb) {
    const f = wp.media({title: 'Chọn Ảnh', button: {text: 'Dùng Ảnh Này'}, library: {type: 'image'}, multiple: false});
    f.on('select', () => cb(f.state().get('selection').first().toJSON().url));
    f.open();
  }
  function thumb($wrap, base) {
    const v = ($wrap.find('input[type=text]').val() || '').trim();
    $wrap.find('.abcThumb').html(v ? `<img src="${esc(imgUrl(base, v))}" alt="" onerror="this.parentNode.classList.add('bad')">` : '').removeClass('bad');
  }
  document.addEventListener('invalid', e => {
    const panel = e.target.closest('details.abcPanel, .postbox.closed');
    if (!panel) return;
    panel.open = true;
    panel.classList.remove('closed');
  }, true);
  $('.abcImg').each(function () {
    const $w = $(this);
    const base = $w.data('base');
    thumb($w, base);
    $w.on('input change', 'input', () => thumb($w, base));
    $w.on('click', '.abcPick', () => pickMedia(url => { $w.find('input').val(url); thumb($w, base); }));
  });
  $('.abcRep').each(function () {
    const $rep = $(this);
    const cols = $rep.data('cols');
    const base = $rep.data('base');
    const $store = $rep.find('input[type=hidden]').not('.abcKeys');
    let rows = [];
    try { rows = JSON.parse($store.val() || '[]'); } catch { rows = []; }
    const cell = (c, v) => {
      v = v ?? '';
      switch (c.type) {
        case 'textarea': return `<textarea rows="2">${esc(v)}</textarea>`;
        case 'select': return `<select>${(v && !(v in c.options) ? [[v, v]] : []).concat(Object.entries(c.options)).map(([k, l]) => `<option value="${esc(k)}" ${k === v ? 'selected' : ''}>${esc(l)}</option>`).join('')}</select>`;
        case 'image': return `<div class="abcImg abcImgSm"><input type="text" value="${esc(v)}"><button type="button" class="button button-small abcPick">Chọn</button><span class="abcThumb"></span></div>`;
        default: return `<input type="text" value="${esc(v)}">`;
      }
    };
    const rowHtml = r => `<tr data-old="${esc(r[0])}"><td class="abcHandle" title="Kéo Để Đổi Thứ Tự">⋮⋮</td>${cols.map((c, i) => `<td data-type="${c.type}">${cell(c, r[i])}</td>`).join('')}<td class="abcRemove"><button type="button" class="button-link abcDel" title="Xóa Dòng">×</button></td></tr>`;
    const $t = $(`<table class="abcTable"><thead><tr><th></th>${cols.map(c => `<th${c.w ? ` style="width:${c.w}px"` : ''}>${esc(c.label)}</th>`).join('')}<th></th></tr></thead><tbody></tbody></table>`);
    const $tb = $t.find('tbody');
    rows.forEach(r => $tb.append(rowHtml(r)));
    const $add = $('<button type="button" class="button abcAdd">+ Thêm Dòng</button>');
    const $count = $('<span class="abcCount"></span>');
    $rep.append($('<div class="abcScroll"></div>').append($t), $add, $count);
    const save = () => {
      const data = $tb.children('tr').map(function () {
        return [$(this).children('td[data-type]').map(function () {
          return $(this).find('input,textarea,select').first().val();
        }).get()];
      }).get();
      $store.val(JSON.stringify(data));
      $rep.find('.abcKeys').val(JSON.stringify($tb.children('tr').map((i, tr) => tr.dataset.old).get()));
      $count.text(data.length ? `${data.length} Dòng` : 'Chưa Có Dòng Nào');
      $tb.find('.abcImg').each(function () { thumb($(this), base); });
    };
    $tb.sortable({handle: '.abcHandle', axis: 'y', update: save});
    $t.on('input change', save);
    $t.on('click', '.abcDel', function () {
      if (confirm('Xóa Dòng Này?')) { $(this).closest('tr').remove(); save(); }
    });
    $t.on('click', '.abcPick', function () {
      const $w = $(this).closest('.abcImg');
      pickMedia(url => { $w.find('input').val(url); save(); });
    });
    $add.on('click', () => {
      $tb.append(rowHtml([]));
      save();
      $tb.children('tr').last().find('input,textarea').first().trigger('focus');
    });
    save();
  });
});