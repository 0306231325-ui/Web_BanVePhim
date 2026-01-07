<?php
// app/Models/ChiTietDonDatVe.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChiTietDonDatVe extends Model
{
    use HasFactory;

    protected $table = 'ChiTietDonDatVe';
    protected $primaryKey = 'MaChiTiet';
    public $timestamps = false;

    protected $fillable = [
        'MaDon',
        'MaGhe',
        'SoLuong',
        'GiaVe'
    ];

    protected $casts = [
        'GiaVe' => 'decimal:2'
    ];

    // Quan hệ với đơn đặt vé
    public function donDatVe()
    {
        return $this->belongsTo(DonDatVe::class, 'MaDon');
    }

    // Quan hệ với ghế
    public function ghe()
    {
        return $this->belongsTo(Ghe::class, 'MaGhe');
    }
}