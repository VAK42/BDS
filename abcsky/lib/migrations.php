<?php
defined('ABSPATH') || exit;
function abcMigrations() {
  return [];
}
function abcDbLatest() {
  return max([1, ...array_keys(abcMigrations())]);
}
function abcMigrateMeta($type, $change) {
  $key = $type === 'listing' ? 'listingData' : 'abcData';
  foreach (abcAllIds($type) as $id) {
    $old = get_post_meta($id, $key, true);
    if (!is_array($old)) continue;
    $new = $change($old, $id);
    if (is_array($new) && $new !== $old) update_post_meta($id, $key, wp_slash($new));
  }
}
function abcMigrateSettings($change) {
  $old = get_option('abcSettings');
  if (!is_array($old)) return;
  $new = $change($old);
  if (is_array($new) && $new !== $old) update_option('abcSettings', $new);
  abcSettings(true);
}
function abcMigrate() {
  global $wpdb;
  $now = (int) get_option('abcDbVersion', 0);
  if (!$now || $now >= abcDbLatest() || get_transient('abcMigrateLock')) return;
  set_transient('abcMigrateLock', 1, 5 * MINUTE_IN_SECONDS);
  $steps = abcMigrations();
  ksort($steps);
  foreach ($steps as $version => $run) {
    if ($version <= $now) continue;
    $wpdb->query('START TRANSACTION');
    try {
      $run();
      update_option('abcDbVersion', $version);
      $wpdb->query('COMMIT');
    } catch (Throwable $e) {
      $wpdb->query('ROLLBACK');
      wp_cache_flush();
      abcSettings(true);
      abcNotice('Cập Nhật Dữ Liệu Bước ' . $version . ' Thất Bại, Dữ Liệu Cũ Được Giữ Nguyên: ' . $e->getMessage());
      break;
    }
  }
  delete_transient('abcMigrateLock');
}
add_action('admin_init', 'abcMigrate', 20);