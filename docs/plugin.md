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

## Kiểm tra trực tiếp trong quản trị

Trang Cập nhật cho biết WordPress 7.2 và các bản dịch đã mới nhất lúc 12 giờ 16. Trang này chỉ có lựa chọn cài lại lõi. Danh sách plugin không cung cấp thao tác cập nhật vì DCM File Policy giới hạn việc cài và sửa mã trong WordPress. Cần triển khai các phiên bản mới qua hosting.

| Plugin bắt buộc | Phiên bản trong wp-admin |
|---|---|
| DCM Analytics | 1.0.0 |
| DCM Credits | 1.1.1 |
| DCM File Policy | Không khai báo phiên bản |
| DCM Gemini • Tư vấn sản phẩm | 2.0.2 |
| DCM Login Limit | 1.0.0 |
| DCM Reading Guide | 1.0.0 |
| DCM Style Version | 1.0.0 |

UpdraftPlus hiển thị hai bản sao, lần gần nhất báo thành công lúc 11 giờ 07 phút 39 giây. Cả tệp và cơ sở dữ liệu đều chưa có lịch sao lưu tự động. Xem [phạm vi đã kiểm tra và bản sao bổ sung](khoi-phuc.md).

Site Kit đã kích hoạt nhưng tài khoản quản trị hiện tại vẫn thấy nút Đăng nhập bằng Google. DCM Analytics là plugin riêng, tải thẻ GA4 sau khi khách đồng ý. Không chèn thêm một thẻ GA4 trùng lặp khi thiết lập Site Kit. Phiên Google Search Console trên Chrome chưa đăng nhập, nên số bài được Google lập chỉ mục vẫn dùng kết quả đã kiểm tra trước đó.

## Tính toàn vẹn

Trong 11.582 tệp thuộc 8 plugin, 11.580 tệp có SHA-256 trùng với gói plugin tương ứng. Hai tệp còn lại là hello.php và akismet/readme.txt có MD5 trùng [danh mục tệp đi kèm WordPress 7.2](https://api.wordpress.org/core/checksums/1.0/?version=7.2&locale=en_US). Không phát hiện tệp thiếu hoặc thừa trong 8 phạm vi đã so. Phép đối chiếu này không bao gồm các thư mục khác, cơ sở dữ liệu hoặc mã tùy chỉnh.

Đã tải riêng ba gói phát hành từ downloads.wordpress.org và xác minh cả 4.323 tệp với bảng SHA-256 do WordPress.org cung cấp. Rank Math có 1.139 tệp, Site Kit có 2.090 tệp và WP Mail SMTP có 1.094 tệp. Gói tải về chưa chứng minh website đã cài phiên bản đó.

## Cách kiểm tra lại

Chạy từ thư mục gốc của kho với Python 3.10 trở lên.

```sh
python tests/plugin-versions.py
python tests/plugin-versions.py --content /path/to/content.zip
```

Lệnh đầu so phiên bản đã ghi trong bản sao với phiên bản hiện hành. Lệnh thứ hai đọc từng tệp trong ZIP ở máy cục bộ, không chạy PHP, không gửi ZIP lên mạng. Chỉ tên plugin và phiên bản được dùng để hỏi WordPress.org. Tệp ZIP phải chứa thư mục plugins ở cấp đầu tiên. Khi thử với bản WordPress khác, thay phiên bản lõi trong kiểm tra hai tệp đi kèm.

## Kiểm tra khi triển khai

1. Đối chiếu phiên bản, khả năng tương thích PHP và trạng thái kích hoạt trực tiếp trong Plugin đã cài đặt. Ghi lại cấu hình hiện tại và tạo bản sao mới của cơ sở dữ liệu cùng thư mục plugin trước khi cập nhật.
2. Cập nhật lần lượt bằng quyền hosting đã cấp. Giữ khóa cài hoặc sửa tệp trong wp-admin. Không đặt bản sao chứa mã PHP bên dưới thư mục web công khai.
3. Sau Rank Math, kiểm tra URL chuẩn, sitemap và 20 bài. Sau Site Kit, kiểm tra Search Console, GA4 và lựa chọn thống kê. Sau WP Mail SMTP, kiểm tra trình gửi và lịch sử lỗi. Chỉ gửi email thử đến địa chỉ được phép.
4. Kiểm tra lại trang chủ, wp-admin, giỏ hàng và hai phương thức thanh toán mô phỏng. Nếu xảy ra lỗi, dừng các cập nhật tiếp theo và dùng bản sao phù hợp với trạng thái cơ sở dữ liệu.
