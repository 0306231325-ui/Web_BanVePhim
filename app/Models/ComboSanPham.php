<?php
// app/Models/ComboSanPham.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComboSanPham extends Model
{
    use HasFactory;

    protected $table = 'Combo_SanPham';
    protected $primaryKey = ['MaCombo', 'TenSanPham'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'MaCombo',
        'TenSanPham',
        'SoLuong'
    ];

    // Quan hệ với combo
    public function combo()
    {
        return $this->belongsTo(Combo::class, 'MaCombo');
    }
}