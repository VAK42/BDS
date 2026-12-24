<?php
defined('ABSPATH') || exit;
$price = $args['price'] ?? abcOpt('loanPrice');
$ltv = (int) abcOpt('loanLtv');
$term = (int) abcOpt('loanTerm');
$modes = ['declining' => 'Dư Nợ Giảm Dần', 'annuity' => 'Trả Đều Hàng Tháng'];
$outs = ['down' => 'Vốn Tự Có Cần Chuẩn Bị', 'loan' => 'Số Tiền Vay Ngân Hàng', 'interest' => 'Tổng Lãi Dự Kiến', 'total' => 'Tổng Gốc + Lãi'];
?>
<div class="card rounded-3xl grid grid-cols-1 md:grid-cols-[1.1fr_0.9fr] gap-7 p-6 sm:p-8 shadow-sm" data-calc>
  <div class="flex flex-col gap-5 text-sm font-semibold text-ink">
    <label class="flex flex-col gap-2"><span>Giá Trị Bất Động Sản (Tỷ Đồng)</span><input type="number" inputmode="decimal" step="0.1" min="0.1" max="1000" name="price" value="<?php echo esc_attr($price); ?>" class="field text-base font-semibold"></label>
    <label class="flex flex-col gap-2"><span class="flex justify-between"><span>Tỷ Lệ Vay (%)</span><b class="text-primary" data-out="ltv"><?php echo $ltv; ?>%</b></span><input type="range" min="10" max="85" step="5" name="ltv" value="<?php echo $ltv; ?>" class="accent-primary"></label>
    <label class="flex flex-col gap-2"><span class="flex justify-between"><span>Thời Hạn Vay (Năm)</span><b class="text-primary" data-out="term"><?php echo $term; ?> Năm</b></span><input type="range" min="5" max="35" step="1" name="term" value="<?php echo $term; ?>" class="accent-primary"></label>
    <label class="flex flex-col gap-2"><span>Lãi Suất Dự Kiến (%/Năm)</span><input type="number" inputmode="decimal" step="0.1" min="0" max="25" name="rate" value="<?php echo esc_attr(abcOpt('loanRate')); ?>" class="field text-base font-semibold"></label>
    <div class="grid grid-cols-2 gap-2 border border-line p-1.5 rounded-full" role="tablist" aria-label="Phương Thức Trả Nợ">
      <?php foreach ($modes as $k => $l) : ?><button type="button" role="tab" class="tab py-2.5 px-3 rounded-full text-xs sm:text-sm font-semibold text-mutedText transition-colors" data-mode="<?php echo $k; ?>" aria-selected="<?php echo $k === 'declining' ? 'true' : 'false'; ?>"><?php echo esc_html($l); ?></button><?php endforeach; ?>
    </div>
  </div>
  <div class="bg-primarySoft border border-primary/20 rounded-2xl p-6 flex flex-col justify-between gap-5" aria-live="polite">
    <div><span class="block text-xs text-primary font-semibold uppercase tracking-wider">Trả Tháng Đầu (Ước Tính)</span><b class="block text-2xl sm:text-3xl text-primary mt-2" data-out="monthly">—</b></div>
    <dl class="space-y-3 border-t border-primary/15 pt-4 text-sm">
      <?php foreach ($outs as $k => $l) : ?><div class="flex justify-between gap-3"><dt class="text-mutedText"><?php echo esc_html($l); ?></dt><dd class="font-semibold text-ink text-right" data-out="<?php echo $k; ?>">—</dd></div><?php endforeach; ?>
    </dl>
    <?php if (abcOpt('loanNote')) : ?><p class="text-xs text-mutedText leading-relaxed"><?php echo esc_html(abcOpt('loanNote')); ?></p><?php endif; ?>
  </div>
</div>