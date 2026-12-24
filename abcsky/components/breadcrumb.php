<?php
defined('ABSPATH') || exit;
$dark = !empty($args['dark']);
$hover = $dark ? 'hover:text-white' : 'hover:text-primary';
?>
<nav class="text-xs mb-3 <?php echo $dark ? 'text-white/80' : 'text-mutedText'; ?>" aria-label="Đường Dẫn">
  <ol class="flex flex-wrap items-center gap-2">
    <?php foreach (abcCrumbs() as $i => [$name, $url]) : ?>
    <li class="flex items-center gap-2"><?php if ($i) : ?><span aria-hidden="true">/</span><?php endif; ?><?php if ($url) : ?><a href="<?php echo esc_url($url); ?>" class="<?php echo $hover; ?>"><?php echo esc_html($name); ?></a><?php else : ?><span class="<?php echo $dark ? 'text-white' : 'text-ink'; ?>" aria-current="page"><?php echo esc_html($name); ?></span><?php endif; ?></li>
    <?php endforeach; ?>
  </ol>
</nav>