# Fashion Store — LTW04 — Nhóm 08

**Trường Đại học Sư phạm – Đại học Đà Nẵng | Khoa Toán – Tin**

- Học phần: Thiết kế và Lập trình Web, HK1 2026–2027.
- Giảng viên: Nguyễn Hoàng Hải.
- Đề tài LTW04: Cửa hàng thời trang có biến thể sản phẩm và thanh toán trực tuyến.
- Bản triển khai: https://fashionnhom08.alwaysdata.net/
- Kho mã nguồn: https://github.com/phoutsana/ltweb-doan-nhom08

## 1. Phiên bản dự án

Bản đồ án cuối kỳ sử dụng **Laravel 12.77.0**, PHP 8.2 trở lên, MariaDB/MySQL, Blade, HTML5, CSS3, Bootstrap, JavaScript (Fetch API) và Chart.js. Hosting sử dụng PHP 8.3.

- `laravel/`: dự án Laravel dùng để chạy, kiểm thử và triển khai đồ án LTW04.
- Các tệp PHP và thư mục ở gốc kho: mã nguồn lịch sử của các bài tập nhóm 1–7, không phải bản Laravel đang triển khai.
- Tag [`btn7`](https://github.com/phoutsana/ltweb-doan-nhom08/tree/btn7) đánh dấu commit `e071148`, đúng phiên bản được ghi trong báo cáo Bài tập 7.
- Commit `a75323c`: bản chuyển sang Laravel và triển khai hosting.
- Commit `e27ae08`: bản bổ sung mã giảm giá và gợi ý kích cỡ, kèm sửa lỗi giao diện. Những commit tài liệu hoặc sửa lỗi sau đó được theo dõi trên `main`.

## 2. Cài đặt và chạy

Đọc [hướng dẫn kỹ thuật Laravel](laravel/README.md) để cài đặt, cấu hình CSDL, sử dụng tài khoản thử, xem bảng chức năng – URL và kiểm thử. Chạy các lệnh Composer và Artisan trong thư mục `laravel/`, không chạy bản PHP cũ ở gốc kho.

```powershell
git clone https://github.com/phoutsana/ltweb-doan-nhom08.git
cd ltweb-doan-nhom08/laravel
composer install
```

Tiếp tục cấu hình `.env` và CSDL mới theo hướng dẫn kỹ thuật trước khi chạy migration. Không đưa `.env`, khóa bí mật, mật khẩu thực tế, `vendor/`, log hoặc dữ liệu phiên lên GitHub.

## 3. Chức năng chính

- Danh mục và sản phẩm thời trang; tìm kiếm, lọc, sắp xếp, phân trang.
- Biến thể màu sắc × kích cỡ, giá và tồn kho theo biến thể, ảnh theo màu.
- Giỏ hàng, đặt hàng COD, quản lý đơn hàng và tồn kho; đổi trả trong 7 ngày.
- Tài khoản khách hàng, nhân viên xử lý đơn và quản trị viên; phân quyền trên máy chủ.
- Quản trị sản phẩm, danh mục, tồn kho, đơn hàng, đổi trả, đối soát, thống kê và REST API.
- Hai chức năng mở rộng: mã giảm giá và gợi ý kích cỡ theo số đo.

**VNPay:** đã tích hợp mã nguồn Sandbox và kiểm thử chuyển hướng, số tiền trên localhost. Tại thời điểm cập nhật README, cấu hình VNPay và IPN trên hosting chưa hoàn tất. Không xác nhận thanh toán trực tuyến thành công khi chưa có callback thực tế từ cổng. COD đã hoạt động trên hosting.

## 4. Thành viên và phân công chức năng

Bảng dưới đây cần được cả nhóm xác nhận theo phần việc thực tế trước khi nộp. Mỗi người phụ trách ít nhất một chức năng chính trọn vẹn từ CSDL tới giao diện, không chỉ dựa vào số commit.

| Họ và tên | MSSV | Chức năng chính phụ trách |
|---|---|---|
| Nguyễn Sơn Chu | 3120224020 | Cần nhóm xác nhận |
| Ngô Hương Giang | 3120224040 | Cần nhóm xác nhận |
| Lê Văn Mạnh | 3120224094 | Cần nhóm xác nhận |
| KEOPHOXAY Phaeva | 3120224182 | Cần nhóm xác nhận |
| XAYYATIEW Phoutsana | 3120224184 | Cần nhóm xác nhận |

Tỷ lệ đóng góp và chữ ký được ghi trong báo cáo PDF theo yêu cầu giảng viên. Lịch sử Git cần phản ánh đóng góp thực tế.

## 5. Kiểm thử và triển khai

Xem [kết quả, phạm vi kiểm thử và hướng dẫn triển khai](laravel/README.md#6-kiểm-thử).
Video YouTube và báo cáo PDF sẽ được bổ sung link sau khi nhóm hoàn thiện. Website cần duy trì hoạt động đến khi công bố điểm.

