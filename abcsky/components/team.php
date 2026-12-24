<?php
defined('ABSPATH') || exit;
?>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
  <?php foreach (abcRows('team') as $t) : ?>
  <div class="card p-6 flex flex-col gap-2 hover:border-primary/40 hover:shadow-md transition-all">
    <span class="tile w-12 h-12 rounded-xl mb-1"><?php echo abcIcon('user', 'w-6 h-6'); ?></span>
    <h3 class="text-ink text-base"><?php echo esc_html($t[0]); ?></h3>
    <span class="text-xs font-semibold text-primary"><?php echo esc_html($t[1] ?? ''); ?></span>
    <p class="text-sm text-mutedText leading-relaxed flex-1"><?php echo esc_html($t[2] ?? ''); ?></p>
    <?php if (!empty($t[3])) : ?><span class="chip self-start mt-1"><?php echo esc_html($t[3]); ?></span><?php endif; ?>
  </div>
  <?php endforeach; ?>
</div>