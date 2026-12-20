# Nhật ký sử dụng AI · Nhóm Z88

**Web bán điện thoại, laptop và phụ kiện · Lớp 26CT112**

Nhóm sử dụng Codex để rà mã, đề xuất cách sửa và viết kiểm thử. Các prompt được biên tập từ trao đổi thực tế của nhóm và sắp xếp theo người phụ trách rà soát, trình bày từng phần.

Mỗi mục ghi lại yêu cầu, điểm AI bỏ sót, cách nhóm kiểm tra và kết quả. Số liệu phản ánh từng lần thử và có thể thay đổi khi web được cập nhật.

## Vũ Công Danh · Trang chủ và triển khai

Nhánh `tv1-giao-dien-trang-chu`

Bài kiểm tra `tests/tv1_trang_chu.py`

### 1.1 · Trang chủ trên màn hình hẹp

**Prompt**

> Bạn mở trang chủ trên điện thoại và máy tính bảng giúp mình. Kiểm tra xem nút chat có che giá hay giỏ hàng có bị cắt ở màn hình nhỏ không. Sửa xong thử lại cả lúc thu hẹp trình duyệt.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

Bản chỉnh đầu trông ổn ở 390 px nhưng bỏ sót giỏ hàng bị cắt ở 320 px. Banner cũng làm tràn trang trên máy tính bảng.

**Cách nhóm kiểm tra và điều chỉnh**

Nhóm đổi cách xếp nút liên hệ, thu khoảng cách ở đầu trang và cho banner co theo khung. Đối chiếu chiều rộng nội dung với cửa sổ ở 16 kích thước, rồi kiểm tra riêng vị trí giá và giỏ hàng.

**Kết quả và giới hạn**

Đợt kiểm tra sau chỉnh sửa không còn tràn ngang. Bài thử HTML chỉ kiểm tra cấu trúc, vẫn cần xem hình hiển thị khi sửa CSS.

### 1.2 · Trình duyệt giữ giao diện cũ

**Prompt**

> Mình đã thay CSS trên hosting nhưng mở web vẫn thấy bố cục cũ. Bạn kiểm tra file trình duyệt đang tải và cách WordPress đặt phiên bản cho file đó. Có cách nào để khách thấy bản mới mà không phải xóa cache thủ công không?

**Điểm AI bỏ sót hoặc cần kiểm chứng**

AI ban đầu dựa vào thông báo tải lên thành công. Đường dẫn CSS vẫn có phiên bản cố định, trong khi trình duyệt được phép lưu tệp trong một tuần.

**Cách nhóm kiểm tra và điều chỉnh**

Đối chiếu CSS trả về với tệp đã sửa. Dùng thời điểm sửa tệp làm phiên bản cho riêng dcm-design.css rồi xem lại URL trên trang.

**Kết quả và giới hạn**

Tham số phiên bản thay đổi theo tệp. Có thể kiểm tra lại bằng mu-plugins/dcm-style-version.php và tests/style-version.php.

### 1.3 · Phạm vi sao lưu

**Prompt**

> Thiết lập sao lưu web mỗi ngày giúp mình. Kiểm tra thử trong bản sao có đủ ảnh, plugin và dữ liệu đơn hàng chưa. Nếu cần thử khôi phục thì làm ở máy riêng để giữ nguyên web đang chạy.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

Trạng thái hoàn tất của UpdraftPlus từng che mất việc gói uploads chỉ có thông tin thư mục. Đọc dữ liệu bằng SQLite cũng chưa xác nhận chỉ mục MySQL.

**Cách nhóm kiểm tra và điều chỉnh**

So các đường dẫn tệp với bản sao, tách lịch lưu cơ sở dữ liệu và tệp trên hosting. Thử nhập bản dữ liệu vào MySQL cục bộ rồi chạy CHECK TABLE, giữ nguyên dữ liệu đang dùng.

**Kết quả và giới hạn**

Đã kiểm tra bản nhập gồm 58 bảng và đối chiếu 98 tệp đính kèm. Lần kiểm tra đó chưa xác nhận khôi phục trọn web. Xem docs/khoi-phuc.md.

