<?php
// app/Models/TheLoai.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TheLoai extends Model
{
    use HasFactory;

    protected $table = 'TheLoai';
    protected $primaryKey = 'MaTheLoai';
    public $timestamps = false;

    protected $fillable = [
        'TenTheLoai',
        'MoTa'
    ];

    // Quan hệ nhiều-nhiều với phim
    public function phims()
    {
        return $this->belongsToMany(Phim::class, 'Phim_TheLoai', 'MaTheLoai', 'MaPhim');
    }
}