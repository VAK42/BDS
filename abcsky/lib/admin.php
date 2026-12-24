<?php
defined('ABSPATH') || exit;
function abcRenderFields($fields, $values) {
  echo '<div class="abcFields">';
  foreach ($fields as $k => $f) {
    $v = $values[$k] ?? ($f['type'] === 'rep' ? [] : '');
    $name = 'abc[' . $k . ']';
    $id = 'abc' . ucfirst($k);
    $wide = in_array($f['type'], ['rep', 'textarea', 'sections'], true) ? ' abcWide' : '';
    echo '<div class="abcField abcType' . esc_attr(ucfirst($f['type'])) . $wide . '">';
    if (!in_array($f['type'], ['check', 'rep', 'sections'], true)) echo '<label for="' . esc_attr($id) . '">' . esc_html($f['label']) . '</label>';
    switch ($f['type']) {
      case 'textarea':
        echo '<textarea id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" rows="3">' . esc_textarea($v) . '</textarea>';
        break;
      case 'check':
        echo '<label class="abcCheck"><input type="checkbox" name="' . esc_attr($name) . '" value="1"' . checked($v, '1', false) . '> ' . esc_html($f['label']) . '</label>';
        break;
      case 'select':
        echo '<select id="' . esc_attr($id) . '" name="' . esc_attr($name) . '">';
        $options = $f['options'];
        if (!empty($f['loose']) && $v !== '' && !array_key_exists($v, $options)) $options[$v] = $v;
        foreach ($options as $ok => $ol) echo '<option value="' . esc_attr($ok) . '"' . selected($v, (string) $ok, false) . '>' . esc_html($ol) . '</option>';
        echo '</select>';
        break;
      case 'image':
        echo '<div class="abcImg" data-base="' . esc_attr(ABC_URI . '/misc/img/') . '"><input type="text" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($v) . '">'
          . '<button type="button" class="button abcPick">Chọn Ảnh</button><span class="abcThumb"></span></div>';
        break;
      case 'number':
        echo '<input type="number" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($v) . '" min="' . esc_attr($f['min'] ?? 0) . '" max="' . esc_attr($f['max'] ?? '') . '" step="' . esc_attr($f['step'] ?? 1) . '">';
        break;
      case 'sections':
        echo '<div class="abcScroll"><table class="abcTable"><thead><tr><th style="width:200px">Khối</th><th style="width:200px">Dòng Nhỏ</th><th>Tiêu Đề</th><th>Mô Tả</th></tr></thead><tbody>';
        foreach ($f['rows'] as $rowKey => $rowLabel) {
          $row = array_pad((array) ($v[$rowKey] ?? []), 3, '');
          echo '<tr><td><b>' . esc_html($rowLabel) . '</b></td>';
          foreach (['Dòng Nhỏ', 'Tiêu Đề'] as $ci => $cl) echo '<td><input type="text" aria-label="' . esc_attr($rowLabel . ' – ' . $cl) . '" name="' . esc_attr($name . '[' . $rowKey . '][' . $ci . ']') . '" value="' . esc_attr($row[$ci]) . '"></td>';
          echo '<td><textarea rows="2" aria-label="' . esc_attr($rowLabel . ' – Mô Tả') . '" name="' . esc_attr($name . '[' . $rowKey . '][2]') . '">' . esc_textarea($row[2]) . '</textarea></td></tr>';
        }
        echo '</tbody></table></div>';
        break;
      case 'rep':
        $cols = array_map(fn($c) => ['label' => $c[0], 'type' => $c[1], 'w' => $c[2] ?? null, 'options' => isset($c[3]) ? (object) $c[3] : null], $f['cols']);
        echo '<b class="abcRepLabel">' . esc_html($f['label']) . '</b><div class="abcRep" data-cols="' . esc_attr(wp_json_encode($cols)) . '" data-base="' . esc_attr(ABC_URI . '/misc/img/') . '">'
          . '<input type="hidden" name="' . esc_attr($name) . '" value="' . esc_attr(wp_json_encode(array_values((array) $v), JSON_UNESCAPED_UNICODE)) . '">' . (isset(abcSettingLinks()[$k]) ? '<input type="hidden" class="abcKeys" name="abcKeys[' . esc_attr($k) . ']">' : '') . '</div>';
        break;
      default:
        echo '<input type="' . ($f['type'] === 'url' ? 'url' : 'text') . '" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($v) . '">';
    }
    if (!empty($f['hint'])) echo '<p class="description">' . wp_kses($f['hint'], []) . '</p>';
    echo '</div>';
  }
  echo '</div>';
}
function abcMetaTypes() {
  return [
    'project' => ['abcProjectSchema', 'abcData'],
    'banner' => ['abcBannerSchema', 'abcData'],
    'listing' => ['abcListingSchema', 'listingData'],
  ];
}
function abcUuidBox($post) {
  $url = get_permalink($post);
  echo '<div class="abcUuidBox"><label>UUID</label><input type="text" readonly value="' . esc_attr(abcEnsureUuid($post->ID)) . '"><label>URL Công Khai</label><a href="' . esc_url($url) . '" target="_blank" rel="noopener">' . esc_html($url) . '</a></div>';
}
add_action('add_meta_boxes', function ($type, $post) {
  if ($type === 'post') {
    add_meta_box('abcPostMetaBox', 'Ảnh Bìa & UUID Bài Viết', function () use ($post) {
      wp_nonce_field('abcSave', 'abcNonce');
      abcUuidBox($post);
      echo '<div class="abcField" style="margin-top:12px"><label for="abcThumbUrl">Ảnh Bìa (Dự Phòng Khi Không Dùng Featured Image)</label><div class="abcImg" data-base="' . esc_attr(ABC_URI . '/misc/img/') . '"><input type="text" id="abcThumbUrl" name="abcThumbUrl" value="' . esc_attr(get_post_meta($post->ID, 'thumbUrl', true)) . '"><button type="button" class="button abcPick">Chọn Ảnh</button><span class="abcThumb"></span></div></div>';
    }, 'post', 'side', 'high');
    return;
  }
  if (!isset(abcMetaTypes()[$type])) return;
  [$fn, $key] = abcMetaTypes()[$type];
  $schema = $fn();
  $values = abcMeta($post->ID, $schema, $key);
  if ($type === 'listing' && $post->post_status === 'auto-draft' && isset($_GET['proj']) && abcProjectAlive($_GET['proj'])) $values['proj'] = (string) $_GET['proj'];
  $i = 0;
  foreach ($schema as $title => $fields) {
    add_meta_box('abcBox' . $i, $title, function () use ($fields, $values, $i) {
      if ($i === 0) wp_nonce_field('abcSave', 'abcNonce');
      abcRenderFields($fields, $values);
    }, $type, $type === 'listing' ? 'abcTop' : 'normal', 'high');
    $i++;
  }
  if ($type === 'listing') add_meta_box('abcUuidBox', 'Định Danh UUID & Đường Dẫn', fn() => abcUuidBox($post), 'listing', 'side', 'high');
  if ($type === 'project') add_meta_box('abcProjectListings', 'Sản Phẩm Liên Kết (Nguồn Dữ Liệu Duy Nhất)', fn() => abcProjectListingsBox($post), 'project', 'normal', 'default');
}, 10, 2);
add_action('edit_form_after_title', function ($post) {
  if ($post->post_type === 'listing') do_meta_boxes(get_current_screen(), 'abcTop', $post);
});
add_filter('wp_editor_expand', fn($expand, $type) => $type === 'listing' ? false : $expand, 10, 2);
function abcProjectListingsBox($post) {
  $items = array_filter(abcProjectChildren($post->ID)['listing'] ?? [], fn($id) => get_post_status($id) !== 'trash');
  $types = abcPairs('propTypes');
  echo '<p class="description">Giá, diện tích & mẫu căn trên trang dự án được lấy trực tiếp từ mục <b>Sản Phẩm</b> để tránh lệch dữ liệu</p>';
  if ($items) {
    echo '<table class="widefat striped" style="margin-top:8px"><thead><tr><th>Sản Phẩm</th><th>Loại</th><th>Giá</th><th>Diện Tích</th><th>PN</th><th></th></tr></thead><tbody>';
    foreach ($items as $id) {
      $v = fn($k) => abcMetaValue($id, 'listingData', $k);
      echo '<tr><td><b>' . esc_html(abcPlain(get_post_field('post_title', $id))) . '</b>' . (get_post_status($id) === 'publish' ? '' : ' (Đang Ẩn)') . '</td><td>' . esc_html($types[$v('type')] ?? '—') . '</td><td>' . esc_html(abcPriceText(abcNum($v('price')))) . '</td><td>' . esc_html(abcAreaText($v('area'))) . '</td><td>' . esc_html(abcBedsText($v('beds')) ?: '—') . '</td><td><a class="button button-small" href="' . esc_url(get_edit_post_link($id)) . '">Sửa</a></td></tr>';
    }
    echo '</tbody></table>';
  } else {
    echo '<p style="margin-top:8px">Chưa Có Sản Phẩm Nào Liên Kết Với Dự Án Này</p>';
  }
  echo '<p style="margin-top:10px"><a class="button button-primary" href="' . esc_url(admin_url('post-new.php?post_type=listing&proj=' . $post->ID)) . '">Thêm Sản Phẩm Mới</a> <a class="button" href="' . esc_url(admin_url('edit.php?post_type=listing&abcProj=' . $post->ID)) . '">Quản Lý Sản Phẩm Của Dự Án</a></p>';
}
add_action('save_post', function ($id, $post) {
  if (wp_is_post_autosave($id) || wp_is_post_revision($id)) return;
  if (!isset($_POST['abcNonce']) || !wp_verify_nonce(sanitize_key($_POST['abcNonce']), 'abcSave') || !current_user_can('edit_post', $id)) return;
  if ((int) ($_POST['post_ID'] ?? 0) !== (int) $id) return;
  if ($post->post_type === 'post' && isset($_POST['abcThumbUrl'])) {
    update_post_meta($id, 'thumbUrl', abcCleanImg(wp_unslash($_POST['abcThumbUrl'])));
    return;
  }
  if (!isset(abcMetaTypes()[$post->post_type])) return;
  [$fn, $key] = abcMetaTypes()[$post->post_type];
  if (!is_array($_POST['abc'] ?? null)) return;
  update_post_meta($id, $key, wp_slash(abcCollect($fn(), $_POST['abc'], (array) get_post_meta($id, $key, true))));
}, 10, 2);
add_action('post_updated', function ($id, $after, $before) {
  if ($after->post_type !== 'project' || $after->post_title === $before->post_title) return;
  $partners = abcRows('partners');
  $old = abcPlain($before->post_title);
  $new = abcPlain($after->post_title);
  if ($old === '' || $new === '') return;
  foreach ($partners as &$row) {
    $names = array_map(fn($n) => trim($n) === $old ? $new : trim($n), explode("\n", (string) ($row[3] ?? '')));
    $row[3] = implode("\n", $names);
  }
  unset($row);
  if ($partners !== abcRows('partners')) update_option('abcSettings', array_merge((array) get_option('abcSettings', []), ['partners' => $partners]));
}, 10, 3);
add_filter('manage_project_posts_columns', fn($c) => ['cb' => $c['cb'], 'abcThumb' => '', 'title' => 'Dự Án', 'abcLoc' => 'Vị Trí', 'abcTag' => 'Nhãn', 'abcUnits' => 'Mẫu Căn', 'menu_order' => 'Thứ Tự', 'date' => 'Ngày']);
add_filter('manage_banner_posts_columns', fn($c) => ['cb' => $c['cb'], 'abcThumb' => '', 'title' => 'Banner', 'abcBproj' => 'Dự Án', 'menu_order' => 'Thứ Tự', 'date' => 'Ngày']);
add_filter('manage_listing_posts_columns', fn($c) => ['cb' => $c['cb'], 'abcThumb' => '', 'title' => 'Sản Phẩm', 'abcProj' => 'Dự Án', 'abcType' => 'Loại Hình', 'abcPrice' => 'Giá (Tỷ)', 'abcArea' => 'Diện Tích', 'abcBeds' => 'PN', 'abcCity' => 'Khu Vực', 'date' => 'Ngày']);
add_filter('manage_post_posts_columns', fn($c) => ['cb' => $c['cb'], 'abcThumb' => '', 'title' => 'Tiêu Đề', 'categories' => 'Danh Mục', 'abcUuid' => 'UUID', 'date' => 'Ngày']);
add_action('manage_post_posts_custom_column', function ($col, $id) {
  if ($col === 'abcThumb') {
    abcAdminThumb(abcPostThumb($id));
  } elseif ($col === 'abcUuid') {
    $u = abcEnsureUuid($id);
    echo '<code style="font-size:11px">' . esc_html(substr($u, 0, 13)) . '…</code>';
  }
}, 10, 2);
function abcAdminThumb($src) {
  $url = abcImg($src);
  if ($url) echo '<img src="' . esc_url($url) . '" class="abcColThumb" alt="" loading="lazy">';
}
add_action('manage_listing_posts_custom_column', function ($col, $id) {
  $l = abcListing($id);
  if (!$l) {
    $proj = abcMetaValue($id, 'listingData', 'proj');
    if ($col === 'abcProj') echo abcProjectAlive($proj) ? esc_html(abcPlain(get_post_field('post_title', (int) $proj))) : '<b style="color:#b32d2e">Chưa Chọn Dự Án</b>';
    elseif ($col !== 'abcThumb') echo '—';
    return;
  }
  switch ($col) {
    case 'abcThumb': abcAdminThumb($l['img']); break;
    case 'abcProj': echo $l['projName'] ? esc_html($l['projName']) : '<b style="color:#b32d2e">' . (abcProjectAlive(abcMetaValue($id, 'listingData', 'proj')) ? 'Dự Án Đang Ẩn' : 'Chưa Chọn Dự Án') . '</b>'; break;
    case 'abcType': echo esc_html($l['typeShort']); break;
    case 'abcPrice': echo esc_html(abcPriceText($l['price'])); break;
    case 'abcArea': echo esc_html(abcAreaText($l['area'])); break;
    case 'abcBeds': echo esc_html(abcBedsText($l['beds']) ?: '—'); break;
    case 'abcCity': echo esc_html($l['city'] ?: '—'); break;
  }
}, 10, 2);
foreach (['project', 'banner'] as $type) {
  add_action('manage_' . $type . '_posts_custom_column', function ($col, $id) {
    $m = (array) get_post_meta($id, 'abcData', true);
    switch ($col) {
      case 'abcThumb': abcAdminThumb($m['img'] ?? ''); break;
      case 'abcLoc': echo esc_html($m['loc'] ?? ''); break;
      case 'abcTag':
        echo !empty($m['focus']) ? '<b style="color:#D32625">Tiêu Điểm</b><br>' : '';
        echo esc_html($m['tag'] ?? '');
        break;
      case 'abcUnits': echo count(abcProjectChildren($id)['listing'] ?? []); break;
      case 'abcBproj': echo empty($m['project']) ? '—' : esc_html(abcProjectOptions()[(string) $m['project']] ?? '—'); break;
      case 'menu_order': echo (int) get_post_field('menu_order', $id); break;
    }
  }, 10, 2);
  add_filter('manage_edit-' . $type . '_sortable_columns', fn($c) => $c + ['menu_order' => 'menu_order']);
}
add_action('pre_get_posts', function ($q) {
  if (!is_admin() || !$q->is_main_query()) return;
  if (in_array($q->get('post_type'), ['project', 'banner', 'listing'], true) && !$q->get('orderby')) {
    $q->set('orderby', ['menu_order' => 'ASC', 'title' => 'ASC']);
  }
});
add_action('admin_menu', function () {
  if (!current_user_can('switch_themes')) remove_menu_page('themes.php');
  remove_menu_page('edit-comments.php');
  remove_menu_page('tools.php');
  remove_menu_page('edit.php?post_type=page');
  remove_submenu_page('themes.php', 'customize.php');
  remove_submenu_page('themes.php', 'widgets.php');
  remove_submenu_page('themes.php', 'nav-menus.php');
  remove_submenu_page('themes.php', 'theme-editor.php');
  remove_submenu_page('plugins.php', 'plugin-editor.php');
  global $menu;
  foreach ((array) $menu as $idx => $item) {
    if (($item[2] ?? '') === 'edit.php') {
      $menu[$idx][0] = 'Tin Tức';
    }
  }
  add_menu_page('Cài Đặt Hệ Thống', 'Cài Đặt Hệ Thống', 'edit_pages', 'abcSettings', 'abcSettingsPage', 'dashicons-admin-generic', 10);
}, 99);
add_action('admin_init', function () {
  global $pagenow;
  $blocked = ['customize.php', 'widgets.php', 'nav-menus.php', 'theme-editor.php', 'plugin-editor.php', 'site-editor.php', 'edit-comments.php'];
  if (!current_user_can('switch_themes')) $blocked[] = 'themes.php';
  if (in_array($pagenow, $blocked, true)) {
    wp_safe_redirect(admin_url('index.php'));
    exit;
  }
});
add_action('admin_bar_menu', function ($bar) {
  foreach (['wp-logo', 'comments', 'customize', 'themes', 'widgets', 'menus', 'new-page'] as $node) {
    $bar->remove_node($node);
  }
}, 99);
add_action('wp_dashboard_setup', function () {
  remove_action('welcome_panel', 'wp_welcome_panel');
  foreach (['dashboard_primary', 'dashboard_quick_press', 'dashboard_activity', 'dashboard_site_health', 'dashboard_right_now', 'dashboard_incoming_links', 'dashboard_plugins'] as $w) {
    remove_meta_box($w, 'dashboard', 'normal');
    remove_meta_box($w, 'dashboard', 'side');
  }
  wp_add_dashboard_widget('abcAdminOverview', abcOpt('brand') . ' – Bảng Điều Khiển Nội Dung', function () {
    $catCount = wp_count_terms(['taxonomy' => 'category', 'hide_empty' => false]);
    $cards = [
      ['Dự Án', (int) wp_count_posts('project')->publish, admin_url('edit.php?post_type=project'), admin_url('post-new.php?post_type=project')],
      ['Sản Phẩm', (int) wp_count_posts('listing')->publish, admin_url('edit.php?post_type=listing'), admin_url('post-new.php?post_type=listing')],
      ['Bài Viết', (int) wp_count_posts('post')->publish, admin_url('edit.php'), admin_url('post-new.php')],
      ['Danh Mục', is_wp_error($catCount) ? 0 : (int) $catCount, admin_url('edit-tags.php?taxonomy=category'), admin_url('edit-tags.php?taxonomy=category')],
      ['Khách Hàng Mới', abcLeadNewCount(), admin_url('edit.php?post_type=lead'), admin_url('edit.php?post_type=lead')],
      ['Banner Trang Chủ', (int) wp_count_posts('banner')->publish, admin_url('edit.php?post_type=banner'), admin_url('post-new.php?post_type=banner')],
    ];
    echo '<div class="abcDashGrid">';
    foreach ($cards as [$label, $count, $listUrl, $newUrl]) {
      echo '<div class="abcDashCard"><div class="abcDashCount">' . (int) $count . '</div><div class="abcDashLabel">' . esc_html($label) . '</div><div class="abcDashActions"><a class="button button-small" href="' . esc_url($listUrl) . '">Quản Lý</a>' . ($newUrl !== $listUrl ? ' <a class="button button-primary button-small" href="' . esc_url($newUrl) . '">Thêm Mới</a>' : '') . '</div></div>';
    }
    echo '</div>';
    echo '<p class="abcDashHint">Toàn bộ chữ, menu, khu vực, khoảng giá & bản dịch chỉnh tại <b>Cài Đặt Hệ Thống</b>. Bài viết dùng trình soạn thảo Block (gõ <code>/</code> để thêm ảnh, bảng, tiêu đề). Nội dung bài viết & sản phẩm có thể chèn <code>{{hotline}}</code>, <code>{{email}}</code>, <code>{{address}}</code> để tự động lấy từ cài đặt</p>';
  });
});
function abcSettingsPage() {
  $schema = abcSettingsSchema();
  if (isset($_POST['abcSettingsNonce'], $_POST['abc']) && wp_verify_nonce(sanitize_key($_POST['abcSettingsNonce']), 'abcSettings') && current_user_can('edit_pages')) {
    update_option('abcSettings', abcSettingsSave($schema, (array) $_POST['abc'], (array) ($_POST['abcKeys'] ?? [])));
    abcNoticeShow();
    echo '<div class="notice notice-success is-dismissible"><p>Đã Lưu Cài Đặt. Nếu Dùng Plugin Cache, Hãy Bấm Purge All</p></div>';
    abcSettings(true);
    $schema = abcSettingsSchema();
  }
  $values = abcSettings();
  echo '<div class="wrap abcSettings"><h1>Cài Đặt Hệ Thống ' . esc_html(abcOpt('brand')) . '</h1>';
  $privacy = (int) get_option('wp_page_for_privacy_policy');
  if ($privacy) echo '<p>Nội dung trang Chính Sách Bảo Mật chỉnh bằng trình soạn thảo Block: <a class="button" href="' . esc_url(get_edit_post_link($privacy)) . '">Chỉnh Sửa Chính Sách Bảo Mật</a></p>';
  echo '<form method="post">';
  wp_nonce_field('abcSettings', 'abcSettingsNonce');
  $first = true;
  foreach ($schema as $title => $fields) {
    echo '<details class="postbox abcPanel"' . ($first ? ' open' : '') . '><summary>' . esc_html($title) . '</summary><div class="inside">';
    abcRenderFields($fields, $values);
    echo '</div></details>';
    $first = false;
  }
  submit_button('Lưu Cài Đặt');
  echo '</form></div>';
}
add_action('admin_enqueue_scripts', function ($hook) {
  $s = get_current_screen();
  $ours = ($s && in_array($s->post_type, ['project', 'banner', 'lead', 'listing', 'post', 'page'], true)) || $hook === 'toplevel_page_abcSettings';
  wp_enqueue_style('abcAdmin', ABC_URI . '/misc/css/admin.css', [], filemtime(ABC_DIR . '/misc/css/admin.css'));
  if (!$ours) return;
  wp_enqueue_media();
  wp_enqueue_script('abcAdmin', ABC_URI . '/misc/js/admin.js', ['jquery', 'jquery-ui-sortable'], filemtime(ABC_DIR . '/misc/js/admin.js'), true);
});