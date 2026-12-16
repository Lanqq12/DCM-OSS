<?php
/**
 * Plugin Name: DCM Reading Guide
 * Description: Mục lục bài viết theo nhu cầu trên trang Tin tức của Đẳng Cấp Mobile.
 * Version: 1.2.0
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;

function dcm16_reading_groups() {
    return [
        'Chọn máy theo nhu cầu' => ['dien-thoai-cho-sinh-vien', 'dien-thoai-duoi-5-trieu', 'dien-thoai-choi-game', 'dien-thoai-chup-anh-dep', 'laptop-cho-sinh-vien-cntt'],
        'Đọc thông số trước khi mua' => ['dcm-doc-ram-va-bo-nho', 'dcm-doc-man-hinh-dien-thoai', 'bo-nho-128gb-hay-256gb', 'co-nen-mua-dien-thoai-5g', 'dcm-chon-sac-usb-c'],
        'So sánh và đặt hàng' => ['so-sanh-iphone-samsung', 'chon-iphone-13-14-15', 'phu-kien-dien-thoai-can-thiet', 'kiem-tra-dien-thoai-truoc-khi-mua', 'mua-va-theo-doi-don-dcm'],
        'Dùng máy bền và an toàn' => ['chuyen-du-lieu-dien-thoai-moi', 'bao-mat-dien-thoai', 'bao-ve-pin-dien-thoai', 'sac-nhanh-va-chai-pin', 've-sinh-dien-thoai'],
    ];
}

// Nguồn đi theo từng bài. Giữ nguyên liên kết nếu biên tập viên đã đổi nguồn trong WordPress.
function dcm16_reference_map() {
    return [
        'dcm-doc-ram-va-bo-nho' => ['https://support.google.com/android/answer/7431795', [
            ['Android Developers giải thích cách hệ thống thu hồi bộ nhớ', 'https://developer.android.com/topic/performance/memory-management'],
        ]],
        'dcm-doc-man-hinh-dien-thoai' => ['https://global.samsungdisplay.com/31407?type=main', [
            ['Samsung Display giải thích vai trò của đèn nền LCD', 'https://global.samsungdisplay.com/31407?type=main'],
            ['Xiaomi Việt Nam công bố thông số màn hình AMOLED của Redmi Note 13', 'https://www.mi.com/vn/product/redmi-note-13/specs/'],
        ]],
        'dcm-chon-sac-usb-c' => ['https://compliance.usb.org/index.asp?Format=Standard&UpdateFile=Cables+and+Connectors', [
            ['Apple hướng dẫn chọn cáp và bộ nguồn để sạc nhanh iPhone', 'https://support.apple.com/vi-vn/102574'],
            ['USB-IF hướng dẫn đọc ký hiệu công suất trên cáp USB-C (PDF)', 'https://www.usb.org/sites/default/files/usb_type-c_cable_logo_usage_guidelines_20240903.pdf'],
        ]],
        'dien-thoai-cho-sinh-vien' => ['https://news.samsung.com/vn/samsung-galaxy-a15-va-galaxy-a25-5g-ra-mat-voi-thiet-ke-vien-noi-key-island-moi-va-man-hinh-super-amoled-muot-ma', [
            ['Samsung Việt Nam giới thiệu Galaxy A15 và Galaxy A25 5G', 'https://news.samsung.com/vn/samsung-galaxy-a15-va-galaxy-a25-5g-ra-mat-voi-thiet-ke-vien-noi-key-island-moi-va-man-hinh-super-amoled-muot-ma'],
        ]],
        'dien-thoai-duoi-5-trieu' => ['https://www.mi.com/uk/product/redmi-note-13/specs/', [
            ['Xiaomi Việt Nam công bố thông số Redmi Note 13', 'https://www.mi.com/vn/product/redmi-note-13/specs/'],
        ]],
        'so-sanh-iphone-samsung' => ['https://www.apple.com/iphone/compare/', [
            ['Apple cho phép so sánh cấu hình từng mẫu iPhone', 'https://www.apple.com/iphone/compare/'],
            ['Samsung Việt Nam giới thiệu các phiên bản Galaxy S24', 'https://www.samsung.com/vn/mobile/mobile-phone-buying-guide/the-new-samsung-galaxy-s24-series/'],
        ]],
        'chon-iphone-13-14-15' => ['https://www.apple.com/iphone/compare/', [
            ['Apple so sánh các đời iPhone và cổng kết nối', 'https://www.apple.com/iphone/compare/'],
            ['Apple hướng dẫn dùng cổng USB-C trên iPhone 15 trở lên', 'https://support.apple.com/vi-vn/105099'],
        ]],
        'dien-thoai-choi-game' => ['https://support.apple.com/en-us/111831', [
            ['Android Developers phân biệt tốc độ khung hình và tần số quét', 'https://developer.android.com/games/optimize/display-refresh-rate-change'],
        ]],
        'bo-nho-128gb-hay-256gb' => ['https://support.google.com/android/answer/7431795', [
            ['Google hướng dẫn kiểm tra và giải phóng bộ nhớ trên Android', 'https://support.google.com/android/answer/7431795'],
        ]],
        'bao-ve-pin-dien-thoai' => ['https://www.apple.com/batteries/maximizing-performance/', [
            ['Apple hướng dẫn bảo vệ pin và hạn chế ảnh hưởng của nhiệt độ', 'https://www.apple.com/batteries/maximizing-performance/'],
        ]],
        'sac-nhanh-va-chai-pin' => ['https://www.apple.com/batteries/maximizing-performance/', [
            ['Apple giải thích tốc độ sạc và các yếu tố làm chậm quá trình sạc', 'https://support.apple.com/vi-vn/120619'],
            ['Apple hướng dẫn duy trì tuổi thọ pin', 'https://www.apple.com/batteries/maximizing-performance/'],
        ]],
        'dien-thoai-chup-anh-dep' => ['https://support.apple.com/en-us/111831', [
            ['Xiaomi Việt Nam giới thiệu camera của Redmi Note 13 Pro 5G', 'https://www.mi.com/vn/product/redmi-note-13-pro-5g/'],
        ]],
        'co-nen-mua-dien-thoai-5g' => ['https://www.samsung.com/vn/business/smartphones/galaxy-a/galaxy-a25-5g-blue-128gb-sm-a256ezkgxxv/', [
            ['Samsung Việt Nam công bố băng tần hỗ trợ của Galaxy A25 5G', 'https://www.samsung.com/vn/business/smartphones/galaxy-a/galaxy-a25-5g-blue-128gb-sm-a256ezkgxxv/'],
        ]],
        'chuyen-du-lieu-dien-thoai-moi' => ['https://support.google.com/android/answer/13769784', [
            ['Google hướng dẫn sao chép ứng dụng và dữ liệu sang máy Android mới', 'https://support.google.com/android/answer/13761358?hl=vi'],
            ['Google hướng dẫn xử lý lỗi khi chuyển dữ liệu', 'https://support.google.com/android/answer/13769784'],
        ]],
        'bao-mat-dien-thoai' => ['https://support.google.com/android/answer/9079129', [
            ['Google hướng dẫn đặt mã khóa màn hình trên Android', 'https://support.google.com/android/answer/9079129'],
        ]],
        'phu-kien-dien-thoai-can-thiet' => ['https://compliance.usb.org/index.asp?Format=Standard&UpdateFile=Cables+and+Connectors', [
            ['Apple hướng dẫn kết nối tai nghe, bộ sạc và phụ kiện USB-C', 'https://support.apple.com/vi-vn/105099'],
        ]],
        'kiem-tra-dien-thoai-truoc-khi-mua' => ['https://www.apple.com/iphone/compare/', [
            ['Apple hướng dẫn kiểm tra iPhone đã qua sử dụng', 'https://support.apple.com/vi-vn/104999'],
        ]],
        've-sinh-dien-thoai' => ['https://support.apple.com/en-us/108765', [
            ['Apple hướng dẫn vệ sinh từng dòng iPhone', 'https://support.apple.com/vi-vn/108765'],
            ['Samsung hướng dẫn vệ sinh thiết bị Galaxy', 'https://www.samsung.com/vn/support/mobile-devices/how-to-clean-your-samsung-galaxy-device/'],
        ]],
        'laptop-cho-sinh-vien-cntt' => ['https://developer.android.com/studio/install', [
            ['Android Developers công bố yêu cầu cài Android Studio và trình giả lập', 'https://developer.android.com/studio/install'],
        ]],
    ];
}

function dcm16_editorial_notes($html, $slug) {
    if ($slug === 'mua-va-theo-doi-don-dcm') {
        $html = str_replace('Tại thanh toán, chọn phương thức khi nhận hàng và kiểm tra lại thông tin trước khi gửi.',
            'Ở bước thanh toán, chọn Thanh toán khi nhận hàng (COD) hoặc Phiếu thanh toán mô phỏng. Kiểm tra email và tổng tiền sau giảm giá. Cả hai lựa chọn đều dùng cho bài thực hành, không cần chuyển tiền hoặc gửi phiếu.', $html);
        return str_replace('>Mở DCM Order Tracker</a>', '>Tra cứu đơn hàng bằng mã đơn và email</a>', $html);
    }
    $row = dcm16_reference_map()[$slug] ?? null;
    if (!$row) return $html;
    // Giới hạn trong đoạn Đọc thêm của DCM, giữ nguyên dấu hỏi trong tiêu đề liên kết.
    $html = preg_replace('~(<p>Đọc thêm <a [^>]*>[^<]*[?]</a>)[.](</p>)~u', '$1$2', $html) ?? $html;
    if (strpos($html, 'Tài liệu tham khảo</a>') === false || strpos($html, 'class="dcm-references"') !== false) return $html;
    return preg_replace_callback(
        '~<p>\s*<a\s+href="([^"]+)"[^>]*>Tài liệu tham khảo</a>\s*</p>~u',
        static function ($m) use ($row) {
            if (html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8') !== $row[0]) return $m[0];
            $items = '';
            foreach ($row[1] as [$title, $url]) {
                $items .= '<li><a href="'.esc_url($url).'" target="_blank" rel="noopener noreferrer">'.esc_html($title).'</a></li>';
            }
            return '<aside class="dcm-references" aria-label="Nguồn tham khảo"><strong>Nguồn tham khảo</strong><ul>'.$items.'</ul></aside>';
        }, $html, 1
    ) ?? $html;
}

// Chỉ đổi href trùng đường dẫn ngắn của bài công khai. Dùng lại truy vấn của giao diện.
function dcm16_article_links($html) {
    if (is_admin() || !is_singular('post') || !in_the_loop() || !is_main_query()
        || !function_exists('dcm_magazine_entries') || !class_exists('WP_HTML_Tag_Processor')
        || !is_string($html) || stripos($html, 'href') === false) return $html;
    $entries = dcm_magazine_entries();
    if (!isset($entries[get_the_ID()])) return $html;
    $current = $entries[get_the_ID()][0];
    if ($current->post_status !== 'publish' || $current->post_password !== '') return $html;
    $html = dcm16_editorial_notes($html, $current->post_name);
    $links = [];
    foreach ($entries as $entry) {
        $post = $entry[0];
        if ($post->post_status !== 'publish' || $post->post_password !== '') continue;
        $short = home_url('/'.$post->post_name.'/');
        if (strpos($html, $short) === false) continue;
        $url = get_permalink($post);
        if ($url && $url !== $short && strpos($url, home_url('/')) === 0) $links[$short] = $url;
    }
    if (!$links) return $html;
    $tags = new WP_HTML_Tag_Processor($html);
    while ($tags->next_tag('A')) {
        $href = $tags->get_attribute('href');
        if (is_string($href) && isset($links[$href])) $tags->set_attribute('href', $links[$href]);
    }
    return $tags->get_updated_html();
}
add_filter('the_content', 'dcm16_article_links', 98);

// Dùng lại danh sách đã truy vấn của giao diện. Không đưa bài riêng tư vào mục lục.
function dcm16_reading_guide($html) {
    if (is_admin() || !is_page('tin-tuc-cong-nghe') || !in_the_loop() || !is_main_query()
        || !function_exists('dcm_magazine_entries') || strpos($html, 'id="dcm-reading"') !== false) return $html;
    foreach (['dcm_q', 'dcm_topic', 'dcm_page'] as $key) {
        if (isset($_GET[$key]) && $_GET[$key] !== '' && !($key === 'dcm_page' && $_GET[$key] === '1')) return $html;
    }
    $articles = [];
    foreach (dcm_magazine_entries() as $entry) {
        $post = $entry[0];
        if ($post->post_status !== 'publish' || $post->post_password !== '') continue;
        $url = esc_url(get_permalink($post));
        $title = trim(get_the_title($post));
        if ($url && $title !== '') $articles[$post->post_name] = '<li><a href="'.$url.'">'.esc_html($title).'</a></li>';
    }
    $sections = '';
    $number = 0;
    foreach (dcm16_reading_groups() as $label => $slugs) {
        $links = '';
        foreach ($slugs as $slug) $links .= $articles[$slug] ?? '';
        if (!$links) continue;
        $sections .= '<section><h3><span aria-hidden="true">'.sprintf('%02d', ++$number).'</span>'
            .esc_html($label).'</h3><ul>'.$links.'</ul></section>';
    }
    if (!$sections) return $html;
    return $html.'<nav id="dcm-reading" aria-labelledby="dcm-reading-title"><h2 id="dcm-reading-title">Bạn muốn tìm hiểu điều gì?</h2><div>'.$sections.'</div></nav>';
}
add_filter('the_content','dcm16_reading_guide',99);

add_action('wp_head', static function () {
    if (is_singular('post')) {
        echo '<style id="dcm-reference-style">.page-copy .dcm-references{margin:1.6rem 0;padding:1rem 1.25rem;background:#f7f4fc;border-inline-start:3px solid #6b42a4;color:#291b40;font-size:1rem;line-height:1.6}.page-copy .dcm-references ul{padding-inline-start:1.2em;margin:.35em 0 0}.page-copy .dcm-references a{color:#4f288c;text-decoration:underline;text-underline-offset:3px;overflow-wrap:anywhere}.page-copy .dcm-references a:focus-visible{outline:2px solid #4f288c;outline-offset:2px}</style>';
        return;
    }
    if (!is_page('tin-tuc-cong-nghe')) return;
    ?>
    <style id="dcm-reading-style">
    #dcm-reading{margin:36px auto 16px;padding-top:24px;border-top:2px solid #593192;text-align:left;color:#241831}
    #dcm-reading h2{margin:0 0 20px;font-size:clamp(21px,2vw,28px);line-height:1.3;letter-spacing:-.025em;color:#241831}
    #dcm-reading>div{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:26px 40px}
    #dcm-reading h3{display:flex;align-items:center;gap:10px;font-size:17px;line-height:1.4;margin:0 0 4px;color:#452470;font-weight:700}
    #dcm-reading h3 span{font:700 13px/1.3 system-ui,sans-serif;color:#613998;background:#f1eafe;border-radius:6px;padding:5px 7px}
    #dcm-reading ul{margin:0;padding:0;list-style:none}
    #dcm-reading li{margin:0;padding:0;list-style:none;border-bottom:1px solid #e9e4f0}
    #dcm-reading li a{display:flex;align-items:center;justify-content:space-between;gap:12px;min-height:44px;padding:9px 3px;color:#282039;background:white;font-size:15px;line-height:1.45;text-decoration:none;font-weight:500;overflow-wrap:anywhere}
    #dcm-reading li a:after{content:"";height:7px;width:7px;flex:none;transform:rotate(45deg);border:solid #735098;border-width:1.5px 1.5px 0 0;margin-right:4px}
    #dcm-reading li a:hover,#dcm-reading li a:focus-visible{color:#552385;text-decoration:underline;text-underline-offset:3px}
    @media(max-width:760px){#dcm-reading>div{grid-template-columns:1fr;gap:23px}#dcm-reading h3{font-size:16px}}
    </style>
    <?php
});