## Từ Hải Đăng Khoa · Tài khoản và liên hệ

Nhánh `tv2-tai-khoan-lien-he`

Bài kiểm tra `tests/tv2_tai_khoan_lien_he.py`

### 2.1 · Tài khoản khách

**Prompt**

> Bạn rà lại trang Tài khoản ở chế độ chưa đăng nhập. Mình muốn khách mới thấy chỗ đăng ký, còn khách cũ dễ tìm phần đăng nhập và quên mật khẩu. Kiểm tra thêm các trường bắt buộc của từng form.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

Nhìn thấy nút đăng nhập chưa cho biết biểu mẫu có gửi đúng địa chỉ, có mã chống giả mạo hoặc có cách lấy lại mật khẩu hay không.

**Cách nhóm kiểm tra và điều chỉnh**

Bổ sung phép kiểm tra riêng cho hai biểu mẫu. Đọc phương thức gửi, đích nhận, các trường bắt buộc, mã xác thực ẩn và đường dẫn quên mật khẩu ở phiên khách.

**Kết quả và giới hạn**

Trang có hai biểu mẫu POST, email đăng ký bắt buộc và đường dẫn đặt lại mật khẩu. Bài thử chỉ đọc HTML, chưa thử nhận thư đặt lại mật khẩu.

### 2.2 · Liên hệ bằng Zalo và Facebook

**Prompt**

> Mình vẫn chỉ thấy nút chat ở góc màn hình. Bạn kiểm tra hai nút Zalo và Facebook có trỏ đúng địa chỉ như trang Liên hệ không. Trên điện thoại, sắp lại cụm nút để khách vẫn đọc được giá sản phẩm.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

Ảnh chụp ban đầu chỉ có nút chat. Khi xếp thêm hai nút theo chiều dọc trên điện thoại, cụm nút có thể che thẻ sản phẩm.

**Cách nhóm kiểm tra và điều chỉnh**

Đổi cách xếp trên màn hình hẹp, kiểm tra liên kết HTTPS có đường dẫn cụ thể tới Zalo và Facebook. So lại với ảnh giao diện sau chỉnh sửa.

**Kết quả và giới hạn**

Đã tìm thấy cả hai đích liên hệ. Phép kiểm tra chỉ xác nhận liên kết công khai, không gửi tin nhắn tới tài khoản cá nhân.

### 2.3 · Giới hạn đăng nhập sai

**Prompt**

> Giới hạn giúp mình 5 lần đăng nhập sai trong 15 phút. Nếu khách đổi từ tên đăng nhập sang email của cùng tài khoản thì bộ đếm xử lý thế nào? Thử cả trường hợp hai người dùng chung Wi-Fi.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

Đếm theo chuỗi người dùng gõ có thể tách hai cách viết của cùng một tài khoản. Chỉ đếm theo IP lại ảnh hưởng các tài khoản dùng chung mạng.

**Cách nhóm kiểm tra và điều chỉnh**

Chuẩn hóa tên và email về cùng tài khoản, kết hợp với IP. Chạy tests/login-limit.php trong môi trường giả lập với tài khoản khác, IP khác, phiên hết hạn và lần đăng nhập đúng.

**Kết quả và giới hạn**

Bài thử xác nhận hai tên gọi dùng chung bộ đếm, ngưỡng 5 lần sai trong 15 phút và việc mở lại sau khi hết hạn. Không thử sai hàng loạt trên web.

## Huỳnh Đỗ Tiến Đạt · Giỏ hàng, tra cứu đơn và email

Nhánh `tv3-woocommerce-don-hang-email`

Bài kiểm tra `tests/tv3_gio_hang_tra_cuu.py`

### 3.1 · Thư của khách và thư quản trị

**Prompt**

> Khách nhập email khác lúc thanh toán nhưng mình vẫn nhận được thư báo đơn. Bạn xem giúp đơn thử số 265 trong WooCommerce và Resend, đối chiếu xem thư nào gửi cho khách, thư nào gửi cho quản trị viên.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

