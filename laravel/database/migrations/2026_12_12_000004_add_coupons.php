<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ma_giam_gia', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->string('ma', 32)->primary();
            $table->unsignedTinyInteger('phan_tram');
            $table->unsignedInteger('don_toi_thieu')->default(0);
            $table->date('het_han')->nullable();
            $table->boolean('hoat_dong')->default(true);
            $table->dateTime('ngay_tao');
        });
        Schema::table('don_hang', function (Blueprint $table) {
            $table->string('ma_giam_gia', 32)->nullable();
            $table->unsignedInteger('so_tien_giam')->default(0);
            $table->foreign('ma_giam_gia', 'fk_don_hang_ma_giam_gia')
                ->references('ma')->on('ma_giam_gia')->restrictOnDelete()->restrictOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('don_hang', function (Blueprint $table) {
            $table->dropForeign('fk_don_hang_ma_giam_gia');
            $table->dropColumn(['ma_giam_gia', 'so_tien_giam']);
        });
        Schema::dropIfExists('ma_giam_gia');
    }
};
