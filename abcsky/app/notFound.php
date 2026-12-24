<?php
defined('ABSPATH') || exit;
abcHeader();
?>
<main class="pt-36 pb-28 min-h-[75vh]" id="main">
  <div class="max-w-xl mx-auto px-6 text-center">
    <span class="tile w-16 h-16 rounded-2xl mx-auto mb-4"><?php echo abcIcon('file-question-mark', 'w-8 h-8'); ?></span>
    <span class="block text-xs font-semibold tracking-wider text-primary">404</span>
    <h1 class="text-3xl sm:text-4xl text-ink mt-2">Không Tìm Thấy Trang</h1>
    <p class="text-mutedText mt-3">Trang bạn mở không tồn tại hoặc đã được gỡ bỏ</p>
    <div class="mt-6 flex flex-wrap justify-center gap-3"><a href="<?php echo esc_url(home_url('/')); ?>" class="btn btnMain">Về Trang Chủ<?php echo abcIcon('arrow-right'); ?></a><a href="<?php echo esc_url(home_url('/projects/')); ?>" class="btn btnLine">Xem Dự Án</a></div>
  </div>
</main>
<?php abcFooter();