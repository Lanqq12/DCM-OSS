# Tư vấn sản phẩm ngay trong VCD Support Chat

## Thực hành trên website

1. Mở [trang chủ DCM](https://danhherlitt.id.vn/), cửa hàng hoặc trang chi tiết sản phẩm. Khách có thể hỏi khi chưa đăng nhập. Bấm nút chat ở góc dưới.
2. Gõ “Điện thoại Samsung dưới 5 triệu có máy nào?” rồi nhấn Enter. Khi ô đồng ý để trống, DCM tự lọc danh mục theo loại, tên và mức giá. Bấm tên sản phẩm để đối chiếu giá hoặc thông số.
3. Nếu đủ 18 tuổi và đang ở Việt Nam, đọc thông báo và chọn ô đồng ý trước khi gửi câu hỏi cần Gemini phân tích. Mỗi lần gửi chỉ áp dụng cho câu đó. Kiểm tra nhãn phía trên câu trả lời để biết nguồn là Gemini hay DCM.
4. Bấm **Gặp nhân viên** để chuyển sang hội thoại VCD. Tin nhắn gửi ở đây do VCD xử lý và lưu cho nhân viên. Bấm **Quay lại tư vấn sản phẩm** để tiếp tục tra cứu.

## Kết quả thử ngày 16/12/2026

Khi thử giao diện trên máy tính, câu hỏi Samsung dưới 5 triệu trả về Galaxy A15 4G. Ở kích thước 390 × 844, bộ lọc laptop dưới 15 triệu trả về Lenovo IdeaPad Slim 3 15IRU8 và ASUS Vivobook 15 X1504. Liên kết Lenovo mở đúng trang chi tiết.

Một yêu cầu kỹ thuật không dùng cookie đăng nhập đã gửi riêng câu hỏi so sánh Galaxy A15 4G và Redmi Note 13 4G cùng danh mục công khai. Gemini trả về giá 3.690.000 và 3.990.000 đồng, chênh lệch 300.000 đồng, đúng dữ liệu WooCommerce lúc thử. Khi thiếu xác nhận, máy chủ trả về HTTP 403. Câu có địa chỉ email thử bị từ chối với HTTP 400.

## Cách hoạt động

- Plugin nằm trong wp-content/mu-plugins. Nó dùng khung chat của giao diện DCM, với hai biểu mẫu tách biệt để tránh gửi nhầm tin nhắn cho nhân viên hoặc Google. Mã JavaScript chỉ hiển thị văn bản và liên kết sản phẩm cùng tên miền do máy chủ cung cấp.
- WordPress kiểm tra mã nonce và độ dài từ 2 đến 400 ký tự. Bộ lọc chặn một số dạng email, số điện thoại và thông tin đơn hàng. Đây là quy tắc nhận dạng theo mẫu, có thể bỏ sót thông tin riêng tư hoặc từ chối nhầm. Khách tự xác nhận tuổi và nơi sử dụng.
- Máy chủ đọc tối đa 32 sản phẩm đã xuất bản rồi loại các sản phẩm ẩn, có mật khẩu, hết hàng hoặc không thể mua. Kho hiện có 24 sản phẩm. Mỗi lần hỏi Gemini chỉ gửi câu hiện tại cùng tên, giá và mô tả ngắn công khai. Không gửi lịch sử, mã phiên VCD, tài khoản hay dữ liệu đơn hàng.
- Cấu hình có sẵn trong tùy chọn vcd_chat_ai_settings. Khóa chỉ dùng trên máy chủ. Phiên bản này dùng Gemini 3.1 Flash-Lite và tối đa 50 lượt gọi mỗi ngày trên toàn website. Các lượt gọi lỗi vẫn có thể được tính. Hệ thống giới hạn theo IP đã băm, chờ 6 giây giữa các lượt và tối đa 8 lượt trước khi bộ đếm hết hạn sau một giờ không có lượt mới.
- Nếu thiếu cấu hình, Google không phản hồi hoặc hết lượt, DCM dùng bộ lọc tại chỗ và ghi rõ nguồn. Không tự mua gói hay kích hoạt thanh toán. [Điều khoản Gemini API](https://ai.google.dev/gemini-api/terms) nêu giới hạn độ tuổi và việc sử dụng dữ liệu gói miễn phí. Xem thêm [bảng giá](https://ai.google.dev/gemini-api/docs/pricing).
- Chạy `php tests/gemini-demo.php` để kiểm tra riêng bằng dữ liệu mô phỏng. Bài thử này không kết nối Google.
