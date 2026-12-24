<?php
defined('ABSPATH') || exit;
$fields = abcFilterFields(true);
$state = abcFilterState($fields);
$records = abcFilterRecords(true);
$q = isset($_GET['q']) && is_string($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : '';
$needle = strtolower(remove_accents($q));
$matched = array_flip(array_column(abcFilterMatch($records, $state), 1));
$cards = [];
$count = 0;
foreach (abcProjects() as $p) {
  $name = strtolower(remove_accents($p['name'] . ' ' . $p['loc']));
  $on = isset($matched[$p['id']]) && ($needle === '' || strpos($name, $needle) !== false);
  if ($on) $count++;
  $cards[] = [$p, $name, $on];
}
$n = 0;
abcHeader();
?>
<main class="pt-28 pb-24 min-h-[75vh]" id="main">
  <div class="wrap">
    <?php abcComponent('breadcrumb'); ?>
    <?php abcComponent('sectionHead', ['key' => 'pageProjects', 'tag' => 'h1', 'class' => 'mb-6']); ?>
    <?php abcComponent('filters', ['mode' => 'projects', 'action' => home_url('/projects/'), 'fields' => $fields, 'state' => $state, 'records' => $records, 'count' => $count, 'noun' => 'Dự Án', 'search' => true, 'q' => $q]); ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($cards as [$p, $name, $on]) {
        if ($on) $n++;
        abcComponent('projectCard', ['p' => $p, 'lazy' => !$on || $n > 3, 'priority' => $on && $n === 1, 'attrs' => 'data-item="' . $p['id'] . '" data-name="' . esc_attr($name) . '"' . ($on ? '' : ' hidden')]);
      } ?>
    </div>
    <p class="card p-8 text-center text-sm text-mutedText" data-filter-empty<?php echo $count ? ' hidden' : ''; ?>>Không tìm thấy dự án phù hợp bộ lọc</p>
  </div>
</main>
<?php abcFooter();