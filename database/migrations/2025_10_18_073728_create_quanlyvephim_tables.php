<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // === Admin ===
        Schema::create('Admin', function (Blueprint $table) {
            $table->id('MaAdmin');
            $table->string('TenDangNhap', 50)->unique();
            $table->string('MatKhau');
            $table->string('Email', 100)->unique();
            $table->string('HoTen', 100);
            $table->string('SoDienThoai', 15)->nullable();
            $table->boolean('TrangThai')->default(true);
            $table->timestamps();
        });

        // === Nhân Viên ===
        Schema::create('NhanVien', function (Blueprint $table) {
            $table->id('MaNhanVien');
            $table->string('TenDangNhap', 50)->unique();
            $table->string('MatKhau');
            $table->string('Email', 100)->unique();
            $table->string('HoTen', 100);
            $table->string('SoDienThoai', 15)->nullable();
            $table->string('CCCD', 20)->unique()->nullable();
            $table->date('NgaySinh')->nullable();
            $table->enum('GioiTinh', ['Nam', 'Nu', 'Khac'])->nullable();
            $table->text('DiaChi')->nullable();
            $table->date('NgayVaoLam')->nullable();
            $table->unsignedBigInteger('MaAdminQuanLy')->nullable();
            $table->dateTime('NgayTao')->useCurrent();
            $table->boolean('TrangThai')->default(true);

            $table->foreign('MaAdminQuanLy')->references('MaAdmin')->on('admin');
        });

        // === Khách Hàng ===
        Schema::create('KhachHang', function (Blueprint $table) {
            $table->id('MaKhachHang');
            $table->string('TenDangNhap', 50)->unique();
            $table->string('MatKhau');
            $table->string('Email', 100)->unique();
            $table->string('HoTen', 100);
            $table->string('SoDienThoai', 15)->nullable();
            $table->dateTime('NgayTao')->useCurrent();
            $table->boolean('TrangThai')->default(true);
        });

        // === Lương nhân viên ===
        Schema::create('LuongNhanVien', function (Blueprint $table) {
            $table->id('MaLuong');
            $table->unsignedBigInteger('MaNhanVien');
            $table->unsignedBigInteger('MaAdminTao');
            $table->integer('Thang');
            $table->integer('Nam');
            $table->decimal('LuongCoBan', 12, 2);
            $table->decimal('PhuCap', 10, 2)->default(0);
            $table->decimal('Thuong', 10, 2)->default(0);
            $table->decimal('TongLuong', 12, 2);
            $table->dateTime('NgayTinhLuong')->useCurrent();

            $table->foreign('MaNhanVien')->references('MaNhanVien')->on('nhanvien');
            $table->foreign('MaAdminTao')->references('MaAdmin')->on('admin');
        });

        // === Thể loại, đạo diễn, diễn viên ===
        Schema::create('TheLoai', function (Blueprint $table) {
            $table->id('MaTheLoai');
            $table->string('TenTheLoai', 50);
            $table->text('MoTa')->nullable();
        });

        Schema::create('DaoDien', function (Blueprint $table) {
            $table->id('MaDaoDien');
            $table->string('TenDaoDien', 100);
            $table->text('TieuSu')->nullable();
            $table->string('HinhAnh', 255)->nullable();
        });

        Schema::create('DienVien', function (Blueprint $table) {
            $table->id('MaDienVien');
            $table->string('TenDienVien', 100);
            $table->text('TieuSu')->nullable();
            $table->string('HinhAnh', 255)->nullable();
        });

        // === Phim ===
        Schema::create('Phim', function (Blueprint $table) {
            $table->id('MaPhim');
            $table->string('TenPhim', 200);
            $table->text('MoTa')->nullable();
            $table->integer('ThoiLuong');
            $table->date('NgayKhoiChieu')->nullable();
            $table->date('NgayKetThuc')->nullable();
            $table->string('Poster', 255)->nullable();
            $table->string('LinkTrailer', 255)->nullable();
            $table->enum('TrangThai', ['DangChieu', 'SapChieu', 'NgungChieu'])->default('SapChieu');
            $table->decimal('DanhGia', 3, 1)->default(0);
            $table->dateTime('NgayTao')->useCurrent();
            $table->unsignedBigInteger('MaNhanVienTao')->nullable();
            $table->foreign('MaNhanVienTao')->references('MaNhanVien')->on('nhanvien');
        });

        Schema::create('Phim_TheLoai', function (Blueprint $table) {
            $table->unsignedBigInteger('MaPhim');
            $table->unsignedBigInteger('MaTheLoai');
            $table->primary(['MaPhim', 'MaTheLoai']);
            $table->foreign('MaPhim')->references('MaPhim')->on('Phim');
            $table->foreign('MaTheLoai')->references('MaTheLoai')->on('TheLoai');
        });

        Schema::create('Phim_DaoDien', function (Blueprint $table) {
            $table->unsignedBigInteger('MaPhim');
            $table->unsignedBigInteger('MaDaoDien');
            $table->primary(['MaPhim', 'MaDaoDien']);
            $table->foreign('MaPhim')->references('MaPhim')->on('Phim');
            $table->foreign('MaDaoDien')->references('MaDaoDien')->on('DaoDien');
        });

        Schema::create('Phim_DienVien', function (Blueprint $table) {
            $table->unsignedBigInteger('MaPhim');
            $table->unsignedBigInteger('MaDienVien');
            $table->string('VaiDien', 100)->nullable();
            $table->primary(['MaPhim', 'MaDienVien']);
            $table->foreign('MaPhim')->references('MaPhim')->on('phim');
            $table->foreign('MaDienVien')->references('MaDienVien')->on('dienvien');
        });

        // === Rạp, phòng, ghế ===
        Schema::create('TinhThanh', function (Blueprint $table) {
            $table->id('MaTinhThanh');
            $table->string('TenTinhThanh', 100);
        });

        Schema::create('RapChieu', function (Blueprint $table) {
            $table->id('MaRap');
            $table->string('TenRap', 100);
            $table->text('DiaChi');
            $table->unsignedBigInteger('MaTinhThanh')->nullable();
            $table->integer('SoPhong')->default(0);
            $table->foreign('MaTinhThanh')->references('MaTinhThanh')->on('tinhthanh');
        });

        Schema::create('PhongChieu', function (Blueprint $table) {
            $table->id('MaPhong');
            $table->string('TenPhong', 50);
            $table->unsignedBigInteger('MaRap')->nullable();
            $table->integer('SoGhe')->default(0);
            $table->foreign('MaRap')->references('MaRap')->on('RapChieu');
        });

        Schema::create('LoaiGhe', function (Blueprint $table) {
            $table->id('MaLoaiGhe');
            $table->string('TenLoaiGhe', 50);
            $table->decimal('GiaVe', 10, 2);
        });

        Schema::create('Ghe', function (Blueprint $table) {
            $table->id('MaGhe');
            $table->string('TenGhe', 10);
            $table->string('HangGhe', 5);
            $table->integer('SoThuTu');
            $table->unsignedBigInteger('MaPhong')->nullable();
            $table->unsignedBigInteger('MaLoaiGhe')->nullable();
            $table->enum('TrangThai', ['Trong', 'DaDat', 'KhongSuDung'])->default('Trong');
            $table->foreign('MaPhong')->references('MaPhong')->on('PhongChieu');
            $table->foreign('MaLoaiGhe')->references('MaLoaiGhe')->on('LoaiGhe');
        });

        // === Suất chiếu, đơn đặt vé, chi tiết ===
        Schema::create('SuatChieu', function (Blueprint $table) {
            $table->id('MaSuatChieu');
            $table->unsignedBigInteger('MaPhim')->nullable();
            $table->unsignedBigInteger('MaPhong')->nullable();
            $table->date('NgayChieu');
            $table->time('GioBatDau');
            $table->time('GioKetThuc');
            $table->foreign('MaPhim')->references('MaPhim')->on('phim');
            $table->foreign('MaPhong')->references('MaPhong')->on('phongchieu');
        });

        Schema::create('Combo', function (Blueprint $table) {
            $table->id('MaCombo');
            $table->string('TenCombo', 100);
            $table->text('MoTa')->nullable();
            $table->decimal('GiaCombo', 10, 2);
            $table->string('HinhAnh', 255)->nullable();
            $table->boolean('TrangThai')->default(true);
        });

        Schema::create('Combo_SanPham', function (Blueprint $table) {
            $table->unsignedBigInteger('MaCombo');
            $table->string('TenSanPham', 100);
            $table->integer('SoLuong');
            $table->primary(['MaCombo', 'TenSanPham']);
            $table->foreign('MaCombo')->references('MaCombo')->on('Combo');
        });

        Schema::create('DonDatVe', function (Blueprint $table) {
            $table->id('MaDon');
            $table->unsignedBigInteger('MaKhachHang')->nullable();
            $table->unsignedBigInteger('MaSuatChieu')->nullable();
            $table->unsignedBigInteger('MaNhanVienBan')->nullable();
            $table->decimal('TongTien', 12, 2)->default(0);
            $table->integer('SoLuongVe')->default(1);
            $table->enum('TrangThai', ['ChoThanhToan', 'DaThanhToan', 'DaHuy'])->default('ChoThanhToan');
            $table->dateTime('NgayDat')->useCurrent();
            $table->foreign('MaKhachHang')->references('MaKhachHang')->on('khachhang');
            $table->foreign('MaSuatChieu')->references('MaSuatChieu')->on('suatchieu');
            $table->foreign('MaNhanVienBan')->references('MaNhanVien')->on('nhanvien');
        });

        Schema::create('ChiTietDonDatVe', function (Blueprint $table) {
            $table->id('MaChiTiet');
            $table->unsignedBigInteger('MaDon')->nullable();
            $table->unsignedBigInteger('MaGhe')->nullable();
            $table->integer('SoLuong')->default(1);
            $table->decimal('GiaVe', 10, 2);
            $table->foreign('MaDon')->references('MaDon')->on('dondatve');
            $table->foreign('MaGhe')->references('MaGhe')->on('ghe');
        });

        Schema::create('ChiTietCombo', function (Blueprint $table) {
            $table->id('MaChiTietCombo');
            $table->unsignedBigInteger('MaDon')->nullable();
            $table->unsignedBigInteger('MaCombo')->nullable();
            $table->integer('SoLuong');
            $table->decimal('ThanhTien', 10, 2);
            $table->foreign('MaDon')->references('MaDon')->on('dondatve');
            $table->foreign('MaCombo')->references('MaCombo')->on('combo');
        });

        // === Khuyến mãi, đánh giá, phản ánh, tin tức, xếp hạng, doanh thu ===
        Schema::create('khuyenMai', function (Blueprint $table) {
            $table->id('MaKhuyenMai');
            $table->string('TenKhuyenMai', 200);
            $table->text('MoTa')->nullable();
            $table->string('MaGiam', 50)->unique()->nullable();
            $table->decimal('PhanTramGiam', 5, 2)->default(0);
            $table->decimal('SoTienGiamToiDa', 10, 2)->default(0);
            $table->dateTime('NgayBatDau')->nullable();
            $table->dateTime('NgayKetThuc')->nullable();
            $table->boolean('TrangThai')->default(true);
        });

        Schema::create('DanhGiaPhim', function (Blueprint $table) {
            $table->id('MaDanhGia');
            $table->unsignedBigInteger('MaPhim');
            $table->unsignedBigInteger('MaKhachHang');
            $table->integer('DiemDanhGia');
            $table->text('NoiDungBinhLuan')->nullable();
            $table->dateTime('NgayDanhGia')->useCurrent();
            $table->foreign('MaPhim')->references('MaPhim')->on('phim');
            $table->foreign('MaKhachHang')->references('MaKhachHang')->on('khachhang');
        });

        Schema::create('PhanAnh', function (Blueprint $table) {
            $table->id('MaPhanAnh');
            $table->unsignedBigInteger('MaKhachHang');
            $table->string('TieuDe', 200);
            $table->text('NoiDung');
            $table->enum('TrangThai', ['Moi', 'DangXuLy', 'DaXuLy'])->default('Moi');
            $table->dateTime('NgayPhanAnh')->useCurrent();
            $table->dateTime('NgayXuLy')->nullable();
            $table->unsignedBigInteger('MaAdminXuLy')->nullable();
            $table->foreign('MaKhachHang')->references('MaKhachHang')->on('khachhang');
            $table->foreign('MaAdminXuLy')->references('MaAdmin')->on('admin');
        });

        Schema::create('TinTuc', function (Blueprint $table) {
            $table->id('MaTinTuc');
            $table->string('TieuDe', 500);
            $table->text('NoiDung')->nullable();
            $table->string('HinhAnh', 255)->nullable();
            $table->dateTime('NgayDang')->useCurrent();
            $table->integer('LuotXem')->default(0);
            $table->boolean('TrangThai')->default(true);
        });

        Schema::create('XepHangPhim', function (Blueprint $table) {
            $table->id('MaXepHang');
            $table->unsignedBigInteger('MaPhim');
            $table->integer('Thang');
            $table->integer('Nam');
            $table->integer('ViTri');
            $table->integer('LuotXem')->default(0);
            $table->foreign('MaPhim')->references('MaPhim')->on('phim');
        });

        Schema::create('DoanhThu', function (Blueprint $table) {
            $table->id('MaDoanhThu');
            $table->integer('Thang');
            $table->integer('Nam');
            $table->decimal('TongDoanhThuVe', 15, 2)->default(0);
            $table->decimal('TongDoanhThuCombo', 15, 2)->default(0);
            $table->decimal('TongDoanhThu', 15, 2)->default(0);
            $table->dateTime('NgayTao')->useCurrent();
            $table->unsignedBigInteger('MaAdminTao')->nullable();
            $table->foreign('MaAdminTao')->references('MaAdmin')->on('admin');
        });
    }

    public function down(): void
{
    Schema::dropIfExists('DoanhThu');
    Schema::dropIfExists('XepHangPhim');
    Schema::dropIfExists('TinTuc');
    Schema::dropIfExists('PhanAnh');
    Schema::dropIfExists('DanhGiaPhim');
    Schema::dropIfExists('KhuyenMai');
    Schema::dropIfExists('ChiTietCombo');
    Schema::dropIfExists('ChiTietDonDatVe');
    Schema::dropIfExists('DonDatVe');
    Schema::dropIfExists('Combo_SanPham');
    Schema::dropIfExists('Combo');
    Schema::dropIfExists('SuatChieu');
    Schema::dropIfExists('Ghe');
    Schema::dropIfExists('LoaiGhe');
    Schema::dropIfExists('PhongChieu');
    Schema::dropIfExists('RapChieu');
    Schema::dropIfExists('TinhThanh');
    Schema::dropIfExists('Phim_DienVien');
    Schema::dropIfExists('Phim_DaoDien');
    Schema::dropIfExists('Phim_TheLoai');
    Schema::dropIfExists('Phim');
    Schema::dropIfExists('DienVien');
    Schema::dropIfExists('DaoDien');
    Schema::dropIfExists('TheLoai');
    Schema::dropIfExists('LuongNhanVien');
    Schema::dropIfExists('KhachHang');
    Schema::dropIfExists('NhanVien');
    Schema::dropIfExists('Admin');
}

};
