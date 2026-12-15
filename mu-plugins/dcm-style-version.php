<?php
/**
 * Plugin Name: DCM Style Version
 * Description: Làm mới đường dẫn CSS của giao diện DCM khi tệp thay đổi.
 * Version: 1.0.0
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;

function dcm_course_style_url($src, $handle) {
    if ($handle !== 'dcm-design' || is_admin() || !is_string($src)) {
        return $src;
    }
    $file = 'dcm-design.css';
    if (wp_parse_url($src, PHP_URL_PATH) !== wp_parse_url(get_theme_file_uri($file), PHP_URL_PATH)) {
        return $src;
    }
    $path = get_theme_file_path($file);
    $modified = is_file($path) && is_readable($path) ? filemtime($path) : false;
    return $modified ? add_query_arg('ver', (string) $modified, $src) : $src;
}
add_filter('style_loader_src', 'dcm_course_style_url', 20, 2);
