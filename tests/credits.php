<?php
// Dùng các hàm giả lập để kiểm tra bộ lọc mà không cần cài WordPress.
if (PHP_SAPI !== 'cli' && PHP_SAPI !== 'embed') exit;
define('ABSPATH', __DIR__);
function add_filter(...$args) { $GLOBALS['hook'] = $args; }
function is_admin() { return $GLOBALS['admin']; }
function is_page($slug) { return $slug === $GLOBALS['slug']; }
function in_the_loop() { return $GLOBALS['loop']; }
function is_main_query() { return $GLOBALS['main']; }
function esc_url($s) { return htmlspecialchars($s, ENT_QUOTES); }
function esc_html($s) { return htmlspecialchars($s, ENT_QUOTES); }
function check_credit($ok, $case) {
    if (!$ok) throw new RuntimeException($case);
    echo "OK $case\n";
}
require __DIR__ . '/../mu-plugins/dcm-credits.php';
check_credit($hook === ['the_content','dcm15_credits',95], 'filter');
$admin = false;
$slug = 'nguon-tu-lieu';
$loop = $main = true;
foreach (['admin'=>true, 'slug'=>'lien-he', 'loop'=>false, 'main'=>false] as $field=>$change) {
    $original = $GLOBALS[$field];
    $GLOBALS[$field] = $change;
    check_credit(dcm15_credits('DCM') === 'DCM', $field);
    $GLOBALS[$field] = $original;
}
$body = dcm15_credits('DCM');
check_credit(strpos($body,'DCM<section') === 0 && substr_count($body,'<li>') === 14 && strpos($body,'DCM Reading Guide') !== false && strpos($body,'Gemini API') !== false, 'fourteen credits');
foreach (['DCM File Policy','Đẳng Cấp Mobile 3.27.1','DCM Magazine','CC BY-SA 4.0','CC BY 4.0','chưa xác minh quyền đăng lại','Pexels'] as $text) {
    check_credit(strpos($body, $text) !== false, $text);
}
check_credit(dcm15_credits($body) === $body, 'no duplicates');
