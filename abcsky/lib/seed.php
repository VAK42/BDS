<?php
defined('ABSPATH') || exit;
add_action('after_switch_theme', 'abcSeedImport');
add_action('admin_init', 'abcSeedImport');
function abcSeedAny($type) {
  return get_posts(['post_type' => $type, 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids']);
}
function abcSeedText($html) {
  return str_replace(['{{img}}', '{{home}}'], [ABC_URI . '/misc/img', untrailingslashit(home_url())], (string) $html);
}
function abcSeedPost($type, $title, $camel, $extra = [], $metaKey = '', $meta = null) {
  if ($metaKey) $extra['meta_input'][$metaKey] = $meta;
  $id = wp_insert_post(wp_slash($extra + [
    'post_type' => $type,
    'post_status' => 'publish',
    'post_title' => $title,
    'post_name' => strtolower($camel),
  ]));
  return $id && !is_wp_error($id) ? $id : 0;
}
function abcSeedTrans($key) {
  $t = abcJson('translations')[$key] ?? null;
  return $t ? ['abcTrans' => $t] : [];
}
function abcSeedProjects() {
  foreach (abcJson('seed')['projects'] ?? [] as $order => $item) {
    $found = get_posts(['post_type' => 'project', 'post_status' => 'any', 'numberposts' => 1, 'title' => $item['title'], 'fields' => 'ids']);
    if (!$found) abcSeedPost('project', $item['title'], $item['camelSlug'], ['menu_order' => $order], 'abcData', $item['meta']);
  }
}
function abcSeedProjectIds() {
  $ids = [];
  foreach (abcSeedAny('project') as $id) $ids[mb_strtolower(abcPlain(get_post_field('post_title', $id)))] = $id;
  return $ids;
}
function abcSeedListings($ids) {
  if (abcSeedAny('listing')) return;
  foreach (abcJson('listings') as $order => $item) {
    $meta = $item;
    $meta['proj'] = (string) ($ids[mb_strtolower($item['proj'])] ?? '');
    unset($meta['title'], $meta['content'], $meta['uuid']);
    abcSeedPost('listing', $item['title'], abcCamelSlug($item['title']), ['menu_order' => $order, 'meta_input' => ['uuid' => $item['uuid']] + abcSeedTrans($item['uuid']), 'post_content' => abcSeedText($item['content'] ?? '')], 'listingData', $meta);
  }
}
function abcSeedBanners($ids) {
  if (abcSeedAny('banner')) return;
  foreach (abcJson('seed')['banners'] ?? [] as $order => $item) {
    $meta = $item['meta'];
    $meta['project'] = (string) ($ids[mb_strtolower($meta['project'])] ?? '');
    abcSeedPost('banner', $item['title'], abcCamelSlug($item['title']), ['menu_order' => $order], 'abcData', $meta);
  }
}
function abcSeedPages() {
  $pages = [
    ['home', 'Trang Chủ', ''],
    ['news', 'Tin Tức', ''],
    ['listings', 'Sản Phẩm', ''],
    ['aboutUs', 'Về Chúng Tôi', ''],
    ['contact', 'Liên Hệ', ''],
    ['privacyPolicy', 'Chính Sách Bảo Mật', abcSeedText(abcJson('seed')['privacy'] ?? '')],
  ];
  $ids = [];
  foreach ($pages as [$camel, $title, $content]) {
    $page = get_page_by_path(strtolower($camel));
    $ids[$camel] = $page ? $page->ID : abcSeedPost('page', $title, $camel, ['post_content' => $content, 'meta_input' => $camel === 'privacyPolicy' ? abcSeedTrans('privacy') : []]);
    if ($ids[$camel]) update_post_meta($ids[$camel], 'camelSlug', $camel);
  }
  if (get_option('show_on_front') !== 'page' && $ids['home'] && $ids['news']) {
    update_option('page_on_front', $ids['home']);
    update_option('page_for_posts', $ids['news']);
    update_option('show_on_front', 'page');
  }
  $privacy = (int) get_option('wp_page_for_privacy_policy');
  if (!$privacy || get_post_status($privacy) !== 'publish') update_option('wp_page_for_privacy_policy', $ids['privacyPolicy']);
}
function abcSeedPosts() {
  $samples = array_filter([get_page_by_path('hello-world', OBJECT, 'post'), get_page_by_path('sample-page')]);
  $sampleIds = array_map(fn($p) => $p->ID, $samples);
  if (array_diff(abcSeedAny('post'), $sampleIds)) return;
  $data = abcJson('posts');
  $cats = [];
  foreach ($data['categories'] ?? [] as $c) {
    $slug = strtolower($c['camelSlug']);
    $term = term_exists($slug, 'category') ?: wp_insert_term($c['name'], 'category', ['slug' => $slug]);
    if (is_wp_error($term)) continue;
    $cats[$c['camelSlug']] = (int) (is_array($term) ? $term['term_id'] : $term);
    update_term_meta($cats[$c['camelSlug']], 'camelSlug', $c['camelSlug']);
  }
  foreach ($data['posts'] ?? [] as $p) {
    abcSeedPost('post', $p['title'], $p['camelSlug'], [
      'post_date' => $p['date'],
      'post_excerpt' => $p['excerpt'],
      'post_content' => abcSeedText($p['content']),
      'post_category' => array_values(array_intersect_key($cats, array_flip($p['categories']))),
      'meta_input' => ['camelSlug' => $p['camelSlug'], 'uuid' => $p['uuid'], 'thumbUrl' => $p['thumb'] ?? ''] + abcSeedTrans($p['uuid']),
    ]);
  }
  foreach ($sampleIds as $id) wp_delete_post($id, true);
}
function abcSeedCategory() {
  $old = get_term((int) get_option('default_category'), 'category');
  if (!$old || is_wp_error($old) || $old->slug !== 'uncategorized') return;
  $next = get_term_by('slug', strtolower(abcJson('posts')['categories'][0]['camelSlug'] ?? ''), 'category');
  if (!$next) return;
  update_option('default_category', $next->term_id);
  if (!$old->count) wp_delete_term($old->term_id, 'category');
}
function abcSeedImport() {
  if (get_option('abcDbVersion') || get_transient('abcSeedLock')) return;
  set_transient('abcSeedLock', 1, 5 * MINUTE_IN_SECONDS);
  if (!defined('ABC_SEEDING')) define('ABC_SEEDING', true);
  if (function_exists('set_time_limit')) @set_time_limit(300);
  if (get_option('permalink_structure') !== '/%postname%/') {
    global $wp_rewrite;
    $wp_rewrite->set_permalink_structure('/%postname%/');
  }
  if (!get_option('timezone_string') && !(float) get_option('gmt_offset')) update_option('timezone_string', 'Asia/Ho_Chi_Minh');
  if (in_array(get_option('blogname'), ['', 'My WordPress Website', 'WordPress'], true)) update_option('blogname', abcOpt('brandTagline') . ' ' . abcOpt('brand'));
  abcSeedPages();
  abcSeedProjects();
  $ids = abcSeedProjectIds();
  abcSeedListings($ids);
  abcSeedBanners($ids);
  abcSeedPosts();
  abcSeedCategory();
  update_option('default_comment_status', 'closed');
  update_option('abcDbVersion', abcDbLatest());
  delete_transient('abcSeedLock');
  flush_rewrite_rules();
}