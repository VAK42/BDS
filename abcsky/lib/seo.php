<?php
defined('ABSPATH') || exit;
function abcClip($text, $max = 158) {
  $text = trim(preg_replace('/\s+/u', ' ', abcPlain(wp_strip_all_tags(abcTokens($text)))));
  if (mb_strlen($text) <= $max) return $text;
  $cut = mb_substr($text, 0, $max - 1);
  $space = mb_strrpos($cut, ' ');
  return rtrim($space ? mb_substr($cut, 0, $space) : $cut, ' ,;:-–') . '…';
}
function abcListingDesc($l) {
  $parts = array_filter([
    $l['title'] . ($l['projName'] ? ' tại ' . $l['projName'] : ''),
    $l['loc'],
    $l['area'] !== '' ? 'diện tích ' . abcAreaText($l['area']) : '',
    abcBedsText($l['beds']),
    $l['price'] !== null ? 'giá từ ' . abcPriceText($l['price']) : 'giá liên hệ',
  ]);
  return implode(', ', $parts) . '. Xem hình ảnh, tiện ích & nhận báo giá mới nhất từ ' . abcOpt('brand');
}
function abcOrgSchema() {
  $logo = abcImgInfo(abcOpt('logo'));
  return [
    '@type' => 'RealEstateAgent',
    '@id' => home_url('/#org'),
    'name' => abcOpt('brand'),
    'legalName' => abcOpt('company'),
    'url' => home_url('/'),
    'logo' => ['@type' => 'ImageObject', 'url' => $logo['src'], 'width' => $logo['w'], 'height' => $logo['h']],
    'image' => abcImg(abcOpt('seoImg')),
    'telephone' => abcTel(),
    'email' => abcOpt('email'),
    'address' => [
      '@type' => 'PostalAddress',
      'streetAddress' => abcOpt('addressFull') ?: abcOpt('address'),
      'addressLocality' => abcOpt('addressCity'),
      'addressCountry' => 'VN',
    ],
    'sameAs' => array_values(array_filter(array_map('abcOpt', ['facebook', 'youtube', 'tiktok', 'zalo']))),
  ];
}
function abcCrumbs() {
  $home = ['Trang Chủ', home_url('/')];
  if (is_post_type_archive('project')) return [$home, ['Dự Án', '']];
  if (is_singular('project')) return [$home, ['Dự Án', home_url('/projects/')], [abcProject(get_queried_object_id())['name'] ?? '', '']];
  if (is_singular('listing')) {
    $l = abcListing(get_queried_object_id());
    $out = [$home, ['Sản Phẩm', abcListingsUrl()]];
    if ($l && $l['projName']) $out[] = [$l['projName'], $l['projUrl']];
    $out[] = [$l['title'] ?? '', ''];
    return $out;
  }
  if (is_singular('post')) {
    $cat = abcPostCat(get_queried_object_id());
    $out = [$home, ['Tin Tức', abcNewsUrl()]];
    if ($cat) $out[] = [$cat->name, get_term_link($cat)];
    return $out;
  }
  if (is_category() || is_tag()) return [$home, ['Tin Tức', abcNewsUrl()], [single_term_title('', false), '']];
  if (is_search()) return [$home, ['Tin Tức', abcNewsUrl()], ['Tìm Kiếm', '']];
  if (is_home()) return [$home, ['Tin Tức', '']];
  return [$home, [abcPlain(get_the_title(get_queried_object_id())), '']];
}
function abcSeo() {
  static $seo = null;
  if ($seo !== null) return $seo;
  $id = get_queried_object_id();
  $seo = ['title' => '', 'desc' => abcOpt('seoDesc'), 'img' => abcOpt('seoImg'), 'url' => '', 'type' => 'website', 'schema' => []];
  if (is_front_page()) {
    $seo['title'] = abcOpt('seoTitle');
    $seo['url'] = home_url('/');
    $seo['schema'][] = abcOrgSchema();
    $seo['schema'][] = ['@type' => 'WebSite', 'name' => get_bloginfo('name'), 'url' => home_url('/'), 'inLanguage' => 'vi', 'publisher' => ['@id' => home_url('/#org')]];
  } elseif (is_singular('project') && ($p = abcProject($id))) {
    $seo['desc'] = $p['desc'] ?: ($p['intro'][0][0] ?? $seo['desc']);
    $seo['img'] = $p['heroImg'] ?: ($p['modalImg'] ?: $p['img']);
    $seo['url'] = $p['url'];
    $node = [
      '@type' => 'ApartmentComplex',
      'name' => $p['name'],
      'description' => abcClip($seo['desc'], 300),
      'url' => $p['url'],
      'image' => abcImg($seo['img']),
      'address' => ['@type' => 'PostalAddress', 'streetAddress' => $p['loc'], 'addressLocality' => $p['city'], 'addressCountry' => 'VN'],
    ];
    if ($p['highlights']) $node['amenityFeature'] = array_map(fn($h) => ['@type' => 'LocationFeatureSpecification', 'name' => $h[0], 'value' => true], $p['highlights']);
    $seo['schema'][] = $node;
  } elseif (is_singular('listing') && ($l = abcListing($id))) {
    $seo['desc'] = abcListingDesc($l);
    $seo['img'] = $l['img'];
    $seo['url'] = $l['url'];
    $node = [
      '@type' => 'RealEstateListing',
      'name' => $l['title'] . ($l['projName'] ? ' – ' . $l['projName'] : ''),
      'description' => $seo['desc'],
      'url' => $l['url'],
      'image' => abcImg($l['img']),
      'datePosted' => get_the_date('c', $id),
      'dateModified' => get_the_modified_date('c', $id),
      'provider' => ['@id' => home_url('/#org')],
    ];
    if ($l['price'] !== null) $node['offers'] = ['@type' => 'Offer', 'price' => (string) round($l['price'] * 1000000000), 'priceCurrency' => 'VND', 'url' => $l['url'], 'availability' => 'https://schema.org/InStock'];
    $seo['schema'][] = $node;
    $seo['schema'][] = abcOrgSchema();
  } elseif (is_singular('post')) {
    $seo['desc'] = get_the_excerpt($id);
    $seo['img'] = abcPostThumb($id);
    $seo['url'] = get_permalink($id);
    $seo['type'] = 'article';
    $seo['schema'][] = [
      '@type' => 'Article',
      'headline' => abcPlain(get_the_title($id)),
      'description' => abcClip($seo['desc'], 300),
      'image' => abcImg($seo['img']),
      'datePublished' => get_the_date('c', $id),
      'dateModified' => get_the_modified_date('c', $id),
      'mainEntityOfPage' => $seo['url'],
      'inLanguage' => 'vi',
      'author' => ['@type' => 'Organization', 'name' => abcOpt('brand'), 'url' => home_url('/')],
      'publisher' => ['@id' => home_url('/#org')],
    ];
    $seo['schema'][] = abcOrgSchema();
  } elseif (is_post_type_archive('project')) {
    $seo['desc'] = abcSection('pageProjects')[2] ?: $seo['desc'];
    $seo['url'] = home_url('/projects/');
  } elseif (is_page('listings')) {
    $seo['desc'] = abcSection('pageListings')[2] ?: $seo['desc'];
    $seo['url'] = abcListingsUrl();
  } elseif (is_page('contact')) {
    $seo['desc'] = abcSection('pageContact')[2] ?: $seo['desc'];
    $seo['url'] = get_permalink($id);
    $faqs = abcRows('faqs');
    if ($faqs) $seo['schema'][] = ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs)];
    $seo['schema'][] = abcOrgSchema();
  } elseif (is_page('aboutus')) {
    $seo['desc'] = abcCol(abcOpt('aboutIntro'))[0] ?? $seo['desc'];
    $seo['img'] = abcOpt('aboutImg');
    $seo['url'] = get_permalink($id);
    $seo['schema'][] = abcOrgSchema();
  } elseif (is_page()) {
    $seo['desc'] = get_post_field('post_content', $id) ?: $seo['desc'];
    $seo['url'] = get_permalink($id);
  } elseif (is_category() || is_tag()) {
    $term = get_queried_object();
    $seo['desc'] = $term->description ?: $term->name . ' – ' . abcSection('pageNews')[2];
    $seo['url'] = get_term_link($term);
  } elseif (is_home()) {
    $seo['desc'] = abcSection('pageNews')[2] ?: $seo['desc'];
    $seo['url'] = abcNewsUrl();
  }
  $paged = (int) get_query_var('paged');
  if ($paged > 1 && $seo['url'] && !is_singular()) $seo['url'] = trailingslashit($seo['url']) . 'page/' . $paged . '/';
  if (!is_front_page() && !is_404()) {
    $items = [];
    foreach (abcCrumbs() as $i => [$name, $url]) $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name] + ($url ? ['item' => $url] : []);
    $seo['schema'][] = ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
  }
  $seo['desc'] = abcClip($seo['desc']);
  return $seo;
}
function abcSeoPlugin() {
  return defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION');
}
add_filter('document_title_parts', function ($parts) {
  if (is_front_page() && abcOpt('seoTitle')) return ['title' => abcOpt('seoTitle')];
  if (is_singular('listing') && ($l = abcListing(get_queried_object_id())) && $l['projName']) $parts['title'] = $l['title'] . ' – ' . $l['projName'];
  if (is_post_type_archive('project')) $parts['title'] = abcSection('pageProjects')[1] ?: 'Dự Án';
  if (is_page('listings')) $parts['title'] = abcSection('pageListings')[0] ?: 'Sản Phẩm';
  if (is_404()) $parts['title'] = 'Không Tìm Thấy Trang';
  if (is_search()) $parts['title'] = 'Tìm Kiếm: ' . get_search_query(false);
  if (!empty($parts['page'])) $parts['page'] = 'Trang ' . max((int) get_query_var('paged'), 1);
  unset($parts['tagline']);
  return $parts;
});
add_action('wp', function () {
  if (!abcSeoPlugin()) remove_action('wp_head', 'rel_canonical');
});
add_action('wp_head', function () {
  if (!has_site_icon()) {
    $icon = esc_url(abcImg(abcOpt('logo')));
    echo '<link rel="icon" href="' . $icon . '"><link rel="apple-touch-icon" href="' . $icon . '">' . "\n";
  }
  if (abcSeoPlugin()) return;
  $seo = abcSeo();
  $img = abcImgInfo($seo['img']);
  $tags = [
    ['name', 'description', $seo['desc']],
    ['property', 'og:locale', 'vi_VN'],
    ['property', 'og:type', $seo['type']],
    ['property', 'og:site_name', get_bloginfo('name')],
    ['property', 'og:title', wp_get_document_title()],
    ['property', 'og:description', $seo['desc']],
    ['property', 'og:url', $seo['url']],
    ['property', 'og:image', $img['src']],
    ['property', 'og:image:width', $img['w'] ?: ''],
    ['property', 'og:image:height', $img['h'] ?: ''],
    ['name', 'twitter:card', 'summary_large_image'],
  ];
  foreach ($tags as [$attr, $key, $value]) {
    if ((string) $value !== '') echo '<meta ' . $attr . '="' . $key . '" content="' . esc_attr(abcPlain($value)) . '">' . "\n";
  }
  if ($seo['url'] && !is_404() && !is_search()) echo '<link rel="canonical" href="' . esc_url($seo['url']) . '">' . "\n";
  if ($seo['schema']) {
    $json = wp_json_encode(['@context' => 'https://schema.org', '@graph' => $seo['schema']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
  }
}, 5);