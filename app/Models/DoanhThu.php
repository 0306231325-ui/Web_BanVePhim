<?php
// app/Models/DoanhThu.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoanhThu extends Model
{
    use HasFactory;

    protected $table = 'DoanhThu';
    protected $primaryKey = 'MaDoanhThu';
    public $timestamps = false;

    protected $fillable = [
        'Thang',
        'Nam',
        'TongDoanhThuVe',
        'TongDoanhThuCombo',
        'TongDoanhThu',
        'MaAdminTao'
    ];

    protected $casts = [
        'TongDoanhThuVe' => 'decimal:2',
        'TongDoanhThuCombo' => 'decimal:2',
        'TongDoanhThu' => 'decimal:2'
    ];

    // Quan hệ với admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'MaAdminTao');
    }
}