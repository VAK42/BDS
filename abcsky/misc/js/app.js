const $ = (s, root = document) => root.querySelector(s);
const $$ = (s, root = document) => [...root.querySelectorAll(s)];
const on = (el, type, fn, opts) => el && el.addEventListener(type, fn, opts);
const esc = s => String(s ?? '').replace(/[&<>"]/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]));
const fmt = (n, dec = 0) => n.toLocaleString('vi-VN', {maximumFractionDigits: dec});
const plain = s => s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/gi, 'd').toLowerCase().trim();
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
const store = {
  get(k) {
    try {
      return localStorage.getItem(k);
    } catch {
      return null;
    }
  },
  set(k, v) {
    try {
      localStorage.setItem(k, v);
    } catch {}
  },
};
const toast = msg => {
  const el = $('#toast');
  el.textContent = msg;
  el.classList.add('show');
  clearTimeout(toast.timer);
  toast.timer = setTimeout(() => el.classList.remove('show'), 4500);
};
const setupHeader = () => {
  const hdr = $('#hdr');
  const topBtn = $('#dockTop');
  const overDark = hdr.classList.contains('overDark');
  let queued = false;
  const sync = () => {
    queued = false;
    if (overDark) hdr.classList.toggle('solid', scrollY > 40);
    topBtn.classList.toggle('show', scrollY > 400);
  };
  on(window, 'scroll', () => {
    if (!queued) requestAnimationFrame(sync);
    queued = true;
  }, {passive: true});
  on(topBtn, 'click', () => scrollTo({top: 0}));
  requestAnimationFrame(sync);
};
const setupDrops = () => {
  const drops = $$('[data-drop]');
  const toggle = (d, open) => {
    d.classList.toggle('open', open);
    $('[aria-expanded]', d).setAttribute('aria-expanded', open);
  };
  const closeAll = except => drops.forEach(d => d !== except && toggle(d, false));
  drops.forEach(d => {
    const trigger = $('[aria-expanded]', d);
    let timer;
    if (d.dataset.drop === 'click') {
      on(trigger, 'click', () => {
        closeAll(d);
        toggle(d, !d.classList.contains('open'));
      });
    } else {
      on(d, 'pointerenter', e => {
        if (e.pointerType === 'touch') return;
        clearTimeout(timer);
        closeAll(d);
        toggle(d, true);
      });
      on(d, 'pointerleave', () => {
        timer = setTimeout(() => toggle(d, false), 140);
      });
      on(trigger, 'keydown', e => {
        if (e.key !== 'ArrowDown' && e.key !== ' ') return;
        e.preventDefault();
        closeAll(d);
        toggle(d, true);
        const first = $('.dropPanel a', d);
        if (first) requestAnimationFrame(() => first.focus());
      });
      on(trigger, 'click', e => {
        if (e.pointerType !== 'touch' || d.classList.contains('open')) return;
        e.preventDefault();
        closeAll(d);
        toggle(d, true);
      });
    }
    on(d, 'focusout', e => {
      if (e.relatedTarget && !d.contains(e.relatedTarget)) toggle(d, false);
    });
    on(d, 'keydown', e => {
      if (e.key !== 'Escape' || !d.classList.contains('open')) return;
      toggle(d, false);
      trigger.focus();
    });
  });
  on(document, 'click', e => {
    if (!e.target.closest('[data-drop]') || e.target.closest('[data-lang]')) closeAll();
  });
};
const setupMenu = () => {
  const nav = $('#mnav');
  const burger = $('#burger');
  const toggle = open => {
    nav.classList.toggle('open', open);
    burger.setAttribute('aria-expanded', open);
    document.body.style.overflow = open ? 'hidden' : '';
    $$('body > main, body > footer, #hdr, #dock').forEach(el => { el.inert = open; });
    (open ? $('#mclose') : burger).focus({preventScroll: true});
  };
  on(burger, 'click', () => toggle(true));
  on($('#mclose'), 'click', () => toggle(false));
  on(nav, 'click', e => {
    if (e.target.closest('a')) toggle(false);
  });
  on(nav, 'keydown', e => {
    if (e.key === 'Escape') toggle(false);
  });
};
const setupReveal = () => {
  const items = $$('.rv');
  if (calm || !items.length) return;
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      e.target.classList.add('in');
      io.unobserve(e.target);
    });
    document.documentElement.classList.add('js');
  }, {rootMargin: '0px 0px -40px'});
  items.forEach(el => io.observe(el));
};
const loadHeld = slide => {
  const img = slide && $('img[data-src]', slide);
  if (!img) return Promise.resolve();
  img.src = img.dataset.src;
  img.removeAttribute('data-src');
  return img.decode().catch(() => {});
};
const setupSlider = root => {
  const slides = $$('[data-slide]', root);
  const dots = $$('[data-dot]', root);
  const panels = $$('[data-panel]', root);
  if (slides.length < 2) return;
  const dur = parseFloat(getComputedStyle(root).getPropertyValue('--dur')) * 1000 || 6000;
  const holds = new Set(calm ? ['calm'] : []);
  let cur = 0;
  let left = dur;
  let from = 0;
  let timer = 0;
  const stop = () => {
    if (!timer) return;
    clearTimeout(timer);
    timer = 0;
    left -= performance.now() - from;
  };
  const play = () => {
    stop();
    root.classList.toggle('paused', holds.size > 0);
    if (holds.size) return;
    from = performance.now();
    timer = setTimeout(() => go(cur + 1), Math.max(left, 0));
  };
  const hold = (key, active) => {
    holds[active ? 'add' : 'delete'](key);
    play();
  };
  async function go(i) {
    const next = (i + slides.length) % slides.length;
    clearTimeout(timer);
    timer = 0;
    cur = next;
    await loadHeld(slides[next]);
    if (cur !== next) return;
    slides.forEach((s, k) => s.classList.toggle('on', k === next));
    panels.forEach(p => p.classList.toggle('off', Number(p.dataset.panel) !== next));
    dots.forEach((d, k) => {
      d.classList.toggle('on', k === next);
      if (d.tagName === 'BUTTON') d.setAttribute('aria-pressed', k === next);
    });
    left = dur;
    play();
  }
  dots.forEach((d, k) => {
    if (d.tagName === 'BUTTON') {
      on(d, 'click', () => go(k));
      return;
    }
    on(d, 'pointerenter', () => {
      hold('hover', true);
      if (k !== cur) go(k);
    });
    on(d, 'pointerleave', () => hold('hover', false));
  });
  $$('[data-step]', root).forEach(b => on(b, 'click', () => go(cur + Number(b.dataset.step))));
  if (panels.length) {
    on(root, 'pointerenter', () => hold('hover', true));
    on(root, 'pointerleave', () => hold('hover', false));
  }
  on(root, 'focusin', e => {
    if (e.target.matches(':focus-visible')) hold('focus', true);
  });
  on(root, 'focusout', () => hold('focus', false));
  on(document, 'visibilitychange', () => hold('hidden', document.hidden));
  new IntersectionObserver(([e]) => hold('away', !e.isIntersecting)).observe(root);
};
const setupFilter = form => {
  const mode = form.dataset.filter;
  const records = JSON.parse(form.dataset.records);
  const keys = ['proj', 'area', 'type', 'beds', 'price'];
  const box = form.closest('section, main');
  const items = mode === 'home' ? [] : $$('[data-item]', box);
  const count = $('[data-filter-count]', box);
  const reset = $('[data-filter-reset]', box);
  const empty = $('[data-filter-empty]', box);
  const search = form.elements.q;
  const col = mode === 'projects' ? 1 : 0;
  const noun = mode === 'projects' ? 'Dự Án' : 'Sản Phẩm';
  const read = () => Object.fromEntries(keys.map(k => [k, form.elements[k].value]));
  const match = state => records.filter(r => keys.every((k, i) => !state[k] || r[i + 1] === state[k]));
  const labels = () => $$('[data-sel-val]', form).forEach(el => {
    const sel = $('select', el.closest('label'));
    el.textContent = sel.selectedOptions[0].textContent;
  });
  const settle = changed => {
    const state = read();
    const kept = {[changed]: state[changed]};
    keys.filter(k => k !== changed && state[k]).forEach(k => {
      if (match({...kept, [k]: state[k]}).length) kept[k] = state[k];
      else form.elements[k].value = '';
    });
  };
  const render = push => {
    const state = read();
    keys.slice(1).forEach(k => {
      const open = new Set(match({...state, [k]: ''}).map(r => r[keys.indexOf(k) + 1]));
      [...form.elements[k].options].forEach(o => { o.disabled = o.value !== '' && !open.has(o.value); });
    });
    labels();
    if (mode === 'home') return;
    const q = search ? plain(search.value) : '';
    const ids = new Set(match(state).map(r => String(r[col])));
    let shown = 0;
    items.forEach(el => {
      const ok = ids.has(el.dataset.item) && (!q || el.dataset.name.includes(q));
      el.hidden = !ok;
      if (ok) shown++;
    });
    count.textContent = `Hiển Thị ${shown} ${noun}`;
    empty.hidden = shown > 0;
    const params = new URLSearchParams(Object.entries(state).filter(([, v]) => v));
    if (q) params.set('q', search.value.trim());
    reset.hidden = ![...params].length;
    if (push) history.replaceState(null, '', location.pathname + ([...params].length ? '?' + params : ''));
  };
  on(form, 'change', e => {
    if (!keys.includes(e.target.name)) return;
    settle(e.target.name);
    render(true);
  });
  on(search, 'input', () => render(true));
  on(reset, 'click', () => {
    keys.forEach(k => { form.elements[k].value = ''; });
    if (search) search.value = '';
    render(true);
  });
  on(form, 'submit', e => {
    if (mode !== 'home') {
      e.preventDefault();
      return;
    }
    const blanks = keys.map(k => form.elements[k]).filter(el => !el.value);
    blanks.forEach(el => { el.disabled = true; });
    setTimeout(() => blanks.forEach(el => { el.disabled = false; }), 500);
  });
  on(window, 'abcLangChange', labels);
  on(window, 'pageshow', () => render(false));
  render(false);
};
const setupLead = form => on(form, 'submit', async e => {
  e.preventDefault();
  const btn = $('button[type="submit"]', form);
  const data = new FormData(form);
  const name = String(data.get('name')).trim();
  const picked = form.dataset.picked;
  const topic = [form.dataset.topic, picked].filter(Boolean).join(': ');
  data.set('message', [topic, String(data.get('message') || '').trim()].filter(Boolean).join(' – '));
  data.set('page', location.href);
  btn.disabled = true;
  form.setAttribute('aria-busy', 'true');
  try {
    const res = await fetch(ABC.api + 'lead', {method: 'POST', body: data});
    const json = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(json.message || '');
    const project = data.get('project');
    form.reset();
    if (form.elements.project && form.elements.project.type === 'hidden') form.elements.project.value = project;
    toast(`Cảm ơn ${name}! ${ABC.brand} sẽ liên hệ sớm nhất`);
  } catch (err) {
    const known = err.message && !(err instanceof TypeError);
    toast(known ? err.message : `Gửi chưa thành công, vui lòng gọi ${ABC.hotline}`);
  } finally {
    btn.disabled = false;
    form.removeAttribute('aria-busy');
  }
});
const setPick = (scope, row) => {
  $$('[data-row]', scope).forEach(el => {
    el.classList.toggle('picked', el === row);
    $('[data-pick]', el).setAttribute('aria-pressed', el === row);
  });
  const form = $('form[data-lead]', scope);
  if (!form) return;
  form.dataset.picked = row ? row.dataset.title : '';
  $('[data-pick-box]', form).hidden = !row;
  $('[data-pick-name]', form).textContent = row ? row.dataset.title : '';
  if (!row) return;
  form.elements.project.value = row.dataset.proj;
  $$('form[data-lead] select[name="project"]').forEach(sel => { sel.value = row.dataset.proj; });
  const price = $('[data-calc] [name="price"]', scope);
  if (price && Number(row.dataset.price) > 0) {
    price.value = row.dataset.price;
    price.dispatchEvent(new Event('input', {bubbles: true}));
  }
};
const setupPick = scope => on(scope, 'click', e => {
  const row = e.target.closest('[data-row]');
  if (!row || e.target.closest('a')) return;
  setPick(scope, row);
  if (!e.target.closest('[data-pick]')) return;
  const form = $('form[data-lead]', scope);
  const rect = form.getBoundingClientRect();
  if (rect.top < 0 || rect.bottom > innerHeight) form.closest('.card').scrollIntoView({block: 'start'});
  form.elements.name.focus({preventScroll: true});
});
const setupTabs = root => {
  const tabs = $$('[role="tab"]', root).filter(t => t.hasAttribute('aria-controls'));
  const scope = $('[data-pick-scope]', root);
  const choose = tab => {
    tabs.forEach(t => {
      const active = t === tab;
      t.setAttribute('aria-selected', active);
      t.tabIndex = active ? 0 : -1;
      document.getElementById(t.getAttribute('aria-controls')).hidden = !active;
    });
    setPick(scope, null);
    const {loc, name, price} = tab.dataset;
    $('[data-q-loc]', scope).textContent = loc;
    $('[data-q-name]', scope).textContent = name;
    $('[data-q-label]', scope).textContent = price ? 'Giá Chỉ Từ' : 'Giá Bán';
    $('[data-q-price]', scope).textContent = price || 'Liên Hệ';
    $('form[data-lead]', scope).elements.project.value = name;
  };
  tabs.forEach((t, i) => {
    t.tabIndex = i ? -1 : 0;
    on(t, 'click', () => choose(t));
    on(t, 'keydown', e => {
      const step = {ArrowRight: 1, ArrowLeft: -1}[e.key];
      if (!step) return;
      const next = tabs[(i + step + tabs.length) % tabs.length];
      choose(next);
      next.focus();
    });
  });
};
const setupCalc = box => {
  const field = name => $(`[name="${name}"]`, box);
  const num = name => Math.max(0, parseFloat(field(name).value) || 0);
  const out = (key, text) => { $(`[data-out="${key}"]`, box).textContent = text; };
  const money = bil => bil >= 1 ? fmt(bil, 2) + ' Tỷ' : bil > 0 ? fmt(Math.round(bil * 1000)) + ' Triệu' : '0 đ';
  const modes = $$('[data-mode]', box);
  let mode = 'declining';
  const calc = () => {
    const price = num('price');
    const ltv = num('ltv');
    const years = Math.max(1, num('term'));
    const rate = num('rate') / 1200;
    const months = years * 12;
    const loan = price * ltv / 100;
    let first = loan / months;
    let interest = 0;
    if (rate && mode === 'declining') {
      first += loan * rate;
      interest = loan * rate * (months + 1) / 2;
    } else if (rate) {
      first = loan * rate / (1 - Math.pow(1 + rate, -months));
      interest = first * months - loan;
    }
    out('ltv', ltv + '%');
    out('term', years + ' Năm');
    out('monthly', fmt(Math.round(first * 1e9)) + ' đ/Tháng');
    out('down', money(price - loan));
    out('loan', money(loan));
    out('interest', money(interest));
    out('total', money(loan + interest));
  };
  on(box, 'input', calc);
  const choose = b => {
    mode = b.dataset.mode;
    modes.forEach(m => {
      m.setAttribute('aria-selected', m === b);
      m.tabIndex = m === b ? 0 : -1;
    });
    calc();
  };
  modes.forEach((b, i) => {
    b.tabIndex = i ? -1 : 0;
    on(b, 'click', () => choose(b));
    on(b, 'keydown', e => {
      if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
      const next = modes[(i + 1) % modes.length];
      choose(next);
      next.focus();
    });
  });
  calc();
};
const setupCompare = () => {
  const bar = $('#cmpBar');
  const modal = $('#cmpModal');
  const table = $('#cmpTable');
  const read = () => {
    try {
      const list = JSON.parse(store.get('abcCompare') || '[]');
      return Array.isArray(list) ? list.filter(p => p && p.id && p.name).slice(0, ABC.compareMax) : [];
    } catch {
      return [];
    }
  };
  let list = read();
  const render = () => {
    $$('.cmpToggle').forEach(b => {
      const active = list.some(p => p.id === b.dataset.cmp);
      b.setAttribute('aria-pressed', active);
      b.textContent = active ? 'Đang So Sánh' : '+ So Sánh';
    });
    bar.hidden = !list.length;
    document.body.classList.toggle('cmpOn', list.length > 0);
    $('#cmpOpen').textContent = `So Sánh (${list.length})`;
    $('#cmpPicked').innerHTML = list.map(p => `<span class="chip inline-flex items-center gap-1.5 py-1"><span>${esc(p.name)}</span><button type="button" data-cmp-rm="${esc(p.id)}" aria-label="Xóa" class="w-6 h-6 rounded-full hover:bg-primary hover:text-white transition-colors flex items-center justify-center"><svg class="ic w-3.5 h-3.5" aria-hidden="true"><use href="${ABC.icons}#x"></use></svg></button></span>`).join('');
  };
  const save = next => {
    list = next;
    store.set('abcCompare', JSON.stringify(list));
    render();
  };
  const open = async () => {
    table.innerHTML = '<p class="text-sm text-mutedText">Đang Tải...</p>';
    modal.showModal();
    try {
      const res = await fetch(`${ABC.api}compare?ids=${list.map(p => p.id).join(',')}`);
      if (!res.ok) throw new Error();
      const items = await res.json();
      if (items.length !== list.length) save(items.map(p => ({id: String(p.id), name: p.name})));
      if (!items.length) {
        table.innerHTML = '<p class="text-sm text-mutedText">Chưa Chọn Dự Án Nào</p>';
        return;
      }
      const head = items.map(p => `<th scope="col" class="p-3 text-left align-bottom min-w-44">${p.img ? `<img src="${esc(p.img)}" alt="" class="w-full h-28 object-cover rounded-xl mb-2">` : ''}<a href="${esc(p.url)}" class="text-base text-ink hover:text-primary">${esc(p.name)}</a></th>`).join('');
      const body = items[0].rows.map(([label], i) => `<tr class="border-t border-line"><th scope="row" class="p-3 text-left align-top bg-surfaceAlt text-mutedText">${esc(label)}</th>${items.map(p => `<td class="p-3 align-top text-ink">${esc(p.rows[i][1] || '—')}</td>`).join('')}</tr>`).join('');
      table.innerHTML = `<table class="w-full border-collapse text-sm"><thead><tr><th scope="col" class="w-36 p-3 text-left align-bottom text-mutedText">Tiêu Chí</th>${head}</tr></thead><tbody>${body}</tbody></table>`;
    } catch {
      table.innerHTML = '<p class="text-sm text-mutedText">Chưa tải được dữ liệu, vui lòng thử lại</p>';
    }
  };
  on(document, 'click', e => {
    const add = e.target.closest('.cmpToggle');
    const rm = e.target.closest('[data-cmp-rm]');
    if (rm) save(list.filter(p => p.id !== rm.dataset.cmpRm));
    if (!add) return;
    const {cmp: id, name} = add.dataset;
    if (list.some(p => p.id === id)) save(list.filter(p => p.id !== id));
    else if (list.length >= ABC.compareMax) toast(`Tối Đa So Sánh ${ABC.compareMax} Dự Án`);
    else save([...list, {id, name}]);
  });
  on($('#cmpClear'), 'click', () => save([]));
  on($('#cmpOpen'), 'click', open);
  on(window, 'storage', e => {
    if (e.key !== 'abcCompare') return;
    list = read();
    render();
  });
  render();
};
const setupLightbox = () => {
  const box = $('#lightbox');
  const img = $('#lbImg');
  let group = [];
  let cur = 0;
  const show = i => {
    cur = (i + group.length) % group.length;
    const {full, caption} = group[cur].dataset;
    img.src = full;
    img.alt = caption;
    $('#lbCaption').textContent = caption;
    $('#lbCount').textContent = `${cur + 1} / ${group.length}`;
  };
  on(document, 'click', e => {
    const btn = e.target.closest('[data-light]');
    if (!btn) return;
    group = $$(`[data-light="${btn.dataset.light}"]`);
    $$('[data-step]', box).forEach(b => { b.hidden = group.length < 2; });
    show(group.indexOf(btn));
    box.showModal();
  });
  $$('[data-step]', box).forEach(b => on(b, 'click', () => show(cur + Number(b.dataset.step))));
  on(box, 'keydown', e => {
    const step = {ArrowRight: 1, ArrowLeft: -1}[e.key];
    if (step) show(cur + step);
  });
  let startX = null;
  on(img, 'touchstart', e => { startX = e.touches.length === 1 ? e.touches[0].clientX : null; }, {passive: true});
  on(img, 'touchend', e => {
    if (startX === null) return;
    const moved = e.changedTouches[0].clientX - startX;
    if (Math.abs(moved) > 50) show(cur + (moved < 0 ? 1 : -1));
  }, {passive: true});
};
const setupDialogs = () => $$('dialog').forEach(d => on(d, 'click', e => {
  if (e.target === d || e.target.closest('[data-close]')) d.close();
}));
const setupSpy = nav => {
  const links = $$('a', nav).map(a => [a, document.getElementById(a.hash.slice(1))]).filter(([, el]) => el);
  let active = links[0];
  let queued = false;
  const sync = () => {
    queued = false;
    const line = nav.getBoundingClientRect().bottom + 40;
    const atEnd = innerHeight + scrollY >= document.documentElement.scrollHeight - 24;
    const next = atEnd ? active : links.filter(([, el]) => el.getBoundingClientRect().top <= line).pop() || links[0];
    if (next === active) return;
    active[0].removeAttribute('aria-current');
    next[0].setAttribute('aria-current', 'true');
    active = next;
    nav.scrollTo({left: next[0].offsetLeft - nav.clientWidth / 2 + next[0].offsetWidth / 2});
  };
  on(window, 'scroll', () => {
    if (!queued) requestAnimationFrame(sync);
    queued = true;
  }, {passive: true});
  requestAnimationFrame(sync);
};
const setupClicks = () => on(document, 'click', e => {
  const embed = e.target.closest('[data-embed]');
  const copy = e.target.closest('[data-copy]');
  const focus = e.target.closest('[data-focus-form]');
  if (embed) {
    const frame = document.createElement('iframe');
    frame.src = embed.dataset.embed;
    frame.title = embed.dataset.title;
    frame.allowFullscreen = true;
    frame.className = 'w-full h-full border-0';
    embed.replaceWith(frame);
  }
  if (copy) {
    const done = navigator.clipboard ? navigator.clipboard.writeText(copy.dataset.copy) : Promise.reject();
    done.then(() => toast('Đã Sao Chép Liên Kết')).catch(() => toast(copy.dataset.copy));
  }
  if (focus) {
    const name = $('#quote [name="name"]');
    if (name) setTimeout(() => name.focus({preventScroll: true}), 400);
  }
});
const setupViews = () => {
  if (!ABC.post) return;
  const key = 'abcView' + ABC.post;
  const send = () => {
    try {
      if (sessionStorage.getItem(key)) return;
      sessionStorage.setItem(key, '1');
    } catch {}
    fetch(`${ABC.api}view/${ABC.post}`, {method: 'POST', keepalive: true})
      .then(r => r.ok ? r.json() : null)
      .then(r => {
        const el = $('[data-views]');
        if (r && el) el.textContent = `${r.views} Lượt Xem`;
      })
      .catch(() => {});
  };
  const start = () => setTimeout(send, 3000);
  if (document.prerendering) on(document, 'prerenderingchange', start, {once: true});
  else start();
};
const setupLang = () => {
  const names = {vi: 'Tiếng Việt', en: 'English', ko: '한국어'};
  const asked = new URLSearchParams(location.search).get('lang');
  let loaded = null;
  const mark = lang => {
    $$('[data-lang-label]').forEach(el => { el.textContent = names[lang]; });
    $$('[data-lang]').forEach(b => b.setAttribute('aria-pressed', b.dataset.lang === lang));
  };
  const set = async lang => {
    mark(lang);
    if (lang === 'vi' && !loaded) return;
    try {
      loaded = loaded || import(ABC.i18n);
      (await loaded).setLang(lang);
    } catch {
      loaded = null;
      mark('vi');
      toast('Chưa tải được ngôn ngữ, vui lòng thử lại');
    }
  };
  $$('[data-lang]').forEach(b => on(b, 'click', () => {
    store.set('abcSkyLang', b.dataset.lang);
    set(b.dataset.lang);
  }));
  if (names[asked]) store.set('abcSkyLang', asked);
  const saved = names[asked] ? asked : store.get('abcSkyLang');
  if (names[saved] && saved !== 'vi') set(saved);
};
const all = (sel, setup) => $$(sel).forEach(setup);
const steps = [
  setupHeader,
  setupDrops,
  setupMenu,
  setupLang,
  () => all('[data-filter]', setupFilter),
  () => all('form[data-lead]', setupLead),
  () => all('[data-pick-scope]', setupPick),
  () => all('[data-tabs]', setupTabs),
  () => all('[data-calc]', setupCalc),
  () => all('[data-spy]', setupSpy),
  setupCompare,
  setupLightbox,
  setupDialogs,
  setupClicks,
  setupReveal,
  () => all('[data-slider]', setupSlider),
  setupViews,
];
const run = () => {
  const end = performance.now() + 8;
  while (steps.length && performance.now() < end) steps.shift()();
  if (steps.length) setTimeout(run);
};
run();