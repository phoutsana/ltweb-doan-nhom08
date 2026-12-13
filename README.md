# Fashion Store — LTW04 — Nhóm 08

**Trường Đại học Sư phạm – Đại học Đà Nẵng | Khoa Toán – Tin**

- Học phần: Thiết kế và Lập trình Web, HK1 2026–2027.
- Giảng viên: Nguyễn Hoàng Hải.
- Đề tài LTW04: Cửa hàng thời trang có biến thể sản phẩm và thanh toán trực tuyến.
- Bản triển khai: https://fashionnhom08.alwaysdata.net/
- Kho mã nguồn: https://github.com/phoutsana/ltweb-doan-nhom08
- Video demo YouTube: https://youtu.be/u_zv7TN6wlg

## 1. Phiên bản dự án

Bản đồ án cuối kỳ sử dụng **Laravel 12.77.0**, PHP 8.2 trở lên, MariaDB/MySQL, Blade, HTML5, CSS3, Bootstrap, JavaScript (Fetch API) và Chart.js. Hosting sử dụng PHP 8.3.

- `laravel/`: dự án Laravel dùng để chạy, kiểm thử và triển khai đồ án LTW04.
- Các tệp PHP và thư mục ở gốc kho: mã nguồn lịch sử của các bài tập nhóm 1–7, không phải bản Laravel đang triển khai.
- Tag [`btn7`](https://github.com/phoutsana/ltweb-doan-nhom08/tree/btn7) đánh dấu commit `e071148`, đúng phiên bản được ghi trong báo cáo Bài tập 7.
- Commit `a75323c`: bản chuyển sang Laravel và triển khai hosting.
- Commit `e27ae08`: bản bổ sung mã giảm giá và gợi ý kích cỡ, kèm sửa lỗi giao diện.
- Commit `acaa4a3`: bổ sung kiểm thử chữ ký và bảo mật VNPay (Phoutsana).
- Commit `584898a`: bổ sung kiểm thử xác thực và phân quyền (Phaeva). Tại mốc này, lịch sử `main` trong thư mục `laravel/` đã có commit của cả 5 thành viên. Những cập nhật sau đó được theo dõi trên `main`; mã commit cuối cùng được ghi trong báo cáo nộp.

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

**VNPay (13/12/2026):** đã tích hợp VNPay Sandbox, kiểm thử chuyển hướng và số tiền trên localhost; giao dịch thử bằng thẻ nội địa NCB trên hosting được cổng báo thành công và trở về website. Website vẫn chờ IPN để xác nhận đơn hàng; chưa hoàn tất luồng cập nhật thanh toán thực tế. Nhóm đã liên hệ hỗ trợ kỹ thuật. Không xác nhận thanh toán bằng tay hoặc callback giả. COD đã hoạt động trên hosting.

## 4. Thành viên và phân công chức năng

Bảng ghi nhận các phần việc đã xác định. Nhóm cần xác nhận đầy đủ chức năng chính trọn vẹn từ CSDL tới giao diện của từng người theo yêu cầu giảng viên trước khi nộp.

| Họ và tên | MSSV | GitHub | Phần việc phụ trách |
|---|---|---|---|
| Nguyễn Sơn Chu | 3120224020 | `Sonchu1409` | Mã giảm giá; gợi ý kích cỡ theo số đo. |
| Ngô Hương Giang | 3120224040 | `Giang176` | Chuyển dự án sang Laravel; tích hợp mã nguồn, triển khai Alwaysdata và kiểm thử hệ thống. |
| Lê Văn Mạnh | 3120224094 | `let351862-max` | README, hướng dẫn cài đặt và tài liệu kỹ thuật; xác nhận chức năng chính đã phụ trách. |
| KEOPHOXAY Phaeva | 3120224182 | `fhrjrjrj88-hash` | Kiểm thử nghiệp vụ, xác thực và phân quyền; bổ sung `AccessControlTest.php`; xác nhận chức năng chính đã phụ trách. |
| XAYYATIEW Phoutsana | 3120224184 | `phoutsana` | Tích hợp VNPay Sandbox, Return URL và IPN; gửi mã nguồn thanh toán cho Giang tích hợp vào Laravel; bổ sung `VnpayCallbackSecurityTest.php`. |

Tại commit `584898a`, cả 5 thành viên đều có commit liên quan tới thư mục `laravel/` trên `main`. Các nhánh và lịch sử đóng góp từ bài tập nhóm 1–7 được giữ lại. Kiểm tra bằng `git shortlog -sn HEAD -- laravel/` và `git branch -a` từ thư mục gốc.

Tỷ lệ đóng góp và ảnh chữ ký được xác nhận trong báo cáo PDF theo yêu cầu giảng viên. Không quy đổi số commit thành tỷ lệ đóng góp; lịch sử Git phải phản ánh công việc thực tế.

## 5. Kiểm thử và triển khai

Xem [kết quả, phạm vi kiểm thử và hướng dẫn triển khai](laravel/README.md#6-kiểm-thử).
### Kết quả bổ sung ngày 13/12/2026

| Hạng mục | Kết quả |
|---|---|
| Đổi trả và hoàn kho trên hosting | Quần jean nam Levi's (#31), yêu cầu #1 của đơn #8, biến thể Xanh / 29, số lượng 1: tổng tồn kho 15 → 14 → 15 sau khi duyệt đổi trả. |
| Kiểm thử bảo mật VNPay trên local | 5/5 ca đạt, 6 assertions (`VnpayCallbackSecurityTest`). |
| Kiểm thử xác thực và phân quyền trên local | 8/8 ca đạt, 10 assertions (`AccessControlTest`). |
| IPN thực tế | Chưa nhận IPN xác nhận trên hosting; không coi các ca kiểm thử chữ ký là minh chứng thanh toán hoàn tất. |

Video demo: [LTW04 – Nhóm 08 – Fashion Store](https://youtu.be/u_zv7TN6wlg). Báo cáo PDF được nộp kèm hồ sơ đồ án; link video, website và mã commit cuối cùng được ghi trong báo cáo. Website cần duy trì hoạt động đến khi công bố điểm.
