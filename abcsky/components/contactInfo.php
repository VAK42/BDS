<?php
defined('ABSPATH') || exit;
$map = abcOpt('mapLink');
$rows = [
  ['phone', 'Hotline', abcOpt('hotline'), 'tel:' . abcTel()],
  ['mail', 'Email', abcOpt('email'), 'mailto:' . abcOpt('email')],
  ['map-pin', 'Địa Chỉ', abcOpt('addressFull') ?: abcOpt('address'), $map],
  ['clock', 'Giờ Làm Việc', abcOpt('hours'), ''],
];
?>
<ul class="mt-7 space-y-4 text-sm">
  <?php foreach ($rows as [$icon, $label, $value, $url]) : if ($value === '') continue; ?>
  <li class="flex items-start gap-3.5"><span class="tile w-10 h-10"><?php echo abcIcon($icon); ?></span><span><span class="block text-mutedText text-xs"><?php echo esc_html($label); ?></span><?php if ($url) : ?><a href="<?php echo esc_url($url, ['http', 'https', 'tel', 'mailto']); ?>" class="font-semibold text-ink hover:text-primary"<?php echo abcIsUrl($url) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html($value); ?></a><?php else : ?><span class="font-semibold text-ink"><?php echo esc_html($value); ?></span><?php endif; ?></span></li>
  <?php endforeach; ?>
</ul>
<div class="flex flex-wrap gap-2.5 mt-6">
  <?php foreach (['zalo' => 'Chat Qua Zalo', 'messenger' => 'Chat Qua Messenger'] as $k => $l) : if (!abcOpt($k)) continue; ?><a href="<?php echo esc_url(abcOpt($k)); ?>" target="_blank" rel="noopener" class="btn btnLine px-5 py-2.5"><?php echo esc_html($l); ?></a><?php endforeach; ?>
</div>
<?php if (abcOpt('mapEmbed')) : ?>
<div class="mt-6 rounded-2xl overflow-hidden border border-line aspect-video">
  <button type="button" class="w-full h-full flex flex-col items-center justify-center gap-3 bg-primarySoft text-primary text-sm font-semibold hover:bg-primary hover:text-white transition-colors" data-embed="<?php echo esc_url(abcOpt('mapEmbed')); ?>" data-title="Bản Đồ Văn Phòng"><?php echo abcIcon('map-pin', 'w-8 h-8'); ?><span>Xem Bản Đồ</span></button>
</div>
<?php endif;