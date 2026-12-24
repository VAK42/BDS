<?php
defined('ABSPATH') || exit;
$post = $args['post'];
$cat = abcPostCat($post);
$views = abcPostViews($post);
$tag = $args['tag'] ?? 'h2';
?>
<a href="<?php echo esc_url(get_permalink($post)); ?>" class="card cardHover group flex flex-col overflow-hidden">
  <span class="block aspect-[16/10] overflow-hidden bg-surfaceAlt"><?php echo abcImgTag(abcPostThumb($post), '', ['class' => 'cover zoom', 'lazy' => $args['lazy'] ?? true, 'priority' => !empty($args['priority'])]); ?></span>
  <div class="p-5 flex flex-col gap-2 flex-1">
    <?php if ($cat) : ?><span class="text-[11px] font-semibold uppercase tracking-wider text-primary"><?php echo esc_html($cat->name); ?></span><?php endif; ?>
    <<?php echo $tag; ?> class="text-lg text-ink leading-snug group-hover:text-primary transition-colors line-clamp-2"><?php echo esc_html(abcPlain(get_the_title($post))); ?></<?php echo $tag; ?>>
    <span class="flex flex-wrap items-center gap-3 text-xs text-mutedText">
      <span class="inline-flex items-center gap-1"><?php echo abcIcon('calendar', 'w-3.5 h-3.5 text-primary'); ?><time datetime="<?php echo esc_attr(get_the_date('c', $post)); ?>"><?php echo esc_html(get_the_date('d/m/Y', $post)); ?></time></span>
      <span><?php echo (int) abcReadingTime($post); ?> Phút Đọc</span>
      <?php if ($views) : ?><span><?php echo (int) $views; ?> Lượt Xem</span><?php endif; ?>
    </span>
    <?php if (empty($args['short'])) : ?><span class="text-sm text-mutedText line-clamp-3"><?php echo esc_html(abcPlain(get_the_excerpt($post))); ?></span><?php endif; ?>
  </div>
</a>