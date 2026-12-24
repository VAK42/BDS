<?php
defined('ABSPATH') || exit;
$posts = get_posts(['numberposts' => 4]);
if (!$posts) return;
$first = array_shift($posts);
?>
<section class="block1 later" id="news">
  <div class="wrap">
    <?php abcComponent('sectionHead', ['key' => 'homeNews', 'link' => [abcNewsUrl(), 'Xem Bài Viết Khác']]); ?>
    <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_0.8fr] gap-7 rv">
      <?php abcComponent('postCard', ['post' => $first, 'tag' => 'h3']); ?>
      <div class="flex flex-col gap-4">
        <?php foreach ($posts as $p) : ?>
        <a href="<?php echo esc_url(get_permalink($p)); ?>" class="card cardHover group flex gap-4 p-3">
          <span class="w-28 h-24 rounded-xl overflow-hidden shrink-0 bg-surfaceAlt"><?php echo abcImgTag(abcPostThumb($p), '', ['class' => 'cover']); ?></span>
          <div class="min-w-0">
            <span class="flex gap-3 text-xs text-mutedText"><time datetime="<?php echo esc_attr(get_the_date('c', $p)); ?>"><?php echo esc_html(get_the_date('d/m/Y', $p)); ?></time><span><?php echo (int) abcReadingTime($p); ?> Phút Đọc</span></span>
            <h3 class="text-sm sm:text-base text-ink mt-1 line-clamp-2 group-hover:text-primary transition-colors"><?php echo esc_html(abcPlain(get_the_title($p))); ?></h3>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>