<?php
namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class QuanTriSanPhamService
{
    public function fail(string $message): never
    {
        throw ValidationException::withMessages(['quan_tri' => $message]);
    }

    public function imageRules(): string
    {
        return 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096|dimensions:max_width=5000,max_height=5000';
    }

    // Only validated raster images; never use the original filename or extension.
    public function upload(Request $request, string $field): ?string
    {
        if (!$request->hasFile($field)) return null;
        $file = $request->file($field);
        $ext = match ($file->getMimeType()) {
            'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp',
            default => $this->fail('Chỉ chấp nhận ảnh JPG, PNG hoặc WebP.'),
        };
        $name = Str::uuid().'.'.$ext;
        $file->move(public_path('images/uploads'), $name);
        return 'images/uploads/'.$name;
    }

    // All stock writers acquire the product lock before locking variants, as checkout does.
    public function lockProduct(int $id): object
    {
        $p = DB::table('san_pham')->where('id', $id)->lockForUpdate()->first();
        abort_unless($p, 404);
        return $p;
    }

    public function sync(int $id): void
    {
        $rows = DB::table('san_pham_bien_the')->where('san_pham_id', $id)->where('trang_thai', 1)->orderBy('id')->lockForUpdate()->get();
        DB::table('san_pham')->where('id', $id)->update([
            'ton_kho' => $rows->sum('ton_kho'),
            'mau_sac' => mb_substr($rows->pluck('mau_sac')->unique()->implode(', '), 0, 100),
            'kich_thuoc' => mb_substr($rows->pluck('kich_thuoc')->unique()->implode(', '), 0, 100),
        ] + ($rows->isNotEmpty() ? ['gia' => $rows->min('gia')] : []));
    }

    public function logStock(int $product, int $variant, int $before, int $after, string $note): void
    {
        if ($before === $after) return;
        DB::table('lich_su_kho')->insert(['san_pham_id'=>$product,'bien_the_id'=>$variant,
            'loai_giao_dich'=>$after > $before ? 'nhap_kho' : 'xuat_dieu_chinh',
            'so_luong_thay_doi'=>$after-$before,'ton_kho_sau'=>$after,'ghi_chu'=>mb_substr($note,0,255),
            'ngay_tao'=>now('Asia/Ho_Chi_Minh')]);
    }

    // A color image applies to every size of the same product/color.
    public function colorImage(int $id, string $color, string $path): void
    {
        DB::table('anh_san_pham')->where('san_pham_id',$id)->where('mau_sac',$color)->update(['la_anh_chinh'=>0]);
        DB::table('anh_san_pham')->insert(['san_pham_id'=>$id,'mau_sac'=>$color,'duong_dan_anh'=>$path,'la_anh_chinh'=>1,'thu_tu'=>0]);
        DB::table('san_pham_bien_the')->where('san_pham_id',$id)->where('mau_sac',$color)->update(['anh_bien_the'=>$path]);
    }

    public function variantUsed(int $variant): bool
    {
        return DB::table('chi_tiet_don')->where('bien_the_id',$variant)->exists()
            || DB::table('yeu_cau_doi_tra')->where('bien_the_id',$variant)->exists();
    }

    public function updateStock(int $id, int $delta, string $note): object
    {
        return DB::transaction(function () use ($id,$delta,$note) {
            $initial = DB::table('san_pham_bien_the')->where('id',$id)->first();
            abort_unless($initial,404);
            $this->lockProduct($initial->san_pham_id);
            $row = DB::table('san_pham_bien_the')->where('id',$id)->lockForUpdate()->first();
            abort_unless($row,404);
            $before = (int)$row->ton_kho;
            $after = $before+$delta;
            if ($after < 0 || $after > 1000000) $this->fail('Tồn kho sau điều chỉnh phải từ 0 đến 1.000.000.');
            DB::table('san_pham_bien_the')->where('id',$id)->update(['ton_kho'=>$after]);
            $this->logStock($row->san_pham_id,$id,$before,$after,$note);
            $this->sync($row->san_pham_id);
            return DB::table('san_pham_bien_the')->where('id',$id)->first();
        },3);
    }
}
