<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class NguoiDung extends Authenticatable
{
    protected $table = 'nguoi_dung';
    public $timestamps = false;
    protected $fillable = ['email', 'ho_ten', 'mat_khau', 'vai_tro', 'trang_thai'];
    protected $hidden = ['mat_khau'];
    public function getAuthPasswordName() { return 'mat_khau'; }
    public function getRememberTokenName() { return ''; }
}