AI chưa phân biệt địa chỉ trong nội dung đơn, trường Reply-To và người nhận ở trường To. Trạng thái Delivered cũng chưa cho biết thư nằm ở thư mục nào.

**Cách nhóm kiểm tra và điều chỉnh**

Đọc tiêu đề và trường nhận thư của đơn thử số 265. Đối chiếu hai bản ghi riêng trong Resend với thông báo đơn mới và thư xác nhận mua hàng.

**Kết quả và giới hạn**

Quản trị viên nhận thư báo đơn mới. Thư xác nhận có người nhận riêng theo email thanh toán. Không dùng ảnh chụp thư quản trị làm bằng chứng khách đã đọc thư.

### 3.2 · Bỏ mã bưu điện

**Prompt**

> Bạn bỏ ô mã bưu điện cho địa chỉ Việt Nam ở bước thanh toán. Kiểm tra cả địa chỉ nhận hàng và thanh toán xem hệ thống còn bắt nhập ngầm không. Các trường địa chỉ cần thiết vẫn giữ nguyên.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

Chỉ giấu ô bằng CSS có thể khiến máy chủ vẫn yêu cầu giá trị. Cần kiểm tra cả địa chỉ thanh toán lẫn giao hàng.

**Cách nhóm kiểm tra và điều chỉnh**

Điều chỉnh khai báo trường cho Việt Nam rồi đối chiếu trạng thái ẩn và bắt buộc của hai nhóm địa chỉ. Kiểm tra đường và thành phố vẫn phải nhập.

**Kết quả và giới hạn**

Mã bưu điện được ẩn và bỏ bắt buộc cho địa chỉ Việt Nam. Không tạo đơn mới trong phép kiểm tra trường dữ liệu.

### 3.3 · Mã ưu đãi khi đổi số lượng

**Prompt**

> Bạn thử mã DCM5 với hai sản phẩm cùng mã trong giỏ. Tính riêng tiền hàng, số tiền được giảm và số còn lại rồi đối chiếu với WooCommerce. Dừng ở giỏ hàng giúp mình.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

Kiểm tra một món chưa phát hiện lỗi chỉ giảm tiền cho đơn vị đầu tiên. Cũng cần tách tiền hàng khỏi phí vận chuyển.

**Cách nhóm kiểm tra và điều chỉnh**

Đối chiếu giỏ thử có hai sản phẩm DM-024 với phép tính 549.000 × 2. Tính 5% của tổng tiền hàng rồi so với số giảm WooCommerce trả về.

**Kết quả và giới hạn**

Giỏ thử giảm 54.900 đồng, còn 1.043.100 đồng trước phí vận chuyển. Đã xóa hàng thử. Số liệu của lần thử được lưu tại docs/doi-chieu.md.

## Nguyễn Minh Đạt · Sản phẩm, bộ lọc và so sánh

Nhánh `tv4-san-pham-loc-so-sanh`

Bài kiểm tra `tests/tv4_danh_muc_san_pham.py`

### 4.1 · Đếm đúng sản phẩm

**Prompt**

> Mình mở trang Sản phẩm trong quản trị mà nhìn như chỉ còn một dòng. Bạn kiểm tra số sản phẩm đang xuất bản, đối chiếu mã SKU và danh mục trên cửa hàng xem có thiếu dữ liệu hay do cách hiển thị.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

Đếm số dòng đang nhìn thấy dễ sai khi cột SEO quá hẹp làm một dòng cao gần hết màn hình. Ảnh quản trị vẫn ghi có 24 mục.

**Cách nhóm kiểm tra và điều chỉnh**

Đối chiếu danh sách công khai từ Store API, đếm ID và SKU duy nhất, rồi kiểm tra phân bố theo từng nhóm sản phẩm thay vì chỉ nhìn trang đầu.

**Kết quả và giới hạn**

Bộ dữ liệu có đủ mã DM-001 đến DM-024. Sáu nhóm trong bài kiểm tra có bốn sản phẩm mỗi nhóm.

### 4.2 · Lọc theo ngân sách

**Prompt**

