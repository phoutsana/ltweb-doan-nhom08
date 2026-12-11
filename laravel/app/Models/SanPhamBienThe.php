<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SanPhamBienThe extends Model
{
    protected $table = 'san_pham_bien_the';
    public $timestamps = false;
    protected $casts = ['id' => 'integer', 'gia' => 'integer', 'ton_kho' => 'integer'];

    public function sanPham()
    {
        return $this->belongsTo(SanPham::class, 'san_pham_id');
    }
}
