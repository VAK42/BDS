<?php
defined('ABSPATH') || exit;
$slides = abcHeroProjects();
$banners = abcBanners();
$projects = abcProjects();
$homeCount = max(1, (int) abcOpt('homeCount'));
$fields = abcFilterFields();
$selling = array_values(array_filter($projects, fn($p) => $p['listings']));
usort($selling, fn($a, $b) => abcRank($a) <=> abcRank($b));
$current = $selling[0] ?? null;
$pills = function ($rows) {
  $items = abcCol($rows);
  if (!$items) return;
  echo '<ul class="flex flex-wrap gap-2 mt-4">';
  foreach ($items as $t) echo '<li class="chip font-medium">' . esc_html($t) . '</li>';
  echo '</ul>';
};
$em = ['em' => [], 'b' => [], 'strong' => [], 'br' => []];
$exp = abcRows('aboutStats')[0] ?? null;
[, , $aboutText] = abcSection('homeAbout');
[, $servTitle, $servText] = abcSection('homeServices');
[, $formTitle, $formText] = abcSection('leadFull');
[, , $logosText] = abcSection('homeLogos');
abcHeader();
?>
<main id="main">
<section class="relative min-h-svh flex items-center text-white overflow-hidden pt-28 pb-24 bg-ink" data-slider style="--dur:6s">
  <div class="absolute inset-0" aria-hidden="true">
    <?php foreach ($slides as $i => $p) : ?>
    <div class="slide<?php echo $i ? '' : ' on'; ?>" data-slide><?php echo abcImgTag($p['heroImg'] ?: ($p['modalImg'] ?: $p['img']), '', ['class' => 'cover', 'pos' => $p['heroPos'] ?: '50% 50%', 'priority' => !$i, 'hold' => $i > 0]); ?></div>
    <?php endforeach; ?>
    <div class="absolute inset-0 bg-gradient-to-r from-ink/90 via-ink/65 to-ink/30"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-ink/75 via-transparent to-transparent"></div>
  </div>
  <div class="relative z-10 w-full wrap">
    <span class="eyebrow text-white before:bg-primary!"><?php echo esc_html(abcOpt('heroEyebrow')); ?></span>
    <h1 class="text-4xl sm:text-5xl lg:text-6xl leading-[1.12] mt-5 mb-5 max-w-3xl [&_em]:not-italic [&_em]:underline [&_em]:decoration-primary [&_em]:underline-offset-8"><?php echo wp_kses(abcOpt('heroTitle'), $em); ?></h1>
    <p class="text-base sm:text-lg max-w-xl text-white/90 leading-relaxed"><?php echo esc_html(abcOpt('heroText')); ?></p>
    <?php abcComponent('filters', ['home' => true, 'mode' => 'home', 'action' => abcListingsUrl(), 'fields' => $fields, 'state' => array_fill_keys(array_keys($fields), ''), 'records' => abcFilterRecords()]); ?>
    <div class="flex flex-wrap gap-10 mt-12">
      <?php foreach (abcRows('heroStats') as $r) : ?><div><b class="text-3xl sm:text-4xl block leading-none"><?php echo esc_html(abcTokens($r[0])); ?></b><span class="block text-sm text-white/85 mt-1.5"><?php echo esc_html($r[1] ?? ''); ?></span></div><?php endforeach; ?>
    </div>
  </div>
  <nav class="hidden lg:flex gap-6 absolute z-20 right-[max(96px,calc((100vw-1280px)/2))] bottom-9" aria-label="Dự Án Tiêu Điểm">
    <?php foreach ($slides as $i => $p) : ?>
    <a href="<?php echo esc_url($p['url']); ?>" data-dot class="relative pt-3.5 min-w-[150px] text-xs text-white/80 hover:text-white transition-colors before:absolute before:inset-x-0 before:top-0 before:h-[3px] before:rounded-full before:bg-white/25<?php echo $i ? '' : ' on'; ?>"><i class="bar top-0"></i><b class="block text-sm text-white"><?php echo esc_html($p['name']); ?></b><span><?php echo esc_html($p['loc']); ?></span></a>
    <?php endforeach; ?>
  </nav>
