<?php
// app/Models/LoaiGhe.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoaiGhe extends Model
{
    use HasFactory;

    protected $table = 'LoaiGhe';
    protected $primaryKey = 'MaLoaiGhe';
    public $timestamps = false;

    protected $fillable = [
        'TenLoaiGhe',
        'GiaVe'
    ];

    protected $casts = [
        'GiaVe' => 'decimal:2'
    ];

    // Quan hệ với ghế
    public function ghes()
    {
        return $this->hasMany(Ghe::class, 'MaLoaiGhe');
    }
}