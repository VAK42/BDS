<?php
defined('ABSPATH') || exit;
$fields = $args['fields'];
$state = $args['state'];
$records = $args['records'];
$isHome = !empty($args['home']);
$options = function ($k, $f) use ($state) {
  echo '<option value="">' . esc_html($f[1]) . '</option>';
  foreach ($f[2] as $v => $label) echo '<option value="' . esc_attr($v) . '"' . selected($state[$k], (string) $v, false) . '>' . esc_html($label) . '</option>';
};
$cells = [
  'proj' => 'border-b lg:border-b-0 sm:border-r',
  'area' => 'border-b lg:border-b-0 lg:border-r',
  'type' => 'border-b sm:border-r lg:border-b-0',
  'beds' => 'border-b lg:border-b-0 lg:border-r',
  'price' => 'border-b sm:border-b-0 sm:border-r lg:border-r-0',
];
?>
<form method="get" action="<?php echo esc_url($args['action']); ?>" data-filter="<?php echo esc_attr($args['mode']); ?>" data-records="<?php echo esc_attr(wp_json_encode($records)); ?>" class="<?php echo $isHome ? 'mt-10 bg-white rounded-2xl lg:rounded-full overflow-hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1.2fr_0.95fr_1fr_0.85fr_0.95fr_auto] max-w-[1060px] shadow-2xl text-ink' : 'card p-4 grid grid-cols-1 sm:grid-cols-2 gap-3 shadow-sm ' . (!empty($args['search']) ? 'lg:grid-cols-6' : 'lg:grid-cols-5'); ?>">
  <?php foreach ($fields as $k => $f) : ?>
  <?php if ($isHome) : ?>
  <label class="relative px-5 py-3 lg:py-3.5 border-line hover:bg-primarySoft/60 focus-within:bg-primarySoft transition-colors <?php echo $cells[$k]; ?>">
    <span class="label font-semibold"><?php echo esc_html($f[0]); ?></span>
    <span class="flex items-center justify-between gap-2 py-1" aria-hidden="true"><span class="font-semibold text-ink text-sm truncate" data-sel-val><?php echo esc_html($f[1]); ?></span><?php echo abcIcon('chevron-down', 'w-4 h-4 text-mutedText'); ?></span>
    <select name="<?php echo esc_attr($k); ?>" class="absolute inset-0 w-full h-full opacity-0"><?php $options($k, $f); ?></select>
  </label>
  <?php else : ?>
  <select name="<?php echo esc_attr($k); ?>" aria-label="<?php echo esc_attr($f[0]); ?>" class="field py-2.5 font-medium"><?php $options($k, $f); ?></select>
  <?php endif; ?>
  <?php endforeach; ?>
  <?php if (!empty($args['search'])) : ?>
  <div class="relative">
    <?php echo abcIcon('search', 'w-4 h-4 text-mutedText absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none'); ?>
    <input type="search" name="q" value="<?php echo esc_attr($args['q'] ?? ''); ?>" aria-label="Tìm Tên Dự Án" placeholder="Tìm Tên Dự Án..." class="field py-2.5 pl-10 pr-3">
  </div>
  <?php endif; ?>
  <?php if ($isHome) : ?><button type="submit" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-primary hover:bg-primaryDark text-white font-semibold text-sm transition-colors"><?php echo abcIcon('search'); ?>Tìm Kiếm</button><?php else : ?><noscript><button type="submit" class="btn btnMain">Lọc</button></noscript><?php endif; ?>
</form>
<?php if (!$isHome) : ?>
<div class="mt-3 mb-6 flex flex-wrap items-center justify-between gap-3 text-sm min-h-8">
  <p class="text-mutedText" data-filter-count aria-live="polite">Hiển Thị <?php echo (int) $args['count']; ?> <?php echo esc_html($args['noun']); ?></p>
  <button type="button" class="btnSoft" data-filter-reset<?php echo array_filter($state, 'strlen') || !empty($args['q']) ? '' : ' hidden'; ?>><?php echo abcIcon('rotate-ccw', 'w-3.5 h-3.5'); ?>Xóa Bộ Lọc</button>
</div>
<?php endif;