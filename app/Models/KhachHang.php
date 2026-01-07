<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class KhachHang extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'KhachHang';
    protected $primaryKey = 'MaKhachHang';
    public $timestamps = false;

    protected $fillable = [
        'TenDangNhap',
        'MatKhau',
        'Email',
        'HoTen',
        'SoDienThoai',
        'TrangThai',
    ];

    protected $casts = [
        'TrangThai' => 'boolean'
    ];

    // Laravel mặc định dùng cột "password", nên chỉ định lại
    public function getAuthPassword()
    {
        return $this->MatKhau;
    }

    // Quan hệ
    public function donDatVes()
    {
        return $this->hasMany(DonDatVe::class, 'MaKhachHang');
    }

    public function danhGias()
    {
        return $this->hasMany(DanhGiaPhim::class, 'MaKhachHang');
    }
}
