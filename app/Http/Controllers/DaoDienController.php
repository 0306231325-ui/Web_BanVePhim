<?php

namespace App\Http\Controllers;

use App\Models\DaoDien;
use Illuminate\Http\Request;

class DaoDienController extends Controller
{
    public function index()
    {
        // Lấy tất cả đạo diễn cùng danh sách phim liên quan
        $daodiens = DaoDien::with('phims')->get();

        return view('gocdienanh.dao_dien', compact('daodiens'));
    }
}
