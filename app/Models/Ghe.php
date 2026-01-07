<?php
// app/Models/Ghe.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ghe extends Model
{
    use HasFactory;

    protected $table = 'Ghe';
    protected $primaryKey = 'MaGhe';
    public $timestamps = false;

    protected $fillable = [
        'TenGhe',
        'HangGhe',
        'SoThuTu', 
        'MaPhong',
        'MaLoaiGhe',
        'TrangThai'
    ];

    protected $casts = [
        'TrangThai' => 'string'
    ];

    // Quan hệ với phòng chiếu
    public function phongChieu()
    {
        return $this->belongsTo(PhongChieu::class, 'MaPhong');
    }

    // Quan hệ với loại ghế
    public function loaiGhe()
    {
        return $this->belongsTo(LoaiGhe::class, 'MaLoaiGhe');
    }

    // Quan hệ với chi tiết đơn đặt vé
    public function chiTietDonDatVes()
    {
        return $this->hasMany(ChiTietDonDatVe::class, 'MaGhe');
    }
}