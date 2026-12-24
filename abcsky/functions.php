<?php
defined('ABSPATH') || exit;
define('ABC_DIR', get_template_directory());
define('ABC_URI', get_template_directory_uri());
foreach (['helpers', 'schema', 'data', 'postTypes', 'relations', 'routes', 'content', 'translate', 'assets', 'api', 'leads', 'seo', 'migrations', 'seed'] as $abcFile) {
  require ABC_DIR . '/lib/' . $abcFile . '.php';
}
if (is_admin()) require ABC_DIR . '/lib/admin.php';
add_filter('show_admin_bar', '__return_false');
add_filter('document_title_separator', fn() => '–');
add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('responsive-embeds');
  add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
  remove_theme_support('core-block-patterns');
  remove_theme_support('block-templates');
});