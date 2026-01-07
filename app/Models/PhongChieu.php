<?php
// app/Models/PhongChieu.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhongChieu extends Model
{
    use HasFactory;

    protected $table = 'PhongChieu';
    protected $primaryKey = 'MaPhong';
    public $timestamps = false;

    protected $fillable = [
        'TenPhong',
        'MaRap',
        'SoGhe'
    ];

    // Quan hệ với rạp chiếu
    public function rapChieu()
    {
        return $this->belongsTo(RapChieu::class, 'MaRap');
    }

    // Quan hệ với ghế
    public function ghes()
    {
        return $this->hasMany(Ghe::class, 'MaPhong');
    }

    // Quan hệ với suất chiếu
    public function suatChieus()
    {
        return $this->hasMany(SuatChieu::class, 'MaPhong');
    }
}