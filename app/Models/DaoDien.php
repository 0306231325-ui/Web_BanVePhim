<?php
// app/Models/DaoDien.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DaoDien extends Model
{
    use HasFactory;

    protected $table = 'DaoDien';
    protected $primaryKey = 'MaDaoDien';
    public $timestamps = false;

    protected $fillable = [
        'TenDaoDien',
        'TieuSu',
        'HinhAnh'
    ];

    // Quan hệ nhiều-nhiều với phim
    public function phims()
    {
        return $this->belongsToMany(Phim::class, 'Phim_DaoDien', 'MaDaoDien', 'MaPhim');
    }
}