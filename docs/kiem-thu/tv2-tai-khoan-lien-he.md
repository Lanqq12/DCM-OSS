# Tài khoản và liên hệ

**Phần phụ trách** — Từ Hải Đăng Khoa · Z88

## Chạy lại

Từ thư mục gốc của kho, dùng Python 3.10 trở lên. Chương trình dùng thư viện chuẩn, đọc dữ liệu công khai và không cần đăng nhập WordPress.

```sh
python -X utf8 tests/tv2_tai_khoan_lien_he.py
```

## Phạm vi kiểm tra

- Đăng nhập có trường bắt buộc, mật khẩu ẩn và đường dẫn quên mật khẩu.
- Tạo tài khoản yêu cầu email.
- Liên hệ yêu cầu tên và nội dung, có đường dẫn Zalo và Facebook.
- Nút liên hệ ở trang chủ dẫn tới cùng đích trên trang Liên hệ.

## Đối chiếu thêm

Dùng phím Tab trên trang Tài khoản để kiểm tra thứ tự đi qua các ô. Xem nút quên mật khẩu mà không gửi form.

## Giới hạn

Bài thử đọc dữ liệu công khai tại thời điểm chạy. Không gửi biểu mẫu, tạo tài khoản, đặt đơn, gửi email hoặc chỉnh sửa hosting. Nếu web thay đổi, đối chiếu lại yêu cầu và dữ liệu gốc trước khi sửa kết quả kỳ vọng.

Kiểm thử PHP bổ sung chạy cục bộ bằng `php tests/login-limit.php`. Phần này dùng hàm giả lập, không cần cấu hình WordPress.

## Kết quả kiểm tra lại

- Chạy `python3 -X utf8 chuan_bi.py kho-2` từ thư mục gói. Cả 4 kiểm thử đều đạt (`OK`), gồm đăng nhập, đăng ký, liên hệ và nút liên hệ trên trang chủ.
- Chạy `python3 -B -` trong kho để đọc lại HTML và so sánh hai tập URL sau khi bỏ dấu gạch chéo cuối. Trang chủ và trang Liên hệ có cùng hai đích thuộc `zalo.me` và `www.facebook.com`.
- Chưa xem giao diện, thử phím Tab hay gửi biểu mẫu. Máy này thiếu PHP CLI nên chưa chạy `php tests/login-limit.php`.
