<?php
defined('ABSPATH') || exit;
function abcJson($file) {
  static $cache = [];
  if (!isset($cache[$file])) {
    $path = ABC_DIR . '/lib/' . $file . '.json';
    $cache[$file] = is_readable($path) ? (array) json_decode((string) file_get_contents($path), true) : [];
  }
  return $cache[$file];
}
function abcSettings($reset = false) {
  static $settings = null;
  if ($reset) $settings = null;
  if ($settings === null) {
    $defaults = abcJson('settings');
    $saved = (array) get_option('abcSettings', []);
    $settings = array_merge($defaults, $saved);
    $settings['sections'] = array_merge($defaults['sections'], (array) ($saved['sections'] ?? []));
  }
  return $settings;
}
function abcOpt($key) {
  return abcSettings()[$key] ?? '';
}
function abcRows($key) {
  return array_values(array_filter((array) abcOpt($key), 'is_array'));
}
function abcPairs($key, $labelCol = 1) {
  $out = [];
  foreach (abcRows($key) as $r) {
    if (($r[0] ?? '') !== '') $out[(string) $r[0]] = (string) ($r[$labelCol] ?? $r[0]);
  }
  return $out;
}
function abcSection($key) {
  $s = (array) (abcSettings()['sections'][$key] ?? []);
  return [(string) ($s[0] ?? ''), (string) ($s[1] ?? ''), (string) ($s[2] ?? '')];
}
function abcTel() {
  return preg_replace('/[^0-9+]/', '', (string) abcOpt('hotline'));
}
function abcPlain($s) {
  return html_entity_decode(trim((string) $s), ENT_QUOTES | ENT_HTML5, 'UTF-8');
}
function abcTokens($text) {
  $text = (string) $text;
  if (strpos($text, '{{') === false) return $text;
  return strtr($text, [
    '{{img}}' => ABC_URI . '/misc/img',
    '{{home}}' => untrailingslashit(home_url()),
    '{{site}}' => (string) wp_parse_url(home_url(), PHP_URL_HOST),
    '{{brand}}' => esc_html(abcOpt('brand')),
    '{{hotline}}' => esc_html(abcOpt('hotline')),
    '{{email}}' => esc_html(abcOpt('email')),
    '{{address}}' => esc_html(abcOpt('addressFull') ?: abcOpt('address')),
    '{{projects}}' => (string) count(abcProjects()),
    '{{listings}}' => (string) count(abcListings()),
  ]);
}
function abcCamelSlug($name, $maxLen = 52) {
  $clean = strtolower(remove_accents((string) $name));
  $clean = trim(preg_replace('/[^a-z0-9]+/', ' ', $clean));
  if ($clean === '') return 'item';
  $slug = '';
  foreach (explode(' ', $clean) as $idx => $word) {
    $part = $idx === 0 ? $word : ucfirst($word);
    if ($slug !== '' && strlen($slug) + strlen($part) > $maxLen) break;
    $slug .= $part;
  }
  return preg_match('/^[0-9]/', $slug) ? 'p' . $slug : $slug;
}
function abcCol($rows) {
  return array_values(array_filter(array_map(fn($r) => (string) (is_array($r) ? ($r[0] ?? '') : $r), (array) $rows), 'strlen'));
}
function abcNum($v) {
  $v = trim(str_replace(',', '.', (string) $v));
  return is_numeric($v) ? $v + 0 : null;
}
function abcFmt($n, $dec = 2) {
  $s = number_format((float) $n, $dec, ',', '.');
  return $dec > 0 ? rtrim(rtrim($s, '0'), ',') : $s;
}
function abcPriceText($price) {
  return $price === null ? 'Liên Hệ' : abcFmt($price) . ' Tỷ';
}
function abcPriceVnd($price) {
  return $price === null ? 'Liên Hệ' : abcFmt($price * 1000000000, 0) . ' đ';
}
function abcAreaText($area) {
  if ($area === '') return 'Liên Hệ';
  return preg_match('/\d/', $area) ? $area . ' m²' : $area;
}
function abcBedsText($beds) {
  if ($beds === '') return '';
  return $beds === '0' ? 'Studio' : $beds . ' PN';
}
function abcBathsText($baths) {
  return $baths === '' ? '' : $baths . ' WC';
}
function abcIsUrl($s) {
  return (bool) preg_match('#^(https?:)?//#i', (string) $s);
}
function abcUrl($path) {
  $path = trim((string) $path);
  if ($path === '{{privacy}}') return abcPrivacyUrl();
  if ($path === '' || abcIsUrl($path) || preg_match('/^(#|tel:|mailto:)/', $path)) return $path;
  return home_url('/' . ltrim($path, '/'));
}
function abcImgKey($src) {
  $src = (string) $src;
  $base = ABC_URI . '/misc/img/';
  if (strpos($src, $base) === 0) $src = substr($src, strlen($base));
  return preg_replace('/\.webp$/i', '', $src);
}
function abcImg($src) {
  $src = trim((string) $src);
  if ($src === '') return '';
  if (abcIsUrl($src) || $src[0] === '/') return $src;
  return ABC_URI . '/misc/img/' . (preg_match('/\.(?:jpe?g|png|webp|gif|svg|avif)$/i', $src) ? $src : $src . '.webp');
}
function abcImgSizes() {
  static $sizes = null;
  if ($sizes === null) $sizes = (array) require ABC_DIR . '/lib/imgSizes.php';
  return $sizes;
}
function abcAttachment($url) {
  $key = 'abcAtt' . md5($url);
  $id = get_transient($key);
  if ($id === false) {
    $id = attachment_url_to_postid($url);
    set_transient($key, (int) $id, WEEK_IN_SECONDS);
  }
  return (int) $id;
}
function abcImgInfo($src) {
  $url = abcImg($src);
  $info = ['src' => $url, 'w' => 0, 'h' => 0];
  if ($url === '') return $info;
  $key = abcImgKey($url);
  $sizes = abcImgSizes();
  if (isset($sizes[$key])) {
    [$info['w'], $info['h']] = $sizes[$key];
  } elseif (strpos($url, content_url('/uploads/')) === 0 && ($id = abcAttachment($url))) {
    $full = wp_get_attachment_image_src($id, 'full');
    if ($full) {
      $info['w'] = (int) $full[1];
      $info['h'] = (int) $full[2];
    }
  }
  return $info;
}
function abcImgTag($src, $alt = '', $opts = []) {
  $info = abcImgInfo($src);
  if ($info['src'] === '') return '';
  $hold = !empty($opts['hold']) ? 'data-' : '';
  $attrs = ['alt' => $alt];
  $attrs[$hold . 'src'] = $info['src'];
  if ($info['w'] && $info['h']) {
    $attrs['width'] = $info['w'];
    $attrs['height'] = $info['h'];
  }
  if (!empty($opts['class'])) $attrs['class'] = $opts['class'];
  if (!empty($opts['pos'])) $attrs['style'] = 'object-position:' . $opts['pos'];
  if (!empty($opts['priority'])) $attrs['fetchpriority'] = 'high';
  elseif (!$hold && ($opts['lazy'] ?? true)) $attrs['loading'] = 'lazy';
  $attrs['decoding'] = 'async';
  $out = '<img';
  foreach ($attrs as $k => $v) $out .= ' ' . $k . '="' . esc_attr($v) . '"';
  return $out . '>';
}
function abcIcon($name, $class = 'w-4 h-4') {
  static $base = null;
  if ($base === null) $base = esc_url(wp_make_link_relative(ABC_URI) . '/misc/icons.svg?v=' . abcVer('icons.svg'));
  return '<svg class="ic ' . esc_attr($class) . '" aria-hidden="true"><use href="' . $base . '#' . esc_attr($name) . '"></use></svg>';
}
function abcVer($file) {
  return (string) @filemtime(ABC_DIR . '/misc/' . $file);
}
function abcPostId($post = null) {
  if ($post === null) return (int) get_the_ID();
  return is_object($post) ? (int) $post->ID : (int) $post;
}
function abcPostThumb($post = null) {
  $id = abcPostId($post);
  if ($id && has_post_thumbnail($id)) return (string) get_the_post_thumbnail_url($id, 'full');
  $own = $id ? (string) get_post_meta($id, 'thumbUrl', true) : '';
  return abcImg($own !== '' ? $own : abcOpt('newsImg'));
}
function abcReadingTime($post = null) {
  $raw = (string) get_post_field('post_content', abcPostId($post));
  $text = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags(strip_shortcodes($raw))));
  $words = $text === '' ? 0 : substr_count($text, ' ') + 1;
  return max(1, (int) ceil($words / 220));
}
function abcPostViews($post = null) {
  return (int) get_post_meta(abcPostId($post), 'postViews', true);
}
function abcPostCat($post = null) {
  $cats = get_the_category(abcPostId($post));
  return $cats ? $cats[0] : null;
}
function abcNewsUrl() {
  $id = (int) get_option('page_for_posts');
  return $id ? get_permalink($id) : home_url('/news/');
}
function abcPrivacyUrl() {
  return get_privacy_policy_url() ?: home_url('/privacyPolicy/');
}
function abcListingsUrl($args = []) {
  $url = home_url('/listings/');
  return $args ? add_query_arg($args, $url) : $url;
}
function abcHeader() {
  do_action('get_header', null, []);
  require ABC_DIR . '/app/layout/header.php';
}
function abcFooter() {
  do_action('get_footer', null, []);
  require ABC_DIR . '/app/layout/footer.php';
}
function abcComponent($name, $args = []) {
  require ABC_DIR . '/components/' . $name . '.php';
}