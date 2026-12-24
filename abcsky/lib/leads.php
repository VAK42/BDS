<?php
defined('ABSPATH') || exit;
function abcLeadStatuses() {
  return [
    'new' => 'Mới',
    'called' => 'Đã Liên Hệ',
    'deal' => 'Đã Giao Dịch',
    'no' => 'Không Có Nhu Cầu',
  ];
}
function abcLeadFields() {
  return [
    'leadName' => 'Họ Tên',
    'leadPhone' => 'Điện Thoại',
    'leadProject' => 'Dự Án Quan Tâm',
    'leadMessage' => 'Nội Dung',
    'leadPage' => 'Gửi Từ Trang',
  ];
}
function abcLeadThrottle($key, $max) {
  $k = 'abcLead' . md5($key);
  $count = (int) get_transient($k);
  if ($count >= $max) return false;
  set_transient($k, $count + 1, 10 * MINUTE_IN_SECONDS);
  return true;
}
function abcLeadSubmit(WP_REST_Request $req) {
  $text = fn($k, $max) => mb_substr(sanitize_textarea_field((string) $req->get_param($k)), 0, $max);
  if ($text('website', 10) !== '') return ['ok' => true];
  $name = sanitize_text_field($text('name', 101));
  $phone = preg_replace('/[^0-9+]/', '', (string) $req->get_param('phone'));
  if ($name === '' || mb_strlen($name) > 100 || !preg_match('/^\+?[0-9]{9,13}$/', $phone)) {
    return new WP_Error('abcInvalid', 'Vui lòng nhập họ tên & số điện thoại hợp lệ', ['status' => 400]);
  }
  if (!abcLeadThrottle('phone' . $phone, 5) || !abcLeadThrottle('ip' . ($_SERVER['REMOTE_ADDR'] ?? ''), 30)) {
    return new WP_Error('abcSlow', 'Bạn đã gửi nhiều lần, vui lòng thử lại sau', ['status' => 429]);
  }
  $lead = [
    'leadName' => $name,
    'leadPhone' => $phone,
    'leadProject' => sanitize_text_field($text('project', 150)),
    'leadMessage' => $text('message', 2000),
    'leadPage' => esc_url_raw($text('page', 500)),
  ];
  $id = wp_insert_post(wp_slash([
    'post_type' => 'lead',
    'post_status' => 'publish',
    'post_title' => $name . ' – ' . $phone,
    'meta_input' => $lead + ['leadStatus' => 'new'],
  ]), true);
  if (is_wp_error($id)) return new WP_Error('abcFail', 'Chưa lưu được thông tin', ['status' => 500]);
  abcLeadNotify($lead);
  return ['ok' => true];
}
function abcLeadNotify($lead) {
  $brand = abcOpt('brand');
  $to = abcOpt('notifyEmail') ?: get_option('admin_email');
  $recipients = array_values(array_filter(array_map('trim', explode(',', (string) $to)), 'is_email'));
  if ($recipients) {
    $lines = ['Khách Hàng Mới Trên Website ' . $brand];
    foreach (abcLeadFields() as $k => $label) $lines[] = $label . ': ' . ($lead[$k] ?: '—');
    $lines[] = 'Thời Gian: ' . wp_date('H:i d/m/Y');
    $lines[] = 'Xem Tất Cả: ' . admin_url('edit.php?post_type=lead');
    wp_mail($recipients, "[$brand] Khách Mới: {$lead['leadName']} – {$lead['leadPhone']}", implode("\n", $lines), ['Content-Type: text/plain; charset=UTF-8']);
  }
  if (abcOpt('gasUrl')) {
    wp_remote_post(abcOpt('gasUrl'), ['blocking' => false, 'timeout' => 5, 'body' => [
      'name' => $lead['leadName'],
      'phone' => $lead['leadPhone'],
      'project' => $lead['leadProject'],
      'message' => $lead['leadMessage'],
      'page' => $lead['leadPage'],
    ]]);
  }
}
function abcLeadNewCount() {
  static $n = null;
  if ($n === null) $n = (int) (new WP_Query(['post_type' => 'lead', 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => 'leadStatus', 'meta_value' => 'new']))->found_posts;
  return $n;
}
add_filter('manage_lead_posts_columns', fn() => [
  'cb' => '<input type="checkbox">',
  'title' => 'Khách Hàng',
  'leadPhone' => 'Điện Thoại',
  'leadProject' => 'Dự Án Quan Tâm',
  'leadMessage' => 'Nội Dung',
  'leadStatus' => 'Trạng Thái',
  'date' => 'Thời Gian',
]);
add_action('manage_lead_posts_custom_column', function ($col, $id) {
  switch ($col) {
    case 'leadPhone':
      $p = get_post_meta($id, 'leadPhone', true);
      echo '<a href="tel:' . esc_attr($p) . '">' . esc_html($p) . '</a>';
      break;
    case 'leadProject':
      echo esc_html(get_post_meta($id, 'leadProject', true) ?: '—');
      break;
    case 'leadMessage':
      echo esc_html(wp_trim_words(get_post_meta($id, 'leadMessage', true), 18));
      break;
    case 'leadStatus':
      $s = get_post_meta($id, 'leadStatus', true) ?: 'new';
      echo '<span class="abcSt abcSt' . esc_attr(ucfirst($s)) . '">' . esc_html(abcLeadStatuses()[$s] ?? $s) . '</span>';
      break;
  }
}, 10, 2);
add_filter('post_row_actions', function ($actions, $post) {
  if ($post->post_type === 'lead') {
    unset($actions['inline hide-if-no-js'], $actions['view']);
    $actions['edit'] = '<a href="' . get_edit_post_link($post->ID) . '">Xem & Cập Nhật</a>';
  }
  return $actions;
}, 10, 2);
add_filter('views_edit-lead', function ($views) {
  $url = wp_nonce_url(admin_url('admin-post.php?action=abcExportLeads'), 'abcExportLeads');
  $views['abcExport'] = '<a href="' . esc_url($url) . '">Tải Danh Sách (CSV)</a>';
  return $views;
});
add_action('admin_post_abcExportLeads', function () {
  if (!current_user_can('edit_pages')) wp_die('Không Có Quyền');
  check_admin_referer('abcExportLeads');
  $st = abcLeadStatuses();
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename=leads' . wp_date('Ymd') . '.csv');
  $out = fopen('php://output', 'w');
  fwrite($out, "\xEF\xBB\xBF");
  $put = fn($row) => fputcsv($out, array_map(fn($v) => !preg_match('/^\+?\d+$/', (string) $v) && preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : $v, $row), ',', '"', '');
  $put(array_merge(['Thời Gian'], array_values(abcLeadFields()), ['Trạng Thái', 'Ghi Chú']));
  foreach (get_posts(['post_type' => 'lead', 'post_status' => 'any', 'numberposts' => -1]) as $p) {
    $m = fn($k) => (string) get_post_meta($p->ID, $k, true);
    $put(array_merge([get_the_date('d/m/Y H:i', $p)], array_map($m, array_keys(abcLeadFields())), [$st[$m('leadStatus') ?: 'new'] ?? '', $m('leadNote')]));
  }
  fclose($out);
  exit;
});
add_action('add_meta_boxes_lead', function () {
  remove_meta_box('submitdiv', 'lead', 'side');
  add_meta_box('abcLeadInfo', 'Thông Tin Khách Hàng', function ($post) {
    $m = fn($k) => get_post_meta($post->ID, $k, true);
    wp_nonce_field('abcLeadSave', 'abcLeadNonce');
    echo '<table class="form-table abcLead"><tbody>';
    foreach (array_diff_key(abcLeadFields(), ['leadPage' => 1]) as $k => $l) {
      $v = $m($k);
      if ($k === 'leadPhone') $v = '<a href="tel:' . esc_attr($v) . '">' . esc_html($v) . '</a>';
      else $v = nl2br(esc_html($v ?: '—'));
      echo '<tr><th>' . esc_html($l) . '</th><td>' . $v . '</td></tr>';
    }
    $page = $m('leadPage');
    echo '<tr><th>Gửi Từ Trang</th><td>' . ($page ? '<a href="' . esc_url($page) . '" target="_blank" rel="noopener">' . esc_html($page) . '</a>' : '—') . '</td></tr>';
    echo '<tr><th>Thời Gian</th><td>' . esc_html(get_the_date('H:i d/m/Y', $post)) . '</td></tr>';
    echo '<tr><th>Trạng Thái</th><td><select name="abcStatus">';
    foreach (abcLeadStatuses() as $k => $l) echo '<option value="' . esc_attr($k) . '"' . selected($m('leadStatus') ?: 'new', $k, false) . '>' . esc_html($l) . '</option>';
    echo '</select></td></tr>';
    echo '<tr><th>Ghi Chú Nội Bộ</th><td><textarea name="abcNote" rows="4" class="large-text">' . esc_textarea($m('leadNote')) . '</textarea></td></tr>';
    echo '</tbody></table>';
    echo '<p><button type="submit" name="save" class="button button-primary button-large">Lưu</button> <a class="button" href="' . esc_url(admin_url('edit.php?post_type=lead')) . '">Danh Sách Khách Hàng</a></p>';
  }, 'lead', 'normal', 'high');
});
add_action('save_post_lead', function ($id) {
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
  if (!isset($_POST['abcLeadNonce']) || !wp_verify_nonce(sanitize_key($_POST['abcLeadNonce']), 'abcLeadSave') || !current_user_can('edit_post', $id)) return;
  if ((int) ($_POST['post_ID'] ?? 0) !== (int) $id) return;
  $st = sanitize_key($_POST['abcStatus'] ?? 'new');
  update_post_meta($id, 'leadStatus', isset(abcLeadStatuses()[$st]) ? $st : 'new');
  update_post_meta($id, 'leadNote', wp_slash(sanitize_textarea_field(wp_unslash($_POST['abcNote'] ?? ''))));
});
add_action('admin_menu', function () {
  global $menu;
  $n = abcLeadNewCount();
  if (!$n) return;
  foreach ($menu as &$item) {
    if (($item[2] ?? '') === 'edit.php?post_type=lead') $item[0] .= ' <span class="awaiting-mod">' . $n . '</span>';
  }
}, 99);