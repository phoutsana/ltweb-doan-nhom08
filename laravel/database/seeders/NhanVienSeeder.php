<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class NhanVienSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'nhanvien@fashionstore.com';
        $existing = DB::table('nguoi_dung')->where('email', $email)->first();
        if ($existing) {
            if ($existing->vai_tro !== 'nhan_vien') throw new \RuntimeException('Staff seed email is already used by another role.');
            return;
        }
        $password = env('LTW04_STAFF_PASSWORD');
        if (!$password && app()->environment('local', 'testing')) $password = 'NhanVien@123';
        if (!is_string($password) || strlen($password) < (app()->environment('local', 'testing') ? 8 : 12) || strlen($password) > 72) {
            throw new \RuntimeException('Set LTW04_STAFF_PASSWORD (12-72 bytes) outside local/testing.');
        }
        DB::table('nguoi_dung')->insert([
            'email' => $email, 'ho_ten' => 'Nhân viên xử lý đơn', 'mat_khau' => Hash::make($password),
            'vai_tro' => 'nhan_vien', 'trang_thai' => 'hoat_dong', 'ngay_tao' => now('Asia/Ho_Chi_Minh'),
        ]);
    }
}
