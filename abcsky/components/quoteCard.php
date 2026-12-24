<?php
defined('ABSPATH') || exit;
$p = $args['project'] ?? null;
[, $title, $text] = abcSection('leadQuote');
$price = $p['minPrice'] ?? null;
?>
<div class="card p-6 shadow-sm scroll-mt-36" id="quote">
  <span class="inline-flex items-center gap-1.5 text-xs text-mutedText"<?php echo $p ? '' : ' hidden'; ?>><?php echo abcIcon('map-pin', 'w-3.5 h-3.5 text-primary'); ?><span data-q-loc><?php echo esc_html($p['loc'] ?? ''); ?></span></span>
  <h2 class="text-xl text-ink mt-1" data-q-name><?php echo esc_html($p && empty($args['generic']) ? $p['name'] : $title); ?></h2>
  <?php if ($p && empty($args['generic'])) : ?><p class="text-sm text-mutedText mt-1"><span data-q-label><?php echo $price === null ? 'Giá Bán' : 'Giá Chỉ Từ'; ?></span> <b class="text-primary" data-q-price><?php echo esc_html(abcPriceText($price)); ?></b></p><?php else : ?><p class="text-xs text-mutedText mt-1"><?php echo esc_html($text); ?></p><?php endif; ?>
  <?php if (!empty($args['bullets'])) : ?>
  <ul class="mt-4 space-y-2 text-sm text-ink">
    <?php foreach (abcCol(abcOpt('quoteBullets')) as $b) : ?><li class="flex items-start gap-2"><?php echo abcIcon('check', 'w-4 h-4 text-primary mt-0.5'); ?><span><?php echo esc_html($b); ?></span></li><?php endforeach; ?>
  </ul>
  <?php endif; ?>
  <?php abcComponent('leadForm', ['project' => $p['name'] ?? '', 'topic' => $args['topic'] ?? '', 'message' => $args['message'] ?? false]); ?>
  <?php if (!empty($args['chat'])) : ?>
  <div class="mt-4 pt-4 border-t border-line flex flex-col gap-2">
    <a href="tel:<?php echo esc_attr(abcTel()); ?>" class="btn btnLine"><?php echo abcIcon('phone'); ?><span>Gọi <?php echo esc_html(abcOpt('hotline')); ?></span></a>
    <div class="flex gap-2">
      <?php foreach (['zalo' => 'Chat Qua Zalo', 'messenger' => 'Messenger'] as $k => $l) : if (!abcOpt($k)) continue; ?><a href="<?php echo esc_url(abcOpt($k)); ?>" target="_blank" rel="noopener" class="btnSoft flex-1 justify-center py-2"><?php echo esc_html($l); ?></a><?php endforeach; ?>
    </div>
  </div>
  <?php else : ?>
  <p class="text-center text-xs text-mutedText mt-3">Hotline: <a href="tel:<?php echo esc_attr(abcTel()); ?>" class="text-primary font-semibold"><?php echo esc_html(abcOpt('hotline')); ?></a></p>
  <?php endif; ?>
</div>