</section>
<?php abcComponent('principles', ['buttons' => true]); ?>
<?php if ($banners) : ?>
<section class="later [--tall:2240px] lg:[--tall:1320px] bg-white border-b border-line scroll-mt-20" id="spotlight" data-slider style="--dur:8s" aria-roledescription="carousel" aria-label="Dự Án Tiêu Điểm">
  <div class="relative min-h-[520px] sm:min-h-[560px] flex items-center pt-16 pb-40 sm:pb-28 overflow-hidden bg-ink">
    <?php foreach ($banners as $i => $b) : ?><div class="slide<?php echo $i ? '' : ' on'; ?>" data-slide aria-hidden="true"><?php echo abcImgTag($b['img'], '', ['class' => 'cover', 'pos' => $b['pos'], 'hold' => $i > 0]); ?></div><?php endforeach; ?>
    <div class="absolute inset-0 bg-gradient-to-r from-ink/90 via-ink/60 to-ink/25"></div>
    <div class="stack relative z-10 max-w-[1280px] w-full mx-auto px-16 min-[1420px]:px-6 text-white">
      <?php foreach ($banners as $i => $b) : ?>
      <div class="panel max-w-2xl<?php echo $i ? ' off' : ''; ?>" data-panel="<?php echo $i; ?>">
        <span class="text-xs font-semibold tracking-wider uppercase text-white/90"><?php echo esc_html($b['eyebrow']); ?></span>
        <h2 class="text-3xl sm:text-5xl leading-tight mt-3"><?php echo wp_kses($b['title'], $em); ?></h2>
        <p class="text-white/90 mt-4 text-sm sm:text-base leading-relaxed"><?php echo esc_html($b['sub']); ?></p>
        <div class="flex flex-wrap gap-3 mt-6"><a href="<?php echo esc_url($b['url']); ?>" class="btn btnMain">Xem Chi Tiết<span class="sr-only"> <?php echo esc_html(wp_strip_all_tags($b['title'])); ?></span><?php echo abcIcon('arrow-right'); ?></a><a href="<?php echo esc_url($b['url'] . '#quote'); ?>" class="btn btnWhite">Nhận Bảng Giá</a></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if (count($banners) > 1) : ?>
    <?php foreach ([-1 => ['left-3 sm:left-5', 'Dự Án Trước', 'chevron-left'], 1 => ['right-3 sm:right-5', 'Dự Án Tiếp Theo', 'chevron-right']] as $step => [$side, $label, $icon]) : ?><button type="button" data-step="<?php echo $step; ?>" aria-label="<?php echo $label; ?>" class="absolute z-20 <?php echo $side; ?> top-1/2 -translate-y-1/2 w-11 h-11 rounded-full border border-white/40 bg-ink/40 text-white flex items-center justify-center hover:bg-primary hover:border-primary transition-colors"><?php echo abcIcon($icon, 'w-5 h-5'); ?></button><?php endforeach; ?>
    <div class="absolute z-20 inset-x-0 bottom-12"><div class="wrap flex flex-wrap gap-x-5 gap-y-1">
      <?php foreach ($banners as $i => $b) : ?><button type="button" data-dot class="relative py-2 text-xs font-semibold text-white/85 hover:text-white transition-colors<?php echo $i ? '' : ' on'; ?>"><?php echo esc_html(sprintf('%02d', $i + 1) . ' · ' . wp_strip_all_tags($b['title'])); ?><i class="bar bottom-0"></i></button><?php endforeach; ?>
    </div></div>
    <?php endif; ?>
  </div>
  <div class="stack">
  <?php foreach ($banners as $i => $b) : ?>
  <div class="panel<?php echo $i ? ' off' : ''; ?>" data-panel="<?php echo $i; ?>">
    <?php if ($b['facts']) : ?><div class="wrap -mt-8 relative z-20"><div class="card shadow-lg p-6 grid grid-cols-2 lg:grid-cols-4 gap-4"><?php foreach ($b['facts'] as $r) : ?><div class="text-center lg:text-left"><b class="text-2xl sm:text-3xl text-primary block leading-none"><?php echo esc_html($r[0]); ?></b><span class="text-xs text-mutedText mt-1 block"><?php echo esc_html($r[1]); ?></span></div><?php endforeach; ?></div></div><?php endif; ?>
    <div class="wrap py-16">
      <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div><span class="text-xs font-semibold tracking-wider uppercase text-primary"><?php echo esc_html($b['label']); ?></span><h3 class="text-2xl sm:text-3xl text-ink mt-2">Khám Phá <?php echo esc_html(wp_strip_all_tags($b['title'])); ?></h3></div>
        <a href="<?php echo esc_url($b['ctaUrl']); ?>" class="btn btnMain"<?php echo $b['external'] ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html($b['ctaText'] ?: 'Xem Dự Án'); ?><?php echo abcIcon('arrow-right'); ?></a>
      </div>
      <p class="text-mutedText max-w-3xl leading-relaxed text-sm sm:text-base"><?php echo esc_html($b['lead']); ?></p>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-8"><?php foreach ($b['cards'] as $r) : ?><div class="card p-6"><span class="text-[11px] font-semibold tracking-wider text-primary uppercase"><?php echo esc_html($r[0]); ?></span><h4 class="text-lg text-ink mt-2 mb-2"><?php echo esc_html($r[1]); ?></h4><p class="text-sm text-mutedText leading-relaxed"><?php echo esc_html($r[2]); ?></p></div><?php endforeach; ?></div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8 pt-8 border-t border-line"><?php foreach (['l', 'r'] as $side) : ?><div><h4 class="text-lg text-ink"><?php echo esc_html($b[$side . 'Title']); ?></h4><p class="text-sm text-mutedText mt-2 leading-relaxed"><?php echo esc_html($b[$side . 'Text']); ?></p><?php $pills($b[$side . 'Pills']); ?></div><?php endforeach; ?></div>
    </div>
  </div>
  <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
