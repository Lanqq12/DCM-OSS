# Nhật ký sử dụng AI của nhóm DCM

Bản nháp từ các lần làm việc thực tế với Codex. Khi nộp phần cá nhân, mỗi người chọn những việc chính mình đã thực hiện, bổ sung thời điểm và giải thích lại kết quả bằng lời của mình.

## 1. Kiểm tra HTTPS

**Câu hỏi.** Khi nhập địa chỉ HTTP, khách có tự chuyển sang HTTPS không?

**Điểm thiếu.** Kiểm tra trang HTTPS mở được mới xác nhận chứng chỉ hoạt động. Trước khi sửa, máy chủ vẫn trả nội dung với mã 200 cho địa chỉ HTTP.

**Cách đối chiếu và sửa.** Kiểm tra phản hồi đầu tiên của địa chỉ HTTP, bật chuyển hướng bắt buộc trong DirectAdmin rồi đo lại. Máy chủ trả 301 đến địa chỉ HTTPS. Trang đích trả 200. Có thể chạy lại bằng `python tests/check.py --live`.

## 2. Xác nhận đơn hàng

**Câu hỏi.** Vì sao thư đơn hàng tới quản trị viên trong khi người mua nhập email khác?

**Điểm thiếu.** Chỉ đọc địa chỉ ở phần thông tin thanh toán dễ dẫn đến nhầm người nhận. Trạng thái Delivered trên Resend cũng chưa cho biết Gmail xếp thư vào thư mục nào.

**Cách đối chiếu và sửa.** Mở chi tiết thư của đơn thử số 265, xem người nhận và địa chỉ trả lời. Đối chiếu hai dòng riêng trong nhật ký gửi thư. Một thư báo đơn mới cho quản trị viên, một thư cảm ơn gửi khách. Giữ nguyên luồng gửi riêng và chỉ xác nhận thư tới Hộp thư đến khi kiểm tra được tài khoản nhận. Không đưa dữ liệu khách vào kho mã.

## 3. Kiểm tra giao diện

**Câu hỏi.** Cách nào để ảnh, giá và nút liên hệ cùng hiển thị trên điện thoại?

**Điểm thiếu.** Bản bố trí có hai nút mạng xã hội xếp trên nút chat che ảnh sản phẩm. Lần sửa đầu tiên ở 390 px còn bỏ sót lỗi giỏ hàng bị cắt tại 320 px. Trên máy tính bảng, tỷ lệ banner kết hợp chiều cao tối thiểu làm khối rộng hơn màn hình.

**Cách đối chiếu và sửa.** Gom các nút thành một hàng, giảm khoảng cách trên header hẹp, cho banner co theo khung. Đo chiều rộng nội dung và chiều rộng hiển thị ở 16 kích thước. Tại 768 px, phần tràn giảm từ 166 px xuống 0. Ở 1024 px, phần tràn giảm từ 141 px xuống 0.

## 4. Bộ nhớ đệm CSS

**Câu hỏi.** Vì sao DirectAdmin báo tải lên thành công mà trình duyệt vẫn hiện giao diện cũ?

**Điểm thiếu.** Thông báo tải lên chỉ xác nhận máy chủ nhận tệp. Đường dẫn CSS cũ có phiên bản cố định và thời gian lưu tối đa 604800 giây.

**Cách đối chiếu và sửa.** Đối chiếu nội dung tệp tải xuống với bản vừa tải lên. Thêm bộ lọc cho riêng tệp dcm-design.css, dùng thời gian sửa tệp làm phiên bản. Kiểm tra lại đường dẫn trên trang thật và chạy sáu tình huống trong tests/style-version.php. Tệp CSS công khai sau cùng khớp từng byte với bản triển khai.

## 5. Đo SEO

**Câu hỏi.** Có đủ 20 bài trong sitemap thì đã đạt yêu cầu lập chỉ mục chưa?

**Điểm thiếu.** Một URL có trong sitemap hoặc thẻ robots cho phép index vẫn có thể chưa xuất hiện trong kết quả Google.

**Cách đối chiếu và sửa.** So khớp từng URL với post-sitemap.xml, kiểm tra tiêu đề, canonical, nội dung liên quan và nguồn ảnh. Ngày 16/12/2026, Search Console báo Google chưa biết cả 20 URL tại thời điểm kiểm tra. Đã gửi sitemap và yêu cầu lập chỉ mục riêng cho bài hướng dẫn mua hàng. Google tiếp nhận yêu cầu. Lần kiểm tra lại chiều cùng ngày cho thấy 20 URL đã được phát hiện, cả 20 đang chờ lập chỉ mục.

## 6. Đọc lại bản sao lưu ngày 16/12/2026

**Câu hỏi.** Thông báo sao lưu thành công có đủ để kết luận rằng có thể phục hồi ảnh không?

**Điểm thiếu.** UpdraftPlus báo hoàn tất nhưng gói uploads chỉ có 6,23 KB. DirectAdmin đo thư mục gốc 34,76 MB. Trình xem gói nén hiện thư mục tháng 12 nhưng không thấy tệp ảnh bên trong.

**Cách đối chiếu và sửa.** Tạo ZIP riêng từ năm thư mục nội dung rồi giải nén thử ở máy cục bộ. So 98 đường dẫn tệp đính kèm trong cơ sở dữ liệu với 98 tệp có trong ZIP. Kiểm tra các dòng dữ liệu trong SQLite vì Windows chặn thư viện máy chủ MariaDB. Giữ riêng kết quả kiểm tra dữ liệu và yêu cầu chạy lại toàn bộ website.

