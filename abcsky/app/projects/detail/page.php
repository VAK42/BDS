<?php
defined('ABSPATH') || exit;
$p = abcProject(get_queried_object_id());
$roles = abcPairs('projRoles');
$role = $roles[$p['role']] ?? '';
$hero = $p['heroImg'] ?: ($p['modalImg'] ?: $p['img']);
$isLoc = fn($label) => mb_strtolower($label) === 'vị trí';
$locRow = array_values(array_filter($p['info'], fn($r) => $isLoc($r[0])));
$facts = [['Vị Trí', $locRow ? $locRow[0][1] : $p['loc']]];
foreach ($p['info'] as $r) if (!$isLoc($r[0])) $facts[] = [$r[0], $r[1]];
if ($role) $facts[] = ['Vai Trò ' . abcOpt('brand'), $role];
$intro = abcCol($p['intro']) ?: array_filter([$p['desc'] ?: $p['name'] . ' – ' . $p['loc']]);
$hasPolicy = $p['polDoc'] !== '' || $p['polOffers'] || $p['polPlans'];
$layouts = array_merge($p['layUnits'], array_map(fn($r) => [$r[0], $r[1], ''], $p['layFloors']));
$others = array_filter(abcProjects(), fn($o) => $o['id'] !== $p['id']);
usort($others, fn($a, $b) => [$a['group'] === $p['group'] ? 0 : 1, abcRank($a)] <=> [$b['group'] === $p['group'] ? 0 : 1, abcRank($b)]);
$nav = array_filter([
  'overview' => 'Tổng Quan',
  'units' => $p['listings'] ? 'Mẫu Căn & Giá' : '',
  'profile' => $p['canva'] ? 'Hồ Sơ Dự Án' : '',
  'gallery' => $p['gallery'] ? 'Hình Ảnh' : '',
  'layouts' => $layouts ? 'Mặt Bằng' : '',
  'policy' => 'Chính Sách',
  'loan' => 'Tính Vay',
]);
$head = fn($eyebrow, $title) => abcComponent('sectionHead', ['data' => [$eyebrow, $title, ''], 'size' => 'text-2xl sm:text-3xl', 'class' => 'mb-5']);
$shot = function ($src, $cap, $sub, $group) {
  echo '<button type="button" class="card group text-left overflow-hidden hover:border-primary/40 hover:shadow-md transition-all" data-light="' . esc_attr($group) . '" data-full="' . esc_url(abcImg($src)) . '" data-caption="' . esc_attr($cap) . '"><span class="block aspect-[4/3] overflow-hidden bg-surfaceAlt">' . abcImgTag($src, '', ['class' => 'cover zoom']) . '</span><span class="block p-2.5 text-xs font-semibold text-ink">' . esc_html($cap) . ($sub ? '<span class="block text-[11px] font-normal text-mutedText mt-0.5">' . esc_html($sub) . '</span>' : '') . '</span></button>';
};
abcHeader();
?>
<main class="pt-[68px]" id="main">
  <div class="relative min-h-[420px] flex items-end bg-ink text-white overflow-hidden">
    <?php echo abcImgTag($hero, '', ['class' => 'absolute inset-0 cover', 'priority' => true, 'pos' => $p['heroPos']]); ?>
    <div class="absolute inset-0 bg-gradient-to-t from-ink/95 via-ink/65 to-ink/35"></div>
    <div class="relative z-10 wrap w-full py-12">
      <?php abcComponent('breadcrumb', ['dark' => true]); ?>
      <div class="flex flex-wrap gap-2 mb-3">
        <?php if ($p['tag']) : ?><span class="px-3 py-1 rounded-full bg-primary text-white text-xs font-semibold"><?php echo esc_html($p['tag']); ?></span><?php endif; ?>
        <?php if ($role) : ?><span class="px-3 py-1 rounded-full bg-white text-primary text-xs font-semibold"><?php echo esc_html($role); ?></span><?php endif; ?>
      </div>
      <h1 class="text-3xl sm:text-5xl leading-tight"><?php echo esc_html($p['name']); ?><?php if ($p['sub']) : ?> <span class="block text-xl font-normal text-white/85 mt-2"><?php echo esc_html($p['sub']); ?></span><?php endif; ?></h1>
      <div class="flex flex-wrap items-center gap-4 text-sm text-white/90 mt-3">
        <span class="inline-flex items-center gap-1.5"><?php echo abcIcon('map-pin'); ?><span><?php echo esc_html($p['loc']); ?></span></span>
        <?php if ($p['minPrice'] !== null) : ?><b><?php echo esc_html('Từ ' . abcPriceText($p['minPrice'])); ?></b><?php endif; ?>
        <span class="inline-flex items-center gap-1.5 text-xs"><?php echo abcIcon('clock', 'w-3.5 h-3.5'); ?><span>Cập Nhật:</span> <?php echo esc_html(mysql2date('d/m/Y', $p['modified'])); ?></span>
      </div>
      <div class="flex flex-wrap gap-3 mt-6">
        <a href="#quote" data-focus-form class="btn btnMain">Nhận Bảng Giá<?php echo abcIcon('arrow-right'); ?></a>
        <a href="tel:<?php echo esc_attr(abcTel()); ?>" class="btn btnWhite"><?php echo abcIcon('phone', 'w-4 h-4 text-primary'); ?><span><?php echo esc_html(abcOpt('hotline')); ?></span></a>
        <button type="button" class="cmpToggle btn btnGhost" aria-pressed="false" data-cmp="<?php echo (int) $p['id']; ?>" data-name="<?php echo esc_attr($p['name']); ?>">+ So Sánh</button>
        <?php if ($p['link']) : ?><a href="<?php echo esc_url($p['link']); ?>" target="_blank" rel="noopener" class="btn btnGhost"><?php echo esc_html($p['linkText'] ?: 'Website Dự Án'); ?><?php echo abcIcon('external-link'); ?></a><?php endif; ?>
      </div>
    </div>
  </div>
  <nav class="sticky top-[68px] z-30 bg-white border-b border-line overflow-x-auto" aria-label="Mục Trong Trang" data-spy>
    <div class="wrap flex gap-6 text-sm font-semibold whitespace-nowrap"><?php foreach ($nav as $id => $label) : ?><a href="#<?php echo $id; ?>" class="navLink"<?php echo $id === 'overview' ? ' aria-current="true"' : ''; ?>><?php echo esc_html($label); ?></a><?php endforeach; ?></div>
  </nav>
  <div class="wrap py-14 grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-10 items-start" data-pick-scope>
    <div class="space-y-14 min-w-0">
      <section id="overview" class="scroll-mt-36">
        <?php $head('Tổng Quan Dự Án', 'Giới Thiệu ' . $p['name']); ?>
        <div class="space-y-3 text-ink leading-relaxed text-sm sm:text-base"><?php foreach ($intro as $t) : ?><p><?php echo esc_html($t); ?></p><?php endforeach; ?></div>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-6"><?php foreach ($facts as [$k, $v]) : ?><div class="card rounded-xl p-4"><dt class="label"><?php echo esc_html($k); ?></dt><dd class="text-sm font-semibold text-ink mt-1"><?php echo esc_html($v); ?></dd></div><?php endforeach; ?></dl>
        <?php if ($p['highlights']) : ?><div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6"><?php foreach ($p['highlights'] as $r) : ?><div class="bg-primarySoft border border-primary/15 rounded-2xl p-5"><h3 class="text-primary mb-1 text-sm"><?php echo esc_html($r[0]); ?></h3><p class="text-xs sm:text-sm text-ink"><?php echo esc_html($r[1]); ?></p></div><?php endforeach; ?></div><?php endif; ?>
      </section>
      <?php if ($p['listings']) : ?>
      <section id="units" class="scroll-mt-36">
        <?php $head('Mẫu Căn & Giá', 'Sản Phẩm Đang Mở Bán'); ?>
        <div class="flex flex-col gap-4"><?php foreach ($p['listings'] as $l) abcComponent('listingRow', ['l' => $l]); ?></div>
        <?php if ($p['note']) : ?><p class="text-xs text-mutedText mt-3"><?php echo esc_html($p['note']); ?></p><?php endif; ?>
      </section>
      <?php endif; ?>
      <?php if ($p['canva']) : ?>
      <section id="profile" class="scroll-mt-36">
        <?php $head('Hồ Sơ Dự Án', 'Slide Giới Thiệu Chi Tiết'); ?>
        <div class="relative aspect-video rounded-2xl overflow-hidden border border-line bg-ink"><button type="button" class="group absolute inset-0 w-full h-full" data-embed="<?php echo esc_url($p['canva']); ?>" data-title="<?php echo esc_attr('Hồ Sơ ' . $p['name']); ?>"><?php echo abcImgTag($p['img'], '', ['class' => 'cover opacity-60']); ?><span class="absolute inset-0 flex items-center justify-center"><span class="btn btnMain"><?php echo abcIcon('play'); ?>Xem Slide Dự Án</span></span></button></div>
        <a href="<?php echo esc_url($p['canva']); ?>" target="_blank" rel="noopener" class="btnSoft mt-3 py-2">Mở Toàn Màn Hình<?php echo abcIcon('external-link', 'w-3.5 h-3.5'); ?></a>
      </section>
      <?php endif; ?>
      <?php if ($p['gallery']) : ?>
      <section id="gallery" class="scroll-mt-36">
        <?php $head('Hình Ảnh', 'Phối Cảnh & Nhà Mẫu'); ?>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4"><?php foreach ($p['gallery'] as $g) $shot($g[0], $g[1] ?: $p['name'], '', 'gallery'); ?></div>
      </section>
      <?php endif; ?>
      <?php if ($layouts) : ?>
      <section id="layouts" class="scroll-mt-36">
        <?php $head('Mặt Bằng', 'Mặt Bằng Căn Hộ & Tầng'); ?>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4"><?php foreach ($layouts as $g) $shot($g[0], $g[1], $g[2] !== '' ? abcAreaText($g[2]) : '', 'layouts'); ?></div>
        <?php if ($p['layNote']) : ?><p class="text-xs text-mutedText mt-3 leading-relaxed"><?php echo esc_html($p['layNote']); ?></p><?php endif; ?>
      </section>
      <?php endif; ?>
      <section id="policy" class="scroll-mt-36">
        <?php $head('Chính Sách Bán Hàng', $hasPolicy ? 'Ưu Đãi & Tiến Độ Thanh Toán' : 'Chính Sách Sơ Bộ'); ?>
        <?php if (!$hasPolicy) : ?>
        <div class="card p-8 text-center"><h3 class="text-ink text-lg mb-2">Chính Sách Đang Được Cập Nhật</h3><p class="text-sm text-mutedText mb-4">Đăng ký để nhận bảng giá &amp; chính sách mới nhất của <?php echo esc_html($p['name']); ?></p><a href="#quote" data-focus-form class="btn btnMain">Nhận Chính Sách Sớm<?php echo abcIcon('arrow-right'); ?></a></div>
        <?php else : ?>
        <?php if ($p['polStale']) : ?><p class="flex items-start gap-2.5 text-xs text-primary bg-primarySoft border border-primary/25 rounded-xl p-3.5 mb-4"><?php echo abcIcon('circle-alert', 'w-4 h-4 mt-0.5'); ?><span>Chính sách có thể đã được cập nhật – liên hệ chuyên viên để nhận văn bản mới nhất</span></p><?php endif; ?>
        <div class="flex flex-wrap gap-x-4 gap-y-1.5 text-sm text-mutedText bg-primarySoft border border-primary/15 rounded-xl p-4 mb-4">
          <?php if ($p['polDoc']) : ?><b class="text-ink w-full"><?php echo esc_html($p['polDoc']); ?></b><?php endif; ?>
          <?php foreach (array_filter([$p['polDate'], $p['polScope']]) as $t) : ?><span><?php echo esc_html($t); ?></span><?php endforeach; ?>
          <?php if ($p['polHandover']) : ?><span class="text-primary font-semibold"><span>Bàn Giao:</span> <span><?php echo esc_html($p['polHandover']); ?></span></span><?php endif; ?>
        </div>
        <?php if ($p['polOffers']) : ?><div class="grid grid-cols-1 sm:grid-cols-2 gap-3"><?php foreach ($p['polOffers'] as $r) : ?><div class="card rounded-xl p-4 flex gap-3"><?php echo abcIcon('circle-check', 'w-5 h-5 text-primary mt-0.5'); ?><div><h3 class="text-sm text-ink"><?php echo esc_html($r[0]); ?></h3><p class="text-xs text-mutedText"><?php echo esc_html($r[1]); ?></p></div></div><?php endforeach; ?></div><?php endif; ?>
        <?php if ($p['polPlans']) : ?>
        <div class="mt-5 overflow-x-auto border border-line rounded-2xl" tabindex="0" role="region" aria-label="Phương Án Thanh Toán">
          <table class="w-full min-w-[540px] text-sm text-left align-top">
            <thead class="bg-surfaceAlt text-mutedText text-xs uppercase tracking-wider"><tr><?php foreach (['Phương Án', 'Ưu Đãi', 'Tiến Độ Tóm Tắt'] as $t) : ?><th scope="col" class="p-3.5"><?php echo $t; ?></th><?php endforeach; ?></tr></thead>
            <tbody><?php foreach ($p['polPlans'] as $r) : ?><tr class="border-t border-line align-top"><th scope="row" class="p-3.5 text-ink"><?php echo esc_html($r[0] ?: '—'); ?></th><td class="p-3.5 text-primary font-semibold"><?php echo esc_html($r[1] ?: '—'); ?></td><td class="p-3.5 text-mutedText"><?php echo esc_html($r[2] ?: '—'); ?></td></tr><?php endforeach; ?></tbody>
          </table>
        </div>
        <?php endif; ?>
        <?php if ($p['polNotes']) : ?><ul class="mt-4 space-y-1.5 text-xs text-mutedText list-disc pl-5"><?php foreach (abcCol($p['polNotes']) as $t) : ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?></ul><?php endif; ?>
        <?php endif; ?>
      </section>
      <section id="loan" class="scroll-mt-36">
        <?php abcComponent('sectionHead', ['key' => 'loan', 'size' => 'text-2xl sm:text-3xl', 'class' => 'mb-5']); ?>
        <?php abcComponent('calc', $p['minPrice'] === null ? [] : ['price' => $p['minPrice']]); ?>
      </section>
    </div>
    <aside class="lg:sticky lg:top-36"><?php abcComponent('quoteCard', ['project' => $p, 'topic' => 'Trang Dự Án']); ?></aside>
  </div>
  <?php if ($others) : ?>
  <section class="border-t border-line py-16 later">
    <div class="wrap">
      <?php abcComponent('sectionHead', ['data' => ['', 'Dự Án Khác Đang Tư Vấn', ''], 'size' => 'text-2xl sm:text-3xl', 'class' => 'mb-6', 'link' => [home_url('/projects/'), 'Xem Tất Cả Dự Án']]); ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php foreach (array_slice($others, 0, 4) as $o) : ?>
        <a href="<?php echo esc_url($o['url']); ?>" class="group relative h-56 rounded-2xl overflow-hidden bg-ink flex items-end p-5 text-white"><?php echo abcImgTag($o['img'], '', ['class' => 'absolute inset-0 cover zoom']); ?><span class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/40 to-transparent"></span><span class="relative z-10"><span class="text-xs text-white/90 block"><?php echo esc_html($o['loc']); ?></span><b class="text-base leading-tight"><?php echo esc_html($o['name']); ?></b></span></a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>
</main>
<?php abcFooter();