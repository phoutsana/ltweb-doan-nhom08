<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE nguoi_dung DROP CONSTRAINT chk_nguoi_dung_vai_tro, ADD CONSTRAINT chk_nguoi_dung_vai_tro_ltw04 CHECK (vai_tro IN ('quan_tri', 'khach_hang', 'nhan_vien'))");
        Schema::table('don_hang', function (Blueprint $table) { $table->unique('ma_don', 'uq_don_hang_ma_don'); });
    }
    public function down(): void
    {
        if (DB::table('nguoi_dung')->where('vai_tro', 'nhan_vien')->exists()) {
            throw new RuntimeException('Cannot roll back staff role while staff accounts exist.');
        }
        Schema::table('don_hang', function (Blueprint $table) { $table->dropUnique('uq_don_hang_ma_don'); });
        DB::statement("ALTER TABLE nguoi_dung DROP CONSTRAINT chk_nguoi_dung_vai_tro_ltw04, ADD CONSTRAINT chk_nguoi_dung_vai_tro CHECK (vai_tro IN ('quan_tri', 'khach_hang'))");
    }
};
