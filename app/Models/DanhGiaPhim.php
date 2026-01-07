<?php
// app/Models/DanhGiaPhim.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DanhGiaPhim extends Model
{
    use HasFactory;

    protected $table = 'DanhGiaPhim';
    protected $primaryKey = 'MaDanhGia';
    public $timestamps = false;

    protected $fillable = [
        'MaPhim',
        'MaKhachHang',
        'DiemDanhGia',
        'NoiDungBinhLuan'
    ];

    // Quan hệ với phim
    public function phim()
    {
        return $this->belongsTo(Phim::class, 'MaPhim');
    }

    // Quan hệ với khách hàng
    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'MaKhachHang');
    }
}