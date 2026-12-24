<?php
defined('ABSPATH') || exit;
const ABC_UUID = '[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}';
function abcEnsureUuid($postId) {
  $u = strtolower(trim((string) get_post_meta($postId, 'uuid', true)));
  if (preg_match('/^' . ABC_UUID . '$/', $u)) return $u;
  $u = preg_replace('/^(.{8})(.{4}).(.{3}).(.{3})(.{12})$/', '$1-$2-4$3-a$4-$5', wp_hash('abcUuid' . $postId));
  update_post_meta($postId, 'uuid', $u);
  return $u;
}
function abcFindByUuid($type, $uuid) {
  $found = get_posts([
    'post_type' => $type,
    'post_status' => 'publish',
    'numberposts' => 1,
    'fields' => 'ids',
    'meta_key' => 'uuid',
    'meta_value' => strtolower($uuid),
  ]);
  return $found ? (int) $found[0] : 0;
}
function abcUniqueSlug($slug, $id, $type) {
  global $wpdb;
  $try = $slug;
  for ($n = 2; $wpdb->get_var($wpdb->prepare("SELECT ID FROM $wpdb->posts WHERE post_name = %s AND post_type = %s AND ID != %d LIMIT 1", $try, $type, $id)); $n++) {
    $try = $slug . $n;
  }
  return $try;
}
function abcCamelLink($postId, $prefix, $link) {
  $cs = (string) get_post_meta($postId, 'camelSlug', true);
  return $cs === '' ? $link : home_url($prefix . $cs . '/');
}
add_action('init', function () {
  add_rewrite_rule('^news/(' . ABC_UUID . ')/?$', 'index.php?abcNewsUuid=$matches[1]', 'top');
  add_rewrite_rule('^listings/(' . ABC_UUID . ')/?$', 'index.php?abcListingUuid=$matches[1]', 'top');
});
add_filter('query_vars', fn($vars) => array_merge($vars, ['abcNewsUuid', 'abcListingUuid']));
add_filter('request', function ($vars) {
  foreach (['name', 'pagename', 'project', 'category_name'] as $k) {
    if (!empty($vars[$k]) && is_string($vars[$k])) $vars[$k] = strtolower($vars[$k]);
  }
  foreach (['abcNewsUuid' => 'post', 'abcListingUuid' => 'listing'] as $k => $type) {
    if (empty($vars[$k])) continue;
    $id = abcFindByUuid($type, (string) $vars[$k]);
    return $id ? ['post_type' => $type, 'p' => $id] : ['error' => '404'];
  }
  return $vars;
});
add_filter('post_type_link', function ($link, $post) {
  if ($post->post_type === 'listing') return home_url('/listings/' . abcEnsureUuid($post->ID) . '/');
  return $post->post_type === 'project' ? abcCamelLink($post->ID, '/projects/', $link) : $link;
}, 10, 2);
add_filter('page_link', fn($link, $id) => (int) get_option('page_on_front') === (int) $id ? $link : abcCamelLink($id, '/', $link), 10, 2);
add_filter('post_link', fn($link, $post) => $post->post_type === 'post' ? home_url('/news/' . abcEnsureUuid($post->ID) . '/') : $link, 10, 2);
add_filter('term_link', function ($link, $term, $taxonomy) {
  if ($taxonomy !== 'category') return $link;
  $cs = (string) get_term_meta($term->term_id, 'camelSlug', true);
  return $cs === '' ? $link : home_url('/category/' . $cs . '/');
}, 10, 3);
add_filter('wp_insert_post_data', function ($data, $postarr) {
  $type = $data['post_type'] ?? '';
  if (!in_array($type, ['project', 'post', 'page'], true)) return $data;
  if (in_array($data['post_status'] ?? '', ['auto-draft', 'trash', 'inherit'], true)) return $data;
  $slug = (string) ($data['post_name'] ?? '');
  $title = trim(wp_unslash((string) ($data['post_title'] ?? '')));
  if ($title !== '' && ($slug === '' || strpos($slug, '-') !== false)) {
    $data['post_name'] = abcUniqueSlug(strtolower(abcCamelSlug($title)), (int) ($postarr['ID'] ?? 0), $type);
  }
  return $data;
}, 10, 2);
add_action('save_post', function ($id, $post) {
  if (wp_is_post_revision($id) || wp_is_post_autosave($id)) return;
  if (in_array($post->post_status, ['auto-draft', 'trash', 'inherit'], true)) return;
  if (in_array($post->post_type, ['post', 'listing'], true)) abcEnsureUuid($id);
  if (!in_array($post->post_type, ['project', 'post', 'page'], true) || $post->post_name === '') return;
  if (strtolower((string) get_post_meta($id, 'camelSlug', true)) === $post->post_name) return;
  $camel = abcCamelSlug($post->post_title);
  $lower = strtolower($camel);
  $same = strpos($post->post_name, $lower) === 0 && preg_match('/^\d*$/', substr($post->post_name, strlen($lower)));
  update_post_meta($id, 'camelSlug', $same ? $camel . substr($post->post_name, strlen($lower)) : $post->post_name);
}, 15, 2);
foreach (['created_category', 'edited_category'] as $hook) {
  add_action($hook, function ($termId) {
    $term = get_term($termId, 'category');
    if (!$term || is_wp_error($term)) return;
    if (strtolower((string) get_term_meta($termId, 'camelSlug', true)) === $term->slug) return;
    $camel = abcCamelSlug($term->name);
    update_term_meta($termId, 'camelSlug', strtolower($camel) === $term->slug ? $camel : $term->slug);
  });
}
add_action('pre_get_posts', function ($q) {
  if (is_admin() || !$q->is_main_query()) return;
  if ($q->is_search()) $q->set('post_type', 'post');
  if ($q->is_home() || $q->is_search() || $q->is_category() || $q->is_tag()) $q->set('posts_per_page', max(1, (int) abcOpt('newsPerPage')));
  if ($q->is_post_type_archive('project')) $q->set('posts_per_page', 1);
});
add_action('template_redirect', function () {
  if (is_author() || is_date() || is_attachment()) {
    wp_safe_redirect(abcNewsUrl(), 301);
    exit;
  }
  $path = trim((string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH), '/');
  if (!preg_match('#(^|/)news$#i', $path)) return;
  if (isset($_GET['s']) && is_string($_GET['s'])) {
    wp_safe_redirect(add_query_arg('s', rawurlencode(wp_unslash($_GET['s'])), home_url('/')), 301);
    exit;
  }
  if (isset($_GET['category']) && ctype_digit((string) $_GET['category'])) {
    $url = get_term_link((int) $_GET['category'], 'category');
    if (!is_wp_error($url)) {
      wp_safe_redirect($url, 301);
      exit;
    }
  }
}, 5);
add_filter('template_include', function ($tpl) {
  $routes = [
    ['is_404', [], 'notFound'],
    ['is_front_page', [], 'page'],
    ['is_search', [], 'news/page'],
    ['is_post_type_archive', ['project'], 'projects/page'],
    ['is_singular', ['project'], 'projects/detail/page'],
    ['is_singular', ['listing'], 'listings/detail/page'],
    ['is_page', ['listings'], 'listings/page'],
    ['is_page', ['aboutus'], 'aboutUs/page'],
    ['is_page', ['contact'], 'contact/page'],
    ['is_singular', [], 'news/detail/page'],
  ];
  foreach ($routes as [$test, $args, $file]) {
    if ($test(...$args)) return ABC_DIR . '/app/' . $file . '.php';
  }
  return ABC_DIR . '/app/news/page.php';
});
add_filter('comments_open', '__return_false');
add_filter('pings_open', '__return_false');
add_filter('xmlrpc_enabled', '__return_false');
add_filter('wp_sitemaps_add_provider', fn($provider, $name) => $name === 'users' ? false : $provider, 10, 2);
add_filter('rest_endpoints', function ($routes) {
  if (is_user_logged_in()) return $routes;
  foreach (array_keys($routes) as $r) {
    if (strpos($r, '/wp/v2/users') === 0) unset($routes[$r]);
  }
  return $routes;
});