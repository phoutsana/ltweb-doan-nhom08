# Fashion Store — Hướng dẫn kỹ thuật LTW04

Dự án Laravel của nhóm 08. Thông tin đề tài và danh sách thành viên: [README gốc](../README.md).

- Website: https://fashionnhom08.alwaysdata.net/
- Video demo: https://youtu.be/CbrU55kdmCk
- Laravel 12.77.0; PHP >= 8.2 (hosting PHP 8.3); Composer; MariaDB/MySQL.
- Blade, HTML5/CSS3, Bootstrap, JavaScript Fetch API, Chart.js.
- Bản Laravel dùng migrations và seeders riêng, không nhập đè schema của bản PHP Bài tập 7.

## 1. Cấu trúc mã nguồn

| Đường dẫn | Vai trò |
|---|---|
| `app/Http/Controllers/` | Điều phối request, validation, nghiệp vụ |
| `app/Http/Middleware/` | Xác thực và phân quyền |
| `app/Models/`, `app/Services/` | Dữ liệu, đặt hàng, tồn kho, thanh toán, mã giảm giá |
| `routes/web.php`, `routes/console.php` | Route web, REST và tác vụ định kỳ |
| `resources/views/` | Giao diện Blade và layout |
| `public/` | Tài nguyên CSS, JS, hình ảnh; document root khi triển khai |
| `database/migrations/`, `database/seeders/` | Cấu trúc và dữ liệu mẫu |
| `tests/`, `api.http` | Kiểm thử và ví dụ request API |

## 2. Cài đặt mới trên localhost

Cần PHP, Composer và MariaDB/MySQL đang hoạt động. Mở PowerShell trong thư mục `laravel/`.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Chỉ sao chép `.env.example` và tạo APP_KEY khi cài mới, không ghi đè `.env` của bản đang chạy.

Tạo một CSDL MariaDB/MySQL **mới và trống**. Điền các biến kết nối trong `.env` của riêng máy:

