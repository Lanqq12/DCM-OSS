<?php
if (PHP_SAPI !== 'cli' && PHP_SAPI !== 'embed') exit;
define('ABSPATH', __DIR__);
function add_filter(...$args) { $GLOBALS['hook'] = $args; }
function is_admin() { return $GLOBALS['admin']; }
function wp_parse_url($s, $key) { return parse_url($s, $key); }
function get_theme_file_uri($f) { return 'https://example.invalid/theme/' . $f; }
function get_theme_file_path($f) { return $GLOBALS['path']; }
function add_query_arg($k, $v, $u) { return preg_replace('/ver=[^&]+/', $k . '=' . $v, $u); }
function verify_style($ok, $message) {
    if (!$ok) throw new RuntimeException($message);
    echo "OK $message\n";
}
require __DIR__ . '/../mu-plugins/dcm-style-version.php';
$src = get_theme_file_uri('dcm-design.css') . '?ver=3.26.4&test=1';
$admin = false;
$path = __FILE__;
verify_style($hook === ['style_loader_src','dcm_course_style_url',20,2], 'hook');
verify_style(dcm_course_style_url($src, 'other') === $src, 'other handle');
verify_style(dcm_course_style_url('/other.css', 'dcm-design') === '/other.css', 'other path');
$admin = true;
verify_style(dcm_course_style_url($src, 'dcm-design') === $src, 'admin');
$admin = false;
verify_style(dcm_course_style_url($src,'dcm-design') === str_replace('3.26.4', (string) filemtime($path), $src), 'file version');
$path .= '.missing';
verify_style(dcm_course_style_url($src, 'dcm-design') === $src, 'missing file');
