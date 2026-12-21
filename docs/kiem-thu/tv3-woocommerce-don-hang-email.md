# Giỏ hàng, tra cứu đơn và email

**Phần phụ trách** — Huỳnh Đỗ Tiến Đạt · Z88

## Chạy lại

Từ thư mục gốc của kho, dùng Python 3.10 trở lên. Chương trình dùng thư viện chuẩn, đọc dữ liệu công khai và không cần đăng nhập WordPress.

```sh
python -X utf8 tests/tv3_gio_hang_tra_cuu.py
```

## Phạm vi kiểm tra

- Giỏ khách mới không có hàng, mã ưu đãi hay số tiền phải trả.
- Form tra cứu gửi mã đơn và email qua POST về cùng trang.
- Giỏ khách trống không tự cộng phí, thuế hoặc trừ tiền khuyến mãi.

## Đối chiếu thêm

Mở trang tra cứu khi chưa đăng nhập. Kiểm tra cả mã đơn và email đều bắt buộc. Không nhập dữ liệu khách hoặc gửi yêu cầu tra cứu.

## Giới hạn

Bài thử đọc dữ liệu công khai tại thời điểm chạy. Không gửi biểu mẫu, tạo tài khoản, đặt đơn, gửi email hoặc chỉnh sửa hosting. Nếu web thay đổi, đối chiếu lại yêu cầu và dữ liệu gốc trước khi sửa kết quả kỳ vọng.
