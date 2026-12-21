# Sản phẩm, bộ lọc và so sánh

**Phần phụ trách** — Nguyễn Minh Đạt · Z88

## Chạy lại

Từ thư mục gốc của kho, dùng Python 3.10 trở lên. Chương trình dùng thư viện chuẩn, đọc dữ liệu công khai và không cần đăng nhập WordPress.

```sh
python -X utf8 tests/tv4_danh_muc_san_pham.py
```

## Phạm vi kiểm tra

- Đối chiếu 24 mã và sáu nhóm sản phẩm của bộ dữ liệu demo.
- Giá hợp lệ theo VND, ảnh đại diện WebP có mô tả và lưu trên DCM.
- Kết quả lọc đến 5 triệu đồng phải khớp với danh mục và tăng dần theo giá.
- Mỗi SKU có đường dẫn ảnh đại diện riêng, bỏ qua tham số URL.

## Đối chiếu thêm

Mở mục So sánh với Galaxy A15 4G và Redmi Note 13 4G. Đối chiếu giá hiển thị với dữ liệu trong bài thử.

## Giới hạn

Bài thử đọc dữ liệu công khai tại thời điểm chạy. Không gửi biểu mẫu, tạo tài khoản, đặt đơn, gửi email hoặc chỉnh sửa hosting. Nếu web thay đổi, đối chiếu lại yêu cầu và dữ liệu gốc trước khi sửa kết quả kỳ vọng.
