<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class FashionStoreSeeder extends Seeder
{
    public function run(): void
    {
        // Seed a new database only. Never overwrite existing business data.
        DB::transaction(function (): void {
            $tables = [
                'nguoi_dung',
                'danh_muc',
                'san_pham',
                'san_pham_bien_the',
                'danh_gia_san_pham',
                'lien_he',
                'thanh_vien',
                'tv_du_an',
                'tv_luu_but',
                'tv_thoi_khoa_bieu',
                'tv_ky_nang',
                'tv_muc_tieu',
                'tv_cau_hoi',
                'tv_ket_qua_trac_nghiem',
            ];
            foreach ($tables as $table) {
                if (DB::table($table)->exists()) {
                    throw new RuntimeException("Seeder requires empty tables; data already exists in {$table}.");
                }
            }

            $now = now()->format('Y-m-d H:i:s');

            $samplePasswords = [];
            foreach (['LTW04_ADMIN_PASSWORD','LTW04_CUSTOMER1_PASSWORD','LTW04_CUSTOMER2_PASSWORD'] as $key) {
                $password = env($key);
                if ((!app()->environment('local','testing') || $password) && (!is_string($password) || strlen($password)<12 || strlen($password)>72)) {
                    throw new RuntimeException("Set {$key} (12-72 bytes) for deployed sample accounts.");
                }
                $samplePasswords[$key] = $password ? Hash::make($password) : null;
            }
            // 3 original sample accounts; use environment overrides on a deployed database.
            DB::table('nguoi_dung')->insert([
                ['id' => 1, 'email' => 'admin@fashionstore.com', 'mat_khau' => $samplePasswords['LTW04_ADMIN_PASSWORD'] ?? '$2y$12$qnkKZ0.YN9ep1tYUYNtcBuSHOnBRxolTR5.Zf3pi9UEnUWnGBiPCa', 'ho_ten' => 'Quản trị viên', 'vai_tro' => 'quan_tri', 'trang_thai' => 'hoat_dong', 'ngay_tao' => $now],
                ['id' => 2, 'email' => 'khach1@gmail.com', 'mat_khau' => $samplePasswords['LTW04_CUSTOMER1_PASSWORD'] ?? '$2y$10$jMd3STvdUHTq/dcPXWLI2exernFtpfkb11hYIVKT7VBv2iuUNZ68K', 'ho_ten' => 'Nguyễn Văn Khách', 'vai_tro' => 'khach_hang', 'trang_thai' => 'hoat_dong', 'ngay_tao' => $now],
                ['id' => 3, 'email' => 'khach2@gmail.com', 'mat_khau' => $samplePasswords['LTW04_CUSTOMER2_PASSWORD'] ?? '$2y$12$PhC3rHCu.sFH.KAsbShsyeZUFYL11gK4bZuT1b0oKkNQRYemyon4y', 'ho_ten' => 'Trần Thị Mua', 'vai_tro' => 'khach_hang', 'trang_thai' => 'hoat_dong', 'ngay_tao' => $now],
            ]);

            // 5 rows from the original sample SQL.
            DB::table('danh_muc')->insert([
                ['id' => 1, 'ten' => 'Áo Nam', 'slug' => 'ao-nam', 'anh' => 'images/ao-thun-nam.jpg', 'trang_thai' => 1],
                ['id' => 2, 'ten' => 'Quần Nam', 'slug' => 'quan-nam', 'anh' => 'images/quan-jean-nam.jpg', 'trang_thai' => 1],
                ['id' => 3, 'ten' => 'Thời Trang Nữ', 'slug' => 'thoi-trang-nu', 'anh' => 'images/dam-nu-1.jpg', 'trang_thai' => 1],
                ['id' => 4, 'ten' => 'Phụ Kiện', 'slug' => 'phu-kien', 'anh' => 'images/phu-kien-1.jpg', 'trang_thai' => 1],
                ['id' => 5, 'ten' => 'Bộ Sưu Tập Cũ', 'slug' => 'bo-suu-tap-cu', 'anh' => 'images/ao-bomber-nam.jpg', 'trang_thai' => 1],
            ]);

            // 31 rows from the original sample SQL.
            DB::table('san_pham')->insert([
                ['id' => 1, 'danh_muc_id' => 1, 'ten' => 'Áo thun nam basic', 'gia' => 150000, 'ton_kho' => 50, 'anh' => 'images/ao-thun-nam.jpg', 'mau_sac' => 'Xanh', 'kich_thuoc' => 'M, L, XL', 'video' => 'https://www.youtube.com/embed/Q4T5uVfQ03w?si=dF3zYc-sNa3FOJVl', 'mo_ta' => 'Áo thun nam thiết kế đơn giản, dễ phối đồ.', 'ngay_tao' => $now],
                ['id' => 2, 'danh_muc_id' => 3, 'ten' => 'Áo sơ mi nữ thanh lịch', 'gia' => 350000, 'ton_kho' => 20, 'anh' => 'images/ao-so-mi-nu.jpg', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'S, M, L', 'video' => 'https://www.youtube.com/embed/Hf_dMGhF7zM?si=63-j2AgRkYY17aDy', 'mo_ta' => 'Áo sơ mi nữ màu trắng, phù hợp đi học và đi làm.', 'ngay_tao' => $now],
                ['id' => 3, 'danh_muc_id' => 1, 'ten' => 'Áo khoác gió', 'gia' => 450000, 'ton_kho' => 0, 'anh' => 'images/Ao_khoac_gio.jpg', 'mau_sac' => 'Đen', 'kich_thuoc' => 'M, L, XL', 'video' => 'https://www.youtube.com/embed/C8373DrkI0w?si=BDVWzNU5Fe57z0c3', 'mo_ta' => 'Áo khoác gió nhẹ, phù hợp sử dụng khi đi ngoài trời...', 'ngay_tao' => $now],
                ['id' => 4, 'danh_muc_id' => 1, 'ten' => 'Áo polo nam', 'gia' => 220000, 'ton_kho' => 35, 'anh' => 'images/Ao_polo_nam.jpg', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'M, L, XL', 'video' => 'https://www.youtube.com/embed/1at4WHmWhzA?si=oY-qAgdjuLnLYGux', 'mo_ta' => 'Áo polo năng động, trẻ trung.', 'ngay_tao' => $now],
                ['id' => 5, 'danh_muc_id' => 1, 'ten' => 'Áo hoodie nam', 'gia' => 400000, 'ton_kho' => 15, 'anh' => 'images/ao-hoodie-nam.jpg', 'mau_sac' => 'Đen', 'kich_thuoc' => 'M, L, XL', 'video' => 'https://www.youtube.com/embed/U08_Wu7wPn8?si=imH9DASAIDKMcKSP', 'mo_ta' => 'Áo hoodie nam phong cách trẻ trung.', 'ngay_tao' => $now],
                ['id' => 6, 'danh_muc_id' => 1, 'ten' => 'Áo khoác bomber', 'gia' => 500000, 'ton_kho' => 10, 'anh' => 'images/ao-bomber-nam.jpg', 'mau_sac' => 'Đen', 'kich_thuoc' => 'L, XL', 'video' => 'https://www.youtube.com/embed/lwOYguJR95Y?si=acGZD6ajZKHAKmp4', 'mo_ta' => 'Áo khoác bomber phong cách trẻ trung.', 'ngay_tao' => $now],
                ['id' => 7, 'danh_muc_id' => 1, 'ten' => 'Áo thun nam xanh', 'gia' => 180000, 'ton_kho' => 25, 'anh' => 'images/ao-thun-xanh.jpg', 'mau_sac' => 'Xanh', 'kich_thuoc' => 'M, L', 'video' => 'https://www.youtube.com/embed/Mpii6eYHSqk?si=Mkt3-09k-iAwNHdU', 'mo_ta' => 'Áo thun nam màu xanh đơn giản và dễ mặc.', 'ngay_tao' => $now],
                ['id' => 8, 'danh_muc_id' => 3, 'ten' => 'Chân váy nữ chữ A', 'gia' => 320000, 'ton_kho' => 30, 'anh' => 'images/chan-vay-nu.jpg', 'mau_sac' => 'Đen', 'kich_thuoc' => 'S, M, L', 'video' => 'https://www.youtube.com/embed/7IO8IB0DCvY?si=0tS1NXcnzt20UhJ_', 'mo_ta' => 'Chân váy form chữ A tôn dáng, năng động và trẻ tru...', 'ngay_tao' => $now],
                ['id' => 9, 'danh_muc_id' => 2, 'ten' => 'Quần jean nam dáng suông', 'gia' => 650000, 'ton_kho' => 12, 'anh' => 'images/quan-jean-nam.jpg', 'mau_sac' => 'Đen', 'kich_thuoc' => '29, 30, 31, 32', 'video' => 'https://www.youtube.com/embed/yUdXs2msI_s?si=fwErv-M-9olib0PX', 'mo_ta' => 'Quần jean form suông, chất bò cao cấp không phai m...', 'ngay_tao' => $now],
                ['id' => 10, 'danh_muc_id' => 2, 'ten' => 'Quần kaki nam', 'gia' => 400000, 'ton_kho' => 25, 'anh' => 'images/Quan_kaki_nam.jpg', 'mau_sac' => 'Vàng Đất', 'kich_thuoc' => '29, 30, 31', 'video' => 'https://www.youtube.com/embed/CRd_dkot4BM?si=XNjcglVwoKsfcnN4', 'mo_ta' => 'Quần kaki nam phù hợp đi học và đi làm.', 'ngay_tao' => $now],
                ['id' => 11, 'danh_muc_id' => 2, 'ten' => 'Quần short nam', 'gia' => 250000, 'ton_kho' => 40, 'anh' => 'images/Quan_short_nam.jpg', 'mau_sac' => 'Đen, Trắng', 'kich_thuoc' => 'M, L, XL', 'video' => 'https://www.youtube.com/embed/ABYuNdnU7Jk?si=v4j2jiIHc-M6HOrG', 'mo_ta' => 'Quần short nam thoải mái cho hoạt động hằng ngày.', 'ngay_tao' => $now],
                ['id' => 12, 'danh_muc_id' => 2, 'ten' => 'Quần jogger nam', 'gia' => 300000, 'ton_kho' => 0, 'anh' => 'images/quan-jogger-nam.jpg', 'mau_sac' => 'Đen, Trắng', 'kich_thuoc' => 'M, L, XL', 'video' => 'https://www.youtube.com/embed/g1aicLHOiks?si=qB_2YpZ0JTyFlWNv', 'mo_ta' => 'Quần jogger nam thoải mái cho phong cách năng động...', 'ngay_tao' => $now],
                ['id' => 13, 'danh_muc_id' => 2, 'ten' => 'Quần đùi mặc nhà', 'gia' => 100000, 'ton_kho' => 60, 'anh' => 'images/quan-dui.jpg', 'mau_sac' => 'Đen', 'kich_thuoc' => 'M, L, XL', 'video' => 'https://www.youtube.com/embed/kVR902BXfyQ?si=OYBCXOmcXy0TBkzY', 'mo_ta' => 'Mát mẻ, thoải mái.', 'ngay_tao' => $now],
                ['id' => 14, 'danh_muc_id' => 2, 'ten' => 'Quần kaki ống rộng', 'gia' => 380000, 'ton_kho' => 18, 'anh' => 'images/quan-kaki.jpg', 'mau_sac' => 'Kem', 'kich_thuoc' => '29, 30, 31', 'video' => 'https://www.youtube.com/embed/PX-KZoPpIRA?si=S7m6pPsAcwibt7bj', 'mo_ta' => 'Phong cách trẻ trung hiện đại.', 'ngay_tao' => $now],
                ['id' => 15, 'danh_muc_id' => 2, 'ten' => 'Quần jean rách gối cá tính', 'gia' => 450000, 'ton_kho' => 8, 'anh' => 'images/quan-rach.jpg', 'mau_sac' => 'Xanh', 'kich_thuoc' => '29, 30, 32', 'video' => 'https://www.youtube.com/embed/ZLDnFExYuMA?si=Uexf_TA2AJC_daNh', 'mo_ta' => 'Dành cho các bạn thích sự phá cách.', 'ngay_tao' => $now],
                ['id' => 16, 'danh_muc_id' => 3, 'ten' => 'Đầm nữ dự tiệc sang trọng', 'gia' => 700000, 'ton_kho' => 10, 'anh' => 'images/dam-nu-1.jpg', 'mau_sac' => 'Đỏ', 'kich_thuoc' => 'S, M', 'video' => 'https://www.youtube.com/embed/fIXMbE1Wehs?si=8_vPWWiLZtSY8ckP', 'mo_ta' => 'Đầm thiết kế thanh lịch, sang trọng.', 'ngay_tao' => $now],
                ['id' => 17, 'danh_muc_id' => 3, 'ten' => 'Áo kiểu nữ trễ vai', 'gia' => 250000, 'ton_kho' => 30, 'anh' => 'images/ao-nu-1.jpg', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'S, M, L', 'video' => 'https://www.youtube.com/embed/OXVcvDGrK34?si=xMKLGZw5kv4foYP0', 'mo_ta' => 'Áo kiểu nữ tính, điệu đà.', 'ngay_tao' => $now],
                ['id' => 18, 'danh_muc_id' => 3, 'ten' => 'Chân váy chữ A ngắn đẹp', 'gia' => 220000, 'ton_kho' => 25, 'anh' => 'images/chan-vay-1.jpg', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'S, M', 'video' => 'https://www.youtube.com/embed/SWIFHkGyAHU?si=U0RnGQeQs5aR40Gz', 'mo_ta' => 'Chân váy dễ phối đồ.', 'ngay_tao' => $now],
                ['id' => 19, 'danh_muc_id' => 3, 'ten' => 'Áo khoác dạ nữ', 'gia' => 850000, 'ton_kho' => 5, 'anh' => 'images/ao-da-nu.jpg', 'mau_sac' => 'Xám', 'kich_thuoc' => 'M, L', 'video' => 'https://www.youtube.com/embed/wlz3Zf-E0TA?si=FfUtCzxT2xMDQTUG', 'mo_ta' => 'Áo khoác dạ cao cấp mùa đông.', 'ngay_tao' => $now],
                ['id' => 20, 'danh_muc_id' => 3, 'ten' => 'Quần ống rộng nữ', 'gia' => 320000, 'ton_kho' => 22, 'anh' => 'images/quan-ong-rong.jpg', 'mau_sac' => 'Xanh', 'kich_thuoc' => 'S, M, L', 'video' => 'https://www.youtube.com/embed/jmrUHtYYYKk?si=7UiXMqC8aOKNTGdd', 'mo_ta' => 'Thoải mái, thời trang.', 'ngay_tao' => $now],
                ['id' => 21, 'danh_muc_id' => 3, 'ten' => 'Đầm maxi dạo biển', 'gia' => 450000, 'ton_kho' => 14, 'anh' => 'images/dam-maxi.jpg', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'S, M, L', 'video' => 'https://www.youtube.com/embed/dnHd3kgEsnk?si=0uHpIBtqjcEd8zka', 'mo_ta' => 'Thướt tha đi biển.', 'ngay_tao' => $now],
                ['id' => 22, 'danh_muc_id' => 3, 'ten' => 'Áo thun nữ croptop', 'gia' => 130000, 'ton_kho' => 50, 'anh' => 'images/croptop.jpg', 'mau_sac' => 'Đen', 'kich_thuoc' => 'S, M, L', 'video' => 'https://www.youtube.com/embed/8Sb_2jlzdw0?si=MvubiIRwhMBzj31T', 'mo_ta' => 'Trẻ trung năng động.', 'ngay_tao' => $now],
                ['id' => 23, 'danh_muc_id' => 3, 'ten' => 'Set bộ đồ mặc nhà nữ', 'gia' => 350000, 'ton_kho' => 20, 'anh' => 'images/set-do.jpg', 'mau_sac' => 'Trắng,Đen', 'kich_thuoc' => 'S, M, L', 'video' => 'https://www.youtube.com/embed/ZaY65ftJSsg?si=YpsuXh2RzKimDkYT', 'mo_ta' => 'Tiện lợi, thoải mái.', 'ngay_tao' => $now],
                ['id' => 24, 'danh_muc_id' => 4, 'ten' => 'Thắt lưng da nam cao cấp', 'gia' => 200000, 'ton_kho' => 45, 'anh' => 'images/phu-kien-1.jpg', 'mau_sac' => 'Đen', 'kich_thuoc' => 'FreeSize', 'video' => 'https://www.youtube.com/embed/GCnbXM-Us9E?si=IgAvIfIWheWaqcpW', 'mo_ta' => 'Da thật 100%, sang trọng.', 'ngay_tao' => $now],
                ['id' => 25, 'danh_muc_id' => 4, 'ten' => 'Ví da nam cầm tay', 'gia' => 300000, 'ton_kho' => 25, 'anh' => 'images/vi-da.jpg', 'mau_sac' => 'Nâu', 'kich_thuoc' => 'FreeSize', 'video' => 'https://www.youtube.com/embed/zYVj1-iPMz0?si=KmYb2f_091-L14-T', 'mo_ta' => 'Nhiều ngăn tiện dụng.', 'ngay_tao' => $now],
                ['id' => 26, 'danh_muc_id' => 4, 'ten' => 'Mũ lưỡi trai thời trang', 'gia' => 120000, 'ton_kho' => 60, 'anh' => 'images/mu-luoi-trai.jpg', 'mau_sac' => 'Đen', 'kich_thuoc' => 'FreeSize', 'video' => 'https://www.youtube.com/embed/8rYptViyFKg?si=5ZIorEJJ07Tu1-Fb', 'mo_ta' => 'Che nắng, phong cách thể thao.', 'ngay_tao' => $now],
                ['id' => 27, 'danh_muc_id' => 4, 'ten' => 'Túi xách nữ thời trang', 'gia' => 550000, 'ton_kho' => 10, 'anh' => 'images/tui-xach.jpg', 'mau_sac' => 'Đen', 'kich_thuoc' => 'FreeSize', 'video' => 'https://www.youtube.com/embed/56XMFxKhMg8?si=znVe8dmHIt3AXdeg', 'mo_ta' => 'Phụ kiện không thể thiếu cho phái đẹp.', 'ngay_tao' => $now],
                ['id' => 28, 'danh_muc_id' => 4, 'ten' => 'Kính mát thời trang chống UV', 'gia' => 250000, 'ton_kho' => 30, 'anh' => 'images/kinh-mat.jpg', 'mau_sac' => 'Đen', 'kich_thuoc' => 'FreeSize', 'video' => 'https://www.youtube.com/embed/tc5yvbyyAzM?si=6cMgwWVMn1NndP4V', 'mo_ta' => 'Bảo vệ mắt khỏi ánh nắng.', 'ngay_tao' => $now],
                ['id' => 29, 'danh_muc_id' => 4, 'ten' => 'Vớ (tất) cotton nam nữ', 'gia' => 300000, 'ton_kho' => 100, 'anh' => 'images/tat.jpg', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'FreeSize', 'video' => 'https://www.youtube.com/embed/hveaxrI6JTM?si=Hrld4_0-rNVSQtbp', 'mo_ta' => 'Êm chân, thấm hút mồ hôi.', 'ngay_tao' => $now],
                ['id' => 30, 'danh_muc_id' => 4, 'ten' => 'Khăn choàng cổ len', 'gia' => 180000, 'ton_kho' => 15, 'anh' => 'images/khan-choang.jpg', 'mau_sac' => 'Xanh', 'kich_thuoc' => 'FreeSize', 'video' => 'https://www.youtube.com/embed/hGoBWtIfwko?si=jURDQgoqj0ceYDhb', 'mo_ta' => 'Giữ ấm cổ mùa đông.', 'ngay_tao' => $now],
                ['id' => 31, 'danh_muc_id' => 2, 'ten' => 'Quần jean nam Levi\'s', 'gia' => 850000, 'ton_kho' => 15, 'anh' => 'images/quan-jean-nam1.jpg', 'mau_sac' => 'Xanh', 'kich_thuoc' => '29, 30, 31', 'video' => 'https://www.youtube.com/embed/YVVTN-MwLLs?si=Qjj1SWqdp9KijCX7', 'mo_ta' => 'Quần jean Levi\'s chính hãng.', 'ngay_tao' => $now],
            ]);

            // 82 rows from the original sample SQL.
            DB::table('san_pham_bien_the')->insert([
                ['id' => 1, 'san_pham_id' => 1, 'ma_sku' => 'ATN-XANH-M', 'mau_sac' => 'Xanh', 'kich_thuoc' => 'M', 'gia' => 150000, 'ton_kho' => 20, 'anh_bien_the' => 'images/ao-thun-nam.jpg'],
                ['id' => 2, 'san_pham_id' => 1, 'ma_sku' => 'ATN-XANH-L', 'mau_sac' => 'Xanh', 'kich_thuoc' => 'L', 'gia' => 150000, 'ton_kho' => 20, 'anh_bien_the' => 'images/ao-thun-nam.jpg'],
                ['id' => 3, 'san_pham_id' => 1, 'ma_sku' => 'ATN-XANH-XL', 'mau_sac' => 'Xanh', 'kich_thuoc' => 'XL', 'gia' => 165000, 'ton_kho' => 10, 'anh_bien_the' => 'images/ao-thun-nam.jpg'],
                ['id' => 4, 'san_pham_id' => 2, 'ma_sku' => 'ASM-TRANG-S', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'S', 'gia' => 350000, 'ton_kho' => 8, 'anh_bien_the' => 'images/ao-so-mi-nu.jpg'],
                ['id' => 5, 'san_pham_id' => 2, 'ma_sku' => 'ASM-TRANG-M', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'M', 'gia' => 350000, 'ton_kho' => 7, 'anh_bien_the' => 'images/ao-so-mi-nu.jpg'],
                ['id' => 6, 'san_pham_id' => 2, 'ma_sku' => 'ASM-TRANG-L', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'L', 'gia' => 370000, 'ton_kho' => 5, 'anh_bien_the' => 'images/ao-so-mi-nu.jpg'],
                ['id' => 7, 'san_pham_id' => 3, 'ma_sku' => 'AKG-DEN-M', 'mau_sac' => 'Đen', 'kich_thuoc' => 'M', 'gia' => 450000, 'ton_kho' => 0, 'anh_bien_the' => 'images/Ao_khoac_gio.jpg'],
                ['id' => 8, 'san_pham_id' => 3, 'ma_sku' => 'AKG-DEN-L', 'mau_sac' => 'Đen', 'kich_thuoc' => 'L', 'gia' => 450000, 'ton_kho' => 0, 'anh_bien_the' => 'images/Ao_khoac_gio.jpg'],
                ['id' => 9, 'san_pham_id' => 3, 'ma_sku' => 'AKG-DEN-XL', 'mau_sac' => 'Đen', 'kich_thuoc' => 'XL', 'gia' => 470000, 'ton_kho' => 0, 'anh_bien_the' => 'images/Ao_khoac_gio.jpg'],
                ['id' => 10, 'san_pham_id' => 4, 'ma_sku' => 'APL-TRANG-M', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'M', 'gia' => 220000, 'ton_kho' => 15, 'anh_bien_the' => 'images/Ao_polo_nam.jpg'],
                ['id' => 11, 'san_pham_id' => 4, 'ma_sku' => 'APL-TRANG-L', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'L', 'gia' => 220000, 'ton_kho' => 12, 'anh_bien_the' => 'images/Ao_polo_nam.jpg'],
                ['id' => 12, 'san_pham_id' => 4, 'ma_sku' => 'APL-TRANG-XL', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'XL', 'gia' => 235000, 'ton_kho' => 8, 'anh_bien_the' => 'images/Ao_polo_nam.jpg'],
                ['id' => 13, 'san_pham_id' => 5, 'ma_sku' => 'AHD-DEN-M', 'mau_sac' => 'Đen', 'kich_thuoc' => 'M', 'gia' => 400000, 'ton_kho' => 6, 'anh_bien_the' => 'images/ao-hoodie-nam.jpg'],
                ['id' => 14, 'san_pham_id' => 5, 'ma_sku' => 'AHD-DEN-L', 'mau_sac' => 'Đen', 'kich_thuoc' => 'L', 'gia' => 400000, 'ton_kho' => 5, 'anh_bien_the' => 'images/ao-hoodie-nam.jpg'],
                ['id' => 15, 'san_pham_id' => 5, 'ma_sku' => 'AHD-DEN-XL', 'mau_sac' => 'Đen', 'kich_thuoc' => 'XL', 'gia' => 420000, 'ton_kho' => 4, 'anh_bien_the' => 'images/ao-hoodie-nam.jpg'],
                ['id' => 16, 'san_pham_id' => 6, 'ma_sku' => 'ABB-DEN-L', 'mau_sac' => 'Đen', 'kich_thuoc' => 'L', 'gia' => 500000, 'ton_kho' => 6, 'anh_bien_the' => 'images/ao-bomber-nam.jpg'],
                ['id' => 17, 'san_pham_id' => 6, 'ma_sku' => 'ABB-DEN-XL', 'mau_sac' => 'Đen', 'kich_thuoc' => 'XL', 'gia' => 520000, 'ton_kho' => 4, 'anh_bien_the' => 'images/ao-bomber-nam.jpg'],
                ['id' => 18, 'san_pham_id' => 7, 'ma_sku' => 'ATX-XANH-M', 'mau_sac' => 'Xanh', 'kich_thuoc' => 'M', 'gia' => 180000, 'ton_kho' => 15, 'anh_bien_the' => 'images/ao-thun-xanh.jpg'],
                ['id' => 19, 'san_pham_id' => 7, 'ma_sku' => 'ATX-XANH-L', 'mau_sac' => 'Xanh', 'kich_thuoc' => 'L', 'gia' => 190000, 'ton_kho' => 10, 'anh_bien_the' => 'images/ao-thun-xanh.jpg'],
                ['id' => 20, 'san_pham_id' => 8, 'ma_sku' => 'CVA-DEN-S', 'mau_sac' => 'Đen', 'kich_thuoc' => 'S', 'gia' => 320000, 'ton_kho' => 10, 'anh_bien_the' => 'images/chan-vay-nu.jpg'],
                ['id' => 21, 'san_pham_id' => 8, 'ma_sku' => 'CVA-DEN-M', 'mau_sac' => 'Đen', 'kich_thuoc' => 'M', 'gia' => 320000, 'ton_kho' => 12, 'anh_bien_the' => 'images/chan-vay-nu.jpg'],
                ['id' => 22, 'san_pham_id' => 8, 'ma_sku' => 'CVA-DEN-L', 'mau_sac' => 'Đen', 'kich_thuoc' => 'L', 'gia' => 335000, 'ton_kho' => 8, 'anh_bien_the' => 'images/chan-vay-nu.jpg'],
                ['id' => 23, 'san_pham_id' => 9, 'ma_sku' => 'QJS-DEN-29', 'mau_sac' => 'Đen', 'kich_thuoc' => '29', 'gia' => 650000, 'ton_kho' => 3, 'anh_bien_the' => 'images/quan-jean-nam.jpg'],
                ['id' => 24, 'san_pham_id' => 9, 'ma_sku' => 'QJS-DEN-30', 'mau_sac' => 'Đen', 'kich_thuoc' => '30', 'gia' => 650000, 'ton_kho' => 4, 'anh_bien_the' => 'images/quan-jean-nam.jpg'],
                ['id' => 25, 'san_pham_id' => 9, 'ma_sku' => 'QJS-DEN-31', 'mau_sac' => 'Đen', 'kich_thuoc' => '31', 'gia' => 650000, 'ton_kho' => 3, 'anh_bien_the' => 'images/quan-jean-nam.jpg'],
                ['id' => 26, 'san_pham_id' => 9, 'ma_sku' => 'QJS-DEN-32', 'mau_sac' => 'Đen', 'kich_thuoc' => '32', 'gia' => 680000, 'ton_kho' => 2, 'anh_bien_the' => 'images/quan-jean-nam.jpg'],
                ['id' => 27, 'san_pham_id' => 10, 'ma_sku' => 'QKK-VANG-29', 'mau_sac' => 'Vàng Đất', 'kich_thuoc' => '29', 'gia' => 400000, 'ton_kho' => 9, 'anh_bien_the' => 'images/Quan_kaki_nam.jpg'],
                ['id' => 28, 'san_pham_id' => 10, 'ma_sku' => 'QKK-VANG-30', 'mau_sac' => 'Vàng Đất', 'kich_thuoc' => '30', 'gia' => 400000, 'ton_kho' => 9, 'anh_bien_the' => 'images/Quan_kaki_nam.jpg'],
                ['id' => 29, 'san_pham_id' => 10, 'ma_sku' => 'QKK-VANG-31', 'mau_sac' => 'Vàng Đất', 'kich_thuoc' => '31', 'gia' => 420000, 'ton_kho' => 7, 'anh_bien_the' => 'images/Quan_kaki_nam.jpg'],
                ['id' => 30, 'san_pham_id' => 11, 'ma_sku' => 'QSN-DEN-M', 'mau_sac' => 'Đen', 'kich_thuoc' => 'M', 'gia' => 250000, 'ton_kho' => 8, 'anh_bien_the' => 'images/ltw04-variants/short-nam-den.png'],
                ['id' => 31, 'san_pham_id' => 11, 'ma_sku' => 'QSN-DEN-L', 'mau_sac' => 'Đen', 'kich_thuoc' => 'L', 'gia' => 250000, 'ton_kho' => 7, 'anh_bien_the' => 'images/ltw04-variants/short-nam-den.png'],
                ['id' => 32, 'san_pham_id' => 11, 'ma_sku' => 'QSN-DEN-XL', 'mau_sac' => 'Đen', 'kich_thuoc' => 'XL', 'gia' => 260000, 'ton_kho' => 5, 'anh_bien_the' => 'images/ltw04-variants/short-nam-den.png'],
                ['id' => 33, 'san_pham_id' => 11, 'ma_sku' => 'QSN-TRANG-M', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'M', 'gia' => 250000, 'ton_kho' => 8, 'anh_bien_the' => 'images/Quan_short_nam.jpg'],
                ['id' => 34, 'san_pham_id' => 11, 'ma_sku' => 'QSN-TRANG-L', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'L', 'gia' => 250000, 'ton_kho' => 7, 'anh_bien_the' => 'images/Quan_short_nam.jpg'],
                ['id' => 35, 'san_pham_id' => 11, 'ma_sku' => 'QSN-TRANG-XL', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'XL', 'gia' => 260000, 'ton_kho' => 5, 'anh_bien_the' => 'images/Quan_short_nam.jpg'],
                ['id' => 36, 'san_pham_id' => 12, 'ma_sku' => 'QJG-DEN-M', 'mau_sac' => 'Đen', 'kich_thuoc' => 'M', 'gia' => 300000, 'ton_kho' => 0, 'anh_bien_the' => 'images/quan-jogger-nam.jpg'],
                ['id' => 37, 'san_pham_id' => 12, 'ma_sku' => 'QJG-DEN-L', 'mau_sac' => 'Đen', 'kich_thuoc' => 'L', 'gia' => 300000, 'ton_kho' => 0, 'anh_bien_the' => 'images/quan-jogger-nam.jpg'],
                ['id' => 38, 'san_pham_id' => 12, 'ma_sku' => 'QJG-TRANG-M', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'M', 'gia' => 300000, 'ton_kho' => 0, 'anh_bien_the' => 'images/ltw04-variants/jogger-nam-trang.png'],
                ['id' => 39, 'san_pham_id' => 12, 'ma_sku' => 'QJG-TRANG-L', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'L', 'gia' => 310000, 'ton_kho' => 0, 'anh_bien_the' => 'images/ltw04-variants/jogger-nam-trang.png'],
                ['id' => 40, 'san_pham_id' => 13, 'ma_sku' => 'QDM-DEN-M', 'mau_sac' => 'Đen', 'kich_thuoc' => 'M', 'gia' => 100000, 'ton_kho' => 20, 'anh_bien_the' => 'images/quan-dui.jpg'],
                ['id' => 41, 'san_pham_id' => 13, 'ma_sku' => 'QDM-DEN-L', 'mau_sac' => 'Đen', 'kich_thuoc' => 'L', 'gia' => 100000, 'ton_kho' => 20, 'anh_bien_the' => 'images/quan-dui.jpg'],
                ['id' => 42, 'san_pham_id' => 13, 'ma_sku' => 'QDM-DEN-XL', 'mau_sac' => 'Đen', 'kich_thuoc' => 'XL', 'gia' => 110000, 'ton_kho' => 20, 'anh_bien_the' => 'images/quan-dui.jpg'],
                ['id' => 43, 'san_pham_id' => 14, 'ma_sku' => 'QKO-KEM-29', 'mau_sac' => 'Kem', 'kich_thuoc' => '29', 'gia' => 380000, 'ton_kho' => 6, 'anh_bien_the' => 'images/quan-kaki.jpg'],
                ['id' => 44, 'san_pham_id' => 14, 'ma_sku' => 'QKO-KEM-30', 'mau_sac' => 'Kem', 'kich_thuoc' => '30', 'gia' => 380000, 'ton_kho' => 6, 'anh_bien_the' => 'images/quan-kaki.jpg'],
                ['id' => 45, 'san_pham_id' => 14, 'ma_sku' => 'QKO-KEM-31', 'mau_sac' => 'Kem', 'kich_thuoc' => '31', 'gia' => 400000, 'ton_kho' => 6, 'anh_bien_the' => 'images/quan-kaki.jpg'],
                ['id' => 46, 'san_pham_id' => 15, 'ma_sku' => 'QJR-XANH-29', 'mau_sac' => 'Xanh', 'kich_thuoc' => '29', 'gia' => 450000, 'ton_kho' => 3, 'anh_bien_the' => 'images/quan-rach.jpg'],
                ['id' => 47, 'san_pham_id' => 15, 'ma_sku' => 'QJR-XANH-30', 'mau_sac' => 'Xanh', 'kich_thuoc' => '30', 'gia' => 450000, 'ton_kho' => 3, 'anh_bien_the' => 'images/quan-rach.jpg'],
                ['id' => 48, 'san_pham_id' => 15, 'ma_sku' => 'QJR-XANH-32', 'mau_sac' => 'Xanh', 'kich_thuoc' => '32', 'gia' => 470000, 'ton_kho' => 2, 'anh_bien_the' => 'images/quan-rach.jpg'],
                ['id' => 49, 'san_pham_id' => 16, 'ma_sku' => 'DN-DO-S', 'mau_sac' => 'Đỏ', 'kich_thuoc' => 'S', 'gia' => 700000, 'ton_kho' => 5, 'anh_bien_the' => 'images/dam-nu-1.jpg'],
                ['id' => 50, 'san_pham_id' => 16, 'ma_sku' => 'DN-DO-M', 'mau_sac' => 'Đỏ', 'kich_thuoc' => 'M', 'gia' => 720000, 'ton_kho' => 5, 'anh_bien_the' => 'images/dam-nu-1.jpg'],
                ['id' => 51, 'san_pham_id' => 17, 'ma_sku' => 'AKN-TRANG-S', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'S', 'gia' => 250000, 'ton_kho' => 10, 'anh_bien_the' => 'images/ao-nu-1.jpg'],
                ['id' => 52, 'san_pham_id' => 17, 'ma_sku' => 'AKN-TRANG-M', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'M', 'gia' => 250000, 'ton_kho' => 12, 'anh_bien_the' => 'images/ao-nu-1.jpg'],
                ['id' => 53, 'san_pham_id' => 17, 'ma_sku' => 'AKN-TRANG-L', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'L', 'gia' => 265000, 'ton_kho' => 8, 'anh_bien_the' => 'images/ao-nu-1.jpg'],
                ['id' => 54, 'san_pham_id' => 18, 'ma_sku' => 'CVN-TRANG-S', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'S', 'gia' => 220000, 'ton_kho' => 13, 'anh_bien_the' => 'images/chan-vay-1.jpg'],
                ['id' => 55, 'san_pham_id' => 18, 'ma_sku' => 'CVN-TRANG-M', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'M', 'gia' => 230000, 'ton_kho' => 12, 'anh_bien_the' => 'images/chan-vay-1.jpg'],
                ['id' => 56, 'san_pham_id' => 19, 'ma_sku' => 'AKD-XAM-M', 'mau_sac' => 'Xám', 'kich_thuoc' => 'M', 'gia' => 850000, 'ton_kho' => 3, 'anh_bien_the' => 'images/ao-da-nu.jpg'],
                ['id' => 57, 'san_pham_id' => 19, 'ma_sku' => 'AKD-XAM-L', 'mau_sac' => 'Xám', 'kich_thuoc' => 'L', 'gia' => 880000, 'ton_kho' => 2, 'anh_bien_the' => 'images/ao-da-nu.jpg'],
                ['id' => 58, 'san_pham_id' => 20, 'ma_sku' => 'QOR-XANH-S', 'mau_sac' => 'Xanh', 'kich_thuoc' => 'S', 'gia' => 320000, 'ton_kho' => 8, 'anh_bien_the' => 'images/quan-ong-rong.jpg'],
                ['id' => 59, 'san_pham_id' => 20, 'ma_sku' => 'QOR-XANH-M', 'mau_sac' => 'Xanh', 'kich_thuoc' => 'M', 'gia' => 320000, 'ton_kho' => 8, 'anh_bien_the' => 'images/quan-ong-rong.jpg'],
                ['id' => 60, 'san_pham_id' => 20, 'ma_sku' => 'QOR-XANH-L', 'mau_sac' => 'Xanh', 'kich_thuoc' => 'L', 'gia' => 340000, 'ton_kho' => 6, 'anh_bien_the' => 'images/quan-ong-rong.jpg'],
                ['id' => 61, 'san_pham_id' => 21, 'ma_sku' => 'DMX-TRANG-S', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'S', 'gia' => 450000, 'ton_kho' => 5, 'anh_bien_the' => 'images/dam-maxi.jpg'],
                ['id' => 62, 'san_pham_id' => 21, 'ma_sku' => 'DMX-TRANG-M', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'M', 'gia' => 450000, 'ton_kho' => 5, 'anh_bien_the' => 'images/dam-maxi.jpg'],
                ['id' => 63, 'san_pham_id' => 21, 'ma_sku' => 'DMX-TRANG-L', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'L', 'gia' => 470000, 'ton_kho' => 4, 'anh_bien_the' => 'images/dam-maxi.jpg'],
                ['id' => 64, 'san_pham_id' => 22, 'ma_sku' => 'ACT-DEN-S', 'mau_sac' => 'Đen', 'kich_thuoc' => 'S', 'gia' => 130000, 'ton_kho' => 18, 'anh_bien_the' => 'images/croptop.jpg'],
                ['id' => 65, 'san_pham_id' => 22, 'ma_sku' => 'ACT-DEN-M', 'mau_sac' => 'Đen', 'kich_thuoc' => 'M', 'gia' => 130000, 'ton_kho' => 18, 'anh_bien_the' => 'images/croptop.jpg'],
                ['id' => 66, 'san_pham_id' => 22, 'ma_sku' => 'ACT-DEN-L', 'mau_sac' => 'Đen', 'kich_thuoc' => 'L', 'gia' => 140000, 'ton_kho' => 14, 'anh_bien_the' => 'images/croptop.jpg'],
                ['id' => 67, 'san_pham_id' => 23, 'ma_sku' => 'SBN-TRANG-S', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'S', 'gia' => 350000, 'ton_kho' => 4, 'anh_bien_the' => 'images/ltw04-variants/set-nu-trang.png'],
                ['id' => 68, 'san_pham_id' => 23, 'ma_sku' => 'SBN-TRANG-M', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'M', 'gia' => 350000, 'ton_kho' => 3, 'anh_bien_the' => 'images/ltw04-variants/set-nu-trang.png'],
                ['id' => 69, 'san_pham_id' => 23, 'ma_sku' => 'SBN-TRANG-L', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'L', 'gia' => 350000, 'ton_kho' => 3, 'anh_bien_the' => 'images/ltw04-variants/set-nu-trang.png'],
                ['id' => 70, 'san_pham_id' => 23, 'ma_sku' => 'SBN-DEN-S', 'mau_sac' => 'Đen', 'kich_thuoc' => 'S', 'gia' => 350000, 'ton_kho' => 4, 'anh_bien_the' => 'images/ltw04-variants/set-nu-den.png'],
                ['id' => 71, 'san_pham_id' => 23, 'ma_sku' => 'SBN-DEN-M', 'mau_sac' => 'Đen', 'kich_thuoc' => 'M', 'gia' => 350000, 'ton_kho' => 3, 'anh_bien_the' => 'images/ltw04-variants/set-nu-den.png'],
                ['id' => 72, 'san_pham_id' => 23, 'ma_sku' => 'SBN-DEN-L', 'mau_sac' => 'Đen', 'kich_thuoc' => 'L', 'gia' => 350000, 'ton_kho' => 3, 'anh_bien_the' => 'images/ltw04-variants/set-nu-den.png'],
                ['id' => 73, 'san_pham_id' => 24, 'ma_sku' => 'TLD-DEN-FS', 'mau_sac' => 'Đen', 'kich_thuoc' => 'FreeSize', 'gia' => 200000, 'ton_kho' => 45, 'anh_bien_the' => 'images/phu-kien-1.jpg'],
                ['id' => 74, 'san_pham_id' => 25, 'ma_sku' => 'VDN-NAU-FS', 'mau_sac' => 'Nâu', 'kich_thuoc' => 'FreeSize', 'gia' => 300000, 'ton_kho' => 25, 'anh_bien_the' => 'images/vi-da.jpg'],
                ['id' => 75, 'san_pham_id' => 26, 'ma_sku' => 'MLT-DEN-FS', 'mau_sac' => 'Đen', 'kich_thuoc' => 'FreeSize', 'gia' => 120000, 'ton_kho' => 60, 'anh_bien_the' => 'images/mu-luoi-trai.jpg'],
                ['id' => 76, 'san_pham_id' => 27, 'ma_sku' => 'TXN-DEN-FS', 'mau_sac' => 'Đen', 'kich_thuoc' => 'FreeSize', 'gia' => 550000, 'ton_kho' => 10, 'anh_bien_the' => 'images/tui-xach.jpg'],
                ['id' => 77, 'san_pham_id' => 28, 'ma_sku' => 'KMT-DEN-FS', 'mau_sac' => 'Đen', 'kich_thuoc' => 'FreeSize', 'gia' => 250000, 'ton_kho' => 30, 'anh_bien_the' => 'images/kinh-mat.jpg'],
                ['id' => 78, 'san_pham_id' => 29, 'ma_sku' => 'VCT-TRANG-FS', 'mau_sac' => 'Trắng', 'kich_thuoc' => 'FreeSize', 'gia' => 300000, 'ton_kho' => 100, 'anh_bien_the' => 'images/tat.jpg'],
                ['id' => 79, 'san_pham_id' => 30, 'ma_sku' => 'KCL-XANH-FS', 'mau_sac' => 'Xanh', 'kich_thuoc' => 'FreeSize', 'gia' => 180000, 'ton_kho' => 15, 'anh_bien_the' => 'images/khan-choang.jpg'],
                ['id' => 80, 'san_pham_id' => 31, 'ma_sku' => 'QJL-XANH-29', 'mau_sac' => 'Xanh', 'kich_thuoc' => '29', 'gia' => 850000, 'ton_kho' => 5, 'anh_bien_the' => 'images/quan-jean-nam1.jpg'],
                ['id' => 81, 'san_pham_id' => 31, 'ma_sku' => 'QJL-XANH-30', 'mau_sac' => 'Xanh', 'kich_thuoc' => '30', 'gia' => 850000, 'ton_kho' => 6, 'anh_bien_the' => 'images/quan-jean-nam1.jpg'],
                ['id' => 82, 'san_pham_id' => 31, 'ma_sku' => 'QJL-XANH-31', 'mau_sac' => 'Xanh', 'kich_thuoc' => '31', 'gia' => 875000, 'ton_kho' => 4, 'anh_bien_the' => 'images/quan-jean-nam1.jpg'],
            ]);

            // 2 rows from the original sample SQL.
            DB::table('danh_gia_san_pham')->insert([
                ['id' => 1, 'san_pham_id' => 1, 'nguoi_dung_id' => 2, 'so_sao' => 5, 'nhan_xet' => 'Áo thun chất mát, form đẹp, đúng size M.', 'trang_thai' => 'hien_thi', 'ngay_tao' => $now],
                ['id' => 2, 'san_pham_id' => 2, 'nguoi_dung_id' => 3, 'so_sao' => 4, 'nhan_xet' => 'Áo sơ mi trắng dễ phối đồ, giao hàng nhanh.', 'trang_thai' => 'hien_thi', 'ngay_tao' => $now],
            ]);

            // 2 rows from the original sample SQL.
            DB::table('lien_he')->insert([
                ['id' => 1, 'ho_ten' => 'Hoàng Văn Test', 'email' => 'test@gmail.com', 'sdt' => '0912345678', 'chu_de' => 'Tư vấn mua hàng', 'noi_dung' => 'Sản phẩm áo thun mặc rất thích, shop tư vấn giúp mình size L nhé.', 'anh' => null, 'ngay_gui' => $now, 'da_doc' => 1],
                ['id' => 2, 'ho_ten' => 'Lê Thị Thảo', 'email' => 'thao@gmail.com', 'sdt' => '0987654321', 'chu_de' => 'Khác', 'noi_dung' => 'Cho mình hỏi quần Jean Levi\'s còn màu sáng không ạ?', 'anh' => 'lienhe_sample.jpg', 'ngay_gui' => $now, 'da_doc' => 1],
            ]);

            // 5 rows from the original sample SQL.
            DB::table('thanh_vien')->insert([
                ['id' => 1, 'ma_sv' => '3120224184', 'ho_ten' => 'Xayyatiew Phoutsana', 'vai_tro_nhom' => 'Thành viên nhóm 08'],
                ['id' => 2, 'ma_sv' => '3120224040', 'ho_ten' => 'Ngô Hương Giang', 'vai_tro_nhom' => 'Thành viên nhóm 08'],
                ['id' => 3, 'ma_sv' => '3120224094', 'ho_ten' => 'Lê Văn Mạnh', 'vai_tro_nhom' => 'Thành viên nhóm 08'],
                ['id' => 4, 'ma_sv' => '3120224182', 'ho_ten' => 'KEOPHOXAY Phaeva', 'vai_tro_nhom' => 'Thiết kế giao diện & Hỗ trợ code'],
                ['id' => 5, 'ma_sv' => '3120224020', 'ho_ten' => 'Nguyễn Sơn Chu', 'vai_tro_nhom' => 'Thành viên nhóm 08'],
            ]);

            // 4 rows from the original sample SQL.
            DB::table('tv_du_an')->insert([
                ['id' => 1, 'masv' => '3120224184', 'ten_du_an' => 'Hệ thống Gợi ý Phim', 'mo_ta' => 'Xây dựng thuật toán TF-IDF và Cosine Similarity gợi ý phim', 'cong_nghe' => 'HTML, CSS, JS, Python', 'link_demo' => null],
                ['id' => 2, 'masv' => '3120224184', 'ten_du_an' => 'Khóa cửa thông minh RFID', 'mo_ta' => 'Nguyên mẫu khóa cửa tự động qua thẻ RFID và Arduino', 'cong_nghe' => 'Arduino C, C++, IoT', 'link_demo' => null],
                ['id' => 3, 'masv' => '3120224094', 'ten_du_an' => 'Website Bán Hàng Điện Tử', 'mo_ta' => 'Xây dựng trang thương mại điện tử bằng PHP thuần và MySQL.', 'cong_nghe' => 'PHP, MySQL, Bootstrap', 'link_demo' => '#'],
                ['id' => 4, 'masv' => '3120224094', 'ten_du_an' => 'Ứng dụng Quản lý Công việc', 'mo_ta' => 'App To-do list cá nhân hỗ trợ phân chia task theo ngày.', 'cong_nghe' => 'JavaScript, TailwindCSS', 'link_demo' => '#'],
            ]);

            // 3 original sample accounts; use environment overrides on a deployed database.
            DB::table('tv_luu_but')->insert([
                ['id' => 1, 'masv' => '3120224184', 'ten' => 'Nguyễn Văn Bạn', 'loi_nhan' => 'Trang cá nhân thiết kế rất đẹp và trực quan!', 'ten_nguoi_gui' => null, 'noi_dung' => null],
                ['id' => 2, 'masv' => '3120224094', 'ten' => null, 'loi_nhan' => null, 'ten_nguoi_gui' => 'Nguyễn Văn A', 'noi_dung' => 'Trang cá nhân thiết kế đẹp và mượt quá bạn ơi!'],
                ['id' => 3, 'masv' => '3120224094', 'ten' => null, 'loi_nhan' => null, 'ten_nguoi_gui' => 'Trần Thị B', 'noi_dung' => 'Chúc đồ án nhóm mình đạt điểm A+ nhé!'],
            ]);

            // 5 rows from the original sample SQL.
            DB::table('tv_thoi_khoa_bieu')->insert([
                ['id' => 1, 'masv' => '3120224040', 'thu' => 2, 'buoi_sang' => 'Học tập', 'buoi_chieu' => 'Tự học'],
                ['id' => 2, 'masv' => '3120224040', 'thu' => 3, 'buoi_sang' => 'Học tập', 'buoi_chieu' => 'Lập trình'],
                ['id' => 3, 'masv' => '3120224040', 'thu' => 4, 'buoi_sang' => 'Học tập', 'buoi_chieu' => 'Làm đồ án'],
                ['id' => 4, 'masv' => '3120224040', 'thu' => 5, 'buoi_sang' => 'Học tập', 'buoi_chieu' => 'Lập trình'],
                ['id' => 5, 'masv' => '3120224040', 'thu' => 6, 'buoi_sang' => 'Học tập', 'buoi_chieu' => 'Tự học'],
            ]);

            // 3 original sample accounts; use environment overrides on a deployed database.
            DB::table('tv_ky_nang')->insert([
                ['id' => 1, 'masv' => '3120224182', 'tieu_de' => 'Lập trình & Đánh dấu', 'mo_ta' => 'HTML5, CSS3, căn bản về Lập trình web.', 'muc' => 'lap-trinh'],
                ['id' => 2, 'masv' => '3120224182', 'tieu_de' => 'Công cụ & Quản lý mã nguồn', 'mo_ta' => 'Sử dụng Git và GitHub để làm việc nhóm.', 'muc' => 'cong-cu'],
                ['id' => 3, 'masv' => '3120224182', 'tieu_de' => 'Kỹ năng mềm', 'mo_ta' => 'Kỹ năng làm việc nhóm, giao tiếp và lên kế hoạch dự án.', 'muc' => 'ky-nang-mem'],
            ]);

            // 3 original sample accounts; use environment overrides on a deployed database.
            DB::table('tv_muc_tieu')->insert([
                ['id' => 1, 'masv' => '3120224020', 'noi_dung' => 'Ôn PHP 30 phút mỗi ngày', 'hoan_thanh' => 0],
                ['id' => 2, 'masv' => '3120224020', 'noi_dung' => 'Tìm hiểu MySQL và PDO', 'hoan_thanh' => 1],
                ['id' => 3, 'masv' => '3120224020', 'noi_dung' => 'Hoàn thành Bài tập nhóm 6', 'hoan_thanh' => 0],
            ]);

            // 5 rows from the original sample SQL.
            DB::table('tv_cau_hoi')->insert([
                ['id' => 1, 'masv' => '3120224020', 'ma_cau' => 'q1', 'noi_dung' => 'Trong PHP, tên biến bắt đầu bằng ký tự nào?', 'lua_chon_a' => '$', 'lua_chon_b' => '@', 'lua_chon_c' => '#', 'dap_an' => 'a', 'giai_thich' => 'Biến PHP được viết với dấu $ ở phía trước tên biến.'],
                ['id' => 2, 'masv' => '3120224020', 'ma_cau' => 'q2', 'noi_dung' => 'Phương thức HTTP nào thường dùng để gửi biểu mẫu làm thay đổi dữ liệu?', 'lua_chon_a' => 'GET', 'lua_chon_b' => 'POST', 'lua_chon_c' => 'HEAD', 'dap_an' => 'b', 'giai_thich' => 'POST thường được dùng cho thao tác tạo hoặc cập nhật dữ liệu.'],
                ['id' => 3, 'masv' => '3120224020', 'ma_cau' => 'q3', 'noi_dung' => 'Hàm PHP nào dùng để mã hóa ký tự đặc biệt khi in ra HTML?', 'lua_chon_a' => 'strlen()', 'lua_chon_b' => 'json_decode()', 'lua_chon_c' => 'htmlspecialchars()', 'dap_an' => 'c', 'giai_thich' => 'htmlspecialchars() chuyển các ký tự HTML đặc biệt thành thực thể.'],
                ['id' => 4, 'masv' => '3120224020', 'ma_cau' => 'q4', 'noi_dung' => 'Dữ liệu tham số GET trong URL được truy cập qua biến nào?', 'lua_chon_a' => '$_COOKIE', 'lua_chon_b' => '$_GET', 'lua_chon_c' => '$_FILES', 'dap_an' => 'b', 'giai_thich' => 'Mảng $_GET chứa các tham số truy vấn được gửi qua URL.'],
                ['id' => 5, 'masv' => '3120224020', 'ma_cau' => 'q5', 'noi_dung' => 'Mục đích chính của mẫu POST - Redirect - GET (PRG) là gì?', 'lua_chon_a' => 'Giảm dung lượng ảnh', 'lua_chon_b' => 'Chống gửi lại biểu mẫu khi tải lại trang', 'lua_chon_c' => 'Thay thế việc kiểm tra dữ liệu', 'dap_an' => 'b', 'giai_thich' => 'Chuyển hướng sau POST thành công giúp F5 không gửi lại yêu cầu POST.'],
            ]);

            // 1 rows from the original sample SQL.
            DB::table('tv_ket_qua_trac_nghiem')->insert([
                ['id' => 1, 'masv' => '3120224020', 'so_cau_dung' => 4, 'tong_cau' => 5],
            ]);

            // LTW04 synced color images BEGIN
            DB::table('anh_san_pham')->updateOrInsert(['san_pham_id' => 11, 'mau_sac' => 'Đen', 'duong_dan_anh' => 'images/ltw04-variants/short-nam-den.png'], ['la_anh_chinh' => 1, 'thu_tu' => 0]);
            DB::table('anh_san_pham')->updateOrInsert(['san_pham_id' => 12, 'mau_sac' => 'Trắng', 'duong_dan_anh' => 'images/ltw04-variants/jogger-nam-trang.png'], ['la_anh_chinh' => 1, 'thu_tu' => 0]);
            DB::table('anh_san_pham')->updateOrInsert(['san_pham_id' => 23, 'mau_sac' => 'Trắng', 'duong_dan_anh' => 'images/ltw04-variants/set-nu-trang.png'], ['la_anh_chinh' => 1, 'thu_tu' => 0]);
            DB::table('anh_san_pham')->updateOrInsert(['san_pham_id' => 23, 'mau_sac' => 'Đen', 'duong_dan_anh' => 'images/ltw04-variants/set-nu-den.png'], ['la_anh_chinh' => 1, 'thu_tu' => 0]);
            // LTW04 synced color images END

            // Orders, payment records and stock movements are created by
            // actual test workflows, not pre-filled payment fixtures.
        });
    }
}
