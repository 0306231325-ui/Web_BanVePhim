<?php
// app/Models/DonDatVe.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonDatVe extends Model
{
    use HasFactory;

    protected $table = 'DonDatVe';
    protected $primaryKey = 'MaDon';
    public $timestamps = false;

    protected $fillable = [
        'MaKhachHang',
        'MaSuatChieu',
        'MaNhanVienBan',
        'TongTien',
        'SoLuongVe',
        'TrangThai'
    ];

    protected $casts = [
        'TongTien' => 'decimal:2'
    ];

    // Quan hệ với khách hàng
    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'MaKhachHang');
    }

    // Quan hệ với suất chiếu
    public function suatChieu()
    {
        return $this->belongsTo(SuatChieu::class, 'MaSuatChieu');
    }

    // Quan hệ với nhân viên
    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'MaNhanVienBan');
    }

    // Quan hệ với chi tiết đơn đặt vé
    public function chiTietDonDatVes()
    {
        return $this->hasMany(ChiTietDonDatVe::class, 'MaDon');
    }

    // Quan hệ với chi tiết combo
    public function chiTietCombos()
    {
        return $this->hasMany(ChiTietCombo::class, 'MaDon');
    }
}