<?php
defined('ABSPATH') || exit;
$p = $args['p'];
$tag = $args['tag'] ?? 'h2';
?>
<article class="card cardHover group relative overflow-hidden flex flex-col<?php echo !empty($args['rv']) ? ' rv' : ''; ?>"<?php echo isset($args['attrs']) ? ' ' . $args['attrs'] : ''; ?>>
  <div class="relative aspect-[16/10] bg-primarySoft overflow-hidden">
    <?php echo $p['img'] ? abcImgTag($p['img'], $p['name'], ['class' => 'cover zoom', 'lazy' => $args['lazy'] ?? true, 'priority' => !empty($args['priority'])]) : '<span class="cover flex items-center justify-center text-primary">' . abcIcon('building-2', 'w-12 h-12') . '</span>'; ?>
    <span class="absolute top-3 left-3 flex flex-wrap gap-1.5">
      <?php if ($p['focus']) : ?><span class="px-3 py-1 rounded-full bg-white text-primary text-[11px] font-semibold shadow-sm">Tiêu Điểm</span><?php endif; ?>
      <?php if ($p['tag']) : ?><span class="px-3 py-1 rounded-full bg-primary text-white text-[11px] font-semibold"><?php echo esc_html($p['tag']); ?></span><?php endif; ?>
    </span>
  </div>
  <div class="p-5 flex flex-col gap-2 flex-1">
    <span class="inline-flex items-center gap-1 text-xs text-mutedText"><?php echo abcIcon('map-pin', 'w-3.5 h-3.5 text-primary'); ?><span><?php echo esc_html($p['loc']); ?></span></span>
    <<?php echo $tag; ?> class="text-lg text-ink group-hover:text-primary transition-colors"><a href="<?php echo esc_url($p['url']); ?>" class="cardLink"><?php echo esc_html($p['name'] . ($p['sub'] ? ' – ' . $p['sub'] : '')); ?></a></<?php echo $tag; ?>>
    <?php if ($p['desc']) : ?><p class="text-sm text-mutedText line-clamp-2"><?php echo esc_html($p['desc']); ?></p><?php endif; ?>
    <div class="pt-3 mt-auto border-t border-line flex items-center justify-between gap-2">
      <span class="text-sm font-semibold text-primary"><?php echo esc_html($p['minPrice'] === null ? 'Liên Hệ' : 'Từ ' . abcPriceText($p['minPrice'])); ?></span>
      <button type="button" class="cmpToggle btnSoft relative z-10" aria-pressed="false" data-cmp="<?php echo (int) $p['id']; ?>" data-name="<?php echo esc_attr($p['name']); ?>">+ So Sánh</button>
    </div>
  </div>
</article>