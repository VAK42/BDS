<?php
defined('ABSPATH') || exit;
[$eyebrow, $title, $text] = isset($args['data']) ? $args['data'] : abcSection($args['key'] ?? '');
$tag = $args['tag'] ?? 'h2';
$center = !empty($args['center']);
$size = $args['size'] ?? 'text-3xl sm:text-4xl';
$link = $args['link'] ?? null;
?>
<div class="<?php echo $center ? 'text-center max-w-3xl mx-auto' : 'flex flex-wrap justify-between items-end gap-6'; ?> <?php echo esc_attr($args['class'] ?? 'mb-10'); ?><?php echo $tag === 'h1' ? '' : ' rv'; ?>">
  <div class="<?php echo $center ? '' : 'max-w-3xl'; ?>">
    <?php if ($eyebrow !== '') : ?><span class="eyebrow"><?php echo esc_html($eyebrow); ?></span><?php endif; ?>
    <<?php echo $tag; ?> class="<?php echo esc_attr($size); ?> <?php echo $center ? 'text-primary' : 'text-ink'; ?> mt-2 leading-tight"><?php echo esc_html($title); ?></<?php echo $tag; ?>>
    <?php if ($text !== '' && empty($args['noText'])) : ?><p class="text-mutedText mt-3 text-sm sm:text-base leading-relaxed"><?php echo esc_html($text); ?></p><?php endif; ?>
  </div>
  <?php if ($link) : ?><a href="<?php echo esc_url($link[0]); ?>" class="btn btnLine"><?php echo esc_html($link[1]); ?><?php echo abcIcon('arrow-right'); ?></a><?php endif; ?>
</div>