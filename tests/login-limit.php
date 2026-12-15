<?php
// Test PHP độc lập. Không kết nối WordPress, không gửi yêu cầu đăng nhập.
if (PHP_SAPI !== 'cli' && PHP_SAPI !== 'embed') exit;
define('ABSPATH', __DIR__);
define('MINUTE_IN_SECONDS', 60);
class WP_User { public $ID = 17; }
class WP_Error {
    public $code;
    function __construct($code, $message = '') { $this->code = $code; }
    function get_error_codes() { return [$this->code]; }
}
function add_filter(...$args) {}
function get_user_by($type, $name) {
    return ($type === 'email' ? $name === 'demo@example.invalid' : $name === 'demo') ? new WP_User : false;
}
function is_email($s) { return strpos($s,'@') !== false; }
function wp_salt($type) { return 'offline-test'; }
function is_wp_error($x) { return $x instanceof WP_Error; }
function get_transient($k) { return $GLOBALS['cache'][$k] ?? false; }
function set_transient($k,$v,$ttl) { $GLOBALS['cache'][$k] = $v; }
function delete_transient($k) { unset($GLOBALS['cache'][$k]); }
function check_case($ok,$label) {
    if (!$ok) throw new RuntimeException($label);
    echo "OK $label\n";
}
require __DIR__ . '/../mu-plugins/dcm-login-limit.php';
$_SERVER['REMOTE_ADDR'] = '192.0.2.1';
$ok = new WP_User;
$bad = new WP_Error('incorrect_password');
$key = dcm15_login_key('Demo');
check_case($key === dcm15_login_key('demo@example.invalid'), 'email alias');
for ($n = 0; $n < 4; $n++) dcm15_authenticate($bad, 'demo', 'test');
check_case(dcm15_authenticate($ok, 'demo', 'test') === $ok && !get_transient($key), 'reset');
for ($n = 0; $n < 5; $n++) dcm15_authenticate($bad, 'demo', 'test');
check_case(dcm15_authenticate($ok, 'DEMO', 'test')->code === 'dcm_login_limit', 'blocked');
check_case(dcm15_authenticate($ok, 'other', 'test') === $ok, 'other account');
$_SERVER['REMOTE_ADDR'] = '192.0.2.2';
check_case(dcm15_authenticate($ok, 'demo', 'test') === $ok, 'other IP');
$_SERVER['REMOTE_ADDR'] = '192.0.2.1';
$GLOBALS['cache'][$key] = array_fill(0, 5, time()-901);
check_case(dcm15_authenticate($ok, 'demo', 'test') === $ok, 'expired');
define('REST_REQUEST', true);
check_case(dcm15_authenticate($bad, 'demo', 'test') === $bad && count(get_transient($key)) === 5, 'REST ignored');
