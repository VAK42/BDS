<?php
defined('ABSPATH') || exit;
$fields = abcFilterFields();
$state = abcFilterState($fields);
$records = abcFilterRecords();
$shown = array_flip(array_column(abcFilterMatch($records, $state), 0));
$n = 0;
abcHeader();
?>
<main class="pt-28 pb-24 min-h-[75vh]" id="main">
  <div class="wrap">
    <?php abcComponent('breadcrumb'); ?>
    <?php abcComponent('sectionHead', ['key' => 'pageListings', 'tag' => 'h1', 'class' => 'mb-6']); ?>
    <?php abcComponent('filters', ['mode' => 'listings', 'action' => abcListingsUrl(), 'fields' => $fields, 'state' => $state, 'records' => $records, 'count' => count($shown), 'noun' => 'Sản Phẩm']); ?>
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-8 items-start" data-pick-scope>
      <div class="flex flex-col gap-4">
        <h2 class="sr-only">Sản Phẩm Đang Mở Bán</h2>
        <?php foreach (abcListings() as $l) {
          $on = isset($shown[$l['id']]);
          abcComponent('listingRow', ['l' => $l, 'showProj' => true, 'priority' => $on && ++$n === 1, 'attrs' => 'data-item="' . $l['id'] . '"' . ($on ? '' : ' hidden')]);
        } ?>
        <p class="card p-8 text-center text-sm text-mutedText" data-filter-empty<?php echo $shown ? ' hidden' : ''; ?>>Không tìm thấy sản phẩm phù hợp bộ lọc</p>
      </div>
      <aside class="lg:sticky lg:top-24"><?php abcComponent('quoteCard', ['bullets' => true, 'topic' => 'Trang Sản Phẩm']); ?></aside>
    </div>
  </div>
</main>
<?php abcFooter();