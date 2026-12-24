<?php
defined('ABSPATH') || exit;
function abcRichImages($html) {
  if (strpos($html, '/misc/img/') === false) return $html;
  $n = 0;
  return preg_replace_callback('#<img\b[^>]*>#i', function ($m) use (&$n) {
    if (!preg_match('#\bsrc=["\']([^"\']*/misc/img/([^"\']+?)\.webp)["\']#i', $m[0], $src)) return $m[0];
    $alt = preg_match('#\balt=["\']([^"\']*)["\']#i', $m[0], $a) ? abcPlain($a[1]) : '';
    $n++;
    return abcImgTag($src[2], $alt !== '' ? $alt : abcPlain(get_the_title()), [
      'lazy' => $n > 1,
    ]);
  }, $html);
}
function abcCompose($text) {
  return is_string($text) && class_exists('Normalizer') ? (Normalizer::normalize($text, Normalizer::FORM_C) ?: $text) : $text;
}
foreach (['the_content', 'the_title', 'get_the_excerpt'] as $hook) add_filter($hook, 'abcCompose', 3);
add_filter('wp_insert_post_data', fn($data) => array_merge($data, array_map('abcCompose', array_intersect_key($data, array_flip(['post_title', 'post_content', 'post_excerpt'])))), 5);
add_filter('the_content', 'abcTokens', 4);
add_filter('the_excerpt', 'abcTokens', 4);
add_filter('get_the_excerpt', 'abcTokens', 4);
add_filter('the_content', 'abcRichImages', 9);
add_filter('the_content', fn($html) => str_replace(['<table', '</table>'], ['<div class="tableWrap"><table', '</table></div>'], $html), 20);
add_filter('the_content', fn($html) => preg_replace('#<(/?)h1\b#i', '<$1h2', $html), 19);
add_filter('excerpt_length', fn() => 32);
add_filter('excerpt_more', fn() => '…');