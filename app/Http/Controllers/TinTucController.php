<?php

namespace App\Http\Controllers;

use App\Models\TinTuc;
use Illuminate\Http\Request;

class TinTucController extends Controller
{
    // Trang danh sách tin tức
    public function index()
    {
        $tinTucs = TinTuc::where('TrangThai', true)
            ->orderByDesc('NgayDang')
            ->paginate(6); // Hiển thị 6 tin mỗi trang

        return view('tintuc.index', compact('tinTucs'));
    }

    // Trang chi tiết tin tức
    public function show($id)
    {
        $tinTuc = TinTuc::findOrFail($id);
        $tinTuc->increment('LuotXem'); // tăng lượt xem

        // Gợi ý các tin khác
       $tinKhac = TinTuc::where('MaTinTuc', '!=', $id)
    ->where('TrangThai', true)
    ->inRandomOrder()
    ->take(3)
    ->get();


        return view('tintuc.show', compact('tinTuc', 'tinKhac'));
    }
}
