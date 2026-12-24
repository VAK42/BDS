<?php
defined('ABSPATH') || exit;
global $wp_query;
$isSearch = is_search();
$term = is_category() || is_tag() ? get_queried_object() : null;
[$eyebrow, $title, $text] = abcSection('pageNews');
if ($isSearch) [$eyebrow, $title, $text] = ['Tìm Kiếm', 'Kết Quả Cho “' . get_search_query(false) . '”', ''];
elseif ($term) [$title, $text] = [$term->name, $term->description];
$cats = array_filter(get_categories(['hide_empty' => true]), fn($c) => $c->slug !== 'uncategorized');
$links = [[abcNewsUrl(), 'Tất Cả Bài Viết', (int) wp_count_posts()->publish, !$isSearch && !$term]];
foreach ($cats as $c) $links[] = [get_term_link($c), $c->name, $c->count, $term && $term->term_id === $c->term_id];
$pages = paginate_links([
  'mid_size' => 1,
  'prev_text' => abcIcon('chevron-left') . '<span class="sr-only">Trang Trước</span>',
  'next_text' => abcIcon('chevron-right') . '<span class="sr-only">Trang Sau</span>',
]);
$n = 0;
abcHeader();
?>
<main class="pt-28 pb-24 min-h-[75vh]" id="main">
  <div class="wrap">
    <?php abcComponent('breadcrumb'); ?>
    <?php abcComponent('sectionHead', ['data' => [$eyebrow, $title, $text], 'tag' => 'h1', 'class' => 'mb-6']); ?>
    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="flex items-stretch max-w-md rounded-full overflow-hidden border border-[#8B9099] focus-within:border-primary transition-colors mb-10">
      <input type="search" name="s" value="<?php echo esc_attr(get_search_query(false)); ?>" required aria-label="Tìm Kiếm Bài Viết" placeholder="Tìm Kiếm Bài Viết..." class="flex-1 min-w-0 px-5 py-2.5 text-sm placeholder:text-mutedText placeholder:opacity-100 focus-visible:outline-none">
      <button type="submit" class="inline-flex items-center gap-1.5 px-6 py-3 bg-primary hover:bg-primaryDark text-white text-sm font-semibold transition-colors"><?php echo abcIcon('search'); ?><span>Tìm Kiếm</span></button>
    </form>
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-8 items-start">
      <div>
        <?php if (have_posts()) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6"><?php foreach ($wp_query->posts as $post) { $n++; abcComponent('postCard', ['post' => $post, 'lazy' => $n > 2, 'priority' => $n === 1]); } ?></div>
        <?php if ($pages) : ?><nav class="pager" aria-label="Phân Trang"><?php echo $pages; ?></nav><?php endif; ?>
        <?php else : ?>
        <p class="card p-8 text-center text-sm text-mutedText">Chưa Có Bài Viết Phù Hợp</p>
        <?php endif; ?>
      </div>
      <aside class="lg:sticky lg:top-24 space-y-6">
        <div class="card p-6">
          <h2 class="text-base text-ink pb-3 mb-2 border-b border-line">Danh Mục</h2>
          <ul class="text-sm"><?php foreach ($links as [$url, $label, $count, $on]) : ?><li><a href="<?php echo esc_url($url); ?>" class="flex items-center justify-between py-1.5 hover:text-primary transition-colors <?php echo $on ? 'text-primary font-semibold' : 'text-ink'; ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>><span><?php echo esc_html($label); ?></span><span class="text-xs text-mutedText"><?php echo (int) $count; ?></span></a></li><?php endforeach; ?></ul>
        </div>
        <div class="card p-6">
          <h2 class="text-base text-ink pb-3 mb-4 border-b border-line">Bài Viết Mới Nhất</h2>
          <ul class="space-y-4"><?php foreach (get_posts(['numberposts' => 5]) as $lp) : ?><li><a href="<?php echo esc_url(get_permalink($lp)); ?>" class="group flex gap-3 items-start"><span class="w-16 h-14 rounded-lg overflow-hidden shrink-0 bg-surfaceAlt"><?php echo abcImgTag(abcPostThumb($lp), '', ['class' => 'cover']); ?></span><span class="min-w-0"><b class="text-xs text-ink group-hover:text-primary transition-colors line-clamp-2 leading-snug"><?php echo esc_html(abcPlain(get_the_title($lp))); ?></b><span class="block text-[11px] text-mutedText mt-1"><?php echo esc_html(get_the_date('d/m/Y', $lp)); ?></span></span></a></li><?php endforeach; ?></ul>
        </div>
      </aside>
    </div>
  </div>
</main>
<?php abcFooter();