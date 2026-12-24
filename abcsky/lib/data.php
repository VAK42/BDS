<?php
defined('ABSPATH') || exit;
function abcPosts($type) {
  static $cache = [];
  if (!isset($cache[$type])) {
    $cache[$type] = get_posts([
      'post_type' => $type,
      'post_status' => 'publish',
      'numberposts' => -1,
      'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
      'suppress_filters' => false,
      'update_post_term_cache' => false,
    ]);
    $now = !is_admin() && did_action('wp') && is_preview() ? get_queried_object() : null;
    if ($now instanceof WP_Post && $now->post_type === $type && $now->post_status !== 'publish' && current_user_can('edit_post', $now->ID)) $cache[$type][] = $now;
  }
  return $cache[$type];
}
function abcMeta($postId, $schema, $key = 'abcData') {
  $raw = get_post_meta($postId, $key, true);
  $raw = is_array($raw) ? $raw : [];
  $out = [];
  foreach (abcSchemaFields($schema) as $k => $f) {
    if ($f['type'] === 'rep') $out[$k] = array_map(fn($r) => array_pad(array_values((array) $r), count($f['cols']), ''), array_values((array) ($raw[$k] ?? [])));
    else $out[$k] = is_scalar($raw[$k] ?? '') ? (string) ($raw[$k] ?? '') : '';
  }
  return $out;
}
function abcProjects() {
  static $projects = null;
  if ($projects !== null) return $projects;
  $projects = [];
  $schema = abcProjectSchema();
  $areas = array_keys(abcAreas());
  foreach (abcPosts('project') as $post) {
    $m = abcMeta($post->ID, $schema);
    $areaIdx = array_search($m['city'], $areas, true);
    $projects[$post->ID] = [
      'id' => $post->ID,
      'name' => abcPlain($post->post_title),
      'url' => get_permalink($post),
      'areaCode' => $areaIdx === false ? '' : (string) ($areaIdx + 1),
      'region' => abcAreas()[$m['city']] ?? '',
      'modified' => $post->post_modified,
      'listings' => [],
      'minPrice' => null,
    ] + $m;
  }
  foreach (abcListings($projects) as $l) {
    if (!isset($projects[$l['projId']])) continue;
    $p = &$projects[$l['projId']];
    $p['listings'][] = $l;
    if ($l['price'] !== null && ($p['minPrice'] === null || $l['price'] < $p['minPrice'])) $p['minPrice'] = $l['price'];
    unset($p);
  }
  return $projects;
}
function abcListings($projects = null) {
  static $listings = null;
  if ($listings !== null) return $listings;
  if ($projects === null) {
    abcProjects();
    return $listings;
  }
  $listings = [];
  $schema = abcListingSchema();
  $types = abcRows('propTypes');
  foreach (abcPosts('listing') as $post) {
    $m = abcMeta($post->ID, $schema, 'listingData');
    $p = $projects[(int) $m['proj']] ?? null;
    if (!$p && !is_admin() && !(did_action('wp') && is_preview())) continue;
    $typeIdx = array_search($m['type'], array_column($types, 0), true);
    $type = $types[$typeIdx === false ? 0 : $typeIdx] ?? ['', '', '', ''];
    $price = abcNum($m['price']);
    $listings[$post->ID] = [
      'id' => $post->ID,
      'title' => abcPlain($post->post_title),
      'url' => get_permalink($post),
      'projId' => $p ? $p['id'] : 0,
      'projName' => $p ? $p['name'] : '',
      'projUrl' => $p ? $p['url'] : '',
      'loc' => $p ? $p['loc'] : '',
      'city' => $p ? $p['city'] : '',
      'region' => $p ? $p['region'] : '',
      'areaCode' => $p ? $p['areaCode'] : '',
      'typeCode' => (string) ((int) $typeIdx + 1),
      'typeShort' => (string) $type[1],
      'typeFull' => (string) $type[2],
      'price' => $price,
      'priceCode' => abcPriceCode($price),
      'area' => $m['area'],
      'beds' => $m['beds'],
      'bedCode' => abcBedCode($m['beds']),
      'baths' => $m['baths'],
      'stock' => (int) $m['stock'],
      'year' => $m['year'],
      'handover' => $p ? $p['polHandover'] : '',
      'img' => $m['img'] ?: ($p ? $p['img'] : ''),
      'gallery' => abcCol($m['gallery']) ?: ($p ? abcCol($p['gallery']) : []),
      'amenities' => abcCol($m['amenities']),
      'modified' => $post->post_modified,
    ];
  }
  return $listings;
}
function abcProject($id) {
  return abcProjects()[(int) $id] ?? null;
}
function abcListing($id) {
  return abcListings()[(int) $id] ?? null;
}
function abcProjectByName($name) {
  $name = mb_strtolower(abcPlain($name));
  foreach (abcProjects() as $p) {
    if (mb_strtolower($p['name']) === $name) return $p;
  }
  return null;
}
function abcHeroProjects() {
  $out = array_filter(abcProjects(), fn($p) => $p['focus'] && ($p['heroImg'] || $p['modalImg'] || $p['img']));
  return array_slice(array_values($out), 0, max(1, (int) abcOpt('heroCount')));
}
function abcFeatured($n = 5) {
  $all = abcProjects();
  $top = array_filter($all, fn($p) => $p['focus'] || $p['key']);
  return array_slice(array_values($top ?: $all), 0, $n);
}
function abcRank($p) {
  return $p['focus'] ? 0 : ($p['key'] ? 1 : 2);
}
function abcBanners() {
  $out = [];
  $schema = abcBannerSchema();
  foreach (abcPosts('banner') as $post) {
    $b = abcMeta($post->ID, $schema);
    if ($b['img'] === '') continue;
    $p = abcProject($b['project']);
    if (!$p && $b['project'] !== '') continue;
    $b['title'] = $b['title'] !== '' ? $b['title'] : esc_html($post->post_title);
    $b['url'] = $p ? $p['url'] : home_url('/projects/');
    $b['external'] = $b['ctaType'] === 'link' && $b['ctaLink'] !== '';
    if ($b['external']) $b['ctaUrl'] = $b['ctaLink'];
    elseif ($b['ctaType'] === 'filter' && $p && $p['listings']) $b['ctaUrl'] = abcListingsUrl(['proj' => $p['id']]);
    else $b['ctaUrl'] = $b['url'];
    $out[] = $b;
  }
  return $out;
}
function abcUpdated() {
  $dates = array_merge(array_column(abcProjects(), 'modified'), array_column(abcListings(), 'modified'));
  return $dates ? mysql2date('d/m/Y', max($dates)) : wp_date('d/m/Y');
}
function abcAreas() {
  return abcPairs('areas');
}
function abcBedMax() {
  return max(1, (int) abcOpt('bedMax'));
}
function abcBedCode($beds) {
  if (!preg_match('/^\d+/', (string) $beds, $m)) return '';
  return (string) min(abcBedMax(), (int) $m[0]);
}
function abcPriceCode($price) {
  if ($price === null) return '';
  foreach (abcRows('priceRanges') as $i => $r) {
    $from = abcNum($r[0] ?? '');
    $to = abcNum($r[1] ?? '');
    if (($from === null || $price >= $from) && ($to === null || $price < $to)) return (string) ($i + 1);
  }
  return '';
}
function abcPriceRangeText($r) {
  $from = abcNum($r[0] ?? '');
  $to = abcNum($r[1] ?? '');
  if ($from === null) return 'Dưới ' . abcFmt($to) . ' Tỷ';
  if ($to === null) return 'Trên ' . abcFmt($from) . ' Tỷ';
  return abcFmt($from) . ' – ' . abcFmt($to) . ' Tỷ';
}
function abcFilterFields($withEmptyProjects = false) {
  $codes = function ($labels) {
    $out = [];
    foreach (array_values($labels) as $i => $l) $out[(string) ($i + 1)] = $l;
    return $out;
  };
  $projects = array_filter(abcProjects(), fn($p) => $withEmptyProjects || $p['listings']);
  $names = array_column($projects, 'name', 'id');
  asort($names, SORT_LOCALE_STRING);
  $beds = ['0' => 'Studio'];
  for ($i = 1; $i <= abcBedMax(); $i++) $beds[(string) $i] = $i . ($i === abcBedMax() ? '+' : '') . ' PN';
  return [
    'proj' => ['Dự Án', 'Tất Cả Dự Án', $names],
    'area' => ['Khu Vực', 'Tất Cả Khu Vực', $codes(array_keys(abcAreas()))],
    'type' => ['Loại Hình', 'Tất Cả Loại Hình', $codes(array_column(abcRows('propTypes'), 2))],
    'beds' => ['Phòng Ngủ', 'Mọi Số PN', $beds],
    'price' => ['Mức Giá', 'Mọi Mức Giá', $codes(array_map('abcPriceRangeText', abcRows('priceRanges')))],
  ];
}
function abcFilterRecords($withEmptyProjects = false) {
  $out = [];
  foreach (abcListings() as $l) {
    if ($l['projId']) $out[] = [$l['id'], (string) $l['projId'], $l['areaCode'], $l['typeCode'], $l['bedCode'], $l['priceCode']];
  }
  if ($withEmptyProjects) {
    foreach (abcProjects() as $p) {
      if (!$p['listings']) $out[] = [0, (string) $p['id'], $p['areaCode'], '', '', ''];
    }
  }
  return $out;
}
function abcFilterState($fields) {
  $state = [];
  foreach ($fields as $k => $f) {
    $v = isset($_GET[$k]) && is_string($_GET[$k]) ? $_GET[$k] : '';
    $state[$k] = isset($f[2][$v]) ? (string) $v : '';
  }
  return $state;
}
function abcFilterMatch($records, $state) {
  $keys = array_keys($state);
  return array_values(array_filter($records, function ($r) use ($state, $keys) {
    foreach ($keys as $i => $k) {
      if ($state[$k] !== '' && $r[$i + 1] !== $state[$k]) return false;
    }
    return true;
  }));
}