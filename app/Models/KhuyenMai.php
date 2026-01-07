<?php
// app/Models/KhuyenMai.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KhuyenMai extends Model
{
    use HasFactory;

    protected $table = 'KhuyenMai';
    protected $primaryKey = 'MaKhuyenMai';
    public $timestamps = false;

    protected $fillable = [
        'TenKhuyenMai',
        'MoTa',
        'MaGiam',
        'PhanTramGiam',
        'SoTienGiamToiDa',
        'NgayBatDau',
        'NgayKetThuc',
        'TrangThai'
    ];

    protected $casts = [
        'PhanTramGiam' => 'decimal:2',
        'SoTienGiamToiDa' => 'decimal:2',
        'NgayBatDau' => 'datetime',
        'NgayKetThuc' => 'datetime',
        'TrangThai' => 'boolean'
    ];
}