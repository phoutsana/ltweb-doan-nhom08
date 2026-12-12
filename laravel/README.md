# Fashion Store – LTW04 – Nhóm 08

Trường Đại học Sư phạm – Đại học Đà Nẵng, Khoa Toán – Tin. Học phần Thiết kế và Lập trình web, HK1 2026–2027.

Đề tài: Cửa hàng thời trang có biến thể sản phẩm và thanh toán trực tuyến. Bản Laravel kế thừa website PHP của nhóm qua các bài tập 2–7. Không xóa mã cũ hoặc lịch sử Git.

## 1. Môi trường

- Laravel 12.77.0 (phiên bản theo composer.lock), PHP >= 8.2, Composer 2, MariaDB 10.4.32 trên XAMPP (hoặc MySQL/MariaDB tương thích các migration).
- HTML5, CSS, JavaScript thuần, Bootstrap 5.3.3 (CSS cục bộ từ tài nguyên gốc, sử dụng ở khu vực quản trị), Blade, Eloquent / Query Builder, Chart.js 4.4.9 (CDN được ghim phiên bản).
- PHP cần các extension Laravel yêu cầu, PDO MySQL, mbstring, fileinfo; bật MySQL trên XAMPP. Không cần npm hoặc Vite cho giao diện này.
- Chỉ thư mục `laravel/public` được dùng làm document root của bản triển khai. Không công khai thư mục PHP cũ, `.env`, database, storage hoặc vendor.

## 2. Cập nhật bản đang chạy trên máy Chu (ưu tiên)

1. Dừng PHP server và ngrok; sao lưu thư mục `laravel` hiện tại và xuất bản sao CSDL qua phpMyAdmin.
2. Giải nén ZIP. Sao chép thư mục `laravel` trong ZIP vào thư mục dự án `ltweb-doan-nhom08` đang chứa `laravel`, chọn hợp nhất và Replace. Không tạo `laravel/laravel`. Không xóa thư mục hiện có. ZIP không chứa `.env`, vendor, log, session, cache, DB SQLite hay khóa bí mật.
3. Mở Terminal trong thư mục `laravel` hiện có, chạy `php artisan optimize:clear`, `php artisan route:list --path=quan-tri`, `php artisan serve --port=8001`.
4. Đăng nhập bằng Admin cũ rồi vào `http://127.0.0.1:8001/quan-tri`. Không chạy seed hay migrate:fresh vào CSDL đang dùng. Bản này không thay đổi cấu trúc Migration.

## 3. Cài mới trên máy khác hoặc hosting

Tại thư mục `laravel`:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Tạo CSDL MariaDB riêng (không trùng CSDL PHP cũ). Chỉnh DB_CONNECTION=mariadb, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD trong `.env`. Chỉ dùng root khi cài local. Giữ SESSION_DRIVER=file, CACHE_STORE=file, QUEUE_CONNECTION=sync nếu chưa thiết lập dịch vụ khác. Chỉnh APP_URL theo URL chạy.

Trên **CSDL mới, trống**, chạy:

```powershell
php artisan migrate --seed
php artisan serve --port=8001
```

Trên CSDL thử nghiệm có thể chạy `php artisan migrate:fresh --seed` để chứng minh dựng lại dữ liệu từ đầu. Lệnh này xóa toàn bộ bảng trong CSDL đang kết nối: không chạy trên bản đang dùng, không chạy trên hosting có dữ liệu thật. Migration gốc dùng SQL MariaDB/MySQL, không dùng SQLite cho các migration nghiệp vụ.

Cấu hình `VNP_TMN_CODE`, `VNP_HASH_SECRET`, `VNP_PAY_URL`, `VNP_RETURN_URL` từ Merchant Sandbox của nhóm trong `.env`. Chưa có khóa mới/URL IPN thì dùng COD để kiểm thử phần quản trị. Đừng dùng tiền thật; không tạo IPN giả trên môi trường công khai. Cần cấp lại khóa đã từng xuất hiện trong ảnh và không đưa khóa vào Git. IPN chính thức là `https://<hosting>/vnpay-ipn`, phải được VNPay cấu hình cho đúng Merchant.

## 4. Tài khoản mẫu (chỉ localhost)

| Vai trò | Email | Mật khẩu mẫu |
|---|---|---|
| Khách | Không cần đăng nhập | — |
| Khách hàng | khach1@gmail.com | 555555 |
| Nhân viên xử lý đơn | nhanvien@fashionstore.com | NhanVien@123 |
| Quản trị viên | admin@fashionstore.com | 123456 |

Nếu đã đổi mật khẩu, dùng mật khẩu hiện tại. Không sử dụng mật khẩu mẫu trên hosting công khai. Trước khi seed production, đặt các biến `LTW04_ADMIN_PASSWORD`, `LTW04_CUSTOMER1_PASSWORD`, `LTW04_CUSTOMER2_PASSWORD`, `LTW04_STAFF_PASSWORD` khác nhau, đủ mạnh (khuyến nghị 12 ký tự trở lên), rồi chạy migrate/seed trước khi cache config. Với CSDL đã seed, đổi mật khẩu trong khu vực tài khoản trước khi công khai.

