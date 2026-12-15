<?php
/**
 * Plugin Name: DCM Login Limit
 * Description: Tạm khóa đăng nhập sau 5 lần sai trong 15 phút cho cùng tài khoản và IP.
 * Version: 1.0.0
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;

// Dùng ID chung cho cả tên đăng nhập và email của một tài khoản.
function dcm15_login_key($login) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $name = strtolower(trim((string) $login));
    if ($name === '' || !filter_var($ip, FILTER_VALIDATE_IP)) return '';
    $account = get_user_by('login', $name);
    if (!$account && is_email($name)) $account = get_user_by('email', $name);
    $id = $account ? 'id:' . $account->ID : 'name:' . $name;
    return 'dcm15_' . hash_hmac('sha256', $ip . '|' . $id, wp_salt('auth'));
}

function dcm15_authenticate($result, $login, $password) {
    if ($password === '' || (defined('REST_REQUEST') && REST_REQUEST)
        || (defined('XMLRPC_REQUEST') && XMLRPC_REQUEST)) return $result;
    $key = dcm15_login_key($login);
    if (!$key) return $result;
    $now = time();
    $window = 15 * MINUTE_IN_SECONDS;
    $saved = (array) get_transient($key);
    if (count($saved) >= 5 && end($saved) > $now - $window) {
        return new WP_Error('dcm_login_limit', 'Quá nhiều lần đăng nhập sai. Vui lòng thử lại sau 15 phút.');
    }
    $attempts = array_values(array_filter($saved,
        static function ($t) use ($now, $window) { return $t > $now - $window; }));
    if ($result instanceof WP_User) {
        if ($attempts) delete_transient($key);
    } elseif (is_wp_error($result) && array_intersect($result->get_error_codes(),
        ['incorrect_password', 'invalid_username', 'invalid_email', 'authentication_failed'])) {
        $attempts[] = $now;
        set_transient($key, $attempts, $window);
    }
    return $result;
}
add_filter('authenticate', 'dcm15_authenticate', 100, 3);
