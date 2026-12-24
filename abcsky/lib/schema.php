<?php
defined('ABSPATH') || exit;
function abcImgHint() {
  return 'Chọn Ảnh Từ Thư Viện Hoặc Nhập Tên Ảnh Có Sẵn';
}
function abcProjectOptions() {
  $out = ['' => '— Chọn Dự Án —'];
  foreach (abcProjects() as $p) $out[(string) $p['id']] = $p['name'];
  if (!is_admin()) return $out;
  foreach (abcAllIds('project') as $id) {
    if (!isset($out[(string) $id]) && abcProjectAlive($id)) $out[(string) $id] = abcPlain(get_post_field('post_title', $id)) . ' (Đang Ẩn)';
  }
  return $out;
}
function abcAreaOptions() {
  $names = array_map('strval', array_keys(abcAreas()));
  return ['' => '— Chọn Tỉnh / Thành Phố —'] + array_combine($names, $names);
}
function abcProjectSchema() {
  return [
    'Thông Tin Chung' => [
      'sub' => ['type' => 'text', 'label' => 'Tên Phụ', 'hint' => 'Hiển Thị Sau Tên Dự Án'],
      'city' => ['type' => 'select', 'label' => 'Tỉnh / Thành Phố', 'options' => abcAreaOptions(), 'loose' => true, 'hint' => 'Dùng Cho Bộ Lọc Khu Vực, Thêm Khu Vực Mới Tại Cài Đặt Hệ Thống'],
      'loc' => ['type' => 'text', 'label' => 'Vị Trí Ngắn', 'hint' => 'Ví Dụ: Yên Sở - Hà Nội'],
      'tag' => ['type' => 'text', 'label' => 'Nhãn Trạng Thái', 'hint' => 'Ví Dụ: Nhận Booking, Đang Mở Bán'],
      'desc' => ['type' => 'textarea', 'label' => 'Mô Tả Ngắn'],
      'img' => ['type' => 'image', 'label' => 'Ảnh Thẻ Dự Án', 'hint' => abcImgHint()],
      'modalImg' => ['type' => 'image', 'label' => 'Ảnh Lớn Đầu Trang', 'hint' => 'Để Trống Sẽ Dùng Ảnh Thẻ'],
      'link' => ['type' => 'url', 'label' => 'Website / View 360'],
      'linkText' => ['type' => 'text', 'label' => 'Chữ Nút Website'],
      'canva' => ['type' => 'url', 'label' => 'Hồ Sơ Dự Án (Canva Embed)'],
    ],
    'Vị Trí Hiển Thị' => [
      'focus' => ['type' => 'check', 'label' => 'Dự Án Tiêu Điểm'],
      'heroImg' => ['type' => 'image', 'label' => 'Ảnh Nền Đầu Trang'],
      'heroPos' => ['type' => 'text', 'label' => 'Căn Ảnh Nền', 'hint' => 'Ví Dụ: 50% 50%'],
      'key' => ['type' => 'check', 'label' => 'Dự Án Trọng Điểm'],
      'group' => ['type' => 'select', 'label' => 'Nhóm Menu Dự Án', 'options' => abcPairs('projGroups'), 'loose' => true],
      'role' => ['type' => 'select', 'label' => 'Vai Trò Phân Phối', 'options' => abcPairs('projRoles'), 'loose' => true],
    ],
    'Thông Số Dự Án' => [
      'info' => ['type' => 'rep', 'label' => 'Bảng Thông Số', 'cols' => [['Nhãn', 'text', 160], ['Nội Dung', 'textarea']]],
    ],
    'Mẫu Căn & Ghi Chú Giá' => [
      'note' => ['type' => 'textarea', 'label' => 'Ghi Chú Nguồn Giá'],
    ],
    'Giới Thiệu Dự Án' => [
      'intro' => ['type' => 'rep', 'label' => 'Đoạn Giới Thiệu', 'cols' => [['Đoạn Văn', 'textarea']]],
      'highlights' => ['type' => 'rep', 'label' => 'Điểm Nổi Bật', 'cols' => [['Tiêu Đề', 'text', 220], ['Mô Tả', 'textarea']]],
    ],
    'Chính Sách Bán Hàng' => [
      'polDoc' => ['type' => 'text', 'label' => 'Tên Văn Bản CSBH'],
      'polDate' => ['type' => 'text', 'label' => 'Thời Gian Áp Dụng'],
      'polScope' => ['type' => 'text', 'label' => 'Phạm Vi Áp Dụng'],
      'polHandover' => ['type' => 'text', 'label' => 'Bàn Giao'],
      'polStale' => ['type' => 'check', 'label' => 'Hiện Cảnh Báo Chính Sách Cũ'],
      'polOffers' => ['type' => 'rep', 'label' => 'Ưu Đãi & Quà Tặng', 'cols' => [['Ưu Đãi', 'text', 220], ['Chi Tiết', 'textarea']]],
      'polPlans' => ['type' => 'rep', 'label' => 'Phương Án Thanh Toán', 'cols' => [['Phương Án', 'text', 180], ['Ưu Đãi', 'text', 180], ['Tiến Độ Tóm Tắt', 'textarea']]],
      'polNotes' => ['type' => 'rep', 'label' => 'Ghi Chú', 'cols' => [['Ghi Chú', 'textarea']]],
    ],
    'Hình Ảnh & Mặt Bằng' => [
      'gallery' => ['type' => 'rep', 'label' => 'Phối Cảnh & Nhà Mẫu', 'cols' => [['Ảnh', 'image', 220], ['Chú Thích', 'text']]],
      'layUnits' => ['type' => 'rep', 'label' => 'Mặt Bằng Căn Hộ', 'cols' => [['Ảnh', 'image', 220], ['Tên Căn', 'text'], ['Diện Tích (m²)', 'text', 120]]],
      'layFloors' => ['type' => 'rep', 'label' => 'Mặt Bằng Tầng', 'cols' => [['Ảnh', 'image', 220], ['Tên Tầng', 'text']]],
      'layNote' => ['type' => 'textarea', 'label' => 'Ghi Chú Mặt Bằng'],
    ],
  ];
}
function abcListingSchema() {
  return [
    'Thông Tin Sản Phẩm' => [
      'proj' => ['type' => 'select', 'label' => 'Dự Án', 'options' => abcProjectOptions()],
      'type' => ['type' => 'select', 'label' => 'Loại Hình', 'options' => abcPairs('propTypes', 2), 'loose' => true],
      'price' => ['type' => 'text', 'rule' => 'price', 'label' => 'Giá Bán (Tỷ Đồng)', 'hint' => 'Ví Dụ: 3.6, Để Trống Sẽ Hiện Liên Hệ'],
      'area' => ['type' => 'text', 'rule' => 'area', 'label' => 'Diện Tích (m²)', 'hint' => 'Ví Dụ: 70 Hoặc 75 - 90'],
      'beds' => ['type' => 'text', 'rule' => 'rooms', 'label' => 'Số Phòng Ngủ', 'hint' => '0 = Studio, 2+ = 2 Phòng Ngủ + 1 Phòng Đa Năng'],
      'baths' => ['type' => 'text', 'rule' => 'rooms', 'label' => 'Số Phòng Tắm / WC'],
      'year' => ['type' => 'text', 'rule' => 'year', 'label' => 'Năm Xây Dựng', 'hint' => 'Để Trống Sẽ Dùng Thời Gian Bàn Giao Của Dự Án'],
      'stock' => ['type' => 'text', 'rule' => 'count', 'label' => 'Số Căn Còn Lại', 'hint' => 'Để Trống Hoặc 0 Sẽ Không Hiển Thị'],
      'img' => ['type' => 'image', 'label' => 'Ảnh Đại Diện', 'hint' => 'Để Trống Sẽ Dùng Ảnh Của Dự Án'],
    ],
    'Bộ Sưu Tập & Tiện Ích' => [
      'gallery' => ['type' => 'rep', 'label' => 'Thư Viện Ảnh (Để Trống Sẽ Dùng Ảnh Của Dự Án)', 'cols' => [['Ảnh', 'image']]],
      'amenities' => ['type' => 'rep', 'label' => 'Nội Thất & Tiện Ích', 'cols' => [['Mô Tả', 'text']]],
    ],
  ];
}
function abcBannerSchema() {
  return [
    'Banner' => [
      'project' => ['type' => 'select', 'label' => 'Dự Án', 'options' => abcProjectOptions()],
      'img' => ['type' => 'image', 'label' => 'Ảnh Banner'],
      'pos' => ['type' => 'text', 'label' => 'Căn Ảnh'],
      'eyebrow' => ['type' => 'text', 'label' => 'Dòng Nhỏ Phía Trên'],
      'title' => ['type' => 'html', 'label' => 'Tiêu Đề'],
      'sub' => ['type' => 'textarea', 'label' => 'Mô Tả'],
      'facts' => ['type' => 'rep', 'label' => 'Số Liệu Dưới Banner', 'cols' => [['Số Liệu', 'text', 160], ['Nhãn', 'text']]],
    ],
    'Phần Khám Phá' => [
      'label' => ['type' => 'text', 'label' => 'Nhãn'],
      'lead' => ['type' => 'textarea', 'label' => 'Đoạn Mở Đầu'],
      'cards' => ['type' => 'rep', 'label' => 'Ba Thẻ', 'cols' => [['Nhóm', 'text', 140], ['Tiêu Đề', 'text', 200], ['Mô Tả', 'textarea']]],
      'lTitle' => ['type' => 'text', 'label' => 'Cột Trái Tiêu Đề'],
      'lText' => ['type' => 'textarea', 'label' => 'Cột Trái Nội Dung'],
      'lPills' => ['type' => 'rep', 'label' => 'Cột Trái Nhãn', 'cols' => [['Nhãn', 'text']]],
      'rTitle' => ['type' => 'text', 'label' => 'Cột Phải Tiêu Đề'],
      'rText' => ['type' => 'textarea', 'label' => 'Cột Phải Nội Dung'],
      'rPills' => ['type' => 'rep', 'label' => 'Cột Phải Nhãn', 'cols' => [['Nhãn', 'text']]],
      'ctaText' => ['type' => 'text', 'label' => 'Chữ Nút Chính'],
      'ctaType' => ['type' => 'select', 'label' => 'Hành Động Nút Chính', 'options' => ['modal' => 'Mở Trang Dự Án', 'filter' => 'Xem Căn Đang Bán', 'link' => 'Mở Liên Kết Ngoài']],
      'ctaLink' => ['type' => 'url', 'label' => 'Liên Kết Nút'],
    ],
  ];
}
function abcSectionRows() {
  return [
    'homeProjects' => 'Trang Chủ: Dự Án',
    'homeProducts' => 'Trang Chủ: Sản Phẩm',
    'homePrinciples' => 'Trang Chủ: Nguyên Tắc',
    'homeDiff' => 'Trang Chủ: Khác Biệt',
    'homeServices' => 'Trang Chủ: Dịch Vụ',
    'homeLogos' => 'Trang Chủ: Logo Dự Án',
    'loan' => 'Công Cụ Tính Vay',
    'homeAbout' => 'Trang Chủ: Giới Thiệu',
    'team' => 'Đội Ngũ',
    'homeNews' => 'Trang Chủ: Tin Tức',
    'faq' => 'Hỏi Đáp',
    'homeContact' => 'Trang Chủ: Liên Hệ',
    'leadFull' => 'Form Tư Vấn Đầy Đủ',
    'leadQuote' => 'Form Báo Giá Nhanh',
    'pageProjects' => 'Trang Dự Án',
    'pageListings' => 'Trang Sản Phẩm',
    'pageNews' => 'Trang Tin Tức',
    'pageAbout' => 'Trang Về Chúng Tôi',
    'pageContact' => 'Trang Liên Hệ',
    'aboutValues' => 'Về Chúng Tôi: Giá Trị',
    'aboutServices' => 'Về Chúng Tôi: Dịch Vụ',
    'aboutPartners' => 'Về Chúng Tôi: Đối Tác',
    'aboutMilestones' => 'Về Chúng Tôi: Dấu Ấn',
    'aboutStories' => 'Về Chúng Tôi: Khách Hàng',
    'aboutPrinciples' => 'Về Chúng Tôi: Lý Do Chọn',
    'postCta' => 'Cuối Bài Viết',
  ];
}
function abcSettingsSchema() {
  $icons = abcJson('icons');
  $roles = array_values(abcPairs('projRoles'));
  $roleOptions = ['' => '(Trống)'] + ($roles ? array_combine($roles, $roles) : []);
  return [
    'Thương Hiệu & SEO' => [
      'brand' => ['type' => 'text', 'need' => true, 'label' => 'Tên Thương Hiệu'],
      'brandTagline' => ['type' => 'text', 'label' => 'Dòng Phụ Dưới Logo'],
      'company' => ['type' => 'text', 'label' => 'Tên Công Ty'],
      'logo' => ['type' => 'image', 'label' => 'Logo'],
      'seoTitle' => ['type' => 'text', 'label' => 'Tiêu Đề Trang Chủ Trên Google', 'hint' => 'Nên Dưới 60 Ký Tự'],
      'seoDesc' => ['type' => 'textarea', 'label' => 'Mô Tả Trang Chủ Trên Google', 'hint' => 'Nên Từ 120 Đến 160 Ký Tự'],
      'seoImg' => ['type' => 'image', 'label' => 'Ảnh Khi Chia Sẻ Link'],
      'newsImg' => ['type' => 'image', 'label' => 'Ảnh Bài Viết Mặc Định'],
    ],
    'Thông Tin Liên Hệ' => [
      'hotline' => ['type' => 'text', 'rule' => 'phone', 'need' => true, 'label' => 'Hotline'],
      'email' => ['type' => 'text', 'rule' => 'email', 'need' => true, 'label' => 'Email'],
      'address' => ['type' => 'text', 'label' => 'Địa Chỉ Ngắn'],
      'addressFull' => ['type' => 'text', 'label' => 'Địa Chỉ Đầy Đủ'],
      'addressCity' => ['type' => 'text', 'label' => 'Tỉnh / Thành Phố Của Văn Phòng'],
      'hours' => ['type' => 'text', 'label' => 'Giờ Làm Việc'],
      'facebook' => ['type' => 'url', 'label' => 'Facebook'],
      'youtube' => ['type' => 'url', 'label' => 'YouTube'],
      'tiktok' => ['type' => 'url', 'label' => 'TikTok'],
      'zalo' => ['type' => 'url', 'label' => 'Zalo'],
      'messenger' => ['type' => 'url', 'label' => 'Messenger'],
      'mapEmbed' => ['type' => 'url', 'label' => 'Google Maps Embed URL'],
      'mapLink' => ['type' => 'url', 'label' => 'Google Maps Link'],
    ],
    'Khách Hàng & Form' => [
      'notifyEmail' => ['type' => 'text', 'rule' => 'emails', 'label' => 'Email Nhận Thông Báo', 'hint' => 'Nhiều Email Cách Nhau Bằng Dấu Phẩy'],
      'gasUrl' => ['type' => 'url', 'label' => 'Google Sheet URL'],
      'privacyNote' => ['type' => 'text', 'label' => 'Ghi Chú Pháp Lý Cạnh Link Bảo Mật'],
      'quoteBullets' => ['type' => 'rep', 'label' => 'Lợi Ích Khi Nhận Báo Giá', 'cols' => [['Nội Dung', 'text']]],
    ],
    'Menu, Khu Vực & Bộ Lọc' => [
      'navItems' => ['type' => 'rep', 'label' => 'Menu Chính', 'cols' => [['Nhãn', 'text', 200], ['Đường Dẫn', 'text'], ['Menu Con', 'select', 200, ['' => 'Không Có', 'projects' => 'Danh Sách Dự Án', 'types' => 'Loại Hình Sản Phẩm']]]],
      'projGroups' => ['type' => 'rep', 'label' => 'Nhóm Dự Án Trong Menu', 'cols' => [['Mã', 'text', 140], ['Tên Nhóm', 'text']]],
      'projRoles' => ['type' => 'rep', 'label' => 'Vai Trò Phân Phối', 'cols' => [['Mã', 'text', 140], ['Tên Vai Trò', 'text']]],
      'areas' => ['type' => 'rep', 'label' => 'Khu Vực', 'cols' => [['Tỉnh / Thành Phố', 'text', 240], ['Vùng', 'text']]],
      'propTypes' => ['type' => 'rep', 'label' => 'Loại Hình', 'cols' => [['Mã', 'text', 120], ['Tên Ngắn', 'text', 160], ['Tên Đầy Đủ', 'text'], ['Biểu Tượng', 'select', 150, $icons]]],
      'priceRanges' => ['type' => 'rep', 'label' => 'Khoảng Giá (Tỷ Đồng)', 'cols' => [['Từ (Trống = Dưới)', 'text', 180], ['Đến (Trống = Trên)', 'text', 180]]],
      'bedMax' => ['type' => 'number', 'label' => 'Gộp Phòng Ngủ Từ', 'min' => 1, 'max' => 9, 'hint' => 'Ví Dụ: 4 Sẽ Hiện Studio, 1, 2, 3, 4+ PN'],
    ],
    'Hiển Thị & Công Cụ Tính Vay' => [
      'heroCount' => ['type' => 'number', 'label' => 'Số Dự Án Đầu Trang Chủ', 'min' => 1, 'max' => 6],
      'homeCount' => ['type' => 'number', 'label' => 'Số Dự Án Trên Trang Chủ', 'min' => 3, 'max' => 24],
      'newsPerPage' => ['type' => 'number', 'label' => 'Số Bài Viết Mỗi Trang', 'min' => 2, 'max' => 48],
      'compareMax' => ['type' => 'number', 'label' => 'Số Dự Án So Sánh Tối Đa', 'min' => 2, 'max' => 5],
      'loanPrice' => ['type' => 'number', 'label' => 'Giá Mặc Định (Tỷ Đồng)', 'min' => 0.5, 'max' => 200, 'step' => 0.1],
      'loanLtv' => ['type' => 'number', 'label' => 'Tỷ Lệ Vay Mặc Định (%)', 'min' => 10, 'max' => 85, 'step' => 5],
      'loanTerm' => ['type' => 'number', 'label' => 'Thời Hạn Vay Mặc Định (Năm)', 'min' => 5, 'max' => 35],
      'loanRate' => ['type' => 'number', 'label' => 'Lãi Suất Mặc Định (%/Năm)', 'min' => 0, 'max' => 25, 'step' => 0.1],
      'loanNote' => ['type' => 'textarea', 'label' => 'Ghi Chú Dưới Công Cụ Tính Vay'],
    ],
    'Tiêu Đề Các Khối' => [
      'sections' => ['type' => 'sections', 'label' => 'Tiêu Đề Từng Khối', 'rows' => abcSectionRows()],
    ],
    'Nội Dung Trang Chủ' => [
      'heroEyebrow' => ['type' => 'text', 'label' => 'Dòng Nhỏ Đầu Trang'],
      'heroTitle' => ['type' => 'html', 'label' => 'Tiêu Đề Lớn'],
      'heroText' => ['type' => 'textarea', 'label' => 'Đoạn Mô Tả'],
      'heroStats' => ['type' => 'rep', 'label' => 'Chỉ Số Đầu Trang', 'cols' => [['Số Liệu ({{projects}} = Tự Động)', 'text', 180], ['Nhãn', 'text']]],
      'principles' => ['type' => 'rep', 'label' => 'Nguyên Tắc Cốt Lõi', 'cols' => [['Tiêu Đề', 'text', 200], ['Mô Tả', 'textarea'], ['Liên Kết ({{privacy}} = Bảo Mật)', 'text', 200], ['Biểu Tượng', 'select', 150, $icons]]],
      'diffStats' => ['type' => 'rep', 'label' => 'Chỉ Số Sự Khác Biệt', 'cols' => [['Số Liệu', 'text', 140], ['Nhãn', 'text']]],
      'diffServices' => ['type' => 'rep', 'label' => 'Danh Sách Dịch Vụ Toàn Diện', 'cols' => [['Nội Dung', 'text']]],
      'deployedLogos' => ['type' => 'rep', 'label' => 'Logo Dự Án Đã Triển Khai', 'cols' => [['Logo', 'image', 240], ['Tên Dự Án', 'text']]],
    ],
    'Về Chúng Tôi' => [
      'aboutImg' => ['type' => 'image', 'label' => 'Ảnh Giới Thiệu'],
      'teamImg' => ['type' => 'image', 'label' => 'Ảnh Văn Phòng'],
      'ceoQuoteText' => ['type' => 'textarea', 'label' => 'Trích Dẫn Ban Lãnh Đạo'],
      'ceoQuoteAuthor' => ['type' => 'text', 'label' => 'Người Phát Ngôn'],
      'aboutIntro' => ['type' => 'rep', 'label' => 'Giới Thiệu', 'cols' => [['Đoạn Văn', 'textarea']]],
      'aboutStats' => ['type' => 'rep', 'label' => 'Số Liệu', 'cols' => [['Số Liệu', 'text', 140], ['Nhãn', 'text']]],
      'aboutValues' => ['type' => 'rep', 'label' => 'Giá Trị Cốt Lõi', 'cols' => [['Tiêu Đề', 'text', 180], ['Mô Tả', 'textarea']]],
      'aboutServices' => ['type' => 'rep', 'label' => 'Dịch Vụ', 'cols' => [['Dịch Vụ', 'text', 220], ['Mô Tả', 'textarea']]],
      'aboutMilestones' => ['type' => 'rep', 'label' => 'Dấu Ấn', 'cols' => [['Thời Gian', 'text', 120], ['Nội Dung', 'textarea']]],
      'clientStories' => ['type' => 'rep', 'label' => 'Câu Chuyện Khách Hàng', 'cols' => [['Nhóm', 'text', 160], ['Nhận Xét', 'textarea'], ['Tên Khách Hàng', 'text', 160], ['Chức Vụ', 'text', 160]]],
      'partners' => ['type' => 'rep', 'label' => 'Chủ Đầu Tư & Dự Án', 'cols' => [
        ['Chủ Đầu Tư', 'text', 180],
        ['Vai Trò', 'select', 170, $roleOptions],
        ['Mô Tả', 'textarea'],
        ['Dự Án (Mỗi Dòng Một Tên)', 'textarea', 220],
      ]],
    ],
    'Kinh Nghiệm (Trang Liên Hệ)' => [
      'contactExpTitle' => ['type' => 'text', 'label' => 'Tiêu Đề'],
      'contactExpText1' => ['type' => 'textarea', 'label' => 'Đoạn 1'],
      'contactExpText2' => ['type' => 'textarea', 'label' => 'Đoạn 2'],
      'contactExpImg' => ['type' => 'image', 'label' => 'Ảnh Minh Họa'],
    ],
    'Hỏi Đáp & Đội Ngũ' => [
      'faqs' => ['type' => 'rep', 'label' => 'Câu Hỏi Thường Gặp (FAQ)', 'cols' => [['Câu Hỏi', 'text', 260], ['Trả Lời', 'textarea']]],
      'team' => ['type' => 'rep', 'label' => 'Đội Ngũ Tư Vấn & Lãnh Đạo', 'cols' => [['Họ Tên', 'text', 180], ['Chức Vụ', 'text', 180], ['Chuyên Môn', 'textarea'], ['Kinh Nghiệm', 'text', 160]]],
    ],
    'Chân Trang' => [
      'footerText' => ['type' => 'textarea', 'label' => 'Giới Thiệu Ngắn'],
      'footerNote' => ['type' => 'textarea', 'label' => 'Ghi Chú Miễn Trừ'],
      'copyright' => ['type' => 'text', 'label' => 'Dòng Bản Quyền'],
    ],
    'Bản Dịch Bổ Sung' => [
      'translations' => ['type' => 'rep', 'label' => 'Câu Tiếng Việt & Bản Dịch', 'cols' => [['Tiếng Việt', 'textarea'], ['English', 'textarea'], ['한국어', 'textarea']]],
    ],
  ];
}
function abcSchemaFields($schema) {
  return array_merge(...array_values($schema));
}
function abcCleanSelect($v, $options, $loose = false) {
  $v = sanitize_text_field((string) $v);
  if (array_key_exists($v, $options)) return $v;
  return $loose ? $v : (string) array_key_first($options);
}
function abcCleanNumber($v, $f) {
  $n = abcNum($v);
  if ($n === null) return (string) ($f['min'] ?? 0);
  return (string) min($f['max'] ?? PHP_INT_MAX, max($f['min'] ?? 0, $n));
}
function abcRules() {
  $match = fn($re) => fn($v) => preg_match($re, $v) ? $v : null;
  return [
    'price' => ['Phải Là Số Tỷ Đồng Lớn Hơn 0, Ví Dụ 3.6', function ($v) {
      $n = abcNum($v);
      return $n !== null && $n > 0 && $n <= 10000 ? (string) $n : null;
    }],
    'area' => ['Phải Là Số m², Ví Dụ 70 Hoặc 75 - 90', function ($v) {
      $v = trim(preg_replace('/\s*m(?:2|²)/iu', '', $v));
      return preg_match('/^~?\s*\d+(?:[.,]\d+)?(?:\s*[-–]\s*\d+(?:[.,]\d+)?)?$/u', $v) ? $v : null;
    }],
    'rooms' => ['Phải Là Số, Ví Dụ 2 Hoặc 2+', $match('/^\d{1,2}\+?$/')],
    'year' => ['Phải Là Năm Gồm 4 Chữ Số, Ví Dụ 2026', $match('/^(?:19|20)\d{2}$/')],
    'count' => ['Phải Là Số Nguyên Từ 0 Trở Lên', $match('/^\d{1,5}$/')],
    'phone' => ['Phải Là Số Điện Thoại Hợp Lệ', fn($v) => preg_match('/^[\d\s+().-]+$/', $v) && preg_match('/^\+?\d{8,13}$/', preg_replace('/[^\d+]/', '', $v)) ? $v : null],
    'email' => ['Phải Là Email Hợp Lệ', fn($v) => is_email($v) ? $v : null],
    'emails' => ['Phải Là Email Hợp Lệ, Nhiều Email Cách Nhau Bằng Dấu Phẩy', function ($v) {
      $list = array_filter(array_map('trim', explode(',', $v)), 'strlen');
      return $list && count(array_filter($list, 'is_email')) === count($list) ? implode(', ', $list) : null;
    }],
  ];
}
function abcCheck($v, $f, $old) {
  if ($v === '') {
    if (empty($f['need'])) return '';
    abcNotice('“' . $f['label'] . '” Không Được Để Trống, Đã Giữ Giá Trị Cũ');
    return $old;
  }
  if (empty($f['rule'])) return $v;
  [$why, $clean] = abcRules()[$f['rule']];
  $next = $clean($v);
  if ($next !== null) return $next;
  abcNotice('“' . $f['label'] . '” ' . $why . '. Đã Bỏ Qua “' . $v . '” & Giữ Giá Trị Cũ');
  return $old;
}
function abcCollect($schema, $in, $old = []) {
  $out = [];
  foreach (abcSchemaFields($schema) as $k => $f) {
    $v = isset($in[$k]) ? wp_unslash($in[$k]) : '';
    if ($f['type'] === 'sections') {
      foreach ($f['rows'] as $key => $label) {
        $row = array_pad(array_values((array) ($v[$key] ?? [])), 3, '');
        $out[$k][$key] = [sanitize_text_field($row[0]), sanitize_text_field($row[1]), sanitize_textarea_field($row[2])];
      }
      continue;
    }
    $v = is_scalar($v) ? (string) $v : '';
    switch ($f['type']) {
      case 'check': $out[$k] = $v ? '1' : ''; break;
      case 'url': $out[$k] = esc_url_raw(trim($v)); break;
      case 'number': $out[$k] = abcCleanNumber($v, $f); break;
      case 'textarea': $out[$k] = sanitize_textarea_field($v); break;
      case 'html': $out[$k] = wp_kses(trim($v), ['em' => [], 'b' => [], 'strong' => [], 'br' => []]); break;
      case 'image': $out[$k] = abcCleanImg($v); break;
      case 'select': $out[$k] = abcCleanSelect($v, $f['options'], !empty($f['loose'])); break;
      case 'rep': $out[$k] = abcCleanRows($v, $f['cols']); break;
      default: $out[$k] = abcCheck(sanitize_text_field($v), $f, is_scalar($old[$k] ?? '') ? (string) ($old[$k] ?? '') : '');
    }
  }
  return $out;
}
function abcCleanImg($v) {
  $v = trim((string) $v);
  return preg_match('#^https?://#i', $v) ? esc_url_raw($v) : preg_replace('#[^a-zA-Z0-9/_.-]#', '', $v);
}
function abcCleanRows($json, $cols) {
  $out = [];
  foreach ((array) json_decode($json, true) as $r) {
    if (!is_array($r)) continue;
    $row = [];
    $filled = false;
    foreach ($cols as $i => $c) {
      $v = (string) ($r[$i] ?? '');
      switch ($c[1]) {
        case 'image': $row[$i] = abcCleanImg($v); break;
        case 'select': $row[$i] = abcCleanSelect($v, $c[3], true); break;
        case 'textarea': $row[$i] = sanitize_textarea_field($v); break;
        default: $row[$i] = sanitize_text_field($v);
      }
      if ($c[1] !== 'select' && $row[$i] !== '') $filled = true;
    }
    if ($filled) $out[] = $row;
  }
  return $out;
}