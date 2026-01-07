<?php
// app/Models/Combo.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Combo extends Model
{
    use HasFactory;

    protected $table = 'Combo';
    protected $primaryKey = 'MaCombo';
    public $timestamps = false;

    protected $fillable = [
        'TenCombo',
        'MoTa',
        'GiaCombo',
        'HinhAnh',
        'TrangThai'
    ];

    protected $casts = [
        'GiaCombo' => 'decimal:2',
        'TrangThai' => 'boolean'
    ];

    // Quan hệ với sản phẩm trong combo
    public function sanPhams()
    {
        return $this->hasMany(ComboSanPham::class, 'MaCombo');
    }

    // Quan hệ với chi tiết combo
    public function chiTietCombos()
    {
        return $this->hasMany(ChiTietCombo::class, 'MaCombo');
    }
}