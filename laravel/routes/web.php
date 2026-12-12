<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrangChuController;
use App\Http\Controllers\SanPhamController;
use App\Http\Controllers\ChiTietController;
use App\Http\Controllers\GioHangController;

Route::get('/', [TrangChuController::class, 'index'])->name('trang-chu');
Route::get('/san-pham', [SanPhamController::class, 'index'])->name('san-pham');
Route::get('/san-pham/{id}', [ChiTietController::class, 'show'])->whereNumber('id')->name('san-pham.chi-tiet');
Route::get('/san-pham/{id}/bien-the', [ChiTietController::class, 'bienThe'])->whereNumber('id')->name('san-pham.bien-the');

Route::get('/gio-hang', [GioHangController::class, 'index'])->name('gio-hang')->block(10, 10);
Route::post('/gio-hang/them', [GioHangController::class, 'them'])->name('gio-hang.them')->block(10, 10);
Route::post('/gio-hang/cap-nhat', [GioHangController::class, 'capNhat'])->name('gio-hang.cap-nhat')->block(10, 10);

Route::get('/dang-nhap', [\App\Http\Controllers\TaiKhoanController::class, 'loginForm'])->name('login');
Route::post('/dang-nhap', [\App\Http\Controllers\TaiKhoanController::class, 'login'])->name('dang-nhap.gui')->block(15, 15);
Route::get('/dang-ky', [\App\Http\Controllers\TaiKhoanController::class, 'registerForm'])->name('dang-ky');
Route::post('/dang-ky', [\App\Http\Controllers\TaiKhoanController::class, 'register'])->name('dang-ky.gui')->middleware('throttle:10,1');
Route::post('/dang-xuat', [\App\Http\Controllers\TaiKhoanController::class, 'logout'])->middleware('auth')->name('dang-xuat')->block(15, 15);
Route::middleware(['auth', \App\Http\Middleware\PhanQuyen::class.':khach_hang,nhan_vien,quan_tri'])->group(function () {
    Route::get('/tai-khoan', [\App\Http\Controllers\TaiKhoanController::class, 'account'])->name('tai-khoan');
    Route::post('/tai-khoan/doi-mat-khau', [\App\Http\Controllers\TaiKhoanController::class, 'changePassword'])->middleware('throttle:5,1')->name('doi-mat-khau')->block(15, 15);
});
Route::post('/dat-hang/chon', [\App\Http\Controllers\DatHangController::class, 'batDau'])->name('dat-hang.chon')->block(15, 15);
Route::get('/vnpay-ipn', [\App\Http\Controllers\VnpayController::class, 'ipn'])->name('vnpay.ipn');
Route::get('/vnpay-return', [\App\Http\Controllers\VnpayController::class, 'result'])->name('vnpay.return');
Route::middleware(['auth', \App\Http\Middleware\PhanQuyen::class.':khach_hang'])->group(function () {
    Route::get('/thanh-toan/{id}', [\App\Http\Controllers\VnpayController::class, 'show'])->whereNumber('id')->name('vnpay.thanh-toan');
    Route::post('/thanh-toan/{id}/vnpay', [\App\Http\Controllers\VnpayController::class, 'start'])->whereNumber('id')->name('vnpay.start')->block(15, 15);
    Route::get('/dat-hang', [\App\Http\Controllers\DatHangController::class, 'show'])->name('dat-hang')->block(15, 15);
    Route::post('/dat-hang/ma-giam-gia', [\App\Http\Controllers\DatHangController::class, 'applyCoupon'])->name('dat-hang.ma-giam-gia')->middleware('throttle:30,1')->block(15, 15);
    Route::post('/dat-hang', [\App\Http\Controllers\DatHangController::class, 'store'])->name('dat-hang.gui')->block(30, 30);
    Route::get('/don-hang', [\App\Http\Controllers\DatHangController::class, 'index'])->name('don-hang');
    Route::get('/don-hang/{id}', [\App\Http\Controllers\DatHangController::class, 'detail'])->whereNumber('id')->name('don-hang.chi-tiet');
    Route::post('/don-hang/{id}/huy', [\App\Http\Controllers\DatHangController::class, 'cancel'])->whereNumber('id')->name('don-hang.huy')->block(30, 30);
});

// LTW04: staff/admin process orders and returns. No manual VNPay success.
Route::middleware(['auth', \App\Http\Middleware\PhanQuyen::class.':nhan_vien,quan_tri'])->prefix('quan-tri')->name('quan-tri.')->group(function () {
    Route::get('/don-hang', [\App\Http\Controllers\QuanTriDonHangController::class, 'index'])->name('don-hang');
    Route::get('/don-hang/{id}', [\App\Http\Controllers\QuanTriDonHangController::class, 'detail'])->whereNumber('id')->name('don-hang.chi-tiet');
    Route::post('/don-hang/{id}/trang-thai', [\App\Http\Controllers\QuanTriDonHangController::class, 'update'])->whereNumber('id')->name('don-hang.cap-nhat');
    Route::get('/doi-tra', [\App\Http\Controllers\QuanTriDonHangController::class, 'returns'])->name('doi-tra');
    Route::post('/doi-tra/{id}', [\App\Http\Controllers\QuanTriDonHangController::class, 'resolveReturn'])->whereNumber('id')->name('doi-tra.xu-ly');
    Route::get('/doi-soat', [\App\Http\Controllers\QuanTriDonHangController::class, 'reconcile'])->name('doi-soat');
});
Route::post('/don-hang/{id}/doi-tra', [\App\Http\Controllers\QuanTriDonHangController::class, 'requestReturn'])->middleware(['auth', \App\Http\Middleware\PhanQuyen::class.':khach_hang'])->whereNumber('id')->name('don-hang.doi-tra');

