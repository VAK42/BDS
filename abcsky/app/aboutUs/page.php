<?php
defined('ABSPATH') || exit;
abcHeader();
$head = 'text-2xl sm:text-3xl';
$quote = abcOpt('ceoQuoteText');
?>
<main class="pt-28 min-h-[75vh]" id="main">
  <div class="wrap space-y-20 pb-20">
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div>
        <?php abcComponent('breadcrumb'); ?>
        <?php abcComponent('sectionHead', ['key' => 'pageAbout', 'tag' => 'h1', 'class' => 'mb-4']); ?>
        <div class="space-y-3 text-sm sm:text-base text-mutedText leading-relaxed"><?php foreach (abcCol(abcOpt('aboutIntro')) as $p) : ?><p><?php echo esc_html($p); ?></p><?php endforeach; ?></div>
        <?php if ($quote) : ?><blockquote class="mt-6 border-l-2 border-primary pl-4 text-sm italic text-mutedText"><p><?php echo esc_html($quote); ?></p><cite class="not-italic block mt-1.5 font-semibold text-ink"><?php echo esc_html(abcOpt('ceoQuoteAuthor')); ?></cite></blockquote><?php endif; ?>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <?php foreach (['aboutImg' => 'Đội Ngũ ', 'teamImg' => 'Văn Phòng '] as $k => $alt) echo abcImgTag(abcOpt($k), $alt . abcOpt('brand'), ['class' => 'w-full h-72 object-cover rounded-2xl border border-line' . ($k === 'teamImg' ? ' mt-8' : ''), 'lazy' => false, 'priority' => $k === 'aboutImg']); ?>
      </div>
    </section>
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4" aria-label="Số Liệu">
      <?php foreach (abcRows('aboutStats') as $r) : ?><div class="card p-6 text-center"><b class="block text-2xl sm:text-3xl text-primary"><?php echo esc_html(abcTokens($r[0])); ?></b><span class="text-sm text-mutedText mt-1 block"><?php echo esc_html($r[1] ?? ''); ?></span></div><?php endforeach; ?>
    </section>
    <?php if (abcRows('aboutValues')) : ?>
    <section>
      <?php abcComponent('sectionHead', ['key' => 'aboutValues', 'size' => $head, 'class' => 'mb-6']); ?>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach (abcRows('aboutValues') as $i => $r) : ?><div class="card p-6"><span class="text-xs font-semibold text-primary"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span><h3 class="text-lg text-ink mt-2 mb-2"><?php echo esc_html($r[0]); ?></h3><p class="text-sm text-mutedText leading-relaxed"><?php echo esc_html($r[1] ?? ''); ?></p></div><?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
    <?php if (abcRows('team')) : ?>
    <section>
      <?php abcComponent('sectionHead', ['key' => 'team', 'size' => $head, 'class' => 'mb-6']); ?>
      <?php abcComponent('team'); ?>
    </section>
    <?php endif; ?>
    <?php if (abcRows('aboutServices')) : ?>
    <section>
      <?php abcComponent('sectionHead', ['key' => 'aboutServices', 'size' => $head, 'class' => 'mb-6']); ?>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php foreach (abcRows('aboutServices') as $r) : ?><div class="card p-5 flex gap-3.5"><span class="tile w-9 h-9"><?php echo abcIcon('check'); ?></span><div><h3 class="text-ink text-sm sm:text-base"><?php echo esc_html($r[0]); ?></h3><p class="text-sm text-mutedText mt-1"><?php echo esc_html($r[1] ?? ''); ?></p></div></div><?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
    <?php if (abcRows('partners')) : ?>
    <section>
      <?php abcComponent('sectionHead', ['key' => 'aboutPartners', 'size' => $head, 'class' => 'mb-6']); ?>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <?php foreach (abcRows('partners') as $r) : ?>
        <div class="card p-6">
          <div class="flex items-start justify-between gap-2 mb-2"><h3 class="text-base text-ink"><?php echo esc_html($r[0]); ?></h3><?php if (!empty($r[1])) : ?><span class="chip text-[11px] shrink-0"><?php echo esc_html($r[1]); ?></span><?php endif; ?></div>
          <p class="text-sm text-mutedText mb-3"><?php echo esc_html($r[2] ?? ''); ?></p>
          <div class="flex flex-wrap gap-2">
            <?php foreach (array_filter(array_map('trim', explode("\n", (string) ($r[3] ?? '')))) as $n) : $p = abcProjectByName($n); ?><?php if ($p) : ?><a href="<?php echo esc_url($p['url']); ?>" class="btnSoft"><?php echo esc_html($p['name']); ?></a><?php else : ?><span class="chipLine"><?php echo esc_html($n); ?></span><?php endif; ?><?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
    <?php if (abcRows('aboutMilestones')) : ?>
    <section>
      <?php abcComponent('sectionHead', ['key' => 'aboutMilestones', 'size' => $head, 'class' => 'mb-6']); ?>
      <ol class="space-y-4 border-l-2 border-primarySoft pl-6">
        <?php foreach (abcRows('aboutMilestones') as $r) : ?><li class="relative"><span class="absolute -left-[31px] top-1.5 w-3 h-3 rounded-full bg-primary"></span><b class="text-primary text-sm"><?php echo esc_html($r[0]); ?></b><p class="text-sm text-ink mt-0.5"><?php echo esc_html($r[1] ?? ''); ?></p></li><?php endforeach; ?>
      </ol>
    </section>
    <?php endif; ?>
    <?php if (abcRows('clientStories')) : ?>
    <section class="pt-14 border-t border-line">
      <?php abcComponent('sectionHead', ['key' => 'aboutStories', 'center' => true]); ?>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach (abcRows('clientStories') as $r) : ?>
        <figure class="card p-6 flex flex-col justify-between gap-5">
          <div>
            <h3 class="text-xs uppercase tracking-wider text-ink mb-3"><?php echo esc_html($r[0]); ?></h3>
            <blockquote class="text-sm text-mutedText leading-relaxed"><?php echo esc_html($r[1] ?? ''); ?></blockquote>
          </div>
          <figcaption class="pt-4 border-t border-line flex items-center gap-3"><span class="tile w-10 h-10"><?php echo abcIcon('user', 'w-5 h-5'); ?></span><span><b class="block text-sm text-ink"><?php echo esc_html($r[2] ?? ''); ?></b><span class="block text-[11px] font-semibold uppercase tracking-wider text-primary"><?php echo esc_html($r[3] ?? ''); ?></span></span></figcaption>
        </figure>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
  </div>
  <?php abcComponent('principles', ['key' => 'aboutPrinciples']); ?>
</main>
<?php abcFooter();