> Kiểm tra giúp mình bộ lọc đến 5 triệu đồng. Thử lấy danh sách gốc để so xem có bỏ sót mẫu nào không, rồi kiểm tra thứ tự giá và phần chênh lệch giữa Galaxy A15 với Redmi Note 13.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

Chỉ xem một vài thẻ giá thấp chưa phát hiện được mẫu bị loại nhầm. Dùng chính kết quả đã lọc để làm đáp án sẽ bỏ sót lỗi này.

**Cách nhóm kiểm tra và điều chỉnh**

Lấy toàn bộ danh mục và tự tính tập SKU thỏa mức giá. Đọc lại API với max_price và thứ tự tăng dần, so tập mã và giá. Đối chiếu thêm DM-005 và DM-009.

**Kết quả và giới hạn**

Tập kết quả khớp và được sắp theo giá. Chênh lệch giữa Galaxy A15 4G và Redmi Note 13 4G là 300.000 đồng tại lần kiểm tra.

### 4.3 · Quyền dùng ảnh sản phẩm

**Prompt**

> Bạn lập bảng nguồn ảnh theo từng mã sản phẩm đang bán trên web. Với ảnh có giấy phép, ghi tác giả và phần đã chỉnh sửa. Ảnh lấy từ trang bán hàng thì đánh dấu riêng nếu chưa rõ quyền dùng lại.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

Liên kết nơi đăng ảnh chỉ giúp truy nguồn. AI có thể gán nhầm giấy phép của một ảnh thay thế cho ảnh khác cùng model.

**Cách nhóm kiểm tra và điều chỉnh**

Ghép từng SKU với tên sản phẩm, ảnh đang dùng và liên kết gốc. Đối chiếu tác giả, giấy phép và thay đổi đối với từng ảnh trên Wikimedia Commons. Tách riêng danh sách nguồn thay thế.

**Kết quả và giới hạn**

Có 3 ảnh CC BY-SA 4.0, 1 ảnh CC BY 4.0 và 20 ảnh chưa có bằng chứng cấp quyền đăng lại. Các gói chỉ kèm bảng nguồn, không kèm các tệp ảnh.

## Nguyễn Tấn Đạt · Tin tức, SEO và đo lường

Nhánh `tv5-tin-tuc-seo-analytics`

Bài kiểm tra `tests/tv5_seo_tin_tuc.py`

### 5.1 · Sitemap và kết quả Google

**Prompt**

> Bạn đối chiếu 20 bài trong sitemap với Search Console giúp mình. Bài nào Google đã biết nhưng chưa lập chỉ mục thì kiểm tra đường dẫn chuẩn và liên kết từ trang chủ trước.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

AI có thể đếm số URL phát hiện được rồi nhầm với số trang đã lập chỉ mục. HTTP 200 và canonical đúng cũng chưa trả lời được câu hỏi này.

**Cách nhóm kiểm tra và điều chỉnh**

Đối chiếu từng URL của mục lục với sitemap và tra trạng thái trong Search Console. Bổ sung liên kết từ trang chủ và ưu tiên tải ảnh đầu bài. Giữ số liệu Search Console riêng với kết quả bài thử HTML.

**Kết quả và giới hạn**

Lần đối chiếu Search Console ngày 20/12/2026 ghi nhận 18 trên 20 bài. Hai đường dẫn còn chờ là so-sanh-iphone-samsung và chon-iphone-13-14-15. Đây là số liệu lịch sử, cần tra lại khi báo cáo.

### 5.2 · Liên kết nội bộ và nguồn kỹ thuật

**Prompt**

> Rà lại các liên kết giữa những bài tin tức. Mình muốn biết chỗ nào vẫn phải chuyển hướng mới mở được. Xem thêm bài về FPS có dẫn đúng tài liệu giải thích tần số quét không.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

Kiểm tra sau khi trình duyệt tự chuyển hướng đã bỏ sót các liên kết qua 301. Nguồn bài về game dẫn tới thông số iPhone nhưng chưa giải thích FPS và tần số quét.

**Cách nhóm kiểm tra và điều chỉnh**

