<?php
// app/Models/Admin.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $table = 'Admin';
    protected $primaryKey = 'MaAdmin';
    public $timestamps = false;

    protected $fillable = [
        'TenDangNhap',
        'MatKhau', 
        'Email',
        'HoTen',
        'SoDienThoai',
        'TrangThai'
    ];

    protected $casts = [
        'TrangThai' => 'boolean'
    ];

    // Quan hệ với nhân viên
    public function nhanViens()
    {
        return $this->hasMany(NhanVien::class, 'MaAdminQuanLy');
    }

    // Quan hệ với lương
    public function luongTao()
    {
        return $this->hasMany(LuongNhanVien::class, 'MaAdminTao');
    }
}