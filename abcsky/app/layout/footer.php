<?php
defined('ABSPATH') || exit;
$tel = abcTel();
$zalo = abcOpt('zalo');
$messenger = abcOpt('messenger');
$socials = array_filter(['facebook' => 'Facebook', 'youtube' => 'YouTube', 'tiktok' => 'TikTok'], fn($k) => abcOpt($k) !== '', ARRAY_FILTER_USE_KEY);
$link = 'hover:text-primary transition-colors inline-block py-1';
?>
<footer class="later bg-white border-t border-line text-mutedText pt-16 pb-24 sm:pb-10">
  <div class="wrap">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-line">
      <div>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center gap-2.5 text-ink font-semibold mb-4"><?php echo abcImgTag(abcOpt('logo'), '', ['class' => 'h-10 w-auto object-contain']); ?><span class="leading-tight"><?php echo esc_html(abcOpt('brand')); ?><span class="block font-medium text-[11px] text-mutedText"><?php echo esc_html(abcOpt('brandTagline')); ?></span></span></a>
        <p class="text-sm leading-relaxed"><?php echo esc_html(abcOpt('footerText')); ?></p>
      </div>
      <div>
        <h2 class="text-ink mb-3 text-sm">Khám Phá</h2>
        <ul class="space-y-1 text-sm">
          <?php foreach (abcRows('navItems') as $r) : ?><li><a href="<?php echo esc_url(abcUrl($r[1] ?? '/')); ?>" class="<?php echo $link; ?>"><?php echo esc_html($r[0]); ?></a></li><?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h2 class="text-ink mb-3 text-sm">Dự Án Nổi Bật</h2>
        <ul class="space-y-1 text-sm">
          <?php foreach (abcFeatured() as $p) : ?><li><a href="<?php echo esc_url($p['url']); ?>" class="<?php echo $link; ?>"><?php echo esc_html($p['name']); ?></a></li><?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h2 class="text-ink mb-3 text-sm">Liên Hệ</h2>
        <ul class="space-y-2 text-sm">
          <li class="flex items-center gap-2.5"><?php echo abcIcon('smartphone', 'w-4 h-4 text-primary'); ?><a href="tel:<?php echo esc_attr($tel); ?>" class="<?php echo $link; ?>"><?php echo esc_html(abcOpt('hotline')); ?></a></li>
          <li class="flex items-start gap-2.5"><?php echo abcIcon('map-pin', 'w-4 h-4 text-primary mt-0.5'); ?><span><?php echo esc_html(abcOpt('address')); ?></span></li>
          <li class="flex items-center gap-2.5"><?php echo abcIcon('at-sign', 'w-4 h-4 text-primary'); ?><a href="mailto:<?php echo esc_attr(abcOpt('email')); ?>" class="<?php echo $link; ?>"><?php echo esc_html(abcOpt('email')); ?></a></li>
        </ul>
        <div class="flex items-center gap-2.5 mt-4">
          <?php foreach ($socials as $k => $l) : ?><a href="<?php echo esc_url(abcOpt($k)); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr($l); ?>" class="social"><?php echo abcIcon($k); ?></a><?php endforeach; ?>
          <?php if ($zalo) : ?><a href="<?php echo esc_url($zalo); ?>" target="_blank" rel="noopener" class="social">Zalo</a><?php endif; ?>
        </div>
      </div>
    </div>
    <p class="mt-6 text-xs leading-relaxed"><?php echo esc_html(abcOpt('footerNote')); ?></p>
    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 text-xs">
      <span>&copy; <?php echo esc_html(wp_date('Y') . ' ' . abcOpt('brand')); ?> - <span><?php echo esc_html(abcOpt('copyright')); ?></span></span>
      <a href="<?php echo esc_url(abcPrivacyUrl()); ?>" class="hover:text-primary underline py-1">Chính Sách Bảo Mật</a>
    </div>
  </div>
