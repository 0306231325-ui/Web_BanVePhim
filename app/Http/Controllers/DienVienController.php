<?php

namespace App\Http\Controllers;

use App\Models\DienVien;

class DienVienController extends Controller
{
    public function index()
    {
        // Lấy tất cả diễn viên kèm danh sách phim họ tham gia
        $dienviens = DienVien::with('phims')->get();

        return view('gocdienanh.dienvien', compact('dienviens'));
    }

    public function show($id)
    {
        // Hiển thị chi tiết 1 diễn viên
        $dienvien = DienVien::with('phims')->findOrFail($id);

        return view('gocdienanh.chi_tiet_dienvien', compact('dienvien'));
    }
}
