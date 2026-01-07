<?php
// app/Models/SuatChieu.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuatChieu extends Model
{
    use HasFactory;

    protected $table = 'SuatChieu';
    protected $primaryKey = 'MaSuatChieu';
    public $timestamps = false;

    protected $fillable = [
        'MaPhim',
        'MaPhong',
        'NgayChieu',
        'GioBatDau',
        'GioKetThuc'
    ];

    protected $casts = [
        'NgayChieu' => 'date'
    ];

    // Quan hệ với phim
    public function phim()
    {
        return $this->belongsTo(Phim::class, 'MaPhim');
    }

    // Quan hệ với phòng chiếu
    public function phongChieu()
    {
        return $this->belongsTo(PhongChieu::class, 'MaPhong');
    }

    // Quan hệ với đơn đặt vé
    public function donDatVes()
    {
        return $this->hasMany(DonDatVe::class, 'MaSuatChieu');
    }
}