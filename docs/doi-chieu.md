# Đối chiếu bài thực hành ngày 16/12/2026

[Tiêu chí của giảng viên](https://docs.google.com/document/d/1lE_g0rQFqdlcMNwj2eJWfI4DDyoX18SG/edit) · [Website](https://danhherlitt.id.vn/)

| Mục | Kết quả đối chiếu | Việc còn lại |
|---|---|---|
| A1. Giao diện | Không tràn ngang ở 16 chiều rộng. Đã thử đóng ưu đãi và mở, đóng khung chat. | Thử thêm bằng điện thoại thật khi thuyết trình. |
| A2. Chức năng | 24 sản phẩm, giỏ hàng, COD, phiếu mô phỏng, DCM5, tìm kiếm tin, bài liên quan, biểu mẫu liên hệ và liên kết Zalo, Facebook. | Lần này dừng trước khi đặt đơn và gửi biểu mẫu. |
| A3. Nội dung | 20 bài có mô tả, một H1, H2, URL chuẩn, ảnh có ALT và ghi công. 20 URL có trong sitemap bài viết. Search Console đã phát hiện 20/20 bài. Số bài được lập chỉ mục là 0/20 khi kiểm tra chiều 16/12. | Kiểm tra lại sau khi Google thu thập dữ liệu. Rà nội dung kỹ thuật trước khi nộp. |
| A4. Tùy biến | Kho chứa sáu plugin DCM. Mục lục có 20 liên kết, chia bốn chủ đề. Trang nguồn đã hiện danh sách, phiên bản CSS đổi theo tệp. GA4 đã liên kết với Search Console và ghi nhận hai lượt xem thử. | [Site Kit](plugin.md) đã kết nối ba dịch vụ. Kiểm tra lại lựa chọn thống kê khi nâng cấp. |
| B5. Tên miền | HTTP chuyển hướng 301 sang HTTPS. Trang đích tên miền chính trả 200. | Duy trì gia hạn chứng chỉ. |
| B6. Git | Kho cục bộ có README, LICENSE, .gitignore và mã kiểm thử. | Kho hiện chỉ có một địa chỉ tác giả trong hai ngày 15 và 16/12. Chưa có GitHub hoặc lịch sử đóng góp của đủ 5 người qua nhiều tuần. |
| B7. Giấy phép | Có bảng nguồn cho bài viết, sản phẩm và danh sách phần mềm. | 20 ảnh danh mục chưa rõ quyền dùng lại. Giao diện thiếu thông tin giấy phép chính thức. |
| B8. Bảo mật | Đã thử logic giới hạn đăng nhập, thu hồi hai khóa cũ và [đọc lại 58 bảng cùng 14.879 tệp](khoi-phuc.md). Đã đối chiếu [11.582 tệp của 8 plugin](plugin.md) trước cập nhật. WordPress báo lõi 7.2 là bản mới nhất khi kiểm tra. Đã cập nhật Rank Math, Site Kit và WP Mail SMTP, kiểm tra lại cả ba phiên bản trong wp-admin. | Còn khởi chạy bản thử với MariaDB. Chưa kiểm chứng độ mạnh mật khẩu. |
| B9. Tốc độ | PageSpeed điện thoại 98/100, máy tính 99/100. Có robots.txt và sitemap. | Kết quả là một lần đo, sẽ thay đổi theo điều kiện. |
| C10. AI | Có 10 tình huống kèm cách kiểm tra và sửa. | Mỗi cá nhân ghi lại tối thiểu 3 lần mình thực sự sử dụng AI. |
| C11. Vấn đáp | Đã soạn 10 trang trình chiếu với bảng phân công 5 vai trò và ghi chú thuyết trình. | Điền họ tên, lớp và MSSV thật, tự giải thích phần phụ trách. |
| C12. Thao tác | Có bài thực hành WordPress, WooCommerce và Git. | Mỗi thành viên luyện thao tác trong 10 phút và kiểm tra kết quả. |

Đã thử [tư vấn Gemini trực tiếp](gemini.md) qua luồng khách chưa đăng nhập và kiểm tra khung chat trên máy tính, điện thoại. Giảng viên quyết định điểm cộng. Chưa xác nhận có pull request cho dự án bên ngoài.

## Kết quả đo trang chủ

Google PageSpeed Insights đo ngày 15/12/2026 lúc 23 giờ 09 theo giờ Việt Nam sau bản sửa giao diện. [Điện thoại](https://pagespeed.web.dev/analysis/https-danhherlitt-id-vn/5bjhzvn5n961s1sokpm8tb?form_factor=mobile) đạt 98 điểm hiệu năng, 100 điểm khả năng tiếp cận, 100 điểm thực hành tốt và 100 điểm SEO. FCP 1,4 giây, LCP 1,7 giây, TBT 0 ms và CLS 0. [Máy tính](https://pagespeed.web.dev/analysis/https-danhherlitt-id-vn/5bjhzvn5n961s1sokpm8tb?form_factor=desktop) đạt 99 điểm hiệu năng. Đây là phép đo mô phỏng. Google chưa có dữ liệu người dùng thực cho lần đo này.

Lighthouse cục bộ trước bản sửa ghi nhận 65 điểm hiệu năng, 100 điểm khả năng tiếp cận và 100 điểm SEO. Hai môi trường chạy khác nhau nên không thể quy chênh lệch điểm cho CSS.

| Chiều rộng cửa sổ đã thử, tính bằng px | Số sản phẩm ở hàng đầu | Tràn ngang toàn trang |
|---|---|---|
| 320, 355, 375, 390, 600, 601 | 2 | 0 px |
| 690, 720, 768, 820 | 3 | 0 px |
| 920 | 4 | 0 px |
| 1024, 1180, 1280, 1440, 1720 | 6 | 0 px |

Menu hẹp vẫn cuộn ngang trong phạm vi thanh điều hướng. Trang chủ dùng một hàng liên hệ ở cạnh dưới khi màn hình rộng tối đa 600 px.

## Thử giỏ hàng và mã ưu đãi

Tạo giỏ khách tạm thời, thêm một sản phẩm giá 549.000 đồng. WooCommerce trả về hai lựa chọn cod và cheque. Mã DCM5 giảm 27.450 đồng, còn 521.550 đồng trước phí vận chuyển. Sau khi xóa, số món trong giỏ bằng 0. Không tạo đơn trong lần thử này.

## Thử mã tùy chỉnh

Các hàm PHP được chạy riêng bằng PHP WebAssembly với hàm WordPress giả lập. Bảy tình huống đăng nhập, bảy tình huống ghi nguồn, sáu tình huống phiên bản CSS, 16 tình huống thống kê và mười tình huống mục lục đều đạt. Thêm 31 tình huống Gemini, tổng cộng 77 tình huống. Mỗi tệp thử cũng hỗ trợ PHP CLI. Kết quả này chỉ kiểm tra logic cô lập.

## Kiểm tra Google ngày 16/12/2026

Đã kiểm tra từng URL trong [bảng 20 bài](../kiem-tra-20-bai.csv) trên thuộc tính HTTPS của cửa hàng. Cả 20 bài trả HTTP 200, có URL chuẩn khớp và nằm trong [sitemap bài viết](https://danhherlitt.id.vn/post-sitemap.xml). Ở lượt kiểm tra đầu tiên, Google chưa nhận diện 20 URL. Khi kiểm tra lại từng URL chiều 16/12, cả 20 bài đều chuyển sang trạng thái “Đã phát hiện thấy – hiện chưa được lập chỉ mục”. Google đã nhận yêu cầu đưa ba bài [điện thoại dưới 5 triệu](https://danhherlitt.id.vn/2026/12/02/dien-thoai-duoi-5-trieu/), [bảo mật điện thoại](https://danhherlitt.id.vn/2026/12/02/bao-mat-dien-thoai/) và [phụ kiện cần thiết](https://danhherlitt.id.vn/2026/12/02/phu-kien-dien-thoai-can-thiet/) vào hàng đợi ưu tiên. Hàng đợi này không bảo đảm bài sẽ xuất hiện trên kết quả tìm kiếm.

Google đã tiếp nhận [sitemap tổng](https://danhherlitt.id.vn/sitemap_index.xml) và sitemap bài viết. Báo cáo ghi nhận 68 URL trong sơ đồ tổng và 22 URL trong sơ đồ bài viết, các nhóm này có thể trùng nhau. Google đã nhận yêu cầu lập chỉ mục riêng cho bài hướng dẫn mua và theo dõi đơn. Khi kiểm tra lại, dùng công cụ Kiểm tra URL trong Search Console và ghi ngày của kết quả mới.

GA4 đã liên kết với Search Console. Trong báo cáo thời gian thực, một trình duyệt khách đồng ý thống kê đã tạo hai lượt xem, gồm trang chủ và bài về RAM. Người dùng có thể thay đổi lựa chọn trên [trang bảo mật](https://danhherlitt.id.vn/chinh-sach-bao-mat/). Lần thử này không đo giao dịch mua.

## Mục lục và lần gửi Google bổ sung

Trang [Tin tức](https://danhherlitt.id.vn/tin-tuc-cong-nghe/#dcm-reading) có 20 liên kết khác nhau. Thử ở 320, 390, 760, 768, 1024 và 1440 px không phát hiện tràn ngang. Mục lục chuyển từ một cột sang hai cột trên 760 px. Đã mở bài về RAM từ mục lục và kiểm tra phần liên quan. Công cụ kiểm tra công khai xác nhận 20 URL trả HTTP 200, có một H1, URL chuẩn trùng khớp và không có chỉ thị noindex.

Ngày 16/12/2026, Search Console xác nhận đưa trang Tin tức vào hàng đợi ưu tiên thu thập dữ liệu. Việc này giúp Google tiếp cận các liên kết. Chỉ cập nhật kết quả lập chỉ mục từng bài sau khi kiểm tra lại chính URL đó.

## Kiểm tra lại sau khi cập nhật plugin

Ngày 16/12, trang chủ trả HTTP 200, danh mục công khai có 24 sản phẩm. Mã DCM5 giảm 27.450 đồng trên giỏ khách 549.000 đồng. Giỏ còn 521.550 đồng, hiển thị cả COD và phiếu mô phỏng. Đã bỏ sản phẩm thử và kiểm tra giỏ trống. Thao tác với giỏ không phát sinh đơn hay thư báo đơn. Đã gửi riêng một thư thử bằng WP Mail SMTP.

Trước khi kết nối Site Kit, cả 71 phép thử logic đều đạt. Trong phiên khách, DCM từ chối gửi câu hỏi cho Gemini khi thiếu xác nhận và từ chối câu có email mẫu. Tra cứu tại cửa hàng trả về ba mẫu còn hàng dưới 5 triệu. Lần kiểm tra này không gửi câu hỏi mới đến Google.

Search Console ghi nhận hai sitemap đã được đọc thành công ngày 16/12. Báo cáo Trang cập nhật đến 11/12 chỉ liệt kê trang chủ trong phần đã lập chỉ mục. Mục /sitemap.xml gửi ngày 09/12 báo không thể tìm nạp, khác với hai sơ đồ đang dùng. Không cộng các URL của các sơ đồ và không dùng báo cáo cũ để thay thế kết quả từng bài.

## Site Kit và quyền riêng tư

Ngày 16/12/2026, [Site Kit trong WordPress](https://danhherlitt.id.vn/wp-admin/admin.php?page=googlesitekit-settings) hiển thị ba dịch vụ đã kết nối. Search Console dùng thuộc tính HTTPS của DCM. Analytics dùng luồng GA4 hiện có. PageSpeed Insights cung cấp báo cáo tốc độ. Hai lượt xem thử đã ghi nhận ở trên thuộc lần thử GA4 trước khi hoàn tất Site Kit.

| Phạm vi | Sau khi kết nối |
|---|---|
| Trang chủ, cửa hàng, tin tức và iPhone 16 | Mỗi trang chứa đúng một đoạn mã xin phép, khớp mã nguồn cục bộ. HTML không chèn trực tiếp thư viện Google Analytics. |
| Chính sách bảo mật | Khách có thể đổi lựa chọn. Trang này không gửi lượt xem qua thẻ DCM. |
| Tài khoản, liên hệ, giỏ hàng, tra cứu đơn | Không có mã GA4 hay thư viện đo lường trong HTML trả về. |
| Thanh toán | Với giỏ trống, WooCommerce chuyển về giỏ. Khi thêm một sản phẩm thử, trang thanh toán trả HTTP 200, có trường thanh toán, hỗ trợ COD và phiếu mô phỏng, không có thẻ GA4. Đã xóa sản phẩm thử, giỏ còn 0 món. |
| Kiểm thử cục bộ | 82 phép thử PHP đạt. Bài thử Node.js kiểm tra từ chối, thu hồi, trình duyệt chặn lưu lựa chọn, chống nạp trùng và bỏ tham số trên URL. |

Bài thử HTML không đo lượt xem trên máy chủ Google. Để trình bày, mở cửa sổ khách, đồng ý thống kê và xem báo cáo Thời gian thực trong Analytics. Người đang đăng nhập WordPress được loại khỏi thống kê.

## Rà soát sau khi kết nối dịch vụ

- **Email.** Resend ghi nhận Delivered cho đúng thư thử từ WP Mail SMTP và xác minh tên miền gửi. Chưa xác định vị trí thư trong Gmail. Không có đơn mới phát sinh trong lần thử này.
- **Trước khi sửa liên kết.** Đọc phần nội dung chính của 20 bài, tìm thấy 50 địa chỉ nội bộ khác nhau không kèm truy vấn. Trong đó 31 địa chỉ trả về 200 trực tiếp. 19 địa chỉ còn lại chuyển hướng 301 một lần đến đúng URL bài đã kiểm tra. Tổng cộng có 20 liên kết qua chuyển hướng trong 20 bài.
- **Sau khi triển khai ngày 16/12/2026.** DirectAdmin đã sao lưu tệp cũ ngoài thư mục công khai. DCM Reading Guide 1.1.0 thay đường dẫn khi WordPress hiển thị bài và giữ nguyên nội dung trong cơ sở dữ liệu. [Kết quả từng bài](../kiem-tra-lien-ket-20-bai.csv) ghi nhận 20 liên kết trỏ thẳng tới đúng 19 URL đích. Cả 20 bài mở trực tiếp với HTTP 200, có một H1, URL chuẩn khớp và có mặt trong sitemap. Không bài nào có chỉ thị noindex. Các phép thử này không xác nhận Google đã lập chỉ mục. Chạy lại bằng `python -X utf8 tests/reading-live.py --direct`.
- **Kiểm tra Git.** Chạy `python tests/review-git.py` trong bản sao Git có lịch sử. Công cụ kiểm tra đường dẫn và một số mẫu nhận dạng khóa, tệp cấu hình, bản xuất SQL và địa chỉ hộp thư trong các tệp đã commit. Không in giá trị khớp. Kết quả không thay thế việc đọc từng thay đổi trước khi chia sẻ kho. Công cụ không rà thông tin tác giả nằm trong siêu dữ liệu commit.
