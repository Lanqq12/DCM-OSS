# Thực hành WordPress trong 10 phút

Mỗi người có 2 phút xác định đúng mục, 5 phút thao tác và 3 phút kiểm tra, giải thích, hoàn tác nếu cần. Đây là phần phân công luyện tập. Chỉ ghi tên thành viên sau khi nhóm xác nhận.

## 1. Trưởng nhóm • Giao diện và triển khai

Mở **Giao diện → Tùy biến → Màu cửa hàng DCM**. Ghi lại màu hiện tại. Chọn màu khác, xem trước trên máy tính và điện thoại. Kiểm tra thanh menu, nút giỏ hàng và độ tương phản. Khi chỉ luyện tập, thoát mà không xuất bản.

**Nếu cô hỏi vì sao sửa CSS chưa thấy thay đổi**, giải thích trình duyệt có thể dùng lại tệp cũ theo URL. Trong `dcm-style-version.php`, WordPress gọi bộ lọc `style_loader_src`. Plugin chỉ đổi tham số phiên bản khi đúng tên, đúng đường dẫn và tệp đọc được. DNS giúp tìm máy chủ của tên miền. HTTPS bảo vệ dữ liệu khi truyền.

## 2. Trang nội dung và tài khoản

Vào **Trang → Tất cả các trang → Giới thiệu**. Nếu trang lấy nội dung từ mẫu giao diện, chọn một trang nháp để thực hành. Sửa một đoạn, chèn liên kết nội bộ tới Liên hệ rồi chọn Xem trước. Kiểm tra đường dẫn và bố cục trên điện thoại.

Vào **WooCommerce → Cài đặt → Nâng cao** để chỉ ra trang Tài khoản. Mở trang bằng cửa sổ riêng tư để xem giao diện khách. Tài khoản đã đăng nhập có lịch sử đơn riêng do WooCommerce kiểm tra người dùng hiện tại. Không trình chiếu thông tin cá nhân của khách.

## 3. Đơn hàng, mã giảm giá và email

Mở **Tiếp thị → Mã ưu đãi → DCM5** và kiểm tra loại giảm theo phần trăm. Trong cửa hàng, cho một món 549.000 đồng vào giỏ rồi áp mã. Kết quả đúng là giảm 27.450 đồng, còn 521.550 đồng trước phí vận chuyển. Xóa món sau khi thử.

Trong **WooCommerce → Cài đặt → Thanh toán**, chỉ ra COD và Phiếu thanh toán mô phỏng. Vào **Cài đặt → Email** để phân biệt thư đơn mới cho quản trị viên với thư chờ xác nhận cho người mua. Đổi trạng thái đơn có thể gửi thư và cập nhật kho. Chỉ thực hành trên đơn thử được cho phép.

## 4. Sản phẩm và tồn kho

Vào **Sản phẩm → Thêm sản phẩm mới**. Chọn sản phẩm đơn giản. Nhập tên có dung lượng, danh mục, mô tả và giá gốc cao hơn giá ưu đãi. Trong **Dữ liệu sản phẩm → Kiểm kê**, nhập SKU chưa dùng, bật quản lý kho và đặt số lượng. Chọn ảnh có giấy phép, điền ALT rồi lưu nháp và xem trước.

**SKU khác tên như thế nào?** SKU dùng để nhận diện một mặt hàng hoặc biến thể cụ thể trong kho. Hai phiên bản có thể chung tên máy nhưng khác dung lượng và SKU. Kiểm tra giá ưu đãi, số lượng và tình trạng còn hàng trước khi xuất bản.

## 5. Tin tức và SEO

Vào **Bài viết → Tất cả bài viết** và tìm “RAM điện thoại bao nhiêu là đủ?”. Trong Rank Math, mở phần chỉnh sửa đoạn trích. Soạn mô tả đúng nội dung, soát các tiêu đề H2, văn bản thay thế cho ảnh và liên kết tới bài cùng chủ đề. Nếu chưa muốn thay đổi bài đã đăng, chỉ sử dụng bản xem trước.

Mở sitemap bài viết, tìm đúng URL chuẩn rồi đối chiếu trong **Search Console → Kiểm tra URL**. robots.txt hướng dẫn trình thu thập dữ liệu, sitemap liệt kê các URL nên tìm đến, còn Search Console cho biết kết quả lập chỉ mục mà Google ghi nhận.

## Bài Git chung

Tạo nhánh riêng trong bản sao cục bộ, thay đúng một nội dung mình phụ trách và giải thích thay đổi. Ví dụ dưới đây dùng bài thực hành của thành viên 5.

```sh
git switch -c tv5/kiem-tra-seo
git status --short
git diff -- kiem-tra-20-bai.csv
git add -- kiem-tra-20-bai.csv
git diff --cached --check
git diff --cached
git commit -m "Đối chiếu URL bài viết với Search Console"
git log -1 --oneline
```

Chỉ commit sau khi đã đối chiếu và có thay đổi thật. Mỗi thành viên dùng danh tính Git của mình. Không tải bản sao hosting, dữ liệu khách, tệp cấu hình hoặc khóa API lên GitHub. Khi máy chủ chặn sửa mã trong wp-admin, thực hành sửa plugin trên máy cục bộ và dùng quy trình triển khai được cấp phép.
