# Trang chủ và triển khai

**Phần phụ trách** — Vũ Công Danh · Z88

## Chạy lại

Từ thư mục gốc của kho, dùng Python 3.10 trở lên. Chương trình dùng thư viện chuẩn, đọc dữ liệu công khai và không cần đăng nhập WordPress.

```sh
python -X utf8 tests/tv1_trang_chu.py
```

## Phạm vi kiểm tra

- Trang chủ có cấu hình màn hình di động và banner chính.
- Ô tìm kiếm gửi từ khóa vào danh mục sản phẩm.
- Sáu thẻ có mã trùng khớp giữa Thêm vào giỏ, Mua ngay và Yêu thích.
- Từ trang chủ có thể tới tài khoản, tin, tra cứu và nguồn tư liệu.

## Đối chiếu thêm

Mở trang chủ ở màn hình hẹp, xem cụm liên hệ có che giá không. Kiểm tra trang Nguồn tư liệu có ghi tác giả và giấy phép theo ảnh.

## Giới hạn

Bài thử đọc dữ liệu công khai tại thời điểm chạy. Không gửi biểu mẫu, tạo tài khoản, đặt đơn, gửi email hoặc chỉnh sửa hosting. Nếu web thay đổi, đối chiếu lại yêu cầu và dữ liệu gốc trước khi sửa kết quả kỳ vọng.

Kiểm thử PHP bổ sung chạy cục bộ bằng `php tests/credits.php`. Phần này dùng hàm giả lập, không cần cấu hình WordPress.

## Kết quả kiểm tra lại

- Chạy `python -X utf8 tests/tv1_trang_chu.py` trên trang công khai. Cả bốn bài kiểm tra đều đạt.
- Sáu thẻ có ID sản phẩm 41, 44, 42, 39, 26 và 27. Trên từng thẻ, các nút Thêm vào giỏ, Mua ngay và Yêu thích cùng trỏ tới một ID. Chỉ đọc liên kết và thuộc tính HTML.
- Trang Nguồn tư liệu hiển thị một danh sách gồm 14 mục phần mềm và dịch vụ, kèm bốn liên kết đến ảnh gốc trên Wikimedia Commons. Bài thử `tests/credits.php` chạy bằng PHP WebAssembly đã kiểm tra phạm vi hiển thị, nội dung giấy phép và trường hợp bộ lọc chạy hai lần.
- Kiểm tra HTML xác nhận thẻ viewport. Vị trí chữ, giá và các nút ở từng kích thước màn hình cần được xem trực tiếp khi đổi bố cục.
