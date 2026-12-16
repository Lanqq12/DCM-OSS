<?php
if (PHP_SAPI !== 'cli' && PHP_SAPI !== 'embed') exit;
define('ABSPATH',__DIR__);
function add_action($key,$f,$priority){$GLOBALS['view']=$f;}
function add_filter($key,$f,$priority){$GLOBALS['policy']=$f;}
function is_admin(){return false;}
function is_user_logged_in(){return $GLOBALS['member'];}
function is_preview(){return false;}
function is_search(){return false;}
function is_404(){return false;}
function is_feed(){return false;}
function is_customize_preview(){return false;}
function post_password_required(){return false;}
function is_page($names){return in_array($GLOBALS['page'],(array)$names,true);}
function is_front_page(){return is_page('home');}
function is_home(){return false;}
function is_singular($types){return is_page($types);}
function is_category(){return false;}
function is_post_type_archive($type){return false;}
function is_tax($types){return false;}
function in_the_loop(){return true;}
function is_main_query(){return true;}
function home_url($p){return 'https://example.invalid'.$p;}
function esc_url($s){return $s;}
require __DIR__ . '/../mu-plugins/dcm-analytics.php';
$member=false;
foreach (['home','post','product','chinh-sach-bao-mat','tai-khoan','thanh-toan','gio-hang','theo-doi-don-hang','lien-he'] as $i=>$page) {
    ob_start();
    $view();
    $html=ob_get_clean();
    if (($i<4) !== (strpos($html,'dcm16-consent')!==false)) throw new Exception($page);
    if ($i===3 && (strpos($html,'const settings = true')===false || $policy($policy(''))!==$policy(''))) throw new Exception('policy');
    if ($i!==3 && $policy('abc')!=='abc') throw new Exception('wrong page');
    echo "OK $page\n";
}
$member=true;
$page='home';
if (dcm16_ga_scope()!==false) throw new Exception('member');
echo "OK member\n";
