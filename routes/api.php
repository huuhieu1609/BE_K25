<?php

use App\Http\Controllers\ChucNangController;
use App\Http\Controllers\ChucVuController;
use App\Http\Controllers\NhanVienController;
use App\Http\Controllers\PhanQuyenController;
use App\Http\Controllers\NhaCungCapController;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\KhuyenMaiController;
use App\Http\Controllers\KhoController;
use App\Http\Controllers\SanPhamController;
use App\Http\Controllers\CaLamViecController;
use App\Http\Controllers\PhieuNhapController;
use App\Http\Controllers\HoaDonController;
use App\Http\Controllers\CongNoNccController;
use App\Http\Controllers\TonKhoController;
use App\Http\Controllers\KhuyenMaiSanPhamController;
use App\Http\Controllers\ChiTietPhieuNhapController;
use App\Http\Controllers\ChiTietHoaDonController;
use App\Http\Controllers\LoaiSanPhamController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('/admin/login', [NhanVienController::class, 'login']);
Route::get('/admin/check-token', [NhanVienController::class, 'checkToken']);
Route::get('/admin/logout', [NhanVienController::class, 'logout']);
Route::get('/admin/logout-all', [NhanVienController::class, 'logoutAll']);

Route::prefix('/admin')->middleware('')->group(function () {
    Route::prefix('chuc-vu')->group(function () {
        Route::get('/', [ChucVuController::class, 'index']);
        Route::post('/create', [ChucVuController::class, 'create']);
        Route::put('/update', [ChucVuController::class, 'update']);
        Route::delete('/delete/{id}', [ChucVuController::class, 'delete']);
        Route::patch('/change-status', [ChucVuController::class, 'changeStatus']);
    });

    Route::prefix('nhan-vien')->group(function () {
        Route::get('/', [NhanVienController::class, 'index']);
        Route::post('/create', [NhanVienController::class, 'create']);
        Route::put('/update', [NhanVienController::class, 'update']);
        Route::delete('/delete/{id}', [NhanVienController::class, 'delete']);
        Route::patch('/change-status', [NhanVienController::class, 'changeStatus']);
    });

    Route::prefix('chuc-nang')->group(function () {
        Route::get('/', [ChucNangController::class, 'index']);
        Route::post('/create', [ChucNangController::class, 'create']);
        Route::put('/update', [ChucNangController::class, 'update']);
        Route::delete('/delete/{id}', [ChucNangController::class, 'delete']);
        Route::patch('/change-status', [ChucNangController::class, 'changeStatus']);
    });

    Route::prefix('phan-quyen')->group(function () {
        Route::get('/', [PhanQuyenController::class, 'index']);
        Route::post('/create', [PhanQuyenController::class, 'create']);
        Route::put('/update', [PhanQuyenController::class, 'update']);
        Route::delete('/delete/{id}', [PhanQuyenController::class, 'delete']);
    });

    Route::prefix('nha-cung-cap')->group(function () {
        Route::get('/', [NhaCungCapController::class, 'index']);
        Route::post('/create', [NhaCungCapController::class, 'create']);
        Route::put('/update', [NhaCungCapController::class, 'update']);
        Route::delete('/delete/{id}', [NhaCungCapController::class, 'delete']);
        Route::put('/change-status', [NhaCungCapController::class, 'changeStatus']);
    });

    Route::prefix('khach-hang')->group(function () {
        Route::get('/', [KhachHangController::class, 'index']);
        Route::post('/create', [KhachHangController::class, 'create']);
        Route::put('/update', [KhachHangController::class, 'update']);
        Route::delete('/delete/{id}', [KhachHangController::class, 'delete']);
        Route::patch('/change-status', [KhachHangController::class, 'changeStatus']);
        Route::post('/tim-kiem', [KhachHangController::class, 'timKiem']);
    });

    Route::prefix('khuyen-mai')->group(function () {
        Route::get('/', [KhuyenMaiController::class, 'index']);
        Route::post('/create', [KhuyenMaiController::class, 'create']);
        Route::put('/update', [KhuyenMaiController::class, 'update']);
        Route::delete('/delete/{id}', [KhuyenMaiController::class, 'delete']);
        Route::patch('/change-status', [KhuyenMaiController::class, 'changeStatus']);
    });

    Route::prefix('kho')->group(function () {
        Route::get('/', [KhoController::class, 'index']);
        Route::post('/create', [KhoController::class, 'create']);
        Route::put('/update', [KhoController::class, 'update']);
        Route::delete('/delete/{id}', [KhoController::class, 'delete']);
        Route::patch('/change-status', [KhoController::class, 'changeStatus']);
    });

    Route::prefix('san-pham')->group(function () {
        Route::get('/', [SanPhamController::class, 'index']);
        Route::post('/create', [SanPhamController::class, 'create']);
        Route::put('/update', [SanPhamController::class, 'update']);
        Route::delete('/delete/{id}', [SanPhamController::class, 'delete']);
        Route::patch('/change-status', [SanPhamController::class, 'changeStatus']);
    });

    Route::prefix('ca-lam-viec')->group(function () {
        Route::get('/', [CaLamViecController::class, 'index']);
        Route::post('/create', [CaLamViecController::class, 'create']);
        Route::put('/update', [CaLamViecController::class, 'update']);
        Route::delete('/delete/{id}', [CaLamViecController::class, 'delete']);
        Route::patch('/change-status', [CaLamViecController::class, 'changeStatus']);
    });

    Route::prefix('phieu-nhap')->group(function () {
        Route::get('/', [PhieuNhapController::class, 'index']);
        Route::get('/{id}', [PhieuNhapController::class, 'chiTietPhieuNhap']);

        Route::post('/create', [PhieuNhapController::class, 'create']);
        Route::post('/store', [PhieuNhapController::class, 'store']);
        Route::put('/update', [PhieuNhapController::class, 'update']);
        Route::put('/update/{id}', [PhieuNhapController::class, 'update']);
        Route::delete('/delete/{id}', [PhieuNhapController::class, 'delete']);
    });

    Route::prefix('hoa-don')->group(function () {
        Route::get('/', [HoaDonController::class, 'index']);
        Route::post('/create', [HoaDonController::class, 'create']);
        Route::put('/update', [HoaDonController::class, 'update']);
        Route::delete('/delete/{id}', [HoaDonController::class, 'delete']);
    });

    Route::prefix('cong-no-ncc')->group(function () {
        Route::get('/', [CongNoNccController::class, 'index']);
        Route::post('/create', [CongNoNccController::class, 'create']);
        Route::put('/update', [CongNoNccController::class, 'update']);
        Route::delete('/delete/{id}', [CongNoNccController::class, 'delete']);
    });

    Route::prefix('ton-kho')->group(function () {
        Route::get('/', [TonKhoController::class, 'index']);
        Route::post('/create', [TonKhoController::class, 'create']);
        Route::put('/update', [TonKhoController::class, 'update']);
        Route::delete('/delete/{id}', [TonKhoController::class, 'delete']);
        Route::patch('/change-status', [TonKhoController::class, 'changeStatus']);
    });

    Route::prefix('khuyen-mai-san-pham')->group(function () {
        Route::get('/', [KhuyenMaiSanPhamController::class, 'index']);
        Route::post('/create', [KhuyenMaiSanPhamController::class, 'create']);
        Route::put('/update', [KhuyenMaiSanPhamController::class, 'update']);
        Route::delete('/delete/{id}', [KhuyenMaiSanPhamController::class, 'delete']);
        Route::patch('/change-status', [KhuyenMaiSanPhamController::class, 'changeStatus']);
    });

    Route::prefix('chi-tiet-phieu-nhap')->group(function () {
        Route::get('/', [ChiTietPhieuNhapController::class, 'index']);
        Route::post('/create', [ChiTietPhieuNhapController::class, 'create']);
        Route::put('/update', [ChiTietPhieuNhapController::class, 'update']);
        Route::delete('/delete/{id}', [ChiTietPhieuNhapController::class, 'delete']);
    });

    Route::prefix('chi-tiet-hoa-don')->group(function () {
        Route::get('/', [ChiTietHoaDonController::class, 'index']);
        Route::post('/create', [ChiTietHoaDonController::class, 'create']);
        Route::put('/update', [ChiTietHoaDonController::class, 'update']);
        Route::delete('/delete/{id}', [ChiTietHoaDonController::class, 'delete']);
    });
    // loai-san-pham
    Route::prefix('loai-san-pham')->group(function () {
        Route::get('/', [LoaiSanPhamController::class, 'index']);
        Route::post('/create', [LoaiSanPhamController::class, 'create']);
        Route::put('/update', [LoaiSanPhamController::class, 'update']);
        Route::delete('/delete/{id}', [LoaiSanPhamController::class, 'delete']);
        Route::patch('/change-status', [LoaiSanPhamController::class, 'changeStatus']);
    });
});