## 5. Chức năng – URL – quyền truy cập

| Chức năng | URL | Vai trò |
|---|---|---|
| Trang chủ | `/` | Mọi người |
| Danh sách, tìm kiếm, lọc giá/danh mục, sắp xếp, phân trang | `/san-pham` | Mọi người |
| Chi tiết, màu × cỡ, ảnh, tồn kho | `/san-pham/{id}` | Mọi người |
| Giỏ hàng theo biến thể | `/gio-hang` | Mọi người |
| Đăng ký / đăng nhập | `/dang-ky`, `/dang-nhap` | Khách |
| Tài khoản / đổi mật khẩu | `/tai-khoan` | Đã đăng nhập |
| Đặt hàng COD / VNPay | `/dat-hang` | Khách hàng |
| Đơn của tôi / chi tiết / hủy COD / yêu cầu đổi trả | `/don-hang`, `/don-hang/{id}` | Chủ đơn |
| Thanh toán VNPay Sandbox | `/thanh-toan/{id}` | Chủ đơn |
| Return URL, IPN | `/vnpay-return`, `/vnpay-ipn` | Cổng; xác thực chữ ký |
| Tổng quan, lọc ngày, Chart.js | `/quan-tri` | Admin |
| Danh mục thêm/sửa/xóa/ảnh | `/quan-tri/danh-muc` | Admin |
| Sản phẩm thêm/sửa/xóa, biến thể, ảnh theo màu | `/quan-tri/san-pham` | Admin |
| Điều chỉnh kho và lịch sử | `/quan-tri/ton-kho` | Admin |
| Xử lý đơn theo trạng thái hợp lệ | `/quan-tri/don-hang` | Admin, nhân viên |
| Đổi trả trong 7 ngày | `/quan-tri/doi-tra` | Admin, nhân viên |
| Bảng đối soát (chỉ đọc) | `/quan-tri/doi-soat` | Admin, nhân viên |
| Tài khoản, vai trò, khóa tài khoản | `/quan-tri/tai-khoan` | Admin |
| Đánh giá / liên hệ cũ | `/quan-tri/danh-gia`, `/quan-tri/lien-he` | Admin |
| REST đọc danh sách / chi tiết | GET `/api/san-pham`, `/api/san-pham/{id}` | Công khai |
| REST ghi, cập nhật kho | PATCH `/api/bien-the/{id}/ton-kho` | Admin + session + CSRF |

Middleware `PhanQuyen` kiểm tra vai trò và trạng thái; kiểm tra chủ đơn trong Controller/Service. Mọi thao tác ghi trên web dùng CSRF, validation, query có binding. API trả JSON; ví dụ kiểm thử trong `api.http`. Biến thể và điều chỉnh kho sử dụng `fetch + JSON`; form HTML vẫn dùng được khi tắt JS. Hạn chế xóa sản phẩm/biến thể đã có đơn, không xóa đơn hay giao dịch để giữ đối soát. Đổi trả hoàn kho khi đã nhận lại hàng; việc hoàn tiền/gửi hàng thay thế được nhân viên thực hiện ngoài hệ thống. Không tạo nút xác nhận VNPay thủ công.

## 6. Kiểm thử tại localhost

- `php artisan test --filter=Ltw04StateTest` (logic chuyển trạng thái và HMAC; không truy cập CSDL nghiệp vụ). Các migration MariaDB không chạy với config SQLite mặc định của test Laravel; không coi ExampleTest là kiểm thử tích hợp.
- Admin: vào trang tổng quan, xem biểu đồ và lọc ngày; tạo danh mục/sản phẩm thử, thêm hai màu/cỡ và ảnh theo màu; sửa, kiểm tra duplicate và xóa có xác nhận; điều chỉnh kho +1 rồi -1; thử tồn âm; thử upload tệp không phải ảnh.
- Nhân viên: vào đơn hàng, đổi trả, đối soát; truy cập `/quan-tri/san-pham` và `/quan-tri/tai-khoan` phải 403. Khách hàng vào quản trị phải 403; khách chưa đăng nhập phải chuyển đến đăng nhập.
- COD: tạo đơn mới, admin/nhân viên xác nhận, đang giao, hoàn tất. Khách gửi đổi/trả trong 7 ngày kể từ hoàn tất; duyệt khi nhận hàng, hoàn kho đúng một lần. Thử đơn đã hủy không được chuyển lại. Thử vượt số lượng đã mua và yêu cầu quá 7 ngày trên CSDL thử nghiệm.
- Chạy các request `api.http` với session/CSRF hợp lệ của từng vai trò; không lưu cookie/CSRF thật vào repository. Chụp Network cho GET biến thể và PATCH kho.
- Thử hai trình duyệt đặt cùng biến thể tồn kho 1: chỉ một đơn thành công; không âm kho. Thực hiện trên dữ liệu thử riêng hoặc sản phẩm thử được tạo riêng.
- Kiểm tra Responsive 360 px, W3C 0 lỗi HTML và Lighthouse Accessibility >=90 trên 3 trang chính. Chưa có kết quả đo chính thức; phải ghi kết quả thực tế.
- VNPay: tạo đơn, chuyển Sandbox, Return URL, IPN thật thành công/thất bại; kiểm tra sai chữ ký/sai tiền và IPN lặp; không trừ/hoàn kho hai lần. Test HMAC đơn thuần không thay thế test IPN thật. Đang chờ VNPay hướng dẫn Merchant; chưa đánh dấu đạt thanh toán thành công.
- Hình ảnh mẫu cũ có một số màu dùng cùng ảnh: dùng quản trị biến thể để bổ sung ảnh sản phẩm đúng màu. Không cần tạo ảnh giả.

