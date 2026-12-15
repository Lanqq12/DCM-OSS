<?php
defined('ABSPATH') || exit;
function dcm_order_steps() {
    return [
        'on-hold'=>'Chờ xác nhận',
        'processing'=>'Đã xác nhận',
        'dcm-packing'=>'Đang chuẩn bị hàng',
        'dcm-shipping'=>'Đang giao hàng',
        'completed'=>'Giao hàng thành công',
        'cancelled'=>'Đã hủy',
    ];
}
add_action('init',function () {
    foreach (['dcm-packing','dcm-shipping'] as $key) {
        register_post_status('wc-'.$key,['label'=>dcm_order_steps()[$key],'public'=>true,'exclude_from_search'=>false,'show_in_admin_all_list'=>true,'show_in_admin_status_list'=>true]);
    }
});
add_filter('wc_order_statuses',function($statuses){
    $out=[];
    foreach($statuses as $key=>$label){
        $out[$key]=dcm_order_steps()[substr($key,3)]??$label;
        if($key==='wc-processing'){
            $out['wc-dcm-packing']=dcm_order_steps()['dcm-packing'];
            $out['wc-dcm-shipping']=dcm_order_steps()['dcm-shipping'];
        }
    }
    return $out;
});
add_filter('woocommerce_cod_process_payment_order_status',static fn()=> 'on-hold');
add_filter('woocommerce_available_payment_gateways',function($gateways){
    if (!is_admin() || wp_doing_ajax()) return array_intersect_key($gateways,['cod'=>true,'cheque'=>true]);
    return $gateways;
},99);
// Reuse WooCommerce's offline gateway and its order lifecycle for a second demo method.
add_filter('option_woocommerce_cheque_settings', function ($settings) {
    if (!is_array($settings) || ($settings['enabled'] ?? 'no') !== 'yes') return $settings;
    $settings['title'] = 'Phiếu thanh toán mô phỏng';
    $settings['description'] = 'Đặt một đơn thử để thực hành xử lý thanh toán trong WooCommerce.';
    $settings['instructions'] = 'Đơn thực hành đã được ghi nhận và đang chờ xác nhận. Không cần gửi tiền hoặc gửi phiếu.';
    return $settings;
});
add_filter('woocommerce_order_is_paid_statuses',function($statuses){return array_merge($statuses,['dcm-packing','dcm-shipping']);});
add_action('template_redirect',function(){
    if(is_page('theo-doi-don-hang')) nocache_headers();
});
add_shortcode('dcm_tracker',function(){
    $out='<p>Nhập mã đơn và đúng email đã dùng khi thanh toán. Tra cứu chỉ hiển thị tiến độ.</p><form method="post" class="filters"><label>Mã đơn<input name="dcm_order" inputmode="numeric" required maxlength="20"></label><label>Email đặt hàng<input type="email" name="dcm_order_email" required maxlength="254"></label>'.wp_nonce_field('dcm_order_lookup','dcm_lookup_nonce',false,false).'<button class="cta">Tra cứu đơn</button></form>';
    if(!isset($_POST['dcm_lookup_nonce']) || !function_exists('wc_get_order')) return $out;
    $failure='<p role="status">Không tìm thấy đơn khớp với thông tin đã nhập.</p>';
    $nonce=is_string($_POST['dcm_lookup_nonce'])?sanitize_text_field(wp_unslash($_POST['dcm_lookup_nonce'])):'';
    if(!wp_verify_nonce($nonce,'dcm_order_lookup')) return $out.$failure;
    $rate='dcm_track_'.substr(hash_hmac('sha256',$_SERVER['REMOTE_ADDR']??'',wp_salt()),0,32);
    $attempts=(int)get_transient($rate);
    if($attempts>=15) return $out.'<p role="status">Bạn đã thử nhiều lần. Vui lòng thử lại sau 10 phút.</p>';
    set_transient($rate,$attempts+1,10*MINUTE_IN_SECONDS);
    $id=isset($_POST['dcm_order']) && is_string($_POST['dcm_order'])?absint($_POST['dcm_order']):0;
    $email=isset($_POST['dcm_order_email']) && is_string($_POST['dcm_order_email'])?sanitize_email(wp_unslash($_POST['dcm_order_email'])):'';
    $order=$id?wc_get_order($id):false;
    if(!$order instanceof WC_Order || !$email || !hash_equals(strtolower((string)$order->get_billing_email()),strtolower($email))) return $out.$failure;
    $status=$order->get_status();
    $steps=dcm_order_steps();
    if(!isset($steps[$status])) return $out.'<p role="status">Trạng thái hiện tại: '.esc_html(wc_get_order_status_name($status)).'.</p>';
    $out.='<h2>Đơn #'.esc_html($order->get_order_number()).'</h2><p>Trạng thái hiện tại: <strong>'.esc_html($steps[$status]).'</strong></p><ol class="dcm-timeline">';
    $past=true;
    foreach($steps as $key=>$label){
        if($key==='cancelled' && $status!==$key) continue;
        $done=$status!=='cancelled' && $past && $key!==$status;
        $out.='<li'.($key===$status?' aria-current="step"':($done?' class="is-done"':'')).'>'.esc_html($label).'</li>';
        if($key===$status) $past=false;
    }
    return $out.'</ol>';
});
add_action('woocommerce_email_after_order_table',function($order,$admin,$plain){
    if($admin || !$order instanceof WC_Order) return;
    $url=dcm_feature_url('theo-doi-don-hang');
    if(!$url) return;
    if($plain){echo "\nTheo dõi đơn hàng: ".esc_url_raw($url)."\n"; return;}
    echo '<p><a href="'.esc_url($url).'" style="display:inline-block;background:#f7c840;color:#111;padding:10px 16px;text-decoration:none;font-weight:bold">Theo dõi đơn hàng</a></p>';
},20,3);
add_action('woocommerce_order_status_changed',function($id,$previous,$status,$order){
    if(!$order instanceof WC_Order || !in_array($status,['dcm-packing','dcm-shipping','cancelled'],true)) return;
    $email=$order->get_billing_email();
    if(!is_email($email)) return;
    $title='Đơn #'.$order->get_order_number().' – '.dcm_order_steps()[$status];
    $link=dcm_feature_url('theo-doi-don-hang');
    $body='<p>Tiến độ đơn hàng thực hành của bạn đã được cập nhật.</p><p><a href="'.esc_url($link).'">Theo dõi đơn hàng</a></p>';
    $mailer=WC()->mailer();
    $mailer->send($email,$title,$mailer->wrap_message($title,$body),['Content-Type: text/html; charset=UTF-8']);
},20,4);