So từng href với URL chuẩn, cập nhật đường dẫn nội bộ và đổi nguồn kỹ thuật sang tài liệu Android Developers. Bài thử hiện tại so URL yêu cầu với URL phản hồi cuối.

**Kết quả và giới hạn**

Đã đối chiếu lại 20 bài và liên kết ảnh Pexels của từng bài. Một bài còn hiển thị bình thường sau 301 vẫn cần sửa đường dẫn ở trang nguồn.

### 5.3 · Đo lường khi có Site Kit

**Prompt**

> Web đã có GA4, giờ kết nối thêm Site Kit thì có bị tính trùng lượt xem không? Kiểm tra cách tải thẻ khi khách chưa chọn, đồng ý hoặc từ chối đo lường.

**Điểm AI bỏ sót hoặc cần kiểm chứng**

Nếu Site Kit và mã tùy chỉnh cùng chèn thẻ, lượt xem có thể bị ghi hai lần hoặc thẻ có thể tải trước khi khách chọn.

**Cách nhóm kiểm tra và điều chỉnh**

Tách phần hiển thị báo cáo và phần tải thẻ. Kiểm tra HTML đầu tiên của từng bài, đối chiếu mã xin phép, thử cả tình huống từ chối và thu hồi trong môi trường kiểm thử.

**Kết quả và giới hạn**

Bài thử HTML tìm thấy một bộ điều khiển xin phép trên mỗi bài và không thấy thẻ Google gắn trực tiếp. Để kết luận có sự kiện GA4 cần kiểm tra riêng sau khi đồng ý.

## Ghi chép kỹ thuật các lần trước

<details>
<summary>Xem các lần đối chiếu trước đây, bao gồm cả kết quả đã thay đổi</summary>

### 1. Kiểm tra HTTPS

**Câu hỏi.** Khi nhập địa chỉ HTTP, khách có tự chuyển sang HTTPS không?

**Điểm thiếu.** Kiểm tra trang HTTPS mở được mới xác nhận chứng chỉ hoạt động. Trước khi sửa, máy chủ vẫn trả nội dung với mã 200 cho địa chỉ HTTP.

**Cách đối chiếu và sửa.** Kiểm tra phản hồi đầu tiên của địa chỉ HTTP, bật chuyển hướng bắt buộc trong DirectAdmin rồi đo lại. Máy chủ trả 301 đến địa chỉ HTTPS. Trang đích trả 200. Có thể chạy lại bằng `python tests/check.py --live`.

### 2. Xác nhận đơn hàng

**Câu hỏi.** Vì sao thư đơn hàng tới quản trị viên trong khi người mua nhập email khác?

**Điểm thiếu.** Chỉ đọc địa chỉ ở phần thông tin thanh toán dễ dẫn đến nhầm người nhận. Trạng thái Delivered trên Resend cũng chưa cho biết Gmail xếp thư vào thư mục nào.

**Cách đối chiếu và sửa.** Mở chi tiết thư của đơn thử số 265, xem người nhận và địa chỉ trả lời. Đối chiếu hai dòng riêng trong nhật ký gửi thư. Một thư báo đơn mới cho quản trị viên, một thư cảm ơn gửi khách. Giữ nguyên luồng gửi riêng và chỉ xác nhận thư tới Hộp thư đến khi kiểm tra được tài khoản nhận. Không đưa dữ liệu khách vào kho mã.

### 3. Kiểm tra giao diện

**Câu hỏi.** Cách nào để ảnh, giá và nút liên hệ cùng hiển thị trên điện thoại?

**Điểm thiếu.** Bản bố trí có hai nút mạng xã hội xếp trên nút chat che ảnh sản phẩm. Lần sửa đầu tiên ở 390 px còn bỏ sót lỗi giỏ hàng bị cắt tại 320 px. Trên máy tính bảng, tỷ lệ banner kết hợp chiều cao tối thiểu làm khối rộng hơn màn hình.

**Cách đối chiếu và sửa.** Gom các nút thành một hàng, giảm khoảng cách trên header hẹp, cho banner co theo khung. Đo chiều rộng nội dung và chiều rộng hiển thị ở 16 kích thước. Tại 768 px, phần tràn giảm từ 166 px xuống 0. Ở 1024 px, phần tràn giảm từ 141 px xuống 0.

