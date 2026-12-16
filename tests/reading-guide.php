<?php
if (PHP_SAPI !== 'cli' && PHP_SAPI !== 'embed') exit;
define('ABSPATH',__DIR__);
function add_filter(...$args){$GLOBALS['hook']=$args;}
function add_action(...$args){}
function is_admin(){return false;}
function in_the_loop(){return true;}
function is_main_query(){return true;}
function is_page($name){return $name === $GLOBALS['slug'];}
function esc_html($s){return htmlspecialchars($s,ENT_QUOTES);}
function esc_url($s){return htmlspecialchars($s,ENT_QUOTES);}
function get_permalink($p){return '/'.$p->post_name.'/';}
function get_the_title($p){return $p->post_title;}
function dcm_magazine_entries(){return $GLOBALS['list'];}
function verify16($ok,$description){
    if(!$ok) throw new RuntimeException($description);
    echo "OK $description\n";
}
require __DIR__.'/../mu-plugins/dcm-reading-guide.php';
$slug='tin-tuc-cong-nghe';
$list=[];
foreach(dcm16_reading_groups() as $names){
    foreach($names as $name) $list[]=[(object)['post_name'=>$name,'post_status'=>'publish','post_password'=>'','post_title'=>'A & B < C']];
}
$_GET=[];
verify16($hook===['the_content','dcm16_reading_guide',99],'filter');
$text=dcm16_reading_guide('base');
verify16(substr_count($text,'<li>')===20 && substr_count($text,'<h3>')===4,'20 entries');
verify16(substr_count($text,'A &amp; B &lt; C')===20,'escaped');
verify16(dcm16_reading_guide($text)===$text,'no duplication');
foreach(['dcm_q'=>'ram','dcm_topic'=>'tu-van','dcm_page'=>'2'] as $key=>$value){
    $_GET=[$key=>$value];
    verify16(dcm16_reading_guide('base')==='base',$key);
}
$_GET=[];
$list[0][0]->post_status='draft';
$list[1][0]->post_password='dummy';
verify16(substr_count(dcm16_reading_guide('base'),'<li>')===18,'no private posts');
$slug='gio-hang';
verify16(dcm16_reading_guide('base')==='base','outside news');
$slug='tin-tuc-cong-nghe';
$list=[];
verify16(dcm16_reading_guide('base')==='base','empty');
