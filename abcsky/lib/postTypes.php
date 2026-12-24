<?php
defined('ABSPATH') || exit;
add_action('init', function () {
  $labels = fn($one, $many) => [
    'name' => $many,
    'singular_name' => $one,
    'menu_name' => $many,
    'add_new' => 'Thêm ' . $one,
    'add_new_item' => 'Thêm ' . $one,
    'edit_item' => 'Sửa ' . $one,
    'new_item' => 'Thêm ' . $one,
    'view_item' => 'Xem ' . $one,
    'search_items' => 'Tìm ' . $one,
    'not_found' => 'Chưa Có ' . $one,
    'not_found_in_trash' => 'Thùng Rác Trống',
    'all_items' => 'Tất Cả ' . $many,
  ];
  $base = [
    'show_ui' => true,
    'capability_type' => 'page',
    'map_meta_cap' => true,
    'hierarchical' => false,
  ];
  $public = $base + ['public' => true, 'show_in_rest' => true];
  $private = $base + ['public' => false, 'show_in_rest' => false];
  register_post_type('project', $public + [
    'labels' => $labels('Dự Án', 'Dự Án'),
    'has_archive' => 'projects',
    'rewrite' => ['slug' => 'projects', 'with_front' => false],
    'menu_icon' => 'dashicons-building',
    'menu_position' => 6,
    'supports' => ['title', 'page-attributes'],
  ]);
  register_post_type('listing', $public + [
    'labels' => $labels('Sản Phẩm', 'Sản Phẩm'),
    'has_archive' => false,
    'rewrite' => false,
    'menu_icon' => 'dashicons-admin-home',
    'menu_position' => 7,
    'supports' => ['title', 'editor', 'page-attributes'],
  ]);
  register_post_type('banner', $private + [
    'labels' => $labels('Banner', 'Banner Trang Chủ'),
    'menu_icon' => 'dashicons-images-alt2',
    'menu_position' => 8,
    'supports' => ['title', 'page-attributes'],
  ]);
  register_post_type('lead', $private + [
    'labels' => $labels('Khách Hàng', 'Khách Hàng'),
    'menu_icon' => 'dashicons-groups',
    'menu_position' => 9,
    'supports' => ['title'],
    'capabilities' => ['create_posts' => 'do_not_allow'],
  ]);
});
add_filter('use_block_editor_for_post_type', fn($use, $type) => $type === 'listing' ? false : $use, 10, 2);