<section class="block1 later [--tall:4370px] lg:[--tall:1640px]" id="projects">
  <div class="wrap">
    <?php abcComponent('sectionHead', ['key' => 'homeProjects', 'link' => [home_url('/projects/'), 'Xem Tất Cả ' . count($projects) . ' Dự Án']]); ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach (array_slice($projects, 0, $homeCount) as $p) abcComponent('projectCard', ['p' => $p, 'tag' => 'h3', 'rv' => true]); ?>
    </div>
  </div>
</section>
<?php if ($current) : ?>
<section class="block1 later [--tall:2680px] lg:[--tall:1030px]" id="products" data-tabs>
  <div class="wrap">
    <?php abcComponent('sectionHead', ['key' => 'homeProducts', 'class' => 'mb-4', 'link' => [abcListingsUrl(), 'Xem Toàn Bộ Quỹ Căn']]); ?>
    <p class="inline-flex items-center gap-1.5 text-xs text-mutedText mb-6"><?php echo abcIcon('clock', 'w-3.5 h-3.5 text-primary'); ?><span>Dữ Liệu Cập Nhật:</span> <b class="text-ink"><?php echo esc_html(abcUpdated()); ?></b></p>
    <div class="flex flex-wrap gap-2 mb-6" role="tablist" aria-label="Dự Án">
      <?php foreach ($selling as $i => $p) : ?><button type="button" role="tab" id="spTab<?php echo $p['id']; ?>" aria-controls="spPanel<?php echo $p['id']; ?>" aria-selected="<?php echo $i ? 'false' : 'true'; ?>" class="tab chipLine px-4 py-2.5 hover:border-primary transition-colors" data-loc="<?php echo esc_attr($p['loc']); ?>" data-name="<?php echo esc_attr($p['name']); ?>" data-price="<?php echo esc_attr($p['minPrice'] === null ? '' : abcPriceText($p['minPrice'])); ?>"><?php echo esc_html($p['name'] . ' (' . count($p['listings']) . ')'); ?></button><?php endforeach; ?>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-8 items-start" data-pick-scope>
      <div>
        <?php foreach ($selling as $i => $p) : ?>
        <div role="tabpanel" id="spPanel<?php echo $p['id']; ?>" aria-labelledby="spTab<?php echo $p['id']; ?>" class="flex flex-col gap-4"<?php echo $i ? ' hidden' : ''; ?>>
          <?php foreach ($p['listings'] as $l) abcComponent('listingRow', ['l' => $l]); ?>
          <?php if ($p['note']) : ?><p class="text-xs text-mutedText leading-relaxed"><?php echo esc_html($p['note']); ?></p><?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
      <aside class="lg:sticky lg:top-24"><?php abcComponent('quoteCard', ['project' => $current, 'bullets' => true, 'topic' => 'Trang Chủ']); ?></aside>
    </div>
  </div>
</section>
<?php endif; ?>
<section class="block1 later [--tall:1800px] lg:[--tall:950px]" id="difference">
  <div class="wrap">
    <?php abcComponent('sectionHead', ['key' => 'homeDiff', 'center' => true, 'class' => 'mb-12']); ?>
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.1fr] gap-6 items-stretch rv">
      <div class="grid grid-cols-2 gap-4"><?php foreach (abcRows('diffStats') as $r) : ?><div class="card p-6 flex flex-col items-center justify-center text-center"><b class="text-2xl sm:text-4xl text-ink"><?php echo esc_html(abcTokens($r[0])); ?></b><span class="text-xs text-mutedText uppercase tracking-wider mt-1"><?php echo esc_html($r[1] ?? ''); ?></span></div><?php endforeach; ?></div>
      <div class="card p-7 sm:p-8 flex flex-col justify-center">
        <h3 class="text-xl sm:text-2xl text-ink"><?php echo esc_html($servTitle); ?></h3>
        <p class="text-sm text-mutedText mt-1 mb-5"><?php echo esc_html($servText); ?></p>
        <ul class="space-y-3 text-sm text-ink"><?php foreach (abcCol(abcOpt('diffServices')) as $t) : ?><li class="flex items-start gap-2.5"><?php echo abcIcon('check', 'w-4 h-4 text-primary mt-0.5'); ?><span><?php echo esc_html($t); ?></span></li><?php endforeach; ?></ul>
      </div>
    </div>
    <?php if (abcRows('deployedLogos')) : ?>
    <div class="mt-16 text-center rv">
      <?php abcComponent('sectionHead', ['key' => 'homeLogos', 'center' => true, 'noText' => true, 'size' => 'text-2xl sm:text-3xl', 'class' => 'mb-8']); ?>
      <ul class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-6 items-center justify-items-center"><?php foreach (abcRows('deployedLogos') as $r) : ?><li><?php echo abcImgTag($r[0], $r[1] ?? '', ['class' => 'h-14 sm:h-16 w-auto object-contain']); ?></li><?php endforeach; ?></ul>
      <p class="text-xs sm:text-sm text-mutedText mt-8"><?php echo esc_html($logosText); ?></p>
    </div>
    <?php endif; ?>
  </div>
