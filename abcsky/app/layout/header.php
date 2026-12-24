<?php
defined('ABSPATH') || exit;
$isFront = is_front_page();
$projects = abcProjects();
$groups = abcPairs('projGroups');
$lastGroup = (string) array_key_last($groups);
$byGroup = array_fill_keys(array_keys($groups), []);
foreach ($projects as $p) $byGroup[isset($groups[$p['group']]) ? $p['group'] : $lastGroup][] = $p;
$byGroup = array_filter($byGroup);
$types = abcRows('propTypes');
$langs = ['vi' => 'Tiếng Việt', 'en' => 'English', 'ko' => '한국어'];
$here = strtolower(trailingslashit((string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH)));
$isNews = is_home() || is_singular('post') || is_category() || is_tag() || is_search();
$active = function ($url) use ($here, $isFront, $isNews) {
  $path = strtolower(trailingslashit((string) wp_parse_url($url, PHP_URL_PATH)));
  if ($path === strtolower(trailingslashit((string) wp_parse_url(home_url('/'), PHP_URL_PATH)))) return $isFront;
  if ($path === strtolower(trailingslashit((string) wp_parse_url(abcNewsUrl(), PHP_URL_PATH)))) return $isNews;
  return strpos($here, $path) === 0;
};
$nav = [];
foreach (abcRows('navItems') as $r) $nav[] = ['label' => $r[0], 'url' => abcUrl($r[1] ?? '/'), 'sub' => $r[2] ?? ''];
foreach ($nav as &$n) $n['on'] = $active($n['url']);
unset($n);
$logo = abcImgTag(abcOpt('logo'), abcOpt('brand'), ['class' => 'h-10 w-auto object-contain', 'lazy' => false]);
$linkClass = 'hdrNavLink inline-flex items-center gap-1 px-3.5 py-2 rounded-full text-sm font-medium text-ink hover:text-primary hover:bg-primarySoft transition-all';
$itemClass = 'flex items-center gap-3 px-3.5 py-2.5 rounded-xl hover:bg-primarySoft hover:text-primary transition-colors text-sm font-medium';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class('bg-white text-ink font-sans'); ?>>
<?php wp_body_open(); ?>
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[90] focus:px-5 focus:py-3 focus:rounded-full focus:bg-primary focus:text-white">Đến Nội Dung Chính</a>
<header class="siteHdr fixed inset-x-0 top-0 z-50 <?php echo $isFront ? 'overDark' : 'solid'; ?>" id="hdr">
  <div class="hdrInner wrap h-[80px] flex items-center justify-between gap-4 transition-all duration-300">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2.5 shrink-0">
      <?php echo $logo; ?>
      <span class="hdrLogoText leading-tight text-ink hidden sm:block"><b class="block text-sm tracking-wide"><?php echo esc_html(abcOpt('brand')); ?></b><span class="block text-[11px] font-medium"><?php echo esc_html(abcOpt('brandTagline')); ?></span></span>
    </a>
    <nav class="hidden lg:flex items-center gap-1" aria-label="Điều Hướng Chính">
      <?php foreach ($nav as $n) : ?>
      <?php if ($n['sub'] === '') : ?>
      <a href="<?php echo esc_url($n['url']); ?>" class="<?php echo $linkClass . ($n['on'] ? ' active' : ''); ?>"<?php echo $n['on'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html($n['label']); ?></a>
      <?php else : ?>
      <div class="hdrDrop relative<?php echo $n['sub'] === 'projects' ? ' hdrDropMega' : ''; ?>" data-drop>
        <a href="<?php echo esc_url($n['url']); ?>" class="<?php echo $linkClass . ($n['on'] ? ' active' : ''); ?>" aria-expanded="false" aria-haspopup="true"><?php echo esc_html($n['label']); ?><?php echo abcIcon('chevron-down', 'dropChevron w-4 h-4'); ?></a>
        <?php if ($n['sub'] === 'projects') : ?>
        <div class="dropPanel absolute top-full mt-3 w-[min(860px,90vw)] bg-white text-ink rounded-2xl border border-line shadow-2xl p-6 z-50">
          <div class="grid grid-cols-3 gap-6">
            <?php foreach ($byGroup as $g => $items) : ?>
            <div>
              <p class="text-[11px] font-semibold uppercase tracking-wider text-primary mb-3"><?php echo esc_html($groups[$g] ?? 'Dự Án'); ?></p>
              <ul class="space-y-1.5 max-h-72 overflow-y-auto pr-1">
                <?php foreach ($items as $p) : ?>
                <li><a href="<?php echo esc_url($p['url']); ?>" class="flex items-center gap-2.5 p-1.5 rounded-xl hover:bg-primarySoft transition-colors group"><span class="w-10 h-8 rounded-lg overflow-hidden bg-primarySoft shrink-0"><?php echo abcImgTag($p['img'], '', ['class' => 'cover']); ?></span><span class="min-w-0"><b class="block text-xs text-ink group-hover:text-primary truncate"><?php echo esc_html($p['name']); ?></b><span class="block text-[11px] text-mutedText truncate"><?php echo esc_html($p['loc']); ?></span></span></a></li>
                <?php endforeach; ?>
              </ul>
            </div>
            <?php endforeach; ?>
          </div>
          <div class="mt-4 pt-4 border-t border-line flex items-center justify-between text-xs">
            <span class="text-mutedText"><?php echo count($projects); ?> Dự Án Đang Tư Vấn</span>
            <a href="<?php echo esc_url($n['url']); ?>" class="inline-flex items-center gap-1 font-semibold text-primary hover:underline">Xem Tất Cả Dự Án<?php echo abcIcon('arrow-right', 'w-3.5 h-3.5'); ?></a>
          </div>
        </div>
        <?php else : ?>
        <div class="dropPanel absolute left-0 top-full mt-3 w-72 bg-white text-ink rounded-2xl border border-line shadow-2xl p-2 z-50">
          <a href="<?php echo esc_url($n['url']); ?>" class="<?php echo $itemClass; ?>"><?php echo abcIcon('layout-grid', 'w-4 h-4 text-primary'); ?>Tất Cả Sản Phẩm</a>
          <?php foreach ($types as $i => $t) : ?>
          <a href="<?php echo esc_url(add_query_arg('type', $i + 1, $n['url'])); ?>" class="<?php echo $itemClass; ?>"><?php echo abcIcon($t[3] ?? 'building-2', 'w-4 h-4 text-primary'); ?><?php echo esc_html($t[2] ?? $t[1]); ?></a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>
      <?php endforeach; ?>
    </nav>
    <div class="flex items-center gap-2.5 shrink-0">
      <div class="hdrDrop relative hidden sm:block" data-drop="click" data-no-i18n>
        <button type="button" class="hdrLangBtn inline-flex items-center gap-1.5 h-10 px-3.5 rounded-full border border-line bg-white text-ink text-xs font-semibold hover:border-primary transition-colors" aria-expanded="false" aria-haspopup="true"><span class="sr-only">Chọn Ngôn Ngữ: </span><?php echo abcIcon('globe', 'w-3.5 h-3.5'); ?><span data-lang-label><?php echo $langs['vi']; ?></span><?php echo abcIcon('chevron-down', 'dropChevron w-3.5 h-3.5'); ?></button>
        <div class="dropPanel absolute right-0 top-full mt-2.5 w-40 bg-white text-ink rounded-2xl border border-line shadow-xl p-1.5 z-50 space-y-1">
          <?php foreach ($langs as $k => $l) : ?><button type="button" lang="<?php echo $k; ?>" data-lang="<?php echo $k; ?>" aria-pressed="<?php echo $k === 'vi' ? 'true' : 'false'; ?>" class="langOpt w-full text-left px-3 py-2 rounded-xl text-xs font-medium hover:bg-primarySoft transition-colors"><?php echo $l; ?></button><?php endforeach; ?>
        </div>
      </div>
      <a href="tel:<?php echo esc_attr(abcTel()); ?>" class="btn btnMain hidden sm:inline-flex h-10 px-4 py-0"><?php echo abcIcon('phone', 'w-3.5 h-3.5'); ?><span><?php echo esc_html(abcOpt('hotline')); ?></span></a>
      <button class="hdrBurger lg:hidden w-11 h-11 rounded-full border border-line flex items-center justify-center text-ink" id="burger" type="button" aria-label="Mở Menu" aria-expanded="false" aria-controls="mnav"><?php echo abcIcon('menu', 'w-5 h-5'); ?></button>
    </div>
  </div>
</header>
<nav class="mobileNav fixed inset-0 z-[70] bg-white text-ink p-6 flex-col gap-4 overflow-y-auto" id="mnav" aria-label="Menu Di Động">
  <div class="flex items-center justify-between pb-4 border-b border-line">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2"><?php echo $logo; ?><b class="text-sm"><?php echo esc_html(abcOpt('brand')); ?></b></a>
    <button class="btnRound w-11 h-11" id="mclose" type="button" aria-label="Đóng"><?php echo abcIcon('x', 'w-5 h-5'); ?></button>
  </div>
  <?php foreach ($nav as $n) : ?>
  <?php if ($n['sub'] === '') : ?>
  <a href="<?php echo esc_url($n['url']); ?>" class="text-lg font-medium py-1 hover:text-primary<?php echo $n['on'] ? ' text-primary' : ''; ?>"><?php echo esc_html($n['label']); ?></a>
  <?php else : ?>
  <details>
    <summary class="flex items-center justify-between text-lg font-medium py-1 list-none<?php echo $n['on'] ? ' text-primary' : ''; ?>"><span><?php echo esc_html($n['label']); ?></span><?php echo abcIcon('chevron-down', 'dropChevron w-4 h-4'); ?></summary>
    <div class="pl-3 mt-2 max-h-64 overflow-y-auto border-l-2 border-primarySoft flex flex-col text-sm text-mutedText">
      <a href="<?php echo esc_url($n['url']); ?>" class="font-semibold text-primary py-2">Xem Tất Cả</a>
      <?php if ($n['sub'] === 'projects') : foreach ($projects as $p) : ?><a href="<?php echo esc_url($p['url']); ?>" class="hover:text-primary py-2"><?php echo esc_html($p['name']); ?></a><?php endforeach; else : foreach ($types as $i => $t) : ?><a href="<?php echo esc_url(add_query_arg('type', $i + 1, $n['url'])); ?>" class="hover:text-primary py-2"><?php echo esc_html($t[2] ?? $t[1]); ?></a><?php endforeach; endif; ?>
    </div>
  </details>
  <?php endif; ?>
  <?php endforeach; ?>
  <div class="pt-3 border-t border-line flex items-center gap-2" data-no-i18n>
    <?php foreach ($langs as $k => $l) : ?><button type="button" lang="<?php echo $k; ?>" data-lang="<?php echo $k; ?>" aria-pressed="<?php echo $k === 'vi' ? 'true' : 'false'; ?>" class="langOpt flex-1 py-3 rounded-full border border-line text-xs font-semibold transition-colors"><?php echo $l; ?></button><?php endforeach; ?>
  </div>
  <a href="tel:<?php echo esc_attr(abcTel()); ?>" class="btn btnMain"><?php echo abcIcon('phone'); ?><span>Gọi <?php echo esc_html(abcOpt('hotline')); ?></span></a>
</nav>