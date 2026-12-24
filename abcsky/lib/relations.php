<?php
defined('ABSPATH') || exit;
function abcChildTypes() {
  return ['listing' => ['listingData', 'proj', 'Sản Phẩm'], 'banner' => ['abcData', 'project', 'Banner']];
}
function abcSettingLinks() {
  return [
    'propTypes' => ['listing', 'listingData', 'type', 'Sản Phẩm'],
    'areas' => ['project', 'abcData', 'city', 'Dự Án'],
    'projGroups' => ['project', 'abcData', 'group', 'Dự Án'],
    'projRoles' => ['project', 'abcData', 'role', 'Dự Án'],
  ];
}
function abcMetaValue($id, $key, $field) {
  $m = get_post_meta($id, $key, true);
  return is_array($m) && is_scalar($m[$field] ?? null) ? (string) $m[$field] : '';
}
function abcAllIds($type) {
  $ids = get_posts(['post_type' => $type, 'post_status' => ['publish', 'future', 'draft', 'pending', 'private', 'trash'], 'numberposts' => -1, 'fields' => 'ids', 'orderby' => 'menu_order title', 'order' => 'ASC']);
  if ($ids) update_meta_cache('post', $ids);
  return $ids;
}
function abcProjectAlive($id) {
  $post = ctype_digit((string) $id) ? get_post((int) $id) : null;
  return $post && $post->post_type === 'project' && !in_array($post->post_status, ['trash', 'auto-draft'], true);
}
function abcProjectChildren($id) {
  $out = [];
  foreach (abcChildTypes() as $type => [$key, $field]) {
    foreach (abcAllIds($type) as $child) {
      if (abcMetaValue($child, $key, $field) === (string) $id) $out[$type][] = $child;
    }
  }
  return $out;
}
function abcNotice($text) {
  $k = 'abcNotice' . get_current_user_id();
  $list = (array) (get_transient($k) ?: []);
  if (!in_array($text, $list, true)) $list[] = $text;
  set_transient($k, $list, 5 * MINUTE_IN_SECONDS);
}
function abcNoticeShow() {
  $k = 'abcNotice' . get_current_user_id();
  $list = get_transient($k);
  if (!$list) return;
  delete_transient($k);
  foreach ((array) $list as $text) echo '<div class="notice notice-warning is-dismissible"><p>' . esc_html($text) . '</p></div>';
}
add_action('admin_notices', 'abcNoticeShow');
add_filter('wp_insert_post_data', function ($data, $raw) {
  $type = $data['post_type'] ?? '';
  if (defined('ABC_SEEDING') || !isset(abcChildTypes()[$type]) || !in_array($data['post_status'], ['publish', 'future', 'private'], true)) return $data;
  [$key, $field, $label] = abcChildTypes()[$type];
  $id = (int) ($raw['ID'] ?? 0);
  $fromForm = $id && (int) ($_POST['post_ID'] ?? 0) === $id && isset($_POST['abcNonce'], $_POST['abc']) && is_array($_POST['abc']);
  $meta = $raw['meta_input'][$key] ?? null;
  $proj = $fromForm ? sanitize_text_field(wp_unslash((string) ($_POST['abc'][$field] ?? ''))) : (is_array($meta) ? (string) ($meta[$field] ?? '') : abcMetaValue($id, $key, $field));
  if (abcProjectAlive($proj)) return $data;
  $data['post_status'] = 'draft';
  abcNotice($label . ' “' . wp_unslash($data['post_title']) . '” Được Lưu Thành Bản Nháp Vì Chưa Chọn Dự Án. Hãy Chọn Dự Án Rồi Đăng Lại');
  return $data;
}, 20, 2);
function abcProjectGuard($result, $post) {
  if ($result !== null || !$post || $post->post_type !== 'project') return $result;
  $children = array_filter(array_map(fn($ids) => array_filter($ids, fn($id) => get_post_status($id) !== 'trash'), abcProjectChildren($post->ID)));
  if (!$children) return $result;
  $parts = [];
  foreach ($children as $type => $ids) $parts[] = count($ids) . ' ' . abcChildTypes()[$type][2];
  abcNotice('Không Thể Xóa Dự Án “' . abcPlain($post->post_title) . '” Vì Còn ' . implode(' & ', $parts) . '. Hãy Chuyển Sang Dự Án Khác Hoặc Xóa Chúng Trước. Muốn Ẩn Dự Án: Chuyển Sang Bản Nháp');
  global $pagenow;
  if (is_admin() && !wp_doing_ajax() && in_array($pagenow, ['post.php', 'edit.php'], true)) {
    wp_safe_redirect(admin_url('edit.php?post_type=project'));
    exit;
  }
  return false;
}
add_filter('pre_trash_post', 'abcProjectGuard', 10, 2);
add_filter('pre_delete_post', 'abcProjectGuard', 10, 2);
add_action('before_delete_post', function ($id, $post) {
  if ($post->post_type !== 'project') return;
  foreach (abcProjectChildren($id) as $type => $ids) {
    [$key, $field] = abcChildTypes()[$type];
    foreach ($ids as $child) update_post_meta($child, $key, wp_slash([$field => ''] + (array) get_post_meta($child, $key, true)));
  }
}, 10, 2);
add_filter('wp_untrash_post_status', fn($status, $id, $old) => in_array(get_post_type($id), ['project', 'listing', 'banner', 'lead'], true) ? $old : $status, 10, 3);
function abcSettingsKeys($raw, $keys) {
  foreach (array_keys(abcSettingLinks()) as $setting) {
    if (!isset($raw[$setting])) continue;
    $rows = (array) json_decode((string) wp_unslash($raw[$setting]), true);
    $was = (array) json_decode((string) wp_unslash($keys[$setting] ?? ''), true);
    $seen = [];
    $code = fn($i) => sanitize_text_field((string) ($rows[$i][0] ?? ''));
    foreach ($rows as $i => $row) if ($code($i) !== '' && $code($i) === ($was[$i] ?? '')) $seen[$code($i)] = $i;
    foreach ($rows as $i => $row) {
      $old = (string) ($was[$i] ?? '');
      $name = sanitize_text_field((string) ($row[1] ?? ''));
      $now = $code($i);
      if ($now === '' && $old !== '') $now = $old;
      if ($now === '' && $name === '') continue;
      if ($now === '' && $setting !== 'areas') $now = abcCamelSlug($name);
      if ($now === '') abcNotice('Đã Bỏ Qua Khu Vực Thuộc “' . $name . '” Vì Chưa Có Tên');
      elseif (isset($seen[$now]) && $seen[$now] !== $i) {
        abcNotice('“' . $now . '” Bị Trùng, ' . ($old === '' ? 'Đã Bỏ Qua Dòng Thêm Sau' : 'Đã Giữ Lại “' . $old . '”'));
        $now = isset($seen[$old]) && $seen[$old] !== $i ? '' : $old;
      }
      $rows[$i] = $now === '' ? [] : [$now] + $row;
      if ($now !== '') $seen[$now] = $i;
    }
    $raw[$setting] = wp_slash(wp_json_encode($rows, JSON_UNESCAPED_UNICODE));
  }
  return $raw;
}
function abcCleanRanges($rows) {
  $out = [];
  foreach ($rows as $row) {
    $n = array_map(fn($v) => $v === '' ? null : abcNum($v), [$row[0] ?? '', $row[1] ?? '']);
    [$from, $to] = $n;
    $bad = ($from === null && ($row[0] ?? '') !== '') || ($to === null && ($row[1] ?? '') !== '') || min($from ?? 0, $to ?? 0) < 0 || ($from === null && $to === null) || ($to !== null && $to <= ($from ?? 0));
    if ($bad) abcNotice('Đã Bỏ Qua Khoảng Giá “' . ($row[0] ?? '') . ' – ' . ($row[1] ?? '') . '”: Phải Là Số & “Đến” Phải Lớn Hơn “Từ”');
    else $out[] = [(string) $from, (string) $to];
  }
  return $out;
}
function abcSettingsSave($schema, $raw, $keys) {
  $raw = abcSettingsKeys($raw, $keys);
  $next = abcCollect($schema, $raw, abcSettings());
  $next['priceRanges'] = abcCleanRanges($next['priceRanges']);
  return abcSettingsLink($next, $raw, $keys);
}
function abcSettingsLink($next, $raw, $keys) {
  foreach (abcSettingLinks() as $setting => [$type, $metaKey, $field, $label]) {
    if (!isset($next[$setting])) continue;
    $rows = (array) json_decode((string) wp_unslash($raw[$setting] ?? ''), true);
    $was = (array) json_decode((string) wp_unslash($keys[$setting] ?? ''), true);
    $now = array_map('strval', array_column($next[$setting], 0));
    $rename = [];
    $labels = [];
    foreach ($was as $i => $old) {
      $new = sanitize_text_field((string) ($rows[$i][0] ?? ''));
      if (is_string($old) && $old !== '' && $new !== '' && $new !== $old && !in_array($old, $now, true)) $rename[$old] = $new;
    }
    if ($setting === 'projRoles') {
      $before = abcPairs('projRoles');
      foreach ($next[$setting] as $row) {
        $code = array_search($row[0], $rename, true);
        $was = $before[$code === false ? $row[0] : $code] ?? '';
        if ($was !== '' && $row[1] !== '' && $was !== $row[1]) $labels[$was] = $row[1];
      }
      foreach ($next['partners'] ?? [] as $i => $row) if (isset($labels[$row[1]])) $next['partners'][$i][1] = $labels[$row[1]];
    }
    $used = [];
    foreach (abcAllIds($type) as $id) {
      $v = abcMetaValue($id, $metaKey, $field);
      if (isset($rename[$v])) update_post_meta($id, $metaKey, wp_slash([$field => $rename[$v]] + (array) get_post_meta($id, $metaKey, true)));
      elseif ($v !== '') $used[$v] = ($used[$v] ?? 0) + 1;
    }
    foreach (abcRows($setting) as $row) {
      $old = (string) ($row[0] ?? '');
      if (!isset($used[$old]) || in_array($old, $now, true)) continue;
      $next[$setting][] = $row;
      abcNotice('Giữ Lại “' . ($setting === 'areas' ? $old : ($row[1] ?? '' ?: $old)) . '” Vì Còn ' . $used[$old] . ' ' . $label . ' Đang Dùng');
    }
  }
  return $next;
}
add_action('restrict_manage_posts', function ($type) {
  if ($type !== 'listing') return;
  $now = sanitize_text_field(wp_unslash((string) ($_GET['abcProj'] ?? '')));
  echo '<select name="abcProj" aria-label="Lọc Theo Dự Án"><option value="">Tất Cả Dự Án</option>';
  foreach (array_filter(abcProjectOptions(), fn($k) => $k !== '', ARRAY_FILTER_USE_KEY) as $id => $name) echo '<option value="' . (int) $id . '"' . selected($now, (string) $id, false) . '>' . esc_html($name) . '</option>';
  echo '<option value="none"' . selected($now, 'none', false) . '>Chưa Có Dự Án</option></select>';
});
add_action('pre_get_posts', function ($q) {
  $want = is_admin() && $q->is_main_query() && $q->get('post_type') === 'listing' && is_string($_GET['abcProj'] ?? null) ? $_GET['abcProj'] : '';
  if ($want === '') return;
  $ids = array_filter(abcAllIds('listing'), function ($id) use ($want) {
    $proj = abcMetaValue($id, 'listingData', 'proj');
    return $want === 'none' ? !abcProjectAlive($proj) : $proj === $want;
  });
  $q->set('post__in', $ids ?: [0]);
});
add_action('template_redirect', function () {
  if (!is_singular('listing') || is_preview() || abcListing(get_queried_object_id())) return;
  global $wp_query;
  $wp_query->set_404();
  status_header(404);
  nocache_headers();
}, 1);
add_filter('wp_sitemaps_posts_query_args', function ($args, $type) {
  if ($type === 'listing') $args['post__in'] = array_keys(abcListings()) ?: [0];
  return $args;
}, 10, 2);