```ini
APP_ENV=local
APP_URL=http://127.0.0.1:8001
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ltweb_nhom08_laravel
DB_USERNAME=TEN_TAI_KHOAN_DB
DB_PASSWORD=MAT_KHAU_DB_RIENG
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Thay tên CSDL nếu đã tồn tại. Điền thông tin DB hợp lệ, không commit `.env`. Cấu hình mật khẩu thử của các vai trò trước khi seed (xem mục 3).

```powershell
php artisan migrate --seed
php artisan storage:link
php artisan serve --port=8001
```

`storage:link` chỉ cần khi liên kết chưa tồn tại. Mở http://127.0.0.1:8001/. Xem các route bằng `php artisan route:list`.

Chỉ dùng `php artisan migrate:fresh --seed` trên CSDL kiểm thử riêng được phép xóa hoàn toàn. Migration nghiệp vụ cần MariaDB/MySQL, không dùng SQLite mặc định. Không chạy lệnh này trên hosting hoặc CSDL đang sử dụng.

## 3. Tài khoản thử nghiệm

| Vai trò | Email mẫu | Mật khẩu khi tạo dữ liệu mẫu |
|---|---|---|
| Quản trị viên | `admin@fashionstore.com` | Biến `LTW04_ADMIN_PASSWORD` trong `.env` |
| Khách hàng | `khach1@gmail.com` | Biến `LTW04_CUSTOMER1_PASSWORD` trong `.env` |
| Nhân viên | `nhanvien@fashionstore.com` | Biến `LTW04_STAFF_PASSWORD` trong `.env` |

Các biến trên dùng khi seed tài khoản mới. Nếu mật khẩu đã được đổi trong hệ thống thì dùng mật khẩu mới; sửa `.env` không tự cập nhật mật khẩu trong CSDL. Khi cài mới, đặt mật khẩu thử riêng cho từng vai trò (bao gồm biến `LTW04_CUSTOMER2_PASSWORD` nếu tạo khách hàng mẫu thứ hai). Tài khoản thử trên hosting được cung cấp cho giảng viên qua kênh riêng, không đưa mật khẩu quản trị hoặc nhân viên đang dùng lên kho công khai.

## 4. Bảng chức năng – URL

URL dưới đây là đường dẫn tương đối so với APP_URL.

| Chức năng | URL | Vai trò |
|---|---|---|
| Trang chủ | `/` | Mọi người |
| Danh sách, tìm kiếm, lọc, sắp xếp | `/san-pham` | Mọi người |
| Chi tiết, biến thể, ảnh theo màu, gợi ý size | `/san-pham/{id}` | Mọi người |
| Giỏ hàng theo biến thể | `/gio-hang` | Mọi người |
| Đăng ký / đăng nhập | `/dang-ky`, `/dang-nhap` | Khách |
| Tài khoản / đổi mật khẩu | `/tai-khoan` | Đã đăng nhập |
| Đặt hàng, áp dụng hoặc bỏ mã giảm giá | `/dat-hang` | Khách hàng |
| Đơn hàng cá nhân, chi tiết, hủy COD, yêu cầu đổi trả | `/don-hang`, `/don-hang/{id}` | Chủ đơn |
| Thanh toán VNPay Sandbox | `/thanh-toan/{id}` | Chủ đơn |
| Return URL, IPN | `/vnpay-return`, `/vnpay-ipn` | Kiểm tra chữ ký; Return hiển thị, IPN cập nhật |
| Tổng quan, lọc ngày, biểu đồ | `/quan-tri` | Admin |
| Quản lý danh mục | `/quan-tri/danh-muc` | Admin |
| Quản lý sản phẩm và biến thể | `/quan-tri/san-pham` | Admin |
| Điều chỉnh và lịch sử tồn kho | `/quan-tri/ton-kho` | Admin |
| Quản lý mã giảm giá | `/quan-tri/ma-giam-gia` | Admin |
| Xử lý đơn hàng | `/quan-tri/don-hang` | Admin, nhân viên |
| Đổi trả trong 7 ngày | `/quan-tri/doi-tra` | Admin, nhân viên |
| Đối soát thanh toán | `/quan-tri/doi-soat` | Admin, nhân viên |
| Tài khoản và phân quyền | `/quan-tri/tai-khoan` | Admin |
| Quản lý đánh giá / liên hệ | `/quan-tri/danh-gia`, `/quan-tri/lien-he` | Admin |
| REST danh sách / chi tiết | GET `/api/san-pham`, `/api/san-pham/{id}` | Công khai |
| REST cập nhật tồn kho | PATCH `/api/bien-the/{id}/ton-kho` | Admin + session + CSRF |

Middleware `PhanQuyen` kiểm tra vai trò và trạng thái tài khoản. Controller/Service kiểm tra chủ sở hữu đơn; thao tác ghi sử dụng validation, CSRF và truy vấn có binding. REST trả JSON, ví dụ trong `api.http`. Biến thể và điều chỉnh kho sử dụng Fetch API; cần kiểm chứng biểu mẫu nghiệp vụ khi tắt JavaScript trên bản cuối.

## 5. Nghiệp vụ chính và mở rộng

- Biến thể sản phẩm có tổ hợp màu và cỡ duy nhất, SKU, giá, tồn kho và ảnh. Giỏ hàng giữ từng biến thể riêng biệt.
- Đặt hàng dùng transaction, khóa dòng và trừ kho có điều kiện; kiểm tra tồn kho trên server. Hủy đơn phù hợp trạng thái phải hoàn kho một lần. Không xóa giao dịch hoặc đơn để giữ lịch sử đối soát.
- Đổi trả trong 7 ngày từ khi hoàn tất đơn, hoàn kho khi đã nhận lại hàng theo quy trình. Hoàn tiền hoặc gửi hàng thay thế do nhân viên thực hiện ngoài hệ thống.
- Mã giảm giá: mỗi đơn một mã, phần trăm giảm, đơn tối thiểu, hạn sử dụng, bật/tắt. Mã và số tiền giảm lưu tại lúc đặt; tổng tiền được tính lại trên server. Hai mã đã tạo trên hosting ngày 12/12/2026: FASHION10 (10%, tối thiểu 100.000 đ), FASHION20 (20%, tối thiểu 500.000 đ), hết hạn 31/12/2026. Mã trên CSDL mới cần được admin tạo lại.
- Gợi ý kích cỡ: dùng chiều cao và cân nặng hoặc vòng eo theo nhóm sản phẩm; kiểm tra kích cỡ có bán và tồn kho theo màu. Kết quả chỉ tham khảo, không bảo đảm vừa mọi dáng người; không lưu số đo.

### VNPay Sandbox

Cấu hình `VNP_TMN_CODE`, `VNP_HASH_SECRET`, `VNP_PAY_URL`, `VNP_RETURN_URL` bằng thông tin thử nghiệm hợp lệ trong `.env`. Không dùng tiền thật, không chia sẻ khóa bí mật.

- Return URL hosting: `https://fashionnhom08.alwaysdata.net/vnpay-return`.
- IPN URL hosting: `https://fashionnhom08.alwaysdata.net/vnpay-ipn`.
- Tạo giao dịch với HMAC-SHA512 và tổng tiền sau giảm giá. Đơn VNPay giữ kho 15 phút.
- Return URL chỉ hiển thị kết quả. IPN xác minh chữ ký, đơn, số tiền và trạng thái, xử lý có điều kiện để tránh cập nhật lặp.
- Hoàn kho khi hết hạn hoặc thanh toán thất bại; đã kiểm thử tích hợp các tình huống IPN lặp, IPN đến trước Return và hoàn kho trên local. Cần kiểm thử thêm IPN lỗi, gửi lặp và xác minh lịch hết hạn trên hosting.
- Cập nhật cuối kỳ: đã xác nhận IPN thực tế trên hosting với đơn #12 qua NCB Sandbox; 350.000 đ giảm 35.000 đ (FASHION10), còn 315.000 đ. Chữ ký hợp lệ, số tiền khớp, nguồn `vnpay_ipn`; đơn chuyển sang Đã thanh toán. Không dùng tiền thật, không giả lập callback hoặc xác nhận thanh toán bằng tay trên bản công khai.