</footer>
<div class="fixed right-3 bottom-4 min-[1420px]:right-5 sm:bottom-5 z-40 flex flex-col items-center gap-2.5" id="dock">
  <button type="button" id="dockTop" aria-label="Lên Đầu Trang" class="dockTop btnRound w-11 h-11 shadow-md"><?php echo abcIcon('arrow-up'); ?></button>
  <?php if ($zalo) : ?><a href="<?php echo esc_url($zalo); ?>" target="_blank" rel="noopener" class="social w-11 h-11 text-xs shadow-md">Zalo</a><?php endif; ?>
  <?php if ($messenger) : ?><a href="<?php echo esc_url($messenger); ?>" target="_blank" rel="noopener" aria-label="Chat Messenger" class="social w-11 h-11 shadow-md"><?php echo abcIcon('message-circle', 'w-5 h-5'); ?></a><?php endif; ?>
  <a href="tel:<?php echo esc_attr($tel); ?>" aria-label="<?php echo esc_attr('Gọi ' . abcOpt('hotline')); ?>" class="w-11 h-11 rounded-full bg-primary hover:bg-primaryDark text-white flex items-center justify-center shadow-md transition-colors"><?php echo abcIcon('phone', 'w-5 h-5'); ?></a>
</div>
<div class="fixed inset-x-0 bottom-0 z-[55] bg-white border-t-2 border-primary py-3 shadow-2xl" id="cmpBar" hidden>
  <div class="wrap flex items-center justify-between gap-4 flex-wrap">
    <div class="flex flex-wrap gap-2 items-center" id="cmpPicked"></div>
    <div class="flex items-center gap-2.5">
      <button type="button" id="cmpClear" class="btnSoft py-2">Xóa</button>
      <button type="button" id="cmpOpen" class="btn btnMain px-5 py-2"></button>
    </div>
  </div>
</div>
<dialog class="m-auto w-[min(1040px,94vw)] max-h-[88vh] rounded-2xl p-0 bg-white border border-line shadow-2xl" id="cmpModal" aria-labelledby="cmpTitle">
  <div class="flex items-center justify-between px-6 py-4 border-b border-line"><h2 class="text-lg text-ink" id="cmpTitle">So Sánh Dự Án</h2><button type="button" data-close aria-label="Đóng" class="btnRound w-10 h-10"><?php echo abcIcon('x'); ?></button></div>
  <div class="p-6 overflow-auto max-h-[74vh]" id="cmpTable"></div>
</dialog>
<dialog class="m-auto w-[min(1080px,94vw)] max-h-[92vh] rounded-2xl p-4 bg-white border border-line shadow-2xl" id="lightbox" aria-label="Xem Ảnh">
  <div class="flex items-center justify-between gap-4 mb-3"><p class="text-sm font-semibold text-ink min-w-0 truncate" id="lbCaption"></p><span class="flex items-center gap-3 shrink-0"><span class="text-sm text-mutedText" id="lbCount"></span><button type="button" data-close aria-label="Đóng" class="btnRound w-10 h-10"><?php echo abcIcon('x'); ?></button></span></div>
  <div class="relative flex items-center justify-center bg-surfaceAlt rounded-xl overflow-hidden min-h-[300px]">
    <button type="button" data-step="-1" aria-label="Ảnh Trước" class="btnRound absolute left-3 w-11 h-11"><?php echo abcIcon('chevron-left', 'w-5 h-5'); ?></button>
    <img alt="" class="max-h-[74vh] max-w-full object-contain" id="lbImg" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==">
    <button type="button" data-step="1" aria-label="Ảnh Tiếp Theo" class="btnRound absolute right-3 w-11 h-11"><?php echo abcIcon('chevron-right', 'w-5 h-5'); ?></button>
  </div>
</dialog>
<div class="toastMsg fixed bottom-6 left-1/2 z-[80] bg-white border border-primary/40 text-ink px-5 py-3 rounded-2xl text-sm font-medium shadow-xl max-w-[92vw] text-center" id="toast" role="status"></div>
<?php wp_footer(); ?>
</body>
</html>