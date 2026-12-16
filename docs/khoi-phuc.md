# Thử khôi phục dữ liệu Đẳng Cấp Mobile

Ngày 16/12/2026, nhóm lấy bản cơ sở dữ liệu lúc 11 giờ 07 và nén riêng năm thư mục nội dung. Bản này có trước khi thêm DCM Reading Guide và cập nhật DCM Credits 1.1.0. Hai tệp mới có trong Git.

## Vì sao cần hai nguồn

UpdraftPlus báo hoàn tất nhưng ZIP uploads chỉ có 6,23 KB trong khi thư mục gốc là 34,76 MB. Gói plugin thông thường cũng nhỏ hơn nhiều so với thư mục gốc. Bản thử dùng tệp SQL nén của UpdraftPlus và bản nén 121,2 MB do DirectAdmin tạo riêng từ languages, mu-plugins, plugins, themes và uploads. Không đặt bản nén bên trong public_html.

| Hạng mục | Kết quả kiểm tra ngoại tuyến |
|---|---|
| Tệp nội dung | Kiểm tra CRC và giải nén thành công 14.879 tệp trong thư mục tạm. Không thực thi các tệp PHP. |
| Cơ sở dữ liệu | Đọc 6.320 dòng từ 58 bảng. Nạp các giá trị vào SQLite trong bộ nhớ bằng truy vấn tham số, kiểm tra tính toàn vẹn đạt. |
| Danh mục | Có 24 sản phẩm đã đăng và đủ 20 bài theo danh sách URL. |
| Đơn hàng | Có 14 bản ghi đơn hàng và 42 dòng dữ liệu thành phần đơn. Không gửi thư hoặc thay đổi đơn. |
| Media | Khớp đủ 98 đường dẫn tệp đính kèm với nội dung ZIP. |
| Mã tùy chỉnh | Có tệp style.css của giao diện đang dùng, 5/5 tệp chính của plugin đang bật và 5 plugin bắt buộc tại thời điểm sao lưu. |
| Khóa WooCommerce | Bảng khóa API không có dòng dữ liệu sau thu hồi. |

## Giới hạn và cách diễn tập tiếp

Windows chặn thư viện máy chủ MariaDB theo chính sách kiểm tra chữ ký. SQLite chỉ được dùng để đọc lại giá trị và kiểm tra quan hệ. Các kiểu dữ liệu, chỉ mục và hành vi của MariaDB chưa được thử bằng WordPress. Chưa thể kết luận website khởi động được từ bản sao.

1. Dùng bản sao trên máy thử riêng, không dùng tên miền đang hoạt động. Chặn gửi thư, thanh toán và kết nối ra dịch vụ thật. Không cài lại plugin quản lý tệp đã cách ly.
2. Trên tài khoản Windows đã tạo bản sao, chạy Restore-DCM.ps1 để đối chiếu SHA-256. Chỉ thêm tham số -Extract khi đã có thư mục làm việc riêng. Tệp xuất ra sau giải mã cần được bảo vệ như dữ liệu gốc.
3. Cài lõi WordPress sạch, tạo cơ sở dữ liệu và thông tin kết nối riêng. Nhập database.sql.gz vào MariaDB thử nghiệm. Đặt năm thư mục trong content.zip dưới wp-content. Tạo wp-config.php mới và dùng URL thử. Không sao chép khóa xác thực cũ.
4. So khớp các số lượng trong bảng. Muốn dựng lại bản sau khi thêm mục lục, chép thêm dcm-reading-guide.php và cập nhật dcm-credits.php từ Git. Kiểm tra đăng nhập, trang Tin tức, ảnh, giỏ hàng, mã DCM5 và các phương thức thanh toán thử.
5. Dọn môi trường thử và tệp đã giải mã sau khi hoàn thành. Không chuyển cơ sở dữ liệu, tệp cấu hình, khóa hay thông tin người mua vào kho mã.

Bản mã hóa DPAPI phụ thuộc hồ sơ Windows đã tạo nó. Git và bản sao nội dung phục vụ hai mục đích khác nhau. Không dùng gói Git để khôi phục đơn hàng.

## Bản bổ sung mã tùy chỉnh ngày 16/12/2026

Bản sao gốc vẫn giữ nguyên. Thư mục 20261216-1107-plus-21b52d1 chứa bản sao cơ sở dữ liệu lúc 11 giờ 07 và gói nội dung đã ghép sáu plugin từ commit 21b52d1. Mã DCM File Policy trên hosting được giữ nguyên. Tổng cộng có 14.881 tệp, trong đó có 7 plugin bắt buộc. Khi dùng bản này, bỏ qua bước chép lại plugin từ Git nếu chỉ cần phiên bản 21b52d1.

Đã so SHA-256 của sáu tệp đã ghép với bản cục bộ. Sau đó đã giải mã kiểm tra lại cả hai gói bằng Restore-DCM.ps1 mà không xuất dữ liệu khách ra tệp. Đây là bản ghép để diễn tập. Các đơn hàng hoặc thiết lập thay đổi sau 11 giờ 07 không có trong cơ sở dữ liệu này.

## Bản diễn tập sau khi cập nhật ba plugin

Thư mục cục bộ `20261216-1107-plus-plugins` nằm trong DCM-Backups của tài khoản Windows đã tạo bản sao. Nó giữ dữ liệu lúc 11 giờ 07 và sáu plugin tùy chỉnh như bản bổ sung trên. Ba thư mục Rank Math, Site Kit và WP Mail SMTP được thay bằng mã đã tải lại từ hosting sau khi nâng cấp. Gói nội dung có 14.946 tệp. Toàn bộ 4.323 tệp thuộc ba plugin khớp SHA-256 của WordPress.org. Đã kiểm tra giải mã và SHA-256 của cả hai tệp bằng Restore-DCM.ps1.

Bản ghép không chứa thay đổi cơ sở dữ liệu sau 11 giờ 07. DirectAdmin còn có bản sao dữ liệu riêng lúc 13 giờ 04, ngay trước khi nâng cấp. Chưa thử khởi động WordPress với MariaDB từ các bản này. Khi phục hồi thực tế, chọn đúng cặp dữ liệu và mã cùng thời điểm để tránh mất đơn mới.

## Bản bổ sung sau khi kết nối Site Kit

Thư mục riêng `20261216-1107-plus-sitekit` kế thừa bản `20261216-1107-plus-plugins`, thay đúng tệp mu-plugins/dcm-analytics.php bằng bản 1.1.0. Đã kiểm tra SHA-256 của mã mới, kiểm tra lại 4.323 tệp của ba plugin và dùng Restore-DCM.ps1 xác nhận cả hai khối dữ liệu mã hóa. Tổng số tệp nội dung vẫn là 14.946.

Bản này sử dụng dữ liệu lúc 11 giờ 07, không lưu phiên cấp quyền Site Kit vừa hoàn thành. Khi phục hồi, kiểm tra lại ba dịch vụ trong quản trị trước khi dùng. Không khôi phục cơ sở dữ liệu cũ lên cửa hàng đang chạy để chỉ cập nhật một tệp mã.
