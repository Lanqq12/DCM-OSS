# Đẳng Cấp Mobile • Phần mềm mã nguồn mở

[Cửa hàng thực hành](https://danhherlitt.id.vn/) của nhóm 5 sinh viên dùng WordPress và WooCommerce. Trang mô phỏng việc mua hàng, không thu tiền hoặc giao hàng thật.

## Xem nhanh

- [Trạng thái Google của 20 bài](google-20-bai-16-12.csv) và [nguồn nội dung theo từng bài](nguon-noi-dung-20-bai.csv)

- [Mục lục trực tiếp trên DCM Magazine](https://danhherlitt.id.vn/tin-tuc-cong-nghe/#dcm-reading)
- [Kết quả thử phục hồi dữ liệu](docs/khoi-phuc.md)
- [Phiên bản và tính toàn vẹn của 8 plugin](docs/plugin.md)
- [Bảng 12 tiêu chí và các phần cần xác minh](docs/doi-chieu.md)
- [Phân công, câu hỏi và cách thực hành trong wp-admin](docs/thuc-hanh.md)
- [Nhật ký dùng AI của nhóm](docs/nhat-ky-ai.md)
- [Danh sách thành phần và giấy phép](docs/giay-phep.md)
- [20 bài viết](kiem-tra-20-bai.csv) và [nguồn ảnh 24 sản phẩm](nguon-anh-san-pham.csv)

## Mã trong kho

| Tệp | Chức năng |
|---|---|
| [dcm-login-limit.php](mu-plugins/dcm-login-limit.php) | Dùng bộ lọc authenticate. Tạm chặn lần tiếp theo sau 5 lần sai trong 15 phút theo cặp tài khoản và IP. Tên đăng nhập và email của cùng người dùng dùng chung ID. |
| [dcm-credits.php](mu-plugins/dcm-credits.php) | Bổ sung danh sách giấy phép vào nội dung chính của trang nguon-tu-lieu. Không chèn lặp. |
| [dcm-style-version.php](mu-plugins/dcm-style-version.php) | Đổi phiên bản URL của dcm-design.css theo thời gian sửa để trình duyệt nhận bản cập nhật. |
| [dcm-analytics.php](mu-plugins/dcm-analytics.php) | Chỉ nạp Google Analytics 4 khi khách đồng ý ở trang công khai. Có thể thay đổi lựa chọn trong chính sách bảo mật. Bản 1.1.0 giữ Site Kit ở chế độ báo cáo và ngăn chèn thêm thẻ hoặc tự bật đo chuyển đổi. |
| [dcm-reading-guide.php](mu-plugins/dcm-reading-guide.php) | Nhóm 20 bài thành bốn chủ đề. Bản 1.2.0 dùng liên kết chuẩn, ghi tên nguồn kỹ thuật và giải thích hai lựa chọn thanh toán thử. Xem tình trạng triển khai trong bảng đối chiếu. |
| [dcm-gemini-demo.php](mu-plugins/dcm-gemini-demo.php) | Khách tự gõ câu hỏi ngay trong hộp chat. Tra cứu tại DCM hoặc chọn Gemini khi đủ 18 tuổi ở Việt Nam và đồng ý gửi câu hỏi. [Cách trình diễn](docs/gemini.md) |
| [mobile-dock.css](theme/mobile-dock.css) | Gộp ưu đãi và nút liên hệ ở cạnh dưới trang chủ trên điện thoại. Chỉnh bố cục menu và banner trên màn hình hẹp. |
| [dcm-orders.php](examples/dcm-orders.php) | Trích mã WooCommerce từ giao diện DCM 3.27.1 để học cách xử lý trạng thái, thanh toán thử và email. Phụ thuộc dcm_feature_url của giao diện. Không cài riêng hay nạp lần thứ hai. |

Kho chỉ chứa phần mã tùy chỉnh được chọn để trình bày. Dữ liệu WordPress, đơn hàng, giao diện đầy đủ, media và thông tin truy cập lưu riêng. Bản sao Git chỉ khôi phục các tệp trong kho.

## Thử trên máy cá nhân

Các bài thử PHP độc lập dùng hàm mô phỏng WordPress. Chạy từ thư mục gốc với PHP CLI 8.x và Python 3.10 trở lên. Không cần cài thư viện Python bên ngoài.

```sh
php tests/login-limit.php
php tests/credits.php
php tests/style-version.php
php tests/analytics.php
php tests/reading-guide.php
php tests/gemini-demo.php
node tests/consent.cjs
python -X utf8 tests/analytics-live.py
python -X utf8 tests/reading-live.py --direct
python -X utf8 tests/review-git.py
python -X utf8 tests/check.py
python -X utf8 tests/check.py --live
```

Bài thử `reading-live.py` cần Internet và chỉ đọc trang công khai. Tùy chọn `--direct` kiểm tra mỗi bài có liên kết thẳng đến bài khác và phát hiện URL ngắn còn sót. Xem [bảng đối chiếu 20 bài](kiem-tra-lien-ket-20-bai.csv). Bài thử kiểm tra đủ 20 liên kết, tiêu đề, URL chuẩn, chỉ thị lập chỉ mục, mã xin phép thống kê và cách ẩn mục lục khi lọc tin. Plugin Reading Guide dùng hàm dcm_magazine_entries của giao diện DCM, không hiện mục lục nếu thiếu hàm này.

Chạy review-git.py trong bản sao Git có thư mục .git. Tệp ZIP mã nguồn không có lịch sử. Bài thử Node.js dùng mô hình trình duyệt cục bộ, không gửi dữ liệu. Bài thử analytics-live.py đối chiếu HTML của 10 đường dẫn với mã xin phép trong kho. Khi giỏ trống, WooCommerce chuyển thanh toán về giỏ hàng. Xem [kết quả với giỏ có hàng](docs/doi-chieu.md#site-kit-và-quyền-riêng-tư).

Lệnh cuối đọc trang công khai, chuyển hướng HTTPS, sitemap, liên kết mạng xã hội, số sản phẩm và phần ghi nguồn. Bài thử đọc dữ liệu SEO trong CSV và đối chiếu 20 URL với sitemap. Lệnh không đăng nhập, không đặt đơn, không gửi biểu mẫu. Khi thay đổi số sản phẩm hoặc bài viết, cập nhật bộ dữ liệu trước khi chạy lại.

## Thử giỏ hàng riêng

Chạy `python -X utf8 tests/cart-live.py --guest-cart` để tạo giỏ khách tạm, thêm DM-024, đổi số lượng lên hai, áp DCM5, kiểm tra hai phương thức mô phỏng và dọn giỏ. Lệnh cần kết nối Internet và chỉ thao tác trên giỏ riêng do lần chạy đó tạo. Không gửi biểu mẫu đặt hàng.

## Cài trên môi trường thử

1. Dùng WordPress thử nghiệm, tạo bản sao tệp và cơ sở dữ liệu trước khi đổi mã. Kiểm tra plugin trùng tên trong wp-content/mu-plugins.
2. Chép trực tiếp các tệp PHP cần thử từ mu-plugins vào wp-content/mu-plugins. WordPress tự nạp chúng. Kiểm tra trong **Plugin → Plugin bắt buộc**. Không tải nguyên ZIP kho qua chức năng cài plugin.
3. Tạo trang có đường dẫn nguon-tu-lieu để thử DCM Credits. Để thử phần trình bày, dùng giao diện DCM có đăng ký dcm-design, thêm nội dung theme/mobile-dock.css đúng một lần vào cuối dcm-design.css. Bản công khai ngày 15/12 đã có thay đổi này.
4. Kiểm tra với tài khoản thử trên bản sao. Plugin giới hạn đăng nhập bỏ qua REST và XML-RPC. Mã dùng REMOTE_ADDR nên cần kiểm tra địa chỉ gốc nếu dùng proxy. Không thử liên tiếp trên tài khoản quản trị thật.
5. Trước khi thử DCM Analytics ở nơi khác, thay mã đo lường trong plugin bằng mã của luồng thử riêng. Kiểm tra lựa chọn đồng ý và từ chối trong cửa sổ khách. Tránh cài thêm một thẻ khác cho cùng luồng.
6. Để hoàn tác, phục hồi CSS gốc và chuyển đúng tệp mu-plugin vừa thử ra ngoài thư mục web. Kiểm tra trang chủ, trang đăng nhập và giao diện mua hàng.

## Sao lưu và kiểm tra khôi phục

Từ kho Git có thể tạo bản sao và khôi phục vào thư mục trống riêng.

```sh
git bundle create ../DCM-OSS.bundle --all
git bundle verify ../DCM-OSS.bundle
git clone ../DCM-OSS.bundle ../DCM-restore
git -C ../DCM-restore fsck --full
git -C ../DCM-restore rev-parse HEAD
git rev-parse HEAD
```

Hai mã HEAD phải giống nhau. Chạy lại bộ thử trong bản khôi phục. Với website đầy đủ, cần thêm cơ sở dữ liệu và các tệp giao diện, plugin, uploads cùng thời điểm. Thử trên máy chủ cách ly, chặn gửi thư ra ngoài và thanh toán thật. Không phục hồi tệp nghi nhiễm hoặc plugin quản lý tệp đã cách ly. Đối chiếu số sản phẩm, bài viết, đơn, tồn kho, tài khoản và đường dẫn trước khi chuyển sang sử dụng.

## Làm việc nhóm

Tạo nhánh riêng, xem git diff và chỉ đưa tệp cần thiết vào commit. Kiểm tra thay đổi trước khi chia sẻ kho. Không đưa mật khẩu, dữ liệu khách, wp-config.php hoặc tệp sao lưu vào Git. Mỗi người tự ghi nhận thay đổi thật bằng tài khoản của mình. Kho ban đầu lưu cục bộ.

Mã plugin DCM trong kho theo [GPL phiên bản 2 trở lên](LICENSE). Điều kiện của các tài nguyên khác nằm trong [bảng giấy phép](docs/giay-phep.md).
