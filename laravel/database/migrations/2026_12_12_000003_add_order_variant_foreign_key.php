<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Stop without modifying the schema if historical order lines are invalid.
        $invalid = DB::table('chi_tiet_don as ct')
            ->leftJoin('san_pham_bien_the as bt', 'ct.bien_the_id', '=', 'bt.id')
            ->where(function ($query) {
                $query->whereNull('bt.id')
                    ->orWhereColumn('ct.san_pham_id', '<>', 'bt.san_pham_id');
            })
            ->exists();

        if ($invalid) {
            throw new \RuntimeException('Invalid existing order variants. No data was changed.');
        }

        Schema::table('chi_tiet_don', function (Blueprint $table) {
            $table->foreign('bien_the_id', 'fk_chi_tiet_don_bien_the')
                ->references('id')
                ->on('san_pham_bien_the')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('chi_tiet_don', function (Blueprint $table) {
            $table->dropForeign('fk_chi_tiet_don_bien_the');
        });
    }
};
