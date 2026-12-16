<?php
/**
 * Plugin Name: DCM Reading Guide
 * Description: Mục lục bài viết theo nhu cầu trên trang Tin tức của Đẳng Cấp Mobile.
 * Version: 1.1.0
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

// Chỉ đổi href trùng đường dẫn ngắn của bài công khai. Dùng lại truy vấn của giao diện.
function dcm16_article_links($html) {
    if (is_admin() || !is_singular('post') || !in_the_loop() || !is_main_query()
        || !function_exists('dcm_magazine_entries') || !class_exists('WP_HTML_Tag_Processor')
        || !is_string($html) || stripos($html, 'href') === false) return $html;
    $entries = dcm_magazine_entries();
    if (!isset($entries[get_the_ID()])) return $html;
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
