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

## Bài thực hành với mục lục mới

Thành viên phụ trách Tin tức có thể mở `mu-plugins/dcm-reading-guide.php`, tìm `dcm16_reading_groups()` và đổi thứ tự hai tên đường dẫn trong cùng chủ đề trên một nhánh Git riêng. Khi trình bày, chỉ ra cách mảng tên đường dẫn quyết định thứ tự hiển thị, còn WordPress cung cấp tiêu đề và URL qua `get_the_title()` và `get_permalink()`.

1. Trong hai phút đầu, mở trang Tin tức, chọn chủ đề cần đổi và ghi lại thứ tự.
2. Trong năm phút tiếp theo, chỉnh mảng trong bản cục bộ. Chạy `php tests/reading-guide.php`. Kiểm tra đủ 20 mục và không xuất hiện bài nháp.
3. Trong ba phút cuối, xem `git diff`, xác nhận chỉ thay đổi thứ tự, rồi commit vào nhánh cá nhân nếu đó là thay đổi được giao. Lệnh `python tests/reading-live.py` kiểm tra bản công khai, không đo bản cục bộ chưa triển khai.

**Vì sao lọc theo chủ đề thì không thấy mục lục?** Hàm trả ngay nội dung gốc khi người đọc tìm kiếm, lọc chủ đề hoặc sang trang sau. Nhờ đó 20 liên kết không lấn át kết quả người đọc đang tìm.

**Vì sao phải dùng esc_html và esc_url?** Tiêu đề là văn bản và liên kết nằm trong thuộc tính HTML. Hai hàm xử lý đúng ngữ cảnh hiển thị của từng giá trị.

## Nhật ký cá nhân

Mỗi thành viên tạo một tệp riêng và ghi ba việc mình thực sự đã làm. Ghi rõ ngày, câu hỏi, điều câu trả lời còn thiếu, cách kiểm tra và thay đổi cuối cùng. Có thể dùng một dòng cho mỗi lần.

| Ngày | Câu hỏi đã đặt | Điều cần kiểm tra | Cách kiểm tra và kết quả | Thay đổi do mình thực hiện |
|---|---|---|---|---|
| | | | | |
| | | | | |
| | | | | |

## Trình diễn phần AI cho giảng viên

Mở [hướng dẫn Gemini](gemini.md). Hãy tự giải thích khi nào câu hỏi trong cửa sổ ẩn danh được gửi tới Google, vì sao khóa được giữ ở máy chủ và vì sao phải kiểm tra lại giá trước khi giới thiệu sản phẩm.

## Câu hỏi lý thuyết cho từng phần

1. **Trưởng nhóm. Vì sao sửa CSS rồi mà giao diện vẫn cũ?** Trình duyệt có thể tái sử dụng phản hồi theo URL. Plugin lấy thời điểm sửa tệp làm tham số phiên bản để URL thay đổi khi CSS đổi. Nếu tệp không đọc được, hàm giữ URL cũ.
2. **Nội dung và tài khoản. Ẩn nút xem đơn có đủ để giữ riêng tư?** Máy chủ còn phải kiểm tra tài khoản có quyền xem đúng đơn. Với tra cứu của khách, thử bằng dữ liệu mô phỏng và xác nhận hệ thống không trả đơn khi nhập sai thông tin.
3. **Đơn hàng. Vì sao quản trị viên nhận email có địa chỉ khách bên trong?** WooCommerce gửi hai loại thư riêng. Mục Đến xác định người nhận thư. Mục Trả lời trong thư của quản trị viên có thể là địa chỉ khách. Trên Resend cần tìm đúng người nhận và tiêu đề của từng thư.
4. **Sản phẩm. Có thể dùng mọi ảnh nếu đã ghi nguồn?** Tác giả và đường dẫn giải thích xuất xứ. Điều khoản sử dụng mới cho biết có được đăng lại, sửa ảnh hoặc phân phối bản đã sửa hay không. Kiểm tra từng ảnh trong bảng nguồn sản phẩm.
5. **Tin tức. Tại sao bài trả HTTP 200 nhưng chưa lên Google?** Máy chủ đã trả trang. Google còn phải thu thập, đánh giá và chọn URL để lập chỉ mục. Tra địa chỉ chuẩn trong Search Console rồi đối chiếu với sitemap.

## Bài tập Git theo vai trò

Mỗi thành viên tự làm một thay đổi có thể kiểm chứng trên nhánh riêng. Chỉ commit phần mình đã làm và có thể giải thích.

| Người thực hành | Thay đổi trong bản sao | Cách tự kiểm tra |
|---|---|---|
| Trưởng nhóm | Thêm trường hợp đường dẫn CSS khác tên giao diện vào tests/style-version.php. | Chạy tệp thử PHP và kiểm tra URL trả về giữ nguyên. |
| Thành viên 2 | Kiểm tra lại thao tác mở trang Tài khoản trong cửa sổ riêng tư rồi cập nhật hướng dẫn nếu khác giao diện. | Đối chiếu đường dẫn trên trang chủ, không chụp dữ liệu người mua. |
| Thành viên 3 | Thử mã DCM5 với hai món trong giỏ tạm rồi ghi lại số tiền theo giá tại thời điểm thử. | So số tiền giảm với 5% giá trị đủ điều kiện, xóa món thử, không đặt đơn. |
| Thành viên 4 | Xác minh một nguồn ảnh trong bảng sản phẩm, ghi tác giả và giấy phép nếu có bằng chứng. | Đối chiếu đúng phiên bản và liên kết điều kiện sử dụng. |
| Thành viên 5 | Kiểm tra lại một URL bằng Search Console và ghi ngày cùng trạng thái thực tế. | Chạy tests/check.py và so URL với sitemap. |

Trước khi nộp, dùng `git shortlog -sne --all` trên máy riêng để đối chiếu tác giả. Thông tin định danh trong lịch sử commit có thể hiển thị khi chia sẻ Git bundle. Không dùng chung danh tính Git hoặc sửa ngày để tạo lịch sử giả.
