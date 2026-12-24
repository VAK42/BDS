<?php
defined('ABSPATH') || exit;
$full = !empty($args['full']);
$project = $args['project'] ?? '';
$note = abcOpt('privacyNote');
$button = $args['button'] ?? ($full ? 'Gửi Yêu Cầu Tư Vấn' : 'Nhận Báo Giá Ngay');
?>
<form class="flex flex-col <?php echo $full ? 'gap-4 mt-6' : 'gap-3 mt-4'; ?>" data-lead data-topic="<?php echo esc_attr($args['topic'] ?? ''); ?>">
  <?php if ($full) : ?>
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <label class="fieldLabel"><span>Họ &amp; Tên</span><input name="name" required maxlength="100" autocomplete="name" placeholder="Nguyễn Văn A" class="field"></label>
    <label class="fieldLabel"><span>Số Điện Thoại</span><input name="phone" type="tel" required pattern="[0-9 +.\(\)\-]{9,18}" autocomplete="tel" placeholder="09xx xxx xxx" class="field"></label>
  </div>
  <label class="fieldLabel"><span>Dự Án Quan Tâm</span><select name="project" class="field"><option value="">Chưa Xác Định – Cần Tư Vấn</option><?php foreach (abcProjects() as $p) : ?><option value="<?php echo esc_attr($p['name']); ?>"><?php echo esc_html($p['name']); ?></option><?php endforeach; ?></select></label>
  <label class="fieldLabel"><span>Nhu Cầu Của Bạn</span><textarea name="message" rows="4" maxlength="1800" placeholder="Ví dụ: Căn 2PN, ngân sách 5 tỷ..." class="field"></textarea></label>
  <?php else : ?>
  <input type="hidden" name="project" value="<?php echo esc_attr($project); ?>">
  <div class="chip rounded-xl py-2" data-pick-box hidden>Căn Quan Tâm: <b data-pick-name></b></div>
  <input name="name" required maxlength="100" autocomplete="name" aria-label="Họ &amp; Tên" placeholder="Họ &amp; Tên" class="field">
  <input name="phone" type="tel" required pattern="[0-9 +.\(\)\-]{9,18}" autocomplete="tel" aria-label="Số Điện Thoại" placeholder="Số Điện Thoại" class="field">
  <?php if (!empty($args['message'])) : ?><textarea name="message" rows="3" maxlength="1800" aria-label="Nhu Cầu Của Bạn" placeholder="Nhu Cầu Của Bạn" class="field"></textarea><?php endif; ?>
  <?php endif; ?>
  <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="hidden">
  <button type="submit" class="btn btnMain"><?php echo esc_html($button); ?><?php echo abcIcon('arrow-right'); ?></button>
  <p class="text-[11px] text-mutedText text-center"><span>Đồng Ý Với</span> <a href="<?php echo esc_url(abcPrivacyUrl()); ?>" class="text-primary underline">Chính Sách Bảo Mật</a><?php echo $note ? ' (' . esc_html($note) . ')' : ''; ?></p>
</form>