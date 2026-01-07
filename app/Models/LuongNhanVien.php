<?php
// app/Models/LuongNhanVien.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LuongNhanVien extends Model
{
    use HasFactory;

    protected $table = 'LuongNhanVien';
    protected $primaryKey = 'MaLuong';
    public $timestamps = false;

    protected $fillable = [
        'MaNhanVien',
        'MaAdminTao',
        'Thang',
        'Nam',
        'LuongCoBan',
        'PhuCap',
        'Thuong',
        'TongLuong'
    ];

    protected $casts = [
        'LuongCoBan' => 'decimal:2',
        'PhuCap' => 'decimal:2',
        'Thuong' => 'decimal:2',
        'TongLuong' => 'decimal:2'
    ];

    // Quan hệ với nhân viên
    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'MaNhanVien');
    }

    // Quan hệ với admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'MaAdminTao');
    }
}