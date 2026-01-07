<?php
// app/Models/Phim.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Phim extends Model
{
    use HasFactory;

    protected $table = 'Phim';
    protected $primaryKey = 'MaPhim';
    public $timestamps = false;

    protected $fillable = [
        'TenPhim',
        'MoTa',
        'ThoiLuong',
        'NgayKhoiChieu',
        'NgayKetThuc',
        'Poster',
        'LinkTrailer',
        'TrangThai',
        'DanhGia',
        'MaNhanVienTao'
    ];

    protected $casts = [
        'NgayKhoiChieu' => 'date',
        'NgayKetThuc' => 'date',
        'DanhGia' => 'decimal:1'
    ];

    // Quan hệ với nhân viên
    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'MaNhanVienTao');
    }

    // Quan hệ nhiều-nhiều với thể loại
    public function theLoais()
    {
        return $this->belongsToMany(TheLoai::class, 'Phim_TheLoai', 'MaPhim', 'MaTheLoai');
    }

    // Quan hệ nhiều-nhiều với đạo diễn
    public function daoDiens()
    {
        return $this->belongsToMany(DaoDien::class, 'Phim_DaoDien', 'MaPhim', 'MaDaoDien');
    }

    // Quan hệ nhiều-nhiều với diễn viên
    public function dienViens()
    {
        return $this->belongsToMany(DienVien::class, 'Phim_DienVien', 'MaPhim', 'MaDienVien')
                    ->withPivot('VaiDien');
    }

    // Quan hệ với suất chiếu
    public function suatChieus()
    {
        return $this->hasMany(SuatChieu::class, 'MaPhim');
    }
}