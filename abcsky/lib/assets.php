<?php
defined('ABSPATH') || exit;
function abcUsesBlocks() {
  return is_singular() && has_blocks(get_queried_object_id());
}
add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style('abcApp', ABC_URI . '/misc/css/app.css', [], abcVer('css/app.css'));
  wp_style_add_data('abcApp', 'path', ABC_DIR . '/misc/css/app.css');
  wp_enqueue_script('abcApp', ABC_URI . '/misc/js/app.min.js', [], abcVer('js/app.min.js'), ['strategy' => 'defer', 'in_footer' => false]);
  $config = [
    'api' => rest_url('abcsky/v1/'),
    'icons' => ABC_URI . '/misc/icons.svg?v=' . abcVer('icons.svg'),
    'i18n' => ABC_URI . '/misc/js/i18n.min.js?v=' . abcVer('js/i18n.min.js'),
    'dict' => ABC_URI . '/misc/js/i18nInfo.min.js?v=' . abcVer('js/i18nInfo.min.js'),
    'brand' => abcOpt('brand'),
    'hotline' => abcOpt('hotline'),
    'compareMax' => max(2, (int) abcOpt('compareMax')),
    'post' => is_singular('post') ? get_queried_object_id() : 0,
  ];
  wp_add_inline_script('abcApp', 'var ABC=' . wp_json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) . ';', 'before');
}, 20);
foreach (['wp_print_styles', 'wp_footer'] as $hook) {
  add_action($hook, function () {
    if (is_admin() || abcUsesBlocks()) return;
    foreach (['wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles', 'core-block-supports'] as $h) wp_dequeue_style($h);
  }, 1);
}
add_filter('styles_inline_size_limit', fn() => 150000);
add_action('wp_head', function () {
  foreach (['latin400', 'latin600', 'vietnamese400', 'vietnamese600'] as $f) {
    echo '<link rel="preload" href="' . esc_url(ABC_URI . '/misc/fonts/' . $f . '.woff2') . '" as="font" type="font/woff2" crossorigin>' . "\n";
  }
  echo '<meta name="theme-color" content="#ffffff">' . "\n";
}, 2);
add_action('init', function () {
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_action('wp_enqueue_scripts', 'wp_enqueue_emoji_styles');
  remove_action('wp_head', 'wp_generator');
  remove_action('wp_head', 'rsd_link');
  remove_action('wp_head', 'wlwmanifest_link');
  remove_action('wp_head', 'wp_shortlink_wp_head');
  remove_action('wp_head', 'wp_oembed_add_discovery_links');
  remove_action('wp_head', 'feed_links_extra', 3);
  remove_action('wp_footer', 'the_block_template_skip_link');
});
add_filter('emoji_svg_url', '__return_false');
add_filter('wp_speculation_rules_configuration', fn($config) => is_array($config) ? ['mode' => 'prefetch', 'eagerness' => 'moderate'] : $config);
add_filter('language_attributes', fn($out) => is_admin() ? $out : 'lang="vi"');
add_filter('body_class', fn($classes) => array_values(array_diff($classes, ['blog'])));