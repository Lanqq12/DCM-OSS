# Trình diễn tư vấn sản phẩm bằng Gemini

## Thử trên website

1. Quản trị viên từ 18 tuổi đăng nhập WordPress rồi mở [trang chủ DCM](https://danhherlitt.id.vn/) bằng cùng trình duyệt.
2. Bấm nút chat ở góc dưới, chọn **Gemini AI · Demo**. Tab **Nhân viên** tiếp tục dùng hộp thư VCD.
3. Đọc thông báo, đánh dấu đồng ý gửi câu hỏi mẫu và danh mục công khai đến Google. Chọn một trong sáu câu. Không nhập thông tin khách hàng.
4. Mở sản phẩm trong cửa hàng để kiểm tra tên và giá, sau đó chuyển lại tab Nhân viên. Khi trình chiếu, tránh mở danh sách người dùng, khóa API hoặc tin nhắn riêng tư.

## Kết quả ngày 16/12/2026

Câu đã gửi thử là “Sinh viên có 5 triệu nên chọn điện thoại nào?”. Gemini 3.1 Flash-Lite đề xuất Galaxy A15 4G giá 3.690.000 đồng và Redmi Note 13 4G giá 3.990.000 đồng. Cả hai còn hàng và khớp giá WooCommerce tại thời điểm kiểm tra. Câu trả lời có thể thay đổi theo danh mục và mô hình.

## Giải thích mã

- Hàm dcm_g16_config đọc cấu hình Gemini đã có trong WordPress. Khóa không được ghi vào mã nguồn, HTML hay kho Git. Bản Git riêng lẻ chưa đủ để kết nối nếu máy thử chưa có cấu hình.
- Hàm dcm_g16_catalog chỉ lấy tên, giá và mô tả ngắn của tối đa 32 sản phẩm công khai, còn hàng và có thể mua. Không đọc bảng đơn hoặc lịch sử tin nhắn.
- Trình duyệt gửi mã câu hỏi, lựa chọn đồng ý và mã kiểm tra phiên tới WordPress. Máy chủ kiểm tra quyền manage_options, phiên và danh sách câu hỏi. Chỉ máy chủ gửi yêu cầu đến Google qua HTTPS.
- Hàm dcm_g16_reserve giới hạn tối đa 50 lần gọi trong một ngày cho toàn bộ trang, tính cả lần Google báo lỗi. Mỗi quản trị viên cần chờ ít nhất 6 giây giữa các yêu cầu. Hạn mức Google có thể thấp hơn.
- Trình duyệt chỉ hiển thị văn bản. Khi Google báo lỗi, giao diện thông báo lỗi và vẫn cho dùng chat nhân viên. Không tạo câu giả thay cho phản hồi mô hình.

## Giới hạn

Dự án dùng Free tier khi thử. [Google công bố giá và hạn mức](https://ai.google.dev/gemini-api/docs/pricing) theo từng mô hình. [Điều khoản Gemini API](https://ai.google.dev/gemini-api/terms) giới hạn độ tuổi và nêu cách sử dụng dữ liệu gói miễn phí. Chế độ này dành cho quản trị viên trình diễn, không tiếp nhận câu hỏi tự do của khách. Plugin không tự bật thanh toán hoặc tạo khóa mới.
