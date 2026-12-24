<?php
defined('ABSPATH') || exit;
$l = $args['l'];
$showProj = !empty($args['showProj']);
?>
<article class="card cardHover group relative p-4 flex flex-col sm:flex-row items-start sm:items-center gap-4" data-row data-title="<?php echo esc_attr($l['title']); ?>" data-proj="<?php echo esc_attr($l['projName']); ?>" data-price="<?php echo esc_attr($l['price'] ?? ''); ?>"<?php echo isset($args['attrs']) ? ' ' . $args['attrs'] : ''; ?>>
  <span class="block w-full sm:w-32 h-40 sm:h-24 rounded-xl overflow-hidden shrink-0 bg-surfaceAlt"><?php echo abcImgTag($l['img'], '', ['class' => 'cover zoom', 'priority' => !empty($args['priority'])]); ?></span>
  <div class="flex-1 min-w-0">
    <div class="flex flex-wrap gap-1.5 mb-1.5">
      <span class="chip"><?php echo esc_html($l['typeShort']); ?></span>
      <?php if ($showProj && $l['projName']) : ?><a href="<?php echo esc_url($l['projUrl']); ?>" class="chipLine relative z-10 hover:border-primary hover:text-primary"><?php echo esc_html($l['projName']); ?></a><?php endif; ?>
      <?php if ($l['stock']) : ?><span class="chipLine">Còn <?php echo (int) $l['stock']; ?> Căn</span><?php endif; ?>
    </div>
    <h3 class="text-ink text-base group-hover:text-primary transition-colors"><a href="<?php echo esc_url($l['url']); ?>" class="cardLink"><?php echo esc_html($l['title']); ?></a></h3>
    <div class="flex flex-wrap gap-3 text-xs text-mutedText mt-1">
      <?php if ($l['area'] !== '') : ?><span class="inline-flex items-center gap-1"><?php echo abcIcon('maximize-2', 'w-3.5 h-3.5 text-primary'); ?><span><?php echo esc_html(abcAreaText($l['area'])); ?></span></span><?php endif; ?>
      <?php if ($l['beds'] !== '') : ?><span class="inline-flex items-center gap-1"><?php echo abcIcon('bed-double', 'w-3.5 h-3.5 text-primary'); ?><span><?php echo esc_html(abcBedsText($l['beds'])); ?></span></span><?php endif; ?>
      <?php if ($l['baths'] !== '') : ?><span class="inline-flex items-center gap-1"><?php echo abcIcon('bath', 'w-3.5 h-3.5 text-primary'); ?><span><?php echo esc_html(abcBathsText($l['baths'])); ?></span></span><?php endif; ?>
    </div>
  </div>
  <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2 w-full sm:w-auto shrink-0">
    <div class="sm:text-right"><small class="block text-[11px] text-mutedText"><?php echo $l['price'] === null ? 'Giá Bán' : 'Giá Chỉ Từ'; ?></small><b class="text-lg text-primary"><?php echo esc_html(abcPriceText($l['price'])); ?></b></div>
    <button type="button" class="btnSoft relative z-10" data-pick>Nhận Báo Giá</button>
  </div>
</article>