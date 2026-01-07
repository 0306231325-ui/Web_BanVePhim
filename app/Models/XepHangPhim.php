<?php
// app/Models/XepHangPhim.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class XepHangPhim extends Model
{
    use HasFactory;

    protected $table = 'XepHangPhim';
    protected $primaryKey = 'MaXepHang';
    public $timestamps = false;

    protected $fillable = [
        'MaPhim',
        'Thang',
        'Nam',
        'ViTri',
        'LuotXem'
    ];

    // Quan hệ với phim
    public function phim()
    {
        return $this->belongsTo(Phim::class, 'MaPhim');
    }
}