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
function get_permalink($p){return home_url('/2026/12/02/'.$p->post_name.'/');}
function home_url($path){return 'https://example.invalid'.$path;}
function is_singular($type){return $GLOBALS['slug']===$type;}
function get_the_ID(){return $GLOBALS['article_id'];}
// Minimal test double for the four calls made by the filter.
class WP_HTML_Tag_Processor {
    private $html, $position=0, $offset, $value;
    function __construct($html){$this->html=$html;}
    function next_tag($tag){
        if($tag!=='A'||!preg_match('~<a href="([^"]+)"~i',$this->html,$m,PREG_OFFSET_CAPTURE,$this->position))return false;
        [$this->value,$this->offset]=$m[1];
        $this->position=$this->offset+strlen($this->value);
        return true;
    }
    function get_attribute($key){return $key==='href'?$this->value:null;}
    function set_attribute($key,$value){
        if($key!=='href')throw new RuntimeException('unexpected attribute');
        $this->html=substr_replace($this->html,$value,$this->offset,strlen($this->value));
        $this->position=$this->offset+strlen($value);
    }
    function get_updated_html(){return $this->html;}
}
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
$slug='post';
$article_id=3;
$short=home_url('/'.$list[2][0]->post_name.'/');
$a=static function($url){return '<a href="'.$url.'">DCM</a>';};
$mixed=$a(home_url('/'.$list[0][0]->post_name.'/')).$a(home_url('/'.$list[1][0]->post_name.'/'))
    .$a($short.'?page=1').$a($short.'#section').$a('https://else.invalid/abc/').$short;
$expected=$a(get_permalink($list[2][0]));
verify16(dcm16_article_links($a($short).$mixed.$a($short))===$expected.$mixed.$expected,'direct URLs only');
verify16(dcm16_article_links($mixed)===$mixed,'preserve draft, private, query, fragment and text');
verify16(dcm16_article_links($expected)===$expected,'stable canonical');
$article_id=999;
verify16(dcm16_article_links($a($short))===$a($short),'outside editorial list');
$article_id=3;
$slug='gio-hang';
verify16(dcm16_article_links($a($short))===$a($short),'do not modify cart');
verify16(dcm16_reading_guide('base')==='base','outside news');
$slug='tin-tuc-cong-nghe';
$list=[];
verify16(dcm16_reading_guide('base')==='base','empty');

$map = dcm16_reference_map();
verify16(count($map)===19, 'source mapping for technical articles');
foreach ($map as $name=>[$old,$refs]) {
    $original = '<p><a href="'.str_replace('&','&#038;',$old).'" target="_blank" rel="noopener">Tài liệu tham khảo</a></p>';
    $result = dcm16_editorial_notes($original,$name);
    verify16(substr_count($result,'class="dcm-references"')===1 && substr_count($result,'<li>')===count($refs)
        && dcm16_editorial_notes($result,$name)===$result, 'article citations '.$name);
}
$custom='<p><a href="https://example.invalid/new/">Tài liệu tham khảo</a></p>';
verify16(dcm16_editorial_notes($custom,'dcm-chon-sac-usb-c')===$custom, 'preserve manual source');
$question='<p>Đọc thêm <a href="/a/">Màn hình nào?</a>.</p>';
verify16(dcm16_editorial_notes($question,'dcm-doc-ram-va-bo-nho')===str_replace('</a>.','</a>',$question),'question punctuation');
verify16(dcm16_editorial_notes($question,'unrelated')===$question,'leave unrelated post alone');
$checkout='Tại thanh toán, chọn phương thức khi nhận hàng và kiểm tra lại thông tin trước khi gửi.';
$demo=dcm16_editorial_notes($checkout,'mua-va-theo-doi-don-dcm');
verify16(strpos($demo,'COD')!==false && strpos($demo,'Phiếu thanh toán mô phỏng')!==false && dcm16_editorial_notes($demo,'mua-va-theo-doi-don-dcm')===$demo,'both demo methods once');
