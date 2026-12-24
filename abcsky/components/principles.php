<?php
defined('ABSPATH') || exit;
?>
<section class="block1 later">
  <div class="wrap">
    <?php abcComponent('sectionHead', ['key' => $args['key'] ?? 'homePrinciples', 'center' => true, 'class' => 'mb-6 md:mb-12']); ?>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 md:gap-6">
      <?php foreach (abcRows('principles') as $r) : ?>
      <div class="card p-4 md:p-8 md:text-center flex md:flex-col items-start md:items-center gap-4 hover:border-primary/40 hover:shadow-md transition-all rv">
        <span class="tile w-11 h-11 md:w-14 md:h-14 rounded-2xl shrink-0"><?php echo abcIcon(!empty($r[3]) ? $r[3] : 'star', 'w-5 h-5 md:w-7 md:h-7'); ?></span>
        <div class="flex-1 flex flex-col items-start md:items-center gap-1.5 md:gap-4">
          <h3 class="text-base md:text-lg text-ink"><?php echo esc_html($r[0]); ?></h3>
          <p class="text-sm text-mutedText leading-relaxed flex-1"><?php echo esc_html($r[1] ?? ''); ?></p>
          <?php if (!empty($args['buttons']) && !empty($r[2])) : ?><a href="<?php echo esc_url(abcUrl($r[2])); ?>" class="btn btnLine max-md:mt-1.5 max-md:px-4 max-md:py-2 max-md:text-xs" aria-label="<?php echo esc_attr('Tìm Hiểu Thêm: ' . $r[0]); ?>">Tìm Hiểu Thêm</a><?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>