</section>
<section class="block1 later" id="loanCalc">
  <div class="wrap">
    <?php abcComponent('sectionHead', ['key' => 'loan']); ?>
    <?php abcComponent('calc'); ?>
  </div>
</section>
<section class="block1 later [--tall:2250px] lg:[--tall:1030px]" id="aboutUs">
  <div class="wrap">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center rv">
      <div class="relative">
        <div class="rounded-3xl overflow-hidden border border-line"><?php echo abcImgTag(abcOpt('aboutImg'), 'Đội Ngũ ' . abcOpt('brand'), ['class' => 'w-full h-[400px] object-cover']); ?></div>
        <?php if ($exp) : ?><div class="absolute top-5 left-5 card px-5 py-3 shadow-md"><b class="text-2xl block leading-none text-primary"><?php echo esc_html(abcTokens($exp[0])); ?></b><span class="block text-xs text-mutedText mt-1"><?php echo esc_html($exp[1] ?? ''); ?></span></div><?php endif; ?>
      </div>
      <div>
        <?php abcComponent('sectionHead', ['key' => 'homeAbout', 'class' => '', 'noText' => true]); ?>
        <p class="text-mutedText mt-4 leading-relaxed text-sm sm:text-base"><?php echo esc_html($aboutText); ?></p>
        <?php if (abcOpt('ceoQuoteText')) : ?><blockquote class="mt-6 border-l-2 border-primary pl-4 text-sm italic text-mutedText"><p><?php echo esc_html(abcOpt('ceoQuoteText')); ?></p><cite class="not-italic block mt-1.5 font-semibold text-ink"><?php echo esc_html(abcOpt('ceoQuoteAuthor')); ?></cite></blockquote><?php endif; ?>
        <div class="mt-7 flex flex-wrap items-center gap-3">
          <a href="<?php echo esc_url(home_url('/aboutUs/')); ?>" class="btn btnMain">Về Chúng Tôi<?php echo abcIcon('arrow-right'); ?></a>
          <?php foreach (['facebook' => 'Facebook', 'youtube' => 'YouTube'] as $k => $l) : if (!abcOpt($k)) continue; ?><a href="<?php echo esc_url(abcOpt($k)); ?>" target="_blank" rel="noopener" aria-label="<?php echo $l; ?>" class="btnRound w-11 h-11"><?php echo abcIcon($k); ?></a><?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php if (abcRows('team')) : ?>
    <div class="mt-16 pt-14 border-t border-line">
      <?php abcComponent('sectionHead', ['key' => 'team', 'size' => 'text-2xl sm:text-3xl', 'class' => 'mb-7']); ?>
      <?php abcComponent('team'); ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php abcComponent('news'); ?>
<?php if (abcRows('faqs')) : ?>
<section class="block1 later" id="faq">
  <div class="wrap grid grid-cols-1 lg:grid-cols-[0.85fr_1.15fr] gap-12 items-start">
    <div><?php abcComponent('sectionHead', ['key' => 'faq', 'class' => 'mb-6']); ?><a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btnLine">Đặt Câu Hỏi<?php echo abcIcon('arrow-right'); ?></a></div>
    <?php abcComponent('faq', ['open' => true]); ?>
  </div>
</section>
<?php endif; ?>
<section class="block1 later border-b-0" id="contact">
  <div class="wrap grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
    <div><?php abcComponent('sectionHead', ['key' => 'homeContact', 'class' => '']); ?><?php abcComponent('contactInfo'); ?></div>
    <div class="card rounded-3xl p-7 sm:p-9 shadow-sm">
      <h3 class="text-2xl text-ink"><?php echo esc_html($formTitle); ?></h3>
      <p class="text-sm text-mutedText mt-1"><?php echo esc_html($formText); ?></p>
      <?php abcComponent('leadForm', ['full' => true, 'topic' => 'Trang Chủ']); ?>
    </div>
  </div>
</section>
</main>
<?php abcFooter();