## 6. Kiểm thử

Lệnh kiểm thử tại thư mục `laravel/`:

```powershell
php artisan test --filter=Ltw04StateTest
php artisan test --filter=Ltw04CouponTest
php artisan test --filter=VnpayCallbackSecurityTest
php artisan test --filter=AccessControlTest
node --test tests/js/ltw04-size-guide.test.cjs
composer audit --locked
```

Các unit test không thay thế kiểm thử tích hợp trên MariaDB/MySQL. Node.js chỉ cần cho bài kiểm thử JavaScript nêu trên. Không dùng dữ liệu thật, cookie hoặc CSRF token thật trong `api.http` đã commit.

### Kết quả đã có minh chứng (12/12/2026)

| Hạng mục | Kết quả ghi nhận |
|---|---|
| REST API | 10/10 ca trên localhost |
| Mã giảm giá | 6 unit test, 8 assertions đạt; kiểm thử mã sai, đơn tối thiểu, bỏ mã và đặt COD |
| Gợi ý size | Đã thử size chữ, size số, dữ liệu không hợp lệ và hết hàng; chạy được trên hosting |
| COD có mã giảm giá trên hosting | Đơn #1: 400.000 đ - 40.000 đ = 360.000 đ |
| Biến thể và kho | Đã thử trừ kho khi đặt và hoàn kho khi hủy COD; ảnh đổi theo màu |
| Phân quyền | Nhân viên bị từ chối quản lý sản phẩm; admin bị từ chối đặt hàng bằng vai trò quản trị |
| W3C (bản trước cập nhật cuối) | 0 lỗi trên trang chủ, danh sách, chi tiết |
| Lighthouse Accessibility (bản trước cập nhật cuối) | Trang chủ 92, danh sách 96, chi tiết 92 |
| Responsive 360px | Đã sửa tràn ngang trang chi tiết và lỗi Menu điện thoại; cần kiểm tra bản cuối |
| VNPay localhost | Đã chuyển đến Sandbox với số tiền 440.000 đ sau giảm giá; 13/13 ca kiểm thử VNPay đạt (5 ca chữ ký, 8 ca tích hợp IPN/hoàn kho). |

### Kết quả bổ sung có minh chứng (13/12/2026)

| Hạng mục | Kết quả ghi nhận |
|---|---|
| Đổi trả / hoàn kho (hosting) | Đơn #8, yêu cầu đổi trả #1, quần jean nam Levi's (#31), biến thể Xanh / 29, số lượng 1. Tổng tồn kho giảm 15 → 14 sau khi mua, tăng lại 14 → 15 sau khi quản trị duyệt. Kết quả đạt đối với tổng tồn kho. |
| Tồn kho theo biến thể sau duyệt | Xanh / 29: 5; Xanh / 30: 6; Xanh / 31: 4; tổng 15. Chưa có ảnh tồn kho riêng của từng biến thể trước khi duyệt để so sánh. |
| VNPay Sandbox (hosting) | Cập nhật cuối kỳ: IPN xác nhận thành công đơn #12 qua NCB Sandbox, 315.000 đ; chữ ký hợp lệ và đối soát khớp. |
| `VnpayCallbackSecurityTest` (local) | 5 tests passed, 6 assertions; 0,55 giây theo lần chạy ghi nhận. |
| `AccessControlTest` (local) | 8 tests passed, 10 assertions; 0,57 giây theo lần chạy ghi nhận. |

Hai bộ kiểm thử bổ sung đạt 13/13 ca (16 assertions) trong hai lần chạy riêng:

