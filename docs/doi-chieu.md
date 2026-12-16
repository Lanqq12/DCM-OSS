# Đối chiếu bài thực hành ngày 16/12/2026

[Tiêu chí của giảng viên](https://docs.google.com/document/d/1lE_g0rQFqdlcMNwj2eJWfI4DDyoX18SG/edit) · [Website](https://danhherlitt.id.vn/)

| Mục | Kết quả đối chiếu | Việc còn lại |
|---|---|---|
| A1. Giao diện | Không tràn ngang ở 16 chiều rộng. Đã thử đóng ưu đãi và mở, đóng khung chat. | Thử thêm bằng điện thoại thật khi thuyết trình. |
| A2. Chức năng | 24 sản phẩm, giỏ hàng, COD, phiếu mô phỏng, DCM5, tìm kiếm tin, bài liên quan, biểu mẫu liên hệ và liên kết Zalo, Facebook. | Lần này dừng trước khi đặt đơn và gửi biểu mẫu. |
| A3. Nội dung | 20 bài có mô tả, một H1, H2, URL chuẩn, ảnh có ALT và ghi công. 20 URL có trong sitemap bài viết. Search Console báo 0/20 bài được lập chỉ mục khi kiểm tra ngày 16/12. | Kiểm tra lại sau khi Google thu thập dữ liệu. Rà nội dung kỹ thuật trước khi nộp. |
| A4. Tùy biến | Kho chứa bốn plugin DCM. Trang nguồn đã hiện danh sách, phiên bản CSS đổi theo tệp. GA4 đã liên kết với Search Console và ghi nhận hai lượt xem thử. | Theo dõi số liệu sau khi Google xử lý. |
| B5. Tên miền | HTTP chuyển hướng 301 sang HTTPS. Trang đích tên miền chính trả 200. | Duy trì gia hạn chứng chỉ. |
| B6. Git | Kho cục bộ có README, LICENSE, .gitignore và mã kiểm thử. | Chưa có link GitHub được xác nhận. Cần đóng góp thật của từng người qua nhiều tuần. |
| B7. Giấy phép | Có bảng nguồn cho bài viết, sản phẩm và danh sách phần mềm. | 20 ảnh danh mục chưa rõ quyền dùng lại. Giao diện thiếu thông tin giấy phép chính thức. |
| B8. Bảo mật | Có giới hạn 5 lần sai trong 15 phút, HTTPS và bản sao tệp. Thử logic đăng nhập bằng mô phỏng. | Kiểm tra bản sao CSDL, khôi phục toàn site trên bản thử riêng, đối chiếu phiên bản cập nhật. |
| B9. Tốc độ | PageSpeed điện thoại 98/100, máy tính 99/100. Có robots.txt và sitemap. | Kết quả là một lần đo, sẽ thay đổi theo điều kiện. |
| C10. AI | Có 5 tình huống kèm cách kiểm tra và sửa. | Mỗi cá nhân ghi lại tối thiểu 3 lần mình thực sự sử dụng AI. |
| C11. Vấn đáp | Có bài trình bày và hướng dẫn 5 vai trò. | Điền họ tên, lớp và MSSV thật, tự giải thích phần phụ trách. |
| C12. Thao tác | Có bài thực hành WordPress, WooCommerce và Git. | Mỗi thành viên luyện thao tác trong 10 phút và kiểm tra kết quả. |

Không tính điểm cộng cho chat hỗ trợ khi chưa có bằng chứng tích hợp AI. Chưa xác nhận có pull request cho dự án bên ngoài.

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

Các hàm PHP được chạy riêng bằng PHP WebAssembly với hàm WordPress giả lập. Bảy tình huống đăng nhập, bảy tình huống ghi nguồn, sáu tình huống phiên bản CSS và mười tình huống thống kê đều đạt. Mỗi tệp thử cũng hỗ trợ PHP CLI. Kết quả này chỉ kiểm tra logic cô lập.

## Kiểm tra Google ngày 16/12/2026

Đã kiểm tra từng URL trong [bảng 20 bài](../kiem-tra-20-bai.csv) trên thuộc tính HTTPS của cửa hàng. Cả 20 bài trả HTTP 200, có URL chuẩn khớp và nằm trong [sitemap bài viết](https://danhherlitt.id.vn/post-sitemap.xml). Tại thời điểm kiểm tra, Google chưa biết 20 URL này.

Google đã tiếp nhận [sitemap tổng](https://danhherlitt.id.vn/sitemap_index.xml) và sitemap bài viết. Báo cáo ghi nhận 68 URL trong sơ đồ tổng và 22 URL trong sơ đồ bài viết, các nhóm này có thể trùng nhau. Google đã nhận yêu cầu lập chỉ mục riêng cho bài hướng dẫn mua và theo dõi đơn. Khi kiểm tra lại, dùng công cụ Kiểm tra URL trong Search Console và ghi ngày của kết quả mới.

GA4 đã liên kết với Search Console. Trong báo cáo thời gian thực, một trình duyệt khách đồng ý thống kê đã tạo hai lượt xem, gồm trang chủ và bài về RAM. Người dùng có thể thay đổi lựa chọn trên [trang bảo mật](https://danhherlitt.id.vn/chinh-sach-bao-mat/). Lần thử này không đo giao dịch mua.