### 4. Bộ nhớ đệm CSS

**Câu hỏi.** Vì sao DirectAdmin báo tải lên thành công mà trình duyệt vẫn hiện giao diện cũ?

**Điểm thiếu.** Thông báo tải lên chỉ xác nhận máy chủ nhận tệp. Đường dẫn CSS cũ có phiên bản cố định và thời gian lưu tối đa 604800 giây.

**Cách đối chiếu và sửa.** Đối chiếu nội dung tệp tải xuống với bản vừa tải lên. Thêm bộ lọc cho riêng tệp dcm-design.css, dùng thời gian sửa tệp làm phiên bản. Kiểm tra lại đường dẫn trên trang thật và chạy sáu tình huống trong tests/style-version.php. Tệp CSS công khai sau cùng khớp từng byte với bản triển khai.

### 5. Đo SEO

**Câu hỏi.** Có đủ 20 bài trong sitemap thì đã đạt yêu cầu lập chỉ mục chưa?

**Điểm thiếu.** Một URL có trong sitemap hoặc thẻ robots cho phép index vẫn có thể chưa xuất hiện trong kết quả Google.

**Cách đối chiếu và sửa.** So khớp từng URL với post-sitemap.xml, kiểm tra tiêu đề, canonical, nội dung liên quan và nguồn ảnh. Ngày 16/12/2026, Search Console báo Google chưa biết cả 20 URL tại thời điểm kiểm tra. Đã gửi sitemap và yêu cầu lập chỉ mục riêng cho bài hướng dẫn mua hàng. Google tiếp nhận yêu cầu. Lần kiểm tra lại chiều cùng ngày cho thấy 20 URL đã được phát hiện, cả 20 đang chờ lập chỉ mục.

### 6. Đọc lại bản sao lưu ngày 16/12/2026

**Câu hỏi.** Thông báo sao lưu thành công có đủ để kết luận rằng có thể phục hồi ảnh không?

**Điểm thiếu.** UpdraftPlus báo hoàn tất nhưng gói uploads chỉ có 6,23 KB. DirectAdmin đo thư mục gốc 34,76 MB. Trình xem gói nén hiện thư mục tháng 12 nhưng không thấy tệp ảnh bên trong.

**Cách đối chiếu và sửa.** Tạo ZIP riêng từ năm thư mục nội dung rồi giải nén thử ở máy cục bộ. So 98 đường dẫn tệp đính kèm trong cơ sở dữ liệu với 98 tệp có trong ZIP. Kiểm tra các dòng dữ liệu trong SQLite vì Windows chặn thư viện máy chủ MariaDB. Giữ riêng kết quả kiểm tra dữ liệu và yêu cầu chạy lại toàn bộ website.

### 7. Xác minh Gemini ngày 16/12/2026

**Câu hỏi.** Website cũ có Gemini miễn phí, vì sao hộp chat hiện tại chỉ nhận tin nhắn?

**Điểm thiếu.** Đọc mã VCD Support Chat và thấy chat nhân viên chưa đủ để kết luận kết nối Gemini chưa từng tồn tại. Cấu hình AI vẫn còn trong WordPress, trong khi bản giao diện đang chạy không có đoạn gọi Google.

**Cách đối chiếu và sửa.** Kiểm tra loại gói qua Google AI Studio, bổ sung plugin đọc cấu hình cũ ở máy chủ và sửa điều kiện nhận diện lớp chat tích hợp trong giao diện. Dùng câu hỏi mẫu về ngân sách 5 triệu đồng, so hai mức giá nhận được với WooCommerce. Kiểm tra HTML của khách không có tab thử và không hiển thị khóa.

### 8. Tư vấn cho khách chưa đăng nhập

Khách cần tự nhập câu hỏi ngay trong khung chat. Nhóm thay sáu lựa chọn có sẵn bằng ô nhập tự do, tách riêng hội thoại nhân viên và thêm lựa chọn gửi từng câu hỏi sản phẩm cho Gemini. Bộ lọc của DCM vẫn trả kết quả khi khách bỏ trống ô xác nhận.

