<?php
defined('ABSPATH') || exit;
the_post();
$l = abcListing(get_the_ID());
$p = abcProject($l['projId']);
$gallery = array_values(array_unique(array_filter(array_merge([$l['img']], $l['gallery']))));
$thumbs = array_slice($gallery, 1, 4);
$total = count($gallery);
$beds = abcBedsText($l['beds']);
$baths = abcBathsText($l['baths']);
$time = $l['year'] !== '' ? ['Năm Xây Dựng', $l['year']] : ['Bàn Giao', $l['handover'] ?: 'Đang Cập Nhật'];
$specs = array_filter([
  ['Loại Hình', $l['typeShort']],
  $time,
  ['Phòng Ngủ', $beds],
  ['Phòng Tắm', $baths],
  ['Diện Tích', abcAreaText($l['area'])],
  ['Khu Vực', $l['city']],
], fn($r) => $r[1] !== '');
$details = array_filter([
  ['Dự Án', $l['projName']],
  ['Loại Hình', $l['typeFull']],
  ['Giá Bán', abcPriceVnd($l['price'])],
  ['Vị Trí', $l['loc']],
  ['Tỉnh / Thành Phố', $l['city']],
  ['Khu Vực', $l['region']],
  ['Phòng Ngủ', $beds],
  ['Phòng Tắm', $baths],
  ['Diện Tích', abcAreaText($l['area'])],
  $time,
], fn($r) => $r[1] !== '');
$others = array_filter(abcListings(), fn($o) => $o['id'] !== $l['id']);
$score = fn($o) => ($o['projId'] === $l['projId'] ? 0 : 4) + ($o['typeCode'] === $l['typeCode'] ? 0 : 2) + ($o['priceCode'] === $l['priceCode'] ? 0 : 1);
usort($others, fn($a, $b) => $score($a) <=> $score($b));
$content = trim((string) get_the_content());
$box = 'card rounded-3xl p-6 sm:p-9';
$h2 = 'text-xl sm:text-2xl text-ink pb-4 mb-5 border-b border-line';
$shot = fn($i, $opts) => abcImgTag($gallery[$i], $i ? '' : $l['title'] . ' ' . $l['projName'], ['class' => 'cover zoom'] + $opts);
$btn = fn($i) => 'type="button" data-light="gallery" data-full="' . esc_url(abcImg($gallery[$i])) . '" data-caption="' . esc_attr($l['title'] . ' – ' . $l['projName']) . '" aria-label="Xem Ảnh ' . ($i + 1) . '"';
abcHeader();
?>
<main class="pt-28 pb-24 min-h-[75vh]" id="main">
  <div class="wrap">
    <?php abcComponent('breadcrumb'); ?>
    <header class="flex flex-wrap items-end justify-between gap-4 mb-6">
      <div>
        <div class="flex flex-wrap items-center gap-2 mb-2"><span class="chip"><?php echo esc_html($l['typeFull']); ?></span><?php if ($p) : ?><a href="<?php echo esc_url($p['url']); ?>" class="chipLine hover:border-primary hover:text-primary transition-colors"><?php echo esc_html($p['name']); ?></a><?php endif; ?></div>
        <h1 class="text-2xl sm:text-4xl text-ink leading-tight"><?php echo esc_html($l['title']); ?></h1>
        <?php if ($l['loc']) : ?><p class="inline-flex items-center gap-1.5 text-sm text-mutedText mt-2"><?php echo abcIcon('map-pin', 'w-4 h-4 text-primary'); ?><span><?php echo esc_html($l['loc']); ?></span></p><?php endif; ?>
      </div>
      <div class="sm:text-right"><b class="block text-2xl sm:text-3xl text-primary"><?php echo esc_html(abcPriceVnd($l['price'])); ?></b><?php if ($l['price'] !== null) : ?><span class="text-xs text-mutedText">Giá Tham Khảo: <?php echo esc_html(abcPriceText($l['price'])); ?></span><?php endif; ?></div>
    </header>
    <?php if ($gallery) : ?>
    <section class="grid grid-cols-1 gap-3 mb-8<?php echo $thumbs ? ' lg:grid-cols-[1.4fr_1fr]' : ''; ?>" aria-label="Hình Ảnh">
      <button <?php echo $btn(0); ?> class="group aspect-[16/10] lg:aspect-auto lg:h-[420px] rounded-2xl overflow-hidden bg-surfaceAlt border border-line"><?php echo $shot(0, ['priority' => true]); ?></button>
      <?php if ($thumbs) : ?>
      <div class="grid grid-cols-2 gap-3 lg:h-[420px]">
        <?php foreach ($thumbs as $i => $src) : $wide = $i === count($thumbs) - 1 && count($thumbs) % 2; ?>
        <button <?php echo $btn($i + 1); ?> class="relative group overflow-hidden rounded-2xl bg-surfaceAlt border border-line aspect-[16/10] lg:aspect-auto lg:h-full lg:min-h-0<?php echo $wide ? ' col-span-2' : ''; ?>"><?php echo $shot($i + 1, ['lazy' => false]); ?><?php if ($i === count($thumbs) - 1 && $total > 5) : ?><span class="absolute inset-0 bg-ink/45 flex items-center justify-center"><span class="btnSoft py-2"><?php echo abcIcon('images', 'w-3.5 h-3.5 text-primary'); ?>Xem Tất Cả <?php echo (int) $total; ?> Ảnh</span></span><?php endif; ?></button>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <div hidden><?php for ($i = 5; $i < $total; $i++) : ?><button <?php echo $btn($i); ?>></button><?php endfor; ?></div>
    </section>
    <?php endif; ?>
    <dl class="grid grid-cols-[repeat(auto-fit,minmax(150px,1fr))] gap-3 mb-10"><?php foreach ($specs as [$k, $v]) : ?><div class="card p-4"><dt class="label"><?php echo esc_html($k); ?></dt><dd class="text-sm font-semibold text-ink mt-1"><?php echo esc_html($v); ?></dd></div><?php endforeach; ?></dl>
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-10 items-start">
      <div class="space-y-8 min-w-0">
        <?php if ($content !== '' || ($p && $p['intro'])) : ?>
        <section class="<?php echo $box; ?>">
          <h2 class="<?php echo $h2; ?>">Mô Tả Chi Tiết</h2>
          <div class="wpContent text-sm sm:text-base text-ink leading-relaxed"<?php echo $content !== '' ? abcTransAttr($l['id']) : ''; ?>><?php if ($content !== '') the_content(); else foreach (abcCol($p['intro']) as $t) echo '<p>' . esc_html($t) . '</p>'; ?></div>
        </section>
        <?php endif; ?>
        <section class="<?php echo $box; ?>">
          <h2 class="<?php echo $h2; ?>">Thông Tin Chi Tiết</h2>
          <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4 text-sm"><?php foreach ($details as [$k, $v]) : ?><div class="flex justify-between gap-4 pb-3 border-b border-line"><dt class="text-mutedText"><?php echo esc_html($k); ?></dt><dd class="font-semibold text-ink text-right"><?php echo esc_html($v); ?></dd></div><?php endforeach; ?></dl>
        </section>
        <?php if ($l['amenities']) : ?>
        <section class="<?php echo $box; ?>">
          <h2 class="<?php echo $h2; ?>">Nội Thất &amp; Tiện Ích</h2>
          <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-sm text-ink"><?php foreach ($l['amenities'] as $t) : ?><li class="flex items-start gap-2.5"><?php echo abcIcon('circle-check', 'w-4 h-4 text-primary mt-0.5'); ?><span><?php echo esc_html($t); ?></span></li><?php endforeach; ?></ul>
        </section>
        <?php endif; ?>
        <section>
          <?php abcComponent('sectionHead', ['key' => 'loan', 'size' => 'text-xl sm:text-2xl', 'class' => 'mb-5']); ?>
          <?php abcComponent('calc', $l['price'] === null ? [] : ['price' => $l['price']]); ?>
        </section>
      </div>
      <aside class="lg:sticky lg:top-24"><?php abcComponent('quoteCard', ['project' => $p, 'generic' => true, 'message' => true, 'chat' => true, 'topic' => 'Sản Phẩm: ' . $l['title']]); ?></aside>
    </div>
    <?php if ($others) : ?>
    <section class="mt-16 pt-12 border-t border-line">
      <?php abcComponent('sectionHead', ['data' => ['', 'Sản Phẩm Tương Tự', ''], 'size' => 'text-2xl sm:text-3xl', 'class' => 'mb-6', 'link' => [abcListingsUrl(), 'Xem Tất Cả']]); ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5"><?php foreach (array_slice($others, 0, 4) as $o) abcComponent('listingCard', ['l' => $o]); ?></div>
    </section>
    <?php endif; ?>
  </div>
</main>
<?php abcFooter();