## 7. Xác minh Gemini ngày 16/12/2026

**Câu hỏi.** Website cũ có Gemini miễn phí, vì sao hộp chat hiện tại chỉ nhận tin nhắn?

**Điểm thiếu.** Đọc mã VCD Support Chat và thấy chat nhân viên chưa đủ để kết luận kết nối Gemini chưa từng tồn tại. Cấu hình AI vẫn còn trong WordPress, trong khi bản giao diện đang chạy không có đoạn gọi Google.

**Cách đối chiếu và sửa.** Kiểm tra loại gói qua Google AI Studio, bổ sung plugin đọc cấu hình cũ ở máy chủ và sửa điều kiện nhận diện lớp chat tích hợp trong giao diện. Dùng câu hỏi mẫu về ngân sách 5 triệu đồng, so hai mức giá nhận được với WooCommerce. Kiểm tra HTML của khách không có tab thử và không hiển thị khóa.

## 8. Tư vấn cho khách chưa đăng nhập

Khách cần tự nhập câu hỏi ngay trong khung chat. Nhóm thay sáu lựa chọn có sẵn bằng ô nhập tự do, tách riêng hội thoại nhân viên và thêm lựa chọn gửi từng câu hỏi sản phẩm cho Gemini. Bộ lọc của DCM vẫn trả kết quả khi khách bỏ trống ô xác nhận.

Bài thử so sánh hai điện thoại qua luồng khách nhận được giá chênh lệch 300.000 đồng, khớp WooCommerce. Kiểm tra riêng trường hợp thiếu xác nhận, có email trong câu hỏi, các đường dẫn sản phẩm và hiển thị trên màn hình hẹp. Xem [cách kiểm tra lại](gemini.md).

## 9. Đối chiếu tệp plugin ngày 16/12/2026

**Câu hỏi.** Plugin có bản cập nhật nào và những tệp khác bản phát hành có phải đã bị sửa trái phép không?

**Điểm thiếu.** Lần so sánh đầu tiên dùng riêng gói phát hành trên kho plugin, nên báo khác hai tệp Hello Dolly và Akismet đi kèm WordPress. Phiên bản của bản sao cũng có thể khác phiên bản hiện tại trên hosting.

**Cách đối chiếu và sửa.** So tiếp hai tệp với mã kiểm tra của WordPress 7.2 và xác nhận cả hai khớp. Tách kết quả kiểm tra bản sao, kết quả trên trang công khai và tình trạng triển khai. Viết bài thử để có thể kiểm tra lại mà không phải tải bản sao chứa dữ liệu riêng lên dịch vụ bên ngoài.

## 10. Kết nối Site Kit ngày 16/12/2026

**Câu hỏi.** Trang đã có GA4. Làm thế nào để xem số liệu trong WordPress và vẫn để khách quyết định việc đo lượt xem?

**Điểm cần kiểm tra.** Trình hướng dẫn Site Kit đề xuất tự bật theo dõi chuyển đổi. Nếu cả Site Kit và DCM cùng chèn thẻ, mỗi lượt truy cập có thể được ghi hai lần hoặc bị ghi trước khi khách đồng ý.

**Cách làm.** Chọn lại đúng luồng đang dùng, để Site Kit hiển thị báo cáo và dùng DCM Analytics quản lý việc tải thẻ. Kiểm tra ba dịch vụ trong WordPress, so mã trên trang công khai, thử giỏ có hàng và thử logic từ chối, thu hồi trên máy cá nhân. Đã thêm sáu tình huống PHP cho phần thiết lập Site Kit.

## 11. Liên kết và nguồn bài viết ngày 16/12/2026

**Câu hỏi.** Có thể bỏ lượt chuyển hướng khi mở bài liên quan và kiểm tra lại nguồn của 20 bài không?

**Điểm thiếu.** Tất cả trang đều trả 200 sau khi trình duyệt tự chuyển hướng. Kết quả ấy bỏ sót 20 liên kết qua 301. Bài về game dẫn đến thông số iPhone, chưa giải thích quan hệ giữa FPS và tần số quét.

**Kiểm tra và sửa.** Đối chiếu từng href với URL chuẩn, giữ nguyên tham số và liên kết ngoài. Đổi nguồn bài game sang tài liệu Android Developers về tần số quét. Lần thử sau triển khai xác nhận đủ 20 đích liên kết đúng và không còn đường dẫn ngắn.

## 12. Thử phục hồi bằng MySQL ngày 16/12/2026

**Câu hỏi.** Làm sao kiểm tra bản sao có dùng được mà không ảnh hưởng đơn hàng trên hosting?

**Điểm thiếu.** Việc đọc các hàng bằng SQLite chưa kiểm tra cấu trúc bảng và chỉ mục của MySQL. Lần thử đầu cũng dùng một tùy chọn máy khách không được hỗ trợ.

**Kiểm tra và sửa.** Dùng bản MySQL có chữ ký hợp lệ trên máy riêng, tắt kết nối mạng, kiểm tra tùy chọn và nhập dữ liệu bằng tài khoản giới hạn trong cơ sở dữ liệu thử. Chạy CHECK TABLE, kiểm đếm 58 bảng, 14 đơn và đối chiếu 98 tệp đính kèm. Chưa khẳng định toàn bộ WordPress đã khởi động được.
