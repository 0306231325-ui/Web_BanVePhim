<?php
// app/Models/DienVien.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DienVien extends Model
{
    use HasFactory;

    protected $table = 'DienVien';
    protected $primaryKey = 'MaDienVien';
    public $timestamps = false;

    protected $fillable = [
        'TenDienVien',
        'TieuSu',
        'HinhAnh'
    ];

    // Quan hệ nhiều-nhiều với phim
    public function phims()
    {
        return $this->belongsToMany(Phim::class, 'Phim_DienVien', 'MaDienVien', 'MaPhim')
                    ->withPivot('VaiDien');
    }
}