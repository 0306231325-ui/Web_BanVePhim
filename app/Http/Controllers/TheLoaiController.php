<?php

namespace App\Http\Controllers;

use App\Models\TheLoai;
use Illuminate\Http\Request;

class TheLoaiController extends Controller
{
    // Trang danh sách thể loại
    public function index()
    {
        $theloais = TheLoai::all();
        return view('gocdienanh.theloai', compact('theloais'));
    }

    // Trang chi tiết - hiển thị phim theo thể loại
    public function show($id)
    {
        $theloai = TheLoai::findOrFail($id);
        $phims = $theloai->phims; // Lấy tất cả phim thuộc thể loại này

        return view('gocdienanh.theloai_chitiet', compact('theloai', 'phims'));
    }
}
