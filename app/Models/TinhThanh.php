<?php
// app/Models/TinhThanh.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TinhThanh extends Model
{
    use HasFactory;

    protected $table = 'TinhThanh';
    protected $primaryKey = 'MaTinhThanh';
    public $timestamps = false;

    protected $fillable = [
        'TenTinhThanh'
    ];

    // Quan hệ với rạp chiếu
    public function rapChieus()
    {
        return $this->hasMany(RapChieu::class, 'MaTinhThanh');
    }
}