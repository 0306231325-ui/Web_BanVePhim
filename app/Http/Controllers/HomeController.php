<?php

namespace App\Http\Controllers;

use App\Models\Phim;
use App\Models\Combo;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // 🎬 Lấy tất cả phim đang chiếu
        $phimDangChieu = Phim::where('TrangThai', 'DangChieu')
            ->orderBy('NgayTao', 'desc')
            ->get();

        // ⏳ Lấy tất cả phim sắp chiếu
        $phimSapChieu = Phim::where('TrangThai', 'SapChieu')
            ->orderBy('NgayTao', 'desc')
            ->get();

        // 🍿 Lấy tất cả combo đang hoạt động (kèm danh sách sản phẩm)
        $combos = Combo::where('TrangThai', true)
            ->with('sanPhams') // 👈 THÊM DÒNG NÀY để tránh query lặp trong view
            ->orderBy('GiaCombo', 'asc')
            ->get();

        // ✅ Truyền dữ liệu sang view
        return view('home', compact('phimDangChieu', 'phimSapChieu', 'combos'));
    }
}
