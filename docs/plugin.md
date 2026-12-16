# Đối chiếu plugin WordPress ngày 16/12/2026

Đã mở Plugin trong wp-admin lúc 12 giờ 16 ngày 16/12/2026 (giờ Việt Nam). Cả 8 phiên bản đều khớp bản sao hosting lúc 11 giờ 07. Trang quản trị ghi nhận 5 plugin đang hoạt động và 3 plugin đang tắt. Cột phát hành lấy từ API WordPress.org cùng ngày. Các số lượng tệp trong bảng là của bản sao.

| Plugin | Trạng thái đã ghi nhận | wp-admin lúc 12:16 | WordPress.org | Tệp đã đối chiếu |
|---|---|---|---|---:|
| [Rank Math SEO](https://wordpress.org/plugins/seo-by-rank-math/) | Bật | 1.0.283 | 1.0.285 | 1.120 |
| [Site Kit by Google](https://wordpress.org/plugins/google-site-kit/) | Bật | 1.193.0 | 1.194.0 | 2.065 |
| [WP Mail SMTP](https://wordpress.org/plugins/wp-mail-smtp/) | Bật | 4.10.5 | 4.11.0 | 1.073 |
| [WooCommerce](https://wordpress.org/plugins/woocommerce/) | Bật | 11.3.2 | 11.3.2 | 5.454 |
| [UpdraftPlus](https://wordpress.org/plugins/updraftplus/) | Bật | 1.26.17 | 1.26.17 | 1.604 |
| [Akismet](https://wordpress.org/plugins/akismet/) | Tắt | 5.7.2 | 5.7.2 | 47 |
| [Contact Form 7](https://wordpress.org/plugins/contact-form-7/) | Tắt | 6.2.6 | 6.2.6 | 218 |
| [Hello Dolly](https://wordpress.org/plugins/hello-dolly/) | Tắt | 1.7.2 | 1.7.2 | 1 |

## Kết quả triển khai qua DirectAdmin ngày 16/12

| Plugin | Trước khi cập nhật | Sau khi tải lại wp-admin | Trạng thái |
|---|---|---|---|
| Rank Math SEO | 1.0.283 | 1.0.285 | Đang bật |
| Site Kit by Google | 1.193.0 | 1.194.0 | Đang bật |
| WP Mail SMTP | 4.10.5 | 4.11.0 | Đang bật |

Trước khi cập nhật, DirectAdmin tạo bản sao cơ sở dữ liệu và thiết lập lúc 13 giờ 04 (845,93 KB). Bản nén riêng của ba thư mục cũ có dung lượng 18,23 MB. Cả hai nằm trong thư mục backups ngoài public_html. Bản sao mới chưa được thử khôi phục. Site Kit có 43 tệp của phiên bản cũ không thuộc bản phát hành mới. Đã chuyển thư mục cũ ra ngoài web trước khi giải nén. Hai plugin còn lại không có tệp bị loại theo danh sách của WordPress.org.

Sau cập nhật, wp-admin vẫn báo 5 plugin thường đang bật, 3 đang tắt và 7 plugin bắt buộc. Resend vẫn là dịch vụ gửi thư được cấu hình. Gỡ lỗi sự kiện ghi nhận 0 mục, tùy chọn ghi lỗi gửi thư đang bật. Ở bước này Site Kit còn hiển thị yêu cầu đăng nhập Google. Kết quả sau khi liên kết và gửi thử được ghi bên dưới. Mã nguồn trang chủ có một khối xin phép thống kê, một mã GA4 duy nhất và không có thẻ tải trực tiếp thư viện Google trước khi khách lựa chọn.

## Kiểm tra trực tiếp trong quản trị

Trang Cập nhật cho biết WordPress 7.2 và các bản dịch đã mới nhất lúc 12 giờ 16. Trang này chỉ có lựa chọn cài lại lõi. Danh sách plugin không cung cấp thao tác cập nhật vì DCM File Policy giới hạn việc cài và sửa mã trong WordPress. Đã dùng DirectAdmin để cập nhật và giữ nguyên DCM File Policy.

| Plugin bắt buộc | Phiên bản trong wp-admin |
|---|---|
| DCM Analytics | 1.0.0 khi kiểm kê, sau đó nâng lên 1.1.0 |
| DCM Credits | 1.1.1 |
| DCM File Policy | Không khai báo phiên bản |
| DCM Gemini • Tư vấn sản phẩm | 2.0.2 |
| DCM Login Limit | 1.0.0 |
| DCM Reading Guide | 1.0.0 khi kiểm kê, sau đó nâng lên 1.1.0 và 1.2.0 qua DirectAdmin |
| DCM Style Version | 1.0.0 |

UpdraftPlus hiển thị hai bản sao, lần gần nhất báo thành công lúc 11 giờ 07 phút 39 giây. Cả tệp và cơ sở dữ liệu đều chưa có lịch sao lưu tự động. Xem [phạm vi đã kiểm tra và bản sao bổ sung](khoi-phuc.md).

## Kết nối Site Kit

Trong **Site Kit → Cài đặt → Connected Services**, Search Console, Analytics và PageSpeed Insights đều báo Connected. Thuộc tính Search Console là https://danhherlitt.id.vn/. Analytics sử dụng lại luồng GA4 hiện có. Trong Analytics, kiểm tra dòng “Snippet is not inserted”. Đo lường nâng cao và đo chuyển đổi tự động đang tắt.

DCM Analytics 1.1.0 giữ hai tùy chọn useSnippet và enabled của phần theo dõi chuyển đổi ở giá trị false khi đọc và lưu thiết lập. Vì vậy, bật chèn thẻ trong giao diện Site Kit sẽ không có hiệu lực khi plugin DCM đang giữ cấu hình này. Mọi thay đổi cách thu thập cần kiểm tra lại lựa chọn của khách và số thẻ thực tế. Xem [bảng thử từng nhóm trang](doi-chieu.md#site-kit-và-quyền-riêng-tư).

## Thử gửi thư sau nâng cấp

Đã gửi một thư thử bằng WP Mail SMTP qua Resend đến địa chỉ thử được phép. WordPress báo DKIM đạt và cảnh báo MX, SPF, DMARC. Truy vấn DNS công khai tìm thấy MX và SPF ở send.notify.danhherlitt.id.vn qua CNAME. Chưa thấy DMARC tại tên miền chính và tên miền phụ notify. Đã giữ nguyên DNS. Trong mục Emails của Resend, đúng thư HTML thử nghiệm tới địa chỉ khách đã chọn có trạng thái Delivered. Resend cũng báo tên miền notify.danhherlitt.id.vn đã xác minh. Chưa xác định thư nằm ở thư mục nào trong Gmail. Thử nghiệm này không tạo đơn hàng.

## Tính toàn vẹn

Trong 11.582 tệp thuộc 8 plugin, 11.580 tệp có SHA-256 trùng với gói plugin tương ứng. Hai tệp còn lại là hello.php và akismet/readme.txt có MD5 trùng [danh mục tệp đi kèm WordPress 7.2](https://api.wordpress.org/core/checksums/1.0/?version=7.2&locale=en_US). Không phát hiện tệp thiếu hoặc thừa trong 8 phạm vi đã so. Phép đối chiếu này không bao gồm các thư mục khác, cơ sở dữ liệu hoặc mã tùy chỉnh.

Đã tải riêng ba gói phát hành từ downloads.wordpress.org và xác minh cả 4.323 tệp với bảng SHA-256 do WordPress.org cung cấp. Rank Math có 1.139 tệp, Site Kit có 2.090 tệp và WP Mail SMTP có 1.094 tệp. Sau khi tải lại danh sách trong wp-admin, đã nén riêng ba thư mục vừa cài trên hosting và tải về để đối chiếu lần hai. Cả 4.323 tệp khớp SHA-256 theo đường dẫn. Không có tệp thiếu, thừa, trùng đường dẫn hay khác nội dung trong phạm vi ba thư mục.

Bản đối chiếu sau cập nhật là `dcm-after-1612.zip` (19.602.146 byte). SHA-256 của ZIP là `bd17bf6946863380a4dd754fca3f85f8bf46302ffb07d439d7f68604a9a0426d`. Tệp này chỉ chứa ba plugin. Khi cần khôi phục phiên bản trước, dùng `dcm-before-1612.zip` tại thư mục backups của DirectAdmin cùng bản dữ liệu tương ứng.

## Cách kiểm tra lại

Chạy từ thư mục gốc của kho với Python 3.10 trở lên.

```sh
python tests/plugin-versions.py
python tests/plugin-versions.py --content /path/to/content.zip
```

Lệnh đầu so các phiên bản đã ghi nhận trong wp-admin sau cập nhật với WordPress.org. Lệnh này không đăng nhập WordPress hoặc tự đọc phiên bản đang chạy. Lệnh thứ hai đọc từng tệp trong ZIP ở máy cục bộ, không chạy PHP, không gửi ZIP lên mạng. Chỉ tên plugin và phiên bản được dùng để hỏi WordPress.org. Tệp ZIP phải chứa thư mục plugins ở cấp đầu tiên. Khi thử với bản WordPress khác, thay phiên bản lõi trong kiểm tra hai tệp đi kèm.

## Kiểm tra khi triển khai

1. Đối chiếu phiên bản, khả năng tương thích PHP và trạng thái kích hoạt trực tiếp trong Plugin đã cài đặt. Ghi lại cấu hình hiện tại và tạo bản sao mới của cơ sở dữ liệu cùng thư mục plugin trước khi cập nhật.
2. Cập nhật lần lượt bằng quyền hosting đã cấp. Giữ khóa cài hoặc sửa tệp trong wp-admin. Không đặt bản sao chứa mã PHP bên dưới thư mục web công khai.
3. Sau Rank Math, kiểm tra URL chuẩn, sitemap và 20 bài. Sau Site Kit, kiểm tra Search Console, GA4 và lựa chọn thống kê. Sau WP Mail SMTP, kiểm tra trình gửi và lịch sử lỗi. Chỉ gửi email thử đến địa chỉ được phép.
4. Kiểm tra lại trang chủ, wp-admin, giỏ hàng và hai phương thức thanh toán mô phỏng. Nếu xảy ra lỗi, dừng các cập nhật tiếp theo và dùng bản sao phù hợp với trạng thái cơ sở dữ liệu.
