<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PhimController;
use App\Http\Controllers\DatVeController;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\TheLoaiController;
use App\Http\Controllers\DaoDienController;
use App\Http\Controllers\DienVienController;
use App\Http\Controllers\TinTucController;
use App\Http\Controllers\LoginController; 

Route::get('/', [HomeController::class, 'index'])->name('home');

// Phim
Route::get('/movies', [PhimController::class, 'index'])->name('phim.index');
Route::get('/movies/dang-chieu', [PhimController::class, 'dangChieu'])->name('phim.dang-chieu');
Route::get('/movies/sap-chieu', [PhimController::class, 'sapChieu'])->name('phim.sap-chieu');
Route::get('/movies/{id}', [PhimController::class, 'show'])->name('phim.show');

// Đặt vé
Route::prefix('dat-ve')->name('dat-ve.')->group(function () {
    Route::get('/phim/{phimId}', [DatVeController::class, 'create'])->name('create');
    Route::get('/chon-ghe/{suatId}', [DatVeController::class, 'chonGhe'])->name('chon-ghe');
    Route::post('/xac-nhan', [DatVeController::class, 'xacNhan'])->name('xac-nhan');
    Route::post('/hoan-tat', [DatVeController::class, 'hoanTat'])->name('hoan-tat');
});

// Đăng nhập / Đăng ký
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'loginUser'])->name('login.user');
Route::post('/register', [LoginController::class, 'registerUser'])->name('register.user');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// Hồ sơ khách hàng
Route::get('/thong-tin-ca-nhan', [KhachHangController::class, 'showProfile'])->name('profile.show');
Route::get('/thong-tin-ca-nhan/chinh-sua', [KhachHangController::class, 'edit'])->name('profile.edit');
Route::post('/thong-tin-ca-nhan/update', [KhachHangController::class, 'update'])->name('profile.update');

// Thể loại, đạo diễn, diễn viên, tin tức
Route::get('/the-loai', [TheLoaiController::class, 'index'])->name('theloai.index');
Route::get('/the-loai/{id}', [TheLoaiController::class, 'show'])->name('theloai.show');

Route::get('/dao-dien', [DaoDienController::class, 'index'])->name('dao-dien.index');

Route::get('/dienvien', [DienVienController::class, 'index'])->name('dienvien.index');
Route::get('/dienvien/{id}', [DienVienController::class, 'show'])->name('dienvien.show');

Route::get('/tin-tuc', [TinTucController::class, 'index'])->name('tintuc.index');
Route::get('/tin-tuc/{id}', [TinTucController::class, 'show'])->name('tintuc.show');
