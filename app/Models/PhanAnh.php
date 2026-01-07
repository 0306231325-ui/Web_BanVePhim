<?php
// app/Models/PhanAnh.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhanAnh extends Model
{
    use HasFactory;

    protected $table = 'PhanAnh';
    protected $primaryKey = 'MaPhanAnh';
    public $timestamps = false;

    protected $fillable = [
        'MaKhachHang',
        'TieuDe',
        'NoiDung',
        'TrangThai',
        'NgayXuLy',
        'MaAdminXuLy'
    ];

    protected $casts = [
        'NgayXuLy' => 'datetime'
    ];

    // Quan hệ với khách hàng
    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'MaKhachHang');
    }

    // Quan hệ với admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'MaAdminXuLy');
    }
}