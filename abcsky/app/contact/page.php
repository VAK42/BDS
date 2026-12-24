<?php
defined('ABSPATH') || exit;
abcHeader();
[, $formTitle, $formText] = abcSection('leadFull');
?>
<main class="pt-28 pb-24 min-h-[75vh]" id="main">
  <div class="wrap space-y-20">
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
      <div>
        <?php abcComponent('breadcrumb'); ?>
        <?php abcComponent('sectionHead', ['key' => 'pageContact', 'tag' => 'h1', 'class' => '']); ?>
        <?php abcComponent('contactInfo'); ?>
      </div>
      <div class="card rounded-3xl p-7 sm:p-9 shadow-sm">
        <h2 class="text-2xl text-ink"><?php echo esc_html($formTitle); ?></h2>
        <p class="text-sm text-mutedText mt-1"><?php echo esc_html($formText); ?></p>
        <?php abcComponent('leadForm', ['full' => true, 'topic' => 'Trang Liên Hệ']); ?>
      </div>
    </section>
    <?php if (abcOpt('contactExpTitle')) : ?>
    <section class="pt-14 border-t border-line grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
      <div>
        <span class="eyebrow">Kinh Nghiệm</span>
        <h2 class="text-2xl sm:text-3xl text-ink mt-2 mb-4"><?php echo esc_html(abcOpt('contactExpTitle')); ?></h2>
        <?php foreach (array_filter([abcOpt('contactExpText1'), abcOpt('contactExpText2')]) as $t) : ?><p class="text-sm sm:text-base text-mutedText leading-relaxed mb-4"><?php echo esc_html($t); ?></p><?php endforeach; ?>
      </div>
      <div class="rounded-2xl overflow-hidden border border-line"><?php echo abcImgTag(abcOpt('contactExpImg'), abcOpt('contactExpTitle'), ['class' => 'w-full h-80 sm:h-96 object-cover']); ?></div>
    </section>
    <?php endif; ?>
    <?php if (abcRows('faqs')) : ?>
    <section class="pt-14 border-t border-line">
      <?php abcComponent('sectionHead', ['key' => 'faq', 'size' => 'text-2xl sm:text-3xl', 'class' => 'mb-6']); ?>
      <?php abcComponent('faq', ['class' => 'grid grid-cols-1 md:grid-cols-2 gap-3']); ?>
    </section>
    <?php endif; ?>
  </div>
</main>
<?php abcFooter();