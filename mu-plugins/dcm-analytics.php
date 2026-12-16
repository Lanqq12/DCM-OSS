<?php
/**
 * Plugin Name: DCM Analytics
 * Description: Đo lượt xem công khai sau khi khách đồng ý. Không theo dõi đơn hàng hoặc tài khoản.
 * Version: 1.1.0
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;

// Site Kit supplies reports. DCM loads the only tag after the visitor opts in.
// Leave the account, property, stream and other service settings intact.
foreach ([
    'googlesitekit_analytics-4_settings' => 'useSnippet',
    'googlesitekit_conversion_tracking' => 'enabled',
] as $dcm16_option => $dcm16_flag) {
    $dcm16_guard = static function ($value) use ($dcm16_flag) {
        if (is_array($value)) {
            $value[$dcm16_flag] = false;
        }
        return $value;
    };
    foreach (['option_', 'default_option_', 'sanitize_option_'] as $dcm16_prefix) {
        add_filter($dcm16_prefix . $dcm16_option, $dcm16_guard, 1000);
    }
}
unset($dcm16_option, $dcm16_flag, $dcm16_guard, $dcm16_prefix);

function dcm16_ga_scope() {
    if (is_admin() || is_user_logged_in() || is_preview() || is_search() || is_404()
        || is_feed() || is_customize_preview() || post_password_required()) return false;
    if (is_page('chinh-sach-bao-mat')) return 'settings';
    if (is_front_page() || is_home() || is_singular(['post','product'])
        || is_post_type_archive('product') || is_tax(['product_cat','product_brand'])
        || is_category() || is_page(['tin-tuc-cong-nghe','gioi-thieu-danh-mobile','khuyen-mai-danh-mobile'])) {
        return 'public';
    }
    return false;
}

add_action('wp_body_open', static function () {
    $scope = dcm16_ga_scope();
    if (!$scope) return;
    ?>
    <style>
    #dcm16-choice[hidden]{display:none}
    #dcm16-choice{display:flex;align-items:center;justify-content:center;gap:8px 16px;flex-wrap:wrap;background:#fbf8ff;border-bottom:1px solid #e4d8f0;color:#362246;font:14px/1.45 system-ui,sans-serif;padding:9px 14px}
    #dcm16-choice a{color:#542475;text-decoration:underline}
    #dcm16-choice span{display:inline-flex;gap:8px}
    #dcm16-choice button{font:600 13px/1.3 system-ui,sans-serif;padding:8px 14px;border-radius:8px;cursor:pointer;background:white;border:1px solid #704193;color:#542475}
    #dcm16-choice button:hover,#dcm16-choice button:focus-visible,#dcm16-choice button[aria-pressed=true]{color:white;background:#542475}
    @media(max-width:600px){#dcm16-choice{font-size:13px;text-align:center}#dcm16-choice button{min-height:40px}}
    </style>
    <aside id="dcm16-choice" aria-label="Tùy chọn Google Analytics" hidden>
      <div>Cho phép DCM dùng cookie Google Analytics để thống kê lượt xem?
        <a href="<?php echo esc_url(home_url('/chinh-sach-bao-mat/')); ?>">Chi tiết</a>
      </div>
      <span><button type="button" data-choice="no">Từ chối</button><button type="button" data-choice="yes">Đồng ý</button></span>
      <small role="status"></small>
    </aside>
    <script id="dcm16-consent">
    (() => {
      const box = document.getElementById('dcm16-choice');
      const settings = <?php echo $scope === 'settings' ? 'true' : 'false'; ?>;
      const key = 'dcm.analytics.v1', id = 'G-LGD6Z9S3SW';
      let sent = false;
      function readChoice() {
        try { return localStorage.getItem(key); } catch (_) { return null; }
      }
      function update(choice) {
        const allowed = choice === 'yes';
        box.hidden = !settings && (allowed || choice === 'no');
        box.querySelectorAll('button').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.choice === choice)));
        if (settings) box.querySelector('small').textContent = allowed ? 'Đã cho phép' : 'Đang tắt';
        window['ga-disable-' + id] = !allowed;
        if (!allowed || settings || sent || document.querySelector('script[src*="googletagmanager.com/gtag/js"],script[src*="googletagmanager.com/gtm.js"]')) return;
        sent = true;
        window.dataLayer = window.dataLayer || [];
        function tag(){window.dataLayer.push(arguments);}
        tag('consent','default',{analytics_storage:'granted',ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied'});
        tag('js',new Date());
        tag('config',id,{
          page_location: location.origin + location.pathname,
          page_referrer: document.referrer ? new URL(document.referrer).origin + '/' : '',
          allow_google_signals:false, allow_ad_personalization_signals:false,
          cookie_domain:location.hostname, cookie_flags:'SameSite=Lax;Secure'
        });
        const s = document.createElement('script');
        s.async = true;
        s.referrerPolicy = 'origin';
        s.src = 'https://www.googletagmanager.com/gtag/js?id=' + id;
        document.head.appendChild(s);
      }
      box.querySelectorAll('button').forEach(b => b.addEventListener('click', () => {
        const choice = b.dataset.choice;
        try { localStorage.setItem(key,choice); } catch (_) {}
        if (choice === 'no') {
          for (const part of document.cookie.split(';')) {
            const name = part.trim().split('=')[0];
            if (name === '_ga' || name === '_ga_' + id.slice(2)) {
              document.cookie = name + '=; Max-Age=0; Path=/; Secure; SameSite=Lax; Domain=' + location.hostname;
            }
          }
        }
        update(choice);
      }));
      window.addEventListener('storage', e => { if (e.key === key) update(readChoice()); });
      window.addEventListener('pageshow', e => { if (e.persisted) update(readChoice()); });
      update(readChoice());
    })();
    </script>
    <?php
}, 2);

add_filter('the_content', static function ($content) {
    if (is_admin() || !is_page('chinh-sach-bao-mat') || !in_the_loop() || !is_main_query()
        || strpos($content,'id="dcm16-privacy"') !== false) return $content;
    return $content . '<section id="dcm16-privacy"><h2>Thống kê lượt xem</h2>'
        . '<p>Khi bạn đồng ý, DCM dùng Google Analytics 4 để thống kê lượt xem trang công khai. Google có thể nhận địa chỉ trang, tiêu đề, tên miền giới thiệu và thông tin thiết bị, đồng thời lưu cookie để phân biệt lượt truy cập. DCM bỏ phần truy vấn của URL và tắt các tính năng quảng cáo trong thẻ này.</p>'
        . '<p>Thẻ DCM không chạy trên trang tài khoản, tra cứu đơn, giỏ hàng hoặc thanh toán. Lựa chọn được lưu trong trình duyệt. Khi chưa đăng nhập, bạn có thể chọn lại ở đầu trang này. Từ chối không ảnh hưởng đến giỏ hàng. <a href="https://policies.google.com/technologies/partner-sites?hl=vi" rel="noopener noreferrer">Cách Google sử dụng dữ liệu</a>.</p></section>';
}, 90);
