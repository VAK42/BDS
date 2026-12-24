<?php
defined('ABSPATH') || exit;
function abcLangs() {
  return ['en' => 'Tiếng Anh', 'ko' => 'Tiếng Hàn'];
}
function abcTransTypes() {
  return ['post', 'listing', 'page'];
}
function abcTrans($id) {
  $saved = get_post_meta($id, 'abcTrans', true);
  $saved = is_array($saved) ? $saved : [];
  $out = [];
  foreach (abcLangs() as $lang => $label) $out[$lang] = array_map('strval', array_intersect_key((array) ($saved[$lang] ?? []), ['title' => 1, 'excerpt' => 1, 'content' => 1])) + ['title' => '', 'excerpt' => '', 'content' => ''];
  return $out;
}
function abcTransAttr($id) {
  $langs = array_keys(array_filter(abcTrans($id), fn($t) => trim($t['content']) !== ''));
  return $langs ? ' data-trans="' . (int) $id . '" data-langs="' . esc_attr(implode(' ', $langs)) . '"' : '';
}
function abcTransContent($req) {
  $post = get_post((int) $req['id']);
  $lang = (string) $req->get_param('lang');
  if (!$post || !in_array($post->post_type, abcTransTypes(), true) || $post->post_status !== 'publish' || $post->post_password !== '' || !isset(abcLangs()[$lang])) {
    return new WP_Error('abcNotFound', 'Không Tìm Thấy Bản Dịch', ['status' => 404]);
  }
  $GLOBALS['post'] = $post;
  setup_postdata($post);
  $html = apply_filters('the_content', abcTrans($post->ID)[$lang]['content']);
  wp_reset_postdata();
  return ['html' => $html];
}
function abcTransDict() {
  $out = [];
  $put = function ($vi, $pair) use (&$out) {
    $vi = trim(abcPlain($vi));
    if ($vi !== '' && array_filter($pair)) $out[$vi] = array_map(fn($t) => $t === '' ? null : $t, $pair);
  };
  $ids = get_posts(['post_type' => abcTransTypes(), 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => 'abcTrans']);
  if ($ids) _prime_post_caches($ids, false, true);
  foreach ($ids as $id) {
    $t = abcTrans($id);
    $put(get_post_field('post_title', $id), array_column($t, 'title'));
    $put(abcTokens(get_post_field('post_excerpt', $id)), array_map('abcTokens', array_column($t, 'excerpt')));
  }
  foreach (abcRows('translations') as $r) $put($r[0], [(string) $r[1], (string) $r[2]]);
  return (object) $out;
}
function abcTransBox($post) {
  wp_nonce_field('abcTrans', 'abcTransNonce');
  echo '<p class="description">Khách chọn ngôn ngữ nào sẽ thấy bản dịch đó. Ô để trống sẽ hiển thị nội dung tiếng Việt</p>';
  foreach (abcTrans($post->ID) as $lang => $t) {
    $name = 'abcTrans[' . $lang . ']';
    $id = 'abcTrans' . ucfirst($lang);
    echo '<details class="abcTrans"><summary>' . esc_html(abcLangs()[$lang]) . (trim($t['content']) === '' ? '' : ' ✓') . '</summary>';
    echo '<div class="abcField"><label for="' . esc_attr($id . 'Title') . '">Tiêu Đề</label><input type="text" id="' . esc_attr($id . 'Title') . '" name="' . esc_attr($name . '[title]') . '" value="' . esc_attr($t['title']) . '"></div>';
    if ($post->post_type === 'post') echo '<div class="abcField"><label for="' . esc_attr($id . 'Excerpt') . '">Tóm Tắt</label><textarea rows="2" id="' . esc_attr($id . 'Excerpt') . '" name="' . esc_attr($name . '[excerpt]') . '">' . esc_textarea($t['excerpt']) . '</textarea></div>';
    echo '<div class="abcField"><label for="' . esc_attr($id . 'Content') . '">Nội Dung (HTML)</label><textarea rows="14" class="code" id="' . esc_attr($id . 'Content') . '" name="' . esc_attr($name . '[content]') . '">' . esc_textarea($t['content']) . '</textarea></div></details>';
  }
}
add_action('add_meta_boxes', function ($type) {
  if (in_array($type, abcTransTypes(), true)) add_meta_box('abcTransBox', 'Bản Dịch', 'abcTransBox', $type, 'normal', 'default');
});
add_action('save_post', function ($id, $post) {
  if (wp_is_post_autosave($id) || wp_is_post_revision($id) || !in_array($post->post_type, abcTransTypes(), true)) return;
  if (!isset($_POST['abcTransNonce'], $_POST['abcTrans']) || !wp_verify_nonce(sanitize_key($_POST['abcTransNonce']), 'abcTrans') || !current_user_can('edit_post', $id)) return;
  if ((int) ($_POST['post_ID'] ?? 0) !== (int) $id) return;
  $in = (array) wp_unslash($_POST['abcTrans']);
  $out = [];
  foreach (abcLangs() as $lang => $label) {
    $t = (array) ($in[$lang] ?? []);
    $out[$lang] = [
      'title' => sanitize_text_field((string) ($t['title'] ?? '')),
      'excerpt' => sanitize_textarea_field((string) ($t['excerpt'] ?? '')),
      'content' => wp_kses_post((string) ($t['content'] ?? '')),
    ];
  }
  if (array_filter(array_merge(...array_map('array_values', array_values($out))))) update_post_meta($id, 'abcTrans', wp_slash($out));
  else delete_post_meta($id, 'abcTrans');
}, 10, 2);