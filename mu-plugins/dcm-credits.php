<?php
/**
 * Plugin Name: DCM Credits
 * Description: Bổ sung giấy phép phần mềm trên trang Nguồn tư liệu.
 * Version: 1.2.0
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;

function dcm15_credits($html) {
    if (is_admin() || !is_page('nguon-tu-lieu') || !in_the_loop() || !is_main_query()
        || strpos($html, 'id="dcm-license-list"') !== false) return $html;
    $items = [
        ['WordPress', 'https://wordpress.org/about/license/', 'GPL phiên bản 2 trở lên'],
        ['WooCommerce', 'https://wordpress.org/plugins/woocommerce/', 'GPL phiên bản 3'],
        ['Rank Math SEO', 'https://wordpress.org/plugins/seo-by-rank-math/', 'GPL phiên bản 3 trở lên'],
        ['UpdraftPlus', 'https://wordpress.org/plugins/updraftplus/', 'GPL phiên bản 3 trở lên'],
        ['WP Mail SMTP', 'https://wordpress.org/plugins/wp-mail-smtp/', 'GPL phiên bản 3 trở lên'],
        ['Site Kit by Google', 'https://wordpress.org/plugins/google-site-kit/', 'Apache 2.0'],
        ['Contact Form 7', 'https://wordpress.org/plugins/contact-form-7/', 'GPL phiên bản 2 trở lên, chưa kích hoạt'],
        ['Akismet', 'https://wordpress.org/plugins/akismet/', 'GPL phiên bản 2 trở lên, chưa kích hoạt'],
        ['Hello Dolly', 'https://wordpress.org/plugins/hello-dolly/', 'chưa kích hoạt, bản đi kèm WordPress. Không phân phối lại lời bài hát'],
        ['Đẳng Cấp Mobile 3.27.1 và mã xử lý đơn hàng do nhóm viết', 'https://www.gnu.org/licenses/old-licenses/gpl-2.0.html', 'GPL phiên bản 2 trở lên'],
        ['DCM File Policy, DCM Credits, DCM Login Limit, DCM Style Version, DCM Analytics, DCM Reading Guide, DCM Magazine và DCM Gemini', 'https://www.gnu.org/licenses/old-licenses/gpl-2.0.html', 'GPL phiên bản 2 trở lên'],
        ['VCD Support Chat tích hợp trong giao diện', 'https://www.gnu.org/licenses/old-licenses/gpl-2.0.html', 'GPL phiên bản 2 trở lên'],
        ['Google Analytics', 'https://marketingplatform.google.com/about/analytics/terms/vn/', 'điều khoản dịch vụ Google Analytics'],
        ['Gemini API của Google', 'https://ai.google.dev/gemini-api/terms', 'tư vấn tùy chọn dành cho khách từ 18 tuổi tại Việt Nam. Google có thể dùng câu hỏi và dữ liệu sản phẩm công khai để cải thiện dịch vụ'],
    ];
    $html .= '<section id="dcm-license-list" aria-labelledby="dcm-licenses"><h2 id="dcm-licenses">Phần mềm và giấy phép</h2>';
    $html .= '<p>Nhóm Z88 phát hành phần mã do nhóm viết cho giao diện và các tiện ích của web theo GNU GPL phiên bản 2 hoặc mới hơn. Ảnh, nhãn hiệu và dịch vụ bên ngoài có điều kiện sử dụng riêng.</p><ul>';
    foreach ($items as [$name, $url, $license]) {
        $html .= sprintf('<li><a href="%s">%s</a> (%s)</li>', esc_url($url), esc_html($name), esc_html($license));
    }
    return $html . '</ul><h2>Quyền sử dụng hình ảnh</h2><p>Ảnh Redmi Note 13 Pro 5G, Xiaomi 14 5G và Galaxy Buds FE sử dụng giấy phép <a href="https://creativecommons.org/licenses/by-sa/4.0/">CC BY-SA 4.0</a>. Ảnh OPPO A38 sử dụng <a href="https://creativecommons.org/licenses/by/4.0/">CC BY 4.0</a>. Tác giả và liên kết gốc ghi theo từng sản phẩm. Nhóm đặt ảnh trên nền trắng, chuyển sang WebP và cắt riêng phần tai nghe Galaxy Buds FE. Các bản chỉnh sửa của ảnh CC BY-SA giữ nguyên giấy phép này.</p><p>Ảnh minh họa bài viết và Góc sinh viên có ghi nguồn theo <a href="https://www.pexels.com/license/">giấy phép Pexels</a>. Với 20 ảnh ghi “Ảnh danh mục”, liên kết chỉ xác định nơi đăng ảnh. Nhóm chưa xác minh quyền đăng lại và không cấp quyền sử dụng các ảnh đó.</p></section>';
}
add_filter('the_content', 'dcm15_credits', 95);
