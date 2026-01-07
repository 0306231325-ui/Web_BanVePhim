<?php
// app/Models/ChiTietCombo.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChiTietCombo extends Model
{
    use HasFactory;

    protected $table = 'ChiTietCombo';
    protected $primaryKey = 'MaChiTietCombo';
    public $timestamps = false;

    protected $fillable = [
        'MaDon',
        'MaCombo',
        'SoLuong',
        'ThanhTien'
    ];

    protected $casts = [
        'ThanhTien' => 'decimal:2'
    ];

    // Quan hệ với đơn đặt vé
    public function donDatVe()
    {
        return $this->belongsTo(DonDatVe::class, 'MaDon');
    }

    // Quan hệ với combo
    public function combo()
    {
        return $this->belongsTo(Combo::class, 'MaCombo');
    }
}