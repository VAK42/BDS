const cols = {en: 0, ko: 1};
const skipTags = new Set(['SCRIPT', 'STYLE', 'TEXTAREA', 'CODE', 'PRE']);
const skipSel = '[data-no-i18n], [data-sel-val]';
const attrs = ['placeholder', 'aria-label', 'data-caption'];
const exact = new Map();
const loose = new Map();
const texts = new WeakMap();
const attrBase = new WeakMap();
const originals = new WeakMap();
const shown = new WeakMap();
let lang = 'vi';
let ready = null;
let queued = false;
let observer = null;
let title = '';
const norm = s => String(s || '').replace(/\s+/g, ' ').trim();
const key = s => norm(s)
  .normalize('NFC')
  .replace(/[’‘]/g, "'")
  .replace(/[“”]/g, '"')
  .replace(/[–—]/g, '-')
  .toLowerCase()
  .replace(/\s+(?:&|và)\s+/g, ' & ')
  .replace(/^[-\s]+|[-.:…\s]+$/g, '');
const dot = n => n.replace(/\./g, '\u0000').replace(/,/g, '.').replace(/\u0000/g, ',');
const part = (s, i) => {
  const hit = find(norm(s));
  return hit && hit[i] ? hit[i] : s;
};
const both = fn => m => [fn(m, 0), fn(m, 1)];
const num = '([\\d.,]+)';
const patterns = [
  [/^Còn (\d+) Căn$/i, m => [`${m[1]} Left`, `${m[1]}세대 남음`]],
  [/^(\d+\+?) PN$/i, m => [`${m[1]} BR`, `${m[1]}룸`]],
  [/^(\d+\+?) (?:WC|Phòng Tắm)$/i, m => [`${m[1]} Bath`, `${m[1]}욕실`]],
  [/^(\d+) Phút$/i, m => [`${m[1]} Min`, `${m[1]}분`]],
  [/^(\d+) Phút Đọc$/i, m => [`${m[1]} Min Read`, `${m[1]}분 읽기`]],
  [/^(\d+) Lượt Xem$/i, m => [`${m[1]} Views`, `조회 ${m[1]}`]],
  [/^(\d+\+?) Năm$/i, m => [`${m[1]} Years`, `${m[1]}년`]],
  [/^(\d+) Dự Án Đang Tư Vấn$/i, m => [`${m[1]} Projects Advised`, `상담 중 프로젝트 ${m[1]}`]],
  [/^Xem Tất Cả (\d+) Dự Án$/i, m => [`View All ${m[1]} Projects`, `전체 ${m[1]}개 프로젝트 보기`]],
  [/^Xem Tất Cả (\d+) Ảnh$/i, m => [`View All ${m[1]} Photos`, `전체 ${m[1]}장 보기`]],
  [/^Xem Ảnh (\d+)$/i, m => [`View Photo ${m[1]}`, `사진 ${m[1]} 보기`]],
  [/^Đăng Ký Để Nhận Bảng Giá & Chính Sách Mới Nhất Của (.+)$/i, m => [`Register For The Latest Price List & Policy Of ${m[1]}`, `${m[1]}의 최신 가격표 및 정책 받기 등록`]],
  [/^Hiển Thị (\d+) Sản Phẩm$/i, m => [`Showing ${m[1]} Listings`, `${m[1]}개 매물 표시 중`]],
  [/^Hiển Thị (\d+) Dự Án$/i, m => [`Showing ${m[1]} Projects`, `${m[1]}개 프로젝트 표시 중`]],
  [/^Tối Đa So Sánh (\d+) Dự Án$/i, m => [`Compare Up To ${m[1]} Projects`, `최대 ${m[1]}개 프로젝트까지 비교 가능`]],
  [/^So Sánh \((\d+)\)$/i, m => [`Compare (${m[1]})`, `비교 (${m[1]})`]],
  [new RegExp(`^${num} đ$`, 'i'), m => [`VND ${dot(m[1])}`, `${dot(m[1])} 동`]],
  [new RegExp(`^${num} đ/Tháng$`, 'i'), m => [`VND ${dot(m[1])}/Month`, `월 ${dot(m[1])} 동`]],
  [new RegExp(`^(?:Giá (?:Chỉ )?)?Từ ${num} Tỷ$`, 'i'), m => [`From VND ${dot(m[1])}B`, `${dot(m[1])}십억 동부터`]],
  [new RegExp(`^Dưới ${num} Tỷ$`, 'i'), m => [`Under VND ${dot(m[1])}B`, `${dot(m[1])}십억 동 미만`]],
  [new RegExp(`^Trên ${num} Tỷ$`, 'i'), m => [`Over VND ${dot(m[1])}B`, `${dot(m[1])}십억 동 초과`]],
  [new RegExp(`^${num} ?[–-] ?${num} Tỷ$`, 'i'), m => [`VND ${dot(m[1])}B – ${dot(m[2])}B`, `${dot(m[1])} – ${dot(m[2])}십억 동`]],
  [new RegExp(`^${num} Tỷ$`, 'i'), m => [`VND ${dot(m[1])}B`, `${dot(m[1])}십억 동`]],
  [new RegExp(`^${num} Triệu$`, 'i'), m => [`VND ${dot(m[1])}M`, `${dot(m[1])}백만 동`]],
  [/^Giá Tham Khảo: (.+)$/i, both((m, i) => `${['Reference Price', '참고 가격'][i]}: ${part(m[1], i)}`)],
  [/^Cảm Ơn (.+?)! (.+) Sẽ Liên Hệ Sớm Nhất$/i, m => [`Thank you ${m[1]}! ${m[2]} will contact you soon`, `${m[1]}님 감사합니다! ${m[2]}가 곧 연락드리겠습니다`]],
  [/^Gửi Chưa Thành Công, Vui Lòng Gọi (.+)$/i, m => [`Submission failed, please call ${m[1]}`, `전송 실패, ${m[1]}로 전화해 주세요`]],
  [/^Kết Quả Cho [“"](.+)[”"]$/i, m => [`Results For “${m[1]}”`, `“${m[1]}” 검색 결과`]],
  [/^Khám Phá ([^.,;:]{2,45})$/i, m => [`Explore ${m[1]}`, `${m[1]} 둘러보기`]],
  [/^Giới Thiệu ([^.,;:]{2,45})$/i, m => [`About ${m[1]}`, `${m[1]} 소개`]],
  [/^Hồ Sơ ([^.,;:]{2,45})$/i, m => [`${m[1]} Profile`, `${m[1]} 자료`]],
  [/^Vai Trò ([^.,;:]{2,45})$/i, m => [`${m[1]}'s Role`, `${m[1]}의 역할`]],
  [/^Đội Ngũ ([A-Z0-9 ]{2,30})$/, m => [`${m[1]} Team`, `${m[1]} 팀`]],
  [/^Gọi ([\d .]+)$/i, m => [`Call ${m[1]}`, `전화 ${m[1]}`]],
  [/^(\d{2}\/\d{2}\/\d{4}) · (\d+) Phút(?: Đọc)?$/i, m => [`${m[1]} · ${m[2]} Min Read`, `${m[1]} · ${m[2]}분 읽기`]],
  [/^(\d{2}\/\d{2}\/\d{4}) · (.+?) · (\d+) Phút Đọc$/i, both((m, i) => `${m[1]} · ${part(m[2], i)} · ${m[3]}${[' Min Read', '분 읽기'][i]}`)],
  [/^(.+?) - Hình Ảnh (\d+)$/i, m => [`${m[1]} - Photo ${m[2]}`, `${m[1]} - 사진 ${m[2]}`]],
  [/^Tìm Hiểu Thêm: (.+)$/i, both((m, i) => `${['Learn More', '더 알아보기'][i]}: ${part(m[1], i)}`)],
  [/^Tìm Kiếm: (.+)$/i, m => [`Search: ${m[1]}`, `검색: ${m[1]}`]],
  [/^([^.,;]{2,40}) tại ([^.,;]{2,30}) - ([^.,;-]{2,20})$/i, both((m, i) => i ? `${part(m[3], i)} ${part(m[2], i)}의 ${m[1]}` : `${m[1]} in ${part(m[2], i)}, ${part(m[3], i)}`)],
  [/^(\d{2}) · (.+)$/, both((m, i) => `${m[1]} · ${part(m[2], i)}`)],
  [/^(.+?), (Hà Nội|Hưng Yên|Phú Thọ|Bắc Ninh)$/i, both((m, i) => `${part(m[1], i)}, ${part(m[2], i)}`)],
];
function find(t) {
  const hit = exact.get(t) || loose.get(key(t));
  if (hit) return hit;
  for (const [re, fn] of patterns) {
    const m = t.match(re);
    if (m) return fn(m);
  }
  return null;
}
const tr = src => {
  const t = norm(src);
  if (lang === 'vi' || !t) return src;
  const hit = find(t);
  const out = hit && hit[cols[lang]];
  return out ? src.match(/^\s*/)[0] + out + src.match(/\s*$/)[0] : src;
};
const skipped = el => !el || skipTags.has(el.nodeName) || el.closest(skipSel);
const applyText = node => {
  if (skipped(node.parentElement)) return;
  const saved = texts.get(node);
  if (!saved || saved.out !== node.nodeValue) texts.set(node, {base: node.nodeValue, out: node.nodeValue});
  const rec = texts.get(node);
  rec.out = tr(rec.base);
  if (node.nodeValue !== rec.out) node.nodeValue = rec.out;
};
const applyAttrs = el => {
  if (el.closest(skipSel)) return;
  const saved = attrBase.get(el) || {};
  attrs.forEach(a => {
    if (!el.hasAttribute(a)) return;
    const now = el.getAttribute(a);
    if (!saved[a] || saved[a].out !== now) saved[a] = {base: now, out: now};
    saved[a].out = tr(saved[a].base);
    if (now !== saved[a].out) el.setAttribute(a, saved[a].out);
  });
  attrBase.set(el, saved);
};
const apply = () => {
  queued = false;
  observer.disconnect();
  const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
  for (let n = walker.nextNode(); n; n = walker.nextNode()) applyText(n);
  document.body.querySelectorAll(attrs.map(a => `[${a}]`).join()).forEach(applyAttrs);
  document.documentElement.lang = lang;
  document.title = title.split(/( [|–] )/).map(tr).join('');
  window.dispatchEvent(new Event('abcLangChange'));
  observer.takeRecords();
  if (lang !== 'vi') observer.observe(document.body, {childList: true, subtree: true, characterData: true});
};
const add = (dict, force) => Object.entries(dict).forEach(([k, v]) => {
  const old = force && (exact.get(norm(k)) || loose.get(key(k)));
  const val = old ? [v[0] || old[0], v[1] || old[1]] : v;
  exact.set(norm(k), val);
  if (force || !loose.has(key(k))) loose.set(key(k), val);
});
const bodies = new Map();
const getBody = (id, code) => {
  const k = code + id;
  if (!bodies.has(k)) {
    bodies.set(k, fetch(`${ABC.api}content/${id}?lang=${code}`).then(r => r.ok ? r.json() : Promise.reject()).catch(() => {
      bodies.delete(k);
      return null;
    }));
  }
  return bodies.get(k);
};
const swapBody = async el => {
  const code = lang;
  const has = el.dataset.langs.split(' ').includes(code);
  if (has) el.setAttribute('data-no-i18n', '');
  if (!originals.has(el)) originals.set(el, el.innerHTML);
  if (!has && !shown.has(el)) return;
  const body = has ? await getBody(el.dataset.trans, code) : null;
  if (code !== lang) return;
  if (!body) el.removeAttribute('data-no-i18n');
  el.lang = body ? code : 'vi';
  const html = body ? body.html : originals.get(el);
  if (shown.get(el) !== html) el.innerHTML = html;
  shown.set(el, html);
};
const swapBodies = () => document.querySelectorAll('[data-trans]').forEach(swapBody);
const load = async () => {
  const custom = fetch(ABC.api + 'i18n').then(r => r.ok ? r.json() : {}).catch(() => ({}));
  add((await import(ABC.dict)).default);
  custom.then(dict => {
    add(dict, true);
    apply();
  });
  title = document.title;
  observer = new MutationObserver(() => {
    if (!queued) requestAnimationFrame(apply);
    queued = true;
  });
};
export const setLang = async next => {
  lang = next;
  ready = ready || load().catch(err => {
    ready = null;
    throw err;
  });
  swapBodies();
  await ready;
  apply();
};