Bài thử so sánh hai điện thoại qua luồng khách nhận được giá chênh lệch 300.000 đồng, khớp WooCommerce. Kiểm tra riêng trường hợp thiếu xác nhận, có email trong câu hỏi, các đường dẫn sản phẩm và hiển thị trên màn hình hẹp. Xem [cách kiểm tra lại](gemini.md).

### 9. Đối chiếu tệp plugin ngày 16/12/2026

**Câu hỏi.** Plugin có bản cập nhật nào và những tệp khác bản phát hành có phải đã bị sửa trái phép không?

**Điểm thiếu.** Lần so sánh đầu tiên dùng riêng gói phát hành trên kho plugin, nên báo khác hai tệp Hello Dolly và Akismet đi kèm WordPress. Phiên bản của bản sao cũng có thể khác phiên bản hiện tại trên hosting.

**Cách đối chiếu và sửa.** So tiếp hai tệp với mã kiểm tra của WordPress 7.2 và xác nhận cả hai khớp. Tách kết quả kiểm tra bản sao, kết quả trên trang công khai và tình trạng triển khai. Viết bài thử để có thể kiểm tra lại mà không phải tải bản sao chứa dữ liệu riêng lên dịch vụ bên ngoài.

### 10. Kết nối Site Kit ngày 16/12/2026

**Câu hỏi.** Trang đã có GA4. Làm thế nào để xem số liệu trong WordPress và vẫn để khách quyết định việc đo lượt xem?

**Điểm cần kiểm tra.** Trình hướng dẫn Site Kit đề xuất tự bật theo dõi chuyển đổi. Nếu cả Site Kit và DCM cùng chèn thẻ, mỗi lượt truy cập có thể được ghi hai lần hoặc bị ghi trước khi khách đồng ý.

**Cách làm.** Chọn lại đúng luồng đang dùng, để Site Kit hiển thị báo cáo và dùng DCM Analytics quản lý việc tải thẻ. Kiểm tra ba dịch vụ trong WordPress, so mã trên trang công khai, thử giỏ có hàng và thử logic từ chối, thu hồi trên máy cá nhân. Đã thêm sáu tình huống PHP cho phần thiết lập Site Kit.

### 11. Liên kết và nguồn bài viết ngày 16/12/2026

**Câu hỏi.** Có thể bỏ lượt chuyển hướng khi mở bài liên quan và kiểm tra lại nguồn của 20 bài không?

**Điểm thiếu.** Tất cả trang đều trả 200 sau khi trình duyệt tự chuyển hướng. Kết quả ấy bỏ sót 20 liên kết qua 301. Bài về game dẫn đến thông số iPhone, chưa giải thích quan hệ giữa FPS và tần số quét.

**Kiểm tra và sửa.** Đối chiếu từng href với URL chuẩn, giữ nguyên tham số và liên kết ngoài. Đổi nguồn bài game sang tài liệu Android Developers về tần số quét. Lần thử sau triển khai xác nhận đủ 20 đích liên kết đúng và không còn đường dẫn ngắn.

### 12. Thử phục hồi bằng MySQL ngày 16/12/2026

**Câu hỏi.** Làm sao kiểm tra bản sao có dùng được mà không ảnh hưởng đơn hàng trên hosting?

**Điểm thiếu.** Việc đọc các hàng bằng SQLite chưa kiểm tra cấu trúc bảng và chỉ mục của MySQL. Lần thử đầu cũng dùng một tùy chọn máy khách không được hỗ trợ.

**Kiểm tra và sửa.** Dùng bản MySQL có chữ ký hợp lệ trên máy riêng, tắt kết nối mạng, kiểm tra tùy chọn và nhập dữ liệu bằng tài khoản giới hạn trong cơ sở dữ liệu thử. Chạy CHECK TABLE, kiểm đếm 58 bảng, 14 đơn và đối chiếu 98 tệp đính kèm. Chưa khẳng định toàn bộ WordPress đã khởi động được.

</details>
