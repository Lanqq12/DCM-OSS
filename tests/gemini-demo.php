<?php
if (PHP_SAPI !== 'cli' && PHP_SAPI !== 'embed') exit;
define('ABSPATH',__DIR__);
function add_action($name,$fn,...$more){$GLOBALS['hooks'][$name]=$fn;}
function get_option(...$a){return $GLOBALS['config'];}
function current_user_can($cap){return $GLOBALS['admin'];}
function check_ajax_referer(...$args){return $GLOBALS['nonce'];}
function remove_accents($s){return strtr($s,['ệ'=>'e','ạ'=>'a','đ'=>'d','ư'=>'u','ớ'=>'o','i'=>'i','á'=>'a','ố'=>'o','ộ'=>'o','Đ'=>'D']);}
function get_permalink($id){return '/san-pham/sample/';}
function wp_salt(...$args){return 'test-site';}
function sanitize_text_field($s){return strip_tags($s);}
function wp_unslash($s){return $s;}
function get_transient(...$args){return $GLOBALS['waiting'];}
function set_transient(...$args){}
function add_option(...$args){}
function wp_date($format){return '20261216';}
function wp_cache_delete(...$args){}
function get_post_field(...$args){return '';}
function wp_strip_all_tags($s,...$a){return strip_tags($s);}
function wp_html_excerpt($s,$n,$end){return substr($s,0,$n);}
function strip_shortcodes($s){return $s;}
function wp_json_encode(...$args){return json_encode(...$args);}
class DummyProduct16 {
    public $visibility='visible';
    public function get_catalog_visibility(){return $this->visibility;}
    public function get_id(){return 1;}
    public function get_name(){return 'Galaxy A15 4G';}
    public function get_price(){return '4500000';}
    public function get_short_description(){return 'Galaxy A15 4G spec';}
    public function is_purchasable(){return true;}
    public function is_in_stock(){return true;}
}
function wc_get_products(...$a){$b=new DummyProduct16();$b->visibility='hidden';return [new DummyProduct16(),$b];}
class MockCounter16{
    public $options='fake_table';
    public $allow=1;
    public function prepare($query,...$args){return $query;}
    public function query($q){return $this->allow;}
}
function wp_remote_post($url,$args){
    $GLOBALS['calls']++;
    if (strpos($args['body'],'/san-pham/')!==false || strpos($args['body'],'private text')!==false || strpos($args['body'],'demo-key')!==false || strpos($url,'demo-key')!==false || $args['redirection']!==0 || strpos($args['body'],'Galaxy A15 4G')===false) throw new RuntimeException('payload');
    return $GLOBALS['status'];
}
function wp_remote_retrieve_body($r){return '{"candidates":[{"content":{"parts":[{"thought":true,"text":"ignore"},{"text":"<b>answer</b>"}]}}]}';}
function wp_remote_retrieve_response_code($r){return $r;}
function is_wp_error($r){return false;}
function wp_send_json_error($data,$code){throw new Exception('error',$code);}
function wp_send_json_success($data){$GLOBALS['out']=$data;throw new Exception('ok',200);}
function gcheck($ok,$label){if(!$ok)throw new RuntimeException($label);echo "OK $label\n";}
function run16($code,$label){try{dcm_g16_ask();}catch(Exception $e){gcheck($e->getCode()===$code,$label);return;}throw new RuntimeException('no result');}
require __DIR__.'/../mu-plugins/dcm-gemini-demo.php';
$wpdb=new MockCounter16();$admin=$nonce=false;$waiting=false;$calls=0;$status=200;
$config=['api_key'=>'demo-key','enabled'=>1,'model'=>'gemini-3.1-flash-lite','daily_cap'=>900];
gcheck(isset($hooks['wp_ajax_nopriv_dcm_g16_ask'],$hooks['wp_ajax_dcm_g16_ask']),'guest and signed-in hooks');
gcheck(dcm_g16_config()[1]===50,'maximum daily cap');
gcheck(count(dcm_g16_catalog())===1,'hidden product excluded');
$_POST=['message'=>'private text','question'=>'Samsung duoi 5 trieu'];
run16(403,'invalid nonce');$nonce=true;
run16(200,'guest search');
gcheck($out['source']==='DCM' && count($out['links'])===1,'catalog link');
gcheck(!dcm_g16_local('samsung duoi 4tr',dcm_g16_catalog()),'budget');
gcheck(!dcm_g16_local('iphone 15',dcm_g16_catalog()),'model');
gcheck(!dcm_g16_local('tai nghe duoi 5 trieu',dcm_g16_catalog()),'category');
gcheck(count(dcm_g16_local('samsung 5.000.000',dcm_g16_catalog()))===1,'formatted budget');
$_POST['mode']='gemini';
run16(403,'no consent');$_POST['consent']='1';
foreach(['other','iphone sample@example.com','iphone 090 123 4567','iphone https://example.com','iphone dia chi','iphone ma don 265',[],str_repeat('a',401)] as $idx=>$bad){
    $_POST['question']=$bad;run16(400,'invalid or private '.$idx);
}
$_POST['question']='So sanh Galaxy A15 4G va A25 dung de hoc online';
$waiting=true;run16(429,'too soon');$waiting=false;
$wpdb->allow=0;run16(200,'cap fallback');$wpdb->allow=1;
gcheck($calls===0&&$out['source']==='DCM','no network call before checks pass');
$status=429;run16(200,'Google rate limit');
gcheck($out['source']==='DCM','fallback correctly labelled');
$status=200;run16(200,'filtered answer');
gcheck($out['source']==='Gemini'&&$out['answer']==='answer'&&$calls===2,'no thoughts or HTML');
$config['enabled']=0;run16(200,'disabled fallback');
gcheck($out['source']==='DCM'&&$calls===2,'disabled does not call Google');
class DCM_Theme_Support_Chat {}
function is_front_page(){return $GLOBALS['home'];}
function wp_create_nonce($s){return 'demo-nonce';}
function admin_url($s){return '/wp-admin/'.$s;}
$config['enabled']=1;$home=true;
ob_start();$hooks['wp_footer']();$markup=ob_get_clean();
gcheck(strpos($markup,'dg-consent')!==false && strpos($markup,'demo-key')===false,'no secret in widget');
gcheck(strpos($markup,'id="dg-text"')!==false && strpos($markup,'dg-tabs')===false,'free text without tabs');
$home=false;ob_start();$hooks['wp_footer']();$markup=ob_get_clean();
gcheck($markup==='','no widget on transactional pages');
