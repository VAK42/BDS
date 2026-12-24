<?php
defined('ABSPATH') || exit;
?>
<div class="<?php echo esc_attr($args['class'] ?? 'flex flex-col gap-3'); ?>">
  <?php foreach (abcRows('faqs') as $i => $f) : ?>
  <details class="card overflow-hidden"<?php echo $i === 0 && !empty($args['open']) ? ' open' : ''; ?>>
    <summary class="flex items-center justify-between gap-4 px-6 py-4 font-semibold text-ink text-sm sm:text-base list-none"><span><?php echo esc_html($f[0]); ?></span><?php echo abcIcon('plus', 'faqIcon w-5 h-5 text-primary transition-transform duration-200'); ?></summary>
    <p class="px-6 pb-5 text-sm text-mutedText leading-relaxed"><?php echo esc_html($f[1] ?? ''); ?></p>
  </details>
  <?php endforeach; ?>
</div>