## 7. Triển khai đúng yêu cầu giảng viên

- Deploy trên hosting/VPS/cloud chạy PHP 8.2+, Composer, MariaDB/MySQL, HTTPS, document root `laravel/public`; không dùng ngrok làm link nộp. Ngrok chỉ dùng để kiểm thử IPN tạm thời.
- Cấu hình APP_ENV=production, APP_DEBUG=false, APP_URL=https://..., SESSION_SECURE_COOKIE=true, SESSION_HTTP_ONLY=true, SESSION_SAME_SITE=lax; cấu hình VNP_RETURN_URL HTTPS. Bảo vệ uploads khỏi thực thi PHP (Nginx: chỉ phục vụ file ảnh, không xử lý PHP trong images/uploads; Apache có .htaccess đi kèm). Cấp quyền ghi cho storage, bootstrap/cache, public/images/uploads. Tài khoản CSDL ứng dụng chỉ SELECT/INSERT/UPDATE/DELETE sau khi migration bằng tài khoản có quyền DDL.
- Chạy migration/seed trên CSDL mới trước khi đổi sang tài khoản DB quyền tối thiểu. Chạy `php artisan optimize` sau khi xong cấu hình; thiết lập cron `* * * * * cd /path/to/laravel && php artisan schedule:run >> /dev/null 2>&1` để hết hạn giữ hàng mỗi phút (cũng có kiểm tra khi mở đơn).
- Chart.js lấy từ CDN jsDelivr bản 4.4.9. Nếu mạng chặn CDN, tải file UMD chính thức cùng giấy phép vào `public/js/` và sửa đường dẫn script trong view `quan-tri/tong-quan.blade.php`; bảng dữ liệu vẫn hiển thị khi không tải được biểu đồ.
- Giữ kho GitHub chung của nhóm, tag btn7, nhánh feature/laravel và main; thành viên tự commit phần việc thực tế, không commit `.env`, vendor, session, log, database dump hoặc mật khẩu thật. Mỗi thành viên ghi công việc, tỉ lệ đóng góp thật vào báo cáo và ký xác nhận. Không tạo commit giả. Bổ sung video YouTube, link hosting, báo cáo PDF.

## 8. Tình trạng bản cập nhật

Bản Laravel hợp nhất từ ZIP mới nhất của nhóm. Thêm quản trị, đơn hàng/đổi trả, bảng đối soát, thống kê, REST API, bảo mật header. Giữ nguyên mã giỏ hàng, dịch vụ đặt hàng, VNPay và Migration gốc; bổ sung màn hình đổi trả vào chi tiết đơn. Chỉ giữ dữ liệu mẫu từ nguồn cũ; không đưa log/session/CSDL đang chạy hay .env vào gói. Không triển khai, không xác nhận kết quả kiểm thử tích hợp thay người dùng. Kết quả đã kiểm tra ở môi trường xây dựng: PHP lint, JS syntax, kiểm tra Route/View tĩnh và logic trạng thái/HMAC. Cần chạy thực tế trên MariaDB/Composer của nhóm.


## Mở rộng LTW04: Mã giảm giá

- Chạy `php artisan migrate` để thêm bảng `ma_giam_gia` và hai cột lịch sử trên `don_hang`. Không dùng `migrate:fresh` trên dữ liệu đang sử dụng.
- Quản trị: `/quan-tri/ma-giam-gia`, tạo mã phần trăm 1–90, đơn tối thiểu, hạn sử dụng (ngày Việt Nam), bật/tắt. Ví dụ FASHION10 giảm 10%, đơn từ 300.000 đ. Không tự tạo mã trên production.
- Khách: chọn hàng, xác nhận đặt hàng, nhập mã và bấm Áp dụng; tổng thanh toán được tính lại trên server. Bỏ mã để trở về giá gốc.
- Mỗi đơn một mã; mã dùng nhiều lần, không giới hạn lượt; không tự động hoàn tiền. Đơn lưu mã và số tiền giảm tại lúc đặt, giá biến thể không đổi. COD và giao dịch VNPay cùng dùng tổng sau giảm; IPN, giữ/hủy/hoàn kho không đổi.
- Kiểm thử thuần: `php artisan test --filter=Ltw04CouponTest`. Kiểm thử chức năng trên cơ sở dữ liệu local: mã hợp lệ, sai, hết hạn/tắt, dưới mức tối thiểu, bỏ mã, COD giảm giá và hủy đơn hoàn kho, VNPay đối chiếu số tiền sau giảm.
