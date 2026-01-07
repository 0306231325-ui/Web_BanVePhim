<?php
// app/Models/NhanVien.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NhanVien extends Model
{
    use HasFactory;

    protected $table = 'NhanVien';
    protected $primaryKey = 'MaNhanVien';
    public $timestamps = false;

    protected $fillable = [
        'TenDangNhap',
        'MatKhau',
        'Email',
        'HoTen',
        'SoDienThoai',
        'CCCD',
        'NgaySinh',
        'GioiTinh',
        'DiaChi',
        'NgayVaoLam',
        'MaAdminQuanLy',
        'TrangThai'
    ];

    protected $casts = [
        'NgaySinh' => 'date',
        'NgayVaoLam' => 'date',
        'TrangThai' => 'boolean'
    ];

    // Quan hệ với admin quản lý
    public function adminQuanLy()
    {
        return $this->belongsTo(Admin::class, 'MaAdminQuanLy');
    }

    // Quan hệ với phim
    public function phims()
    {
        return $this->hasMany(Phim::class, 'MaNhanVienTao');
    }

    // Quan hệ với lương
    public function luongs()
    {
        return $this->hasMany(LuongNhanVien::class, 'MaNhanVien');
    }
}