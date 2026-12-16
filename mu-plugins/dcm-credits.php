<?php
/**
 * Plugin Name: DCM Credits
 * Description: Bổ sung giấy phép phần mềm trên trang Nguồn tư liệu.
 * Version: 1.1.1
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
        ['Hello Dolly', 'https://wordpress.org/plugins/hello-dolly/', 'chưa kích hoạt, tệp cài đặt chưa ghi rõ giấy phép'],
        ['DCM Credits, DCM Login Limit, DCM Style Version, DCM Analytics, DCM Reading Guide và DCM Gemini', 'https://www.gnu.org/licenses/old-licenses/gpl-2.0.html', 'GPL phiên bản 2 trở lên'],
        ['VCD Support Chat tích hợp trong giao diện', 'https://www.gnu.org/licenses/old-licenses/gpl-2.0.html', 'GPL phiên bản 2 trở lên'],
        ['Gemini API của Google', 'https://ai.google.dev/gemini-api/terms', 'tư vấn tùy chọn dành cho khách từ 18 tuổi tại Việt Nam. Google có thể dùng câu hỏi và dữ liệu sản phẩm công khai để cải thiện dịch vụ'],
    ];
    $html .= '<section id="dcm-license-list" aria-labelledby="dcm-licenses"><h2 id="dcm-licenses">Phần mềm và giấy phép</h2>';
    $html .= '<p>Nhóm sử dụng giao diện Đẳng Cấp Mobile và viết thêm các plugin cho đồ án trên nền WordPress. Danh sách dưới đây được đối chiếu ngày 16/12/2026. Giao diện Đẳng Cấp Mobile 3.27.1 và DCM File Policy chưa có dòng khai báo giấy phép trong tệp chính.</p><ul>';
    foreach ($items as [$name, $url, $license]) {
        $html .= sprintf('<li><a href="%s">%s</a> (%s)</li>', esc_url($url), esc_html($name), esc_html($license));
    }
    return $html . '</ul><h2>Quyền sử dụng hình ảnh</h2><p>Với ảnh Wikimedia Commons, xem tên tác giả, bản gốc và giấy phép ở từng sản phẩm. Ảnh ghi “Ảnh danh mục” dẫn đến nơi đăng ảnh. Nhóm chưa xác minh quyền tái sử dụng các ảnh này. Vui lòng kiểm tra với chủ sở hữu trước khi đăng lại.</p></section>';
}
add_filter('the_content', 'dcm15_credits', 95);