- VNPay: chấp nhận chữ ký hợp lệ, từ chối chữ ký sai, từ chối số tiền bị sửa sau khi ký, từ chối mã merchant sai và từ chối yêu cầu thiếu chữ ký. Dùng khóa kiểm thử, không xác nhận giao dịch thật; bộ kiểm thử chữ ký này không bao gồm trường hợp số tiền đã ký hợp lệ nhưng khác số tiền trong CSDL, callback lặp hoặc hoàn kho qua IPN. Các tình huống này được kiểm thử riêng trong bộ `VnpayIpnIntegrationTest` trên local (8/8 ca, 230 assertions).
- Phân quyền: 5 ca HTTP kiểm tra chặn truy cập trái phép (khách chưa đăng nhập, khách vào quản trị, nhân viên vào quản lý sản phẩm, admin vào khu vực đơn riêng của khách); 3 ca kiểm tra trực tiếp middleware với vai trò hợp lệ của khách hàng, nhân viên và admin. Không tạo tài khoản thật hay thay đổi CSDL hosting; không thay thế kiểm thử quyền sở hữu từng đơn hàng hoặc kiểm thử toàn bộ nghiệp vụ.

### Các kiểm thử còn cần hoàn tất hoặc đối chiếu lại

- Tắt JavaScript: kiểm tra các chức năng nghiệp vụ chính và biểu mẫu dự phòng.
- Đã có ca hai khách tranh mua biến thể tồn kho 1 với một đơn thành công; cần kiểm thử đồng thời có kiểm soát nếu đánh giá khả năng xử lý song song.
- Đã kiểm tra khách khác không xem được đơn và nhân viên không truy cập được quản lý sản phẩm; bổ sung kiểm thử hủy đơn của người khác, các URL quản trị còn lại và tài khoản bị khóa.
- Dựng lại CSDL trên DB thử riêng; kiểm tra khóa ngoại, UNIQUE, CHECK, số sản phẩm mẫu và tài khoản vai trò.
- Thử CRUD trùng dữ liệu, khóa ngoại, upload sai loại, xóa có xác nhận; đổi trả quá hạn, vượt số lượng và duyệt lặp. Ca hoàn kho tổng sau duyệt đổi trả đã đạt (15 → 14 → 15); cần kiểm tra chống hoàn kho lặp và đối chiếu riêng biến thể nếu muốn xác nhận đầy đủ.
- Đo lại W3C 0 lỗi và Lighthouse Accessibility >=90 ở ba trang chính trên bản cuối; kiểm tra responsive 360px.
- VNPay trên Sandbox: đã xác nhận IPN thành công đơn #12 trên hosting. Các tình huống sai chữ ký, sai số tiền, IPN lặp, IPN đến trước Return, thất bại và hết hạn đã được kiểm thử trên local. Cần kiểm thử thêm IPN lỗi, gửi lặp và xác minh lịch hết hạn trên hosting; kiểm thử local không thay thế callback thực tế. Không ghi PASS cho trường hợp chưa thử.
- Rà soát bảo mật, quyền DB tối thiểu (chưa đạt theo minh chứng hiện có) và xác nhận các cấu hình triển khai.

## 7. Triển khai và bảo trì

Máy chủ Alwaysdata: document root là `laravel/public`, HTTPS, `APP_ENV=production`, `APP_DEBUG=false`. Đặt thông tin DB và khóa riêng trong `.env`; sử dụng cookie Secure, HttpOnly và SameSite phù hợp. Cấp quyền ghi cho `storage`, `bootstrap/cache` và thư mục ảnh tải lên cần thiết; không cho thực thi PHP trong thư mục ảnh tải lên.

Lần cài mới: cài Composer dependencies, cấu hình môi trường, migration/seed trên CSDL mới; sử dụng tài khoản DB nghiệp vụ với quyền tối thiểu sau khi cài đặt (migration cần quyền DDL phù hợp).

Khi cập nhật bản đang chạy:

1. Sao lưu mã nguồn và CSDL, kiểm tra bản sao lưu.
2. Chỉ cập nhật file thay đổi, giữ nguyên `.env`, ảnh tải lên và dữ liệu.
3. Chạy migration mới nếu có, xóa cache và đưa ứng dụng hoạt động lại.
4. Kiểm tra các chức năng bị ảnh hưởng.

```bash
php artisan migrate --force
php artisan optimize:clear
```

Không chạy Seeder hoặc `migrate:fresh` trên CSDL hosting đang dùng. Với đơn VNPay hết hạn, có cơ chế kiểm tra khi mở đơn; nếu dùng lịch định kỳ, xác minh `php artisan schedule:list` rồi cấu hình Scheduled Tasks trên Alwaysdata gọi `php artisan schedule:run` theo lịch phù hợp. Không chạy tiến trình nền dài hạn bằng SSH.

Website cần duy trì hoạt động cho đến khi công bố điểm. Không công khai mật khẩu, khóa bí mật, bản sao DB hoặc log có dữ liệu nhạy cảm. Các thay đổi bảo mật cần được kiểm tra trước khi triển khai.
