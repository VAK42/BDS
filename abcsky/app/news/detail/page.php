<?php
defined('ABSPATH') || exit;
the_post();
$id = get_the_ID();
$isPost = is_singular('post');
$thumb = $isPost ? abcPostThumb($id) : '';
$raw = abcTokens((string) get_post_field('post_content', $id));
$firstImg = preg_match('#<img[^>]+src=["\']([^"\']+)#i', $raw, $m) ? $m[1] : '';
if ($thumb === abcImg(abcOpt('newsImg')) || abcImgKey($firstImg) === abcImgKey($thumb)) $thumb = '';
$cat = abcPostCat($id);
$share = rawurlencode((string) get_permalink());
$related = $isPost ? get_posts(['numberposts' => 3, 'post__not_in' => [$id], 'category__in' => wp_get_post_categories($id)]) : [];
[, $ctaTitle, $ctaText] = abcSection('postCta');
abcHeader();
?>
<main class="pt-28 pb-24 min-h-[75vh]" id="main">
  <article class="max-w-[860px] mx-auto px-5 sm:px-6">
    <header class="mb-8">
      <?php abcComponent('breadcrumb'); ?>
      <h1 class="text-3xl sm:text-4xl text-ink leading-tight"><?php echo esc_html(abcPlain(get_the_title())); ?></h1>
      <?php if ($isPost) : ?>
      <div class="flex flex-wrap items-center gap-4 text-xs text-mutedText font-medium mt-4">
        <span class="inline-flex items-center gap-1"><?php echo abcIcon('calendar', 'w-3.5 h-3.5 text-primary'); ?><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time></span>
        <?php if ($cat) : ?><a href="<?php echo esc_url(get_term_link($cat)); ?>" class="text-primary hover:underline"><?php echo esc_html($cat->name); ?></a><?php endif; ?>
        <span class="inline-flex items-center gap-1"><?php echo abcIcon('clock', 'w-3.5 h-3.5 text-primary'); ?><span><?php echo (int) abcReadingTime(); ?> Phút Đọc</span></span>
        <span class="inline-flex items-center gap-1"><?php echo abcIcon('eye', 'w-3.5 h-3.5 text-primary'); ?><span data-views><?php echo (int) abcPostViews(); ?> Lượt Xem</span></span>
      </div>
      <?php endif; ?>
    </header>
    <?php if ($thumb) : ?><figure class="mb-7 rounded-2xl overflow-hidden border border-line"><?php echo abcImgTag($thumb, get_the_title(), ['class' => 'w-full h-auto', 'priority' => true]); ?></figure><?php endif; ?>
    <div class="wpContent card rounded-3xl p-6 sm:p-10 text-base leading-relaxed"<?php echo abcTransAttr($id); ?>><?php the_content(); wp_link_pages(); ?></div>
    <?php if ($isPost) : ?>
    <div class="card mt-6 flex flex-wrap items-center gap-2.5 px-5 py-4 text-sm">
      <span class="inline-flex items-center gap-1.5 font-semibold text-ink"><?php echo abcIcon('share-2', 'w-4 h-4 text-primary'); ?><span>Chia Sẻ:</span></span>
      <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr($share); ?>" target="_blank" rel="noopener" class="btnSoft py-2">Facebook</a>
      <a href="https://zalo.me/share?url=<?php echo esc_attr($share); ?>" target="_blank" rel="noopener" class="btnSoft py-2">Zalo</a>
      <button type="button" data-copy="<?php echo esc_url(get_permalink()); ?>" class="btnSoft py-2"><?php echo abcIcon('copy', 'w-3.5 h-3.5'); ?>Sao Chép Link</button>
    </div>
    <?php endif; ?>
    <aside class="mt-9 flex flex-wrap items-center justify-between gap-5 bg-primarySoft border border-primary/20 rounded-2xl p-7"><div><h2 class="text-xl text-ink"><?php echo esc_html($ctaTitle); ?></h2><p class="text-sm text-mutedText mt-1"><?php echo esc_html($ctaText); ?></p></div><a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btnMain">Nhận Tư Vấn Miễn Phí<?php echo abcIcon('arrow-right'); ?></a></aside>
    <?php if ($related) : ?>
    <section class="mt-14"><h2 class="text-2xl text-ink mb-5">Bài Viết Liên Quan</h2><div class="grid grid-cols-1 sm:grid-cols-3 gap-5"><?php foreach ($related as $r) abcComponent('postCard', ['post' => $r, 'tag' => 'h3', 'short' => true]); ?></div></section>
    <?php endif; ?>
  </article>
</main>
<?php abcFooter();