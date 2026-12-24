<?php
defined('ABSPATH') || exit;
$l = $args['l'];
?>
<a href="<?php echo esc_url($l['url']); ?>" class="card cardHover group overflow-hidden flex flex-col">
  <span class="block aspect-[16/10] bg-surfaceAlt overflow-hidden"><?php echo abcImgTag($l['img'], '', ['class' => 'cover zoom']); ?></span>
  <div class="p-4 flex flex-col gap-1.5 flex-1">
    <span class="text-[11px] font-semibold text-primary truncate"><?php echo esc_html($l['projName']); ?></span>
    <h3 class="text-sm text-ink line-clamp-2 group-hover:text-primary transition-colors"><?php echo esc_html($l['title']); ?></h3>
    <span class="flex flex-wrap gap-2 text-[11px] text-mutedText mt-auto pt-2">
      <?php foreach (array_filter([$l['area'] !== '' ? abcAreaText($l['area']) : '', abcBedsText($l['beds'])]) as $t) : ?><span><?php echo esc_html($t); ?></span><?php endforeach; ?>
    </span>
    <b class="text-base text-primary"><?php echo esc_html(abcPriceText($l['price'])); ?></b>
  </div>
</a>