// LTW04: catalogue, stock, statistics and account administration (admin only).
Route::middleware(['auth', \App\Http\Middleware\PhanQuyen::class.':quan_tri'])->prefix('quan-tri')->name('quan-tri.')->controller(\App\Http\Controllers\QuanTriController::class)->group(function () {
    Route::get('/', 'dashboard')->name('tong-quan');
    Route::get('/danh-muc', 'categories')->name('danh-muc');
    Route::post('/danh-muc', 'saveCategory')->name('danh-muc.them');
    Route::post('/danh-muc/{id}', 'saveCategory')->whereNumber('id')->name('danh-muc.sua');
    Route::delete('/danh-muc/{id}', 'deleteCategory')->whereNumber('id')->name('danh-muc.xoa');
    Route::get('/san-pham', 'products')->name('san-pham');
    Route::get('/san-pham/them', 'productForm')->name('san-pham.them');
    Route::post('/san-pham', 'saveProduct')->name('san-pham.luu-moi');
    Route::get('/san-pham/{id}/sua', 'productForm')->whereNumber('id')->name('san-pham.sua');
    Route::post('/san-pham/{id}', 'saveProduct')->whereNumber('id')->name('san-pham.luu');
    Route::delete('/san-pham/{id}', 'deleteProduct')->whereNumber('id')->name('san-pham.xoa');
    Route::post('/san-pham/{product}/bien-the', 'saveVariant')->whereNumber('product')->name('bien-the.them');
    Route::post('/san-pham/{product}/bien-the/{id}', 'saveVariant')->whereNumber(['product','id'])->name('bien-the.sua');
    Route::delete('/san-pham/{product}/bien-the/{id}', 'deleteVariant')->whereNumber(['product','id'])->name('bien-the.xoa');
    Route::get('/ton-kho', 'variants')->name('ton-kho');
    Route::post('/ton-kho/{id}', 'stock')->whereNumber('id')->name('ton-kho.cap-nhat');
    Route::get('/tai-khoan', 'accounts')->name('tai-khoan');
    Route::post('/tai-khoan', 'saveAccount')->name('tai-khoan.them');
    Route::post('/tai-khoan/{id}', 'saveAccount')->whereNumber('id')->name('tai-khoan.sua');
    Route::delete('/tai-khoan/{id}', 'deleteAccount')->whereNumber('id')->name('tai-khoan.xoa');
    Route::get('/danh-gia', 'reviews')->name('danh-gia');
    Route::post('/danh-gia/{id}', 'review')->whereNumber('id')->name('danh-gia.sua');
    Route::delete('/danh-gia/{id}', 'deleteReview')->whereNumber('id')->name('danh-gia.xoa');
    Route::get('/lien-he', 'contacts')->name('lien-he');
    Route::post('/lien-he/{id}', 'readContact')->whereNumber('id')->name('lien-he.doc');
    Route::delete('/lien-he/{id}', 'deleteContact')->whereNumber('id')->name('lien-he.xoa');
});

// LTW04 extension: coupons are administered only by quan_tri.
Route::middleware(['auth', \App\Http\Middleware\PhanQuyen::class.':quan_tri'])->prefix('quan-tri')->name('quan-tri.')->group(function () {
    Route::get('/ma-giam-gia', [\App\Http\Controllers\MaGiamGiaController::class, 'index'])->name('ma-giam-gia');
    Route::post('/ma-giam-gia', [\App\Http\Controllers\MaGiamGiaController::class, 'store'])->name('ma-giam-gia.them');
    Route::post('/ma-giam-gia/{ma}/trang-thai', [\App\Http\Controllers\MaGiamGiaController::class, 'status'])->where('ma','[A-Za-z0-9_-]{1,32}')->name('ma-giam-gia.trang-thai');
});

// REST JSON endpoints. Keep the web middleware for session and CSRF-protected writes.
Route::prefix('api')->name('api.')->controller(\App\Http\Controllers\SanPhamApiController::class)->group(function () {
    Route::get('/san-pham','index')->name('san-pham')->middleware('throttle:120,1');
    Route::get('/san-pham/{id}','detail')->whereNumber('id')->name('san-pham.chi-tiet')->middleware('throttle:120,1');
    Route::patch('/bien-the/{id}/ton-kho','stock')->whereNumber('id')->name('ton-kho')->middleware('throttle:30,1');
});
