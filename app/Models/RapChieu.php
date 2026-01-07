<?php
// app/Models/RapChieu.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RapChieu extends Model
{
    use HasFactory;

    protected $table = 'RapChieu';
    protected $primaryKey = 'MaRap';
    public $timestamps = false;

    protected $fillable = [
        'TenRap',
        'DiaChi',
        'MaTinhThanh',
        'SoPhong'
    ];

    // Quan hệ với tỉnh thành
    public function tinhThanh()
    {
        return $this->belongsTo(TinhThanh::class, 'MaTinhThanh');
    }

    // Quan hệ với phòng chiếu
    public function phongChieus()
    {
        return $this->hasMany(PhongChieu::class, 'MaRap');
    }
}