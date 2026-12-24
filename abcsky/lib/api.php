<?php
defined('ABSPATH') || exit;
function abcCompareRows($ids) {
  $info = function ($p, $needle) {
    foreach ($p['info'] as $r) {
      if (mb_strpos(mb_strtolower($r[0]), $needle) !== false) return $r[1];
    }
    return '';
  };
  $out = [];
  foreach ($ids as $id) {
    $p = abcProject($id);
    if (!$p) continue;
    $out[] = [
      'id' => $p['id'],
      'name' => $p['name'],
      'url' => $p['url'],
      'img' => abcImg($p['img']),
      'rows' => [
        ['Vị Trí', $p['loc']],
        ['Tình Trạng', $p['tag']],
        ['Giá Tham Khảo', $p['minPrice'] === null ? 'Liên Hệ' : 'Từ ' . abcPriceText($p['minPrice'])],
        ['Chủ Đầu Tư', $info($p, 'chủ đầu tư')],
        ['Quy Mô', $info($p, 'quy mô')],
        ['Pháp Lý', $info($p, 'pháp lý')],
        ['Bàn Giao', $p['polHandover']],
      ],
    ];
  }
  return $out;
}
add_action('rest_api_init', function () {
  $open = ['permission_callback' => '__return_true'];
  register_rest_route('abcsky/v1', '/lead', $open + ['methods' => 'POST', 'callback' => 'abcLeadSubmit']);
  register_rest_route('abcsky/v1', '/compare', $open + [
    'methods' => 'GET',
    'callback' => fn($req) => abcCompareRows(array_slice(array_unique(array_map('absint', explode(',', (string) $req->get_param('ids')))), 0, max(2, (int) abcOpt('compareMax')))),
  ]);
  register_rest_route('abcsky/v1', '/i18n', $open + [
    'methods' => 'GET',
    'callback' => 'abcTransDict',
  ]);
  register_rest_route('abcsky/v1', '/content/(?P<id>\d+)', $open + ['methods' => 'GET', 'callback' => 'abcTransContent']);
  register_rest_route('abcsky/v1', '/view/(?P<id>\d+)', $open + [
    'methods' => 'POST',
    'callback' => function ($req) {
      $id = (int) $req['id'];
      if (get_post_type($id) !== 'post' || get_post_status($id) !== 'publish') return new WP_Error('abcNotFound', 'Không Tìm Thấy Bài Viết', ['status' => 404]);
      global $wpdb;
      add_post_meta($id, 'postViews', 0, true);
      $wpdb->query($wpdb->prepare("UPDATE $wpdb->postmeta SET meta_value = meta_value + 1 WHERE post_id = %d AND meta_key = 'postViews'", $id));
      wp_cache_delete($id, 'post_meta');
      return ['views' => abcPostViews($id)];
    },
  ]);
});