<?php

namespace App\Http\Controllers;

use App\Models\Phim;
use App\Models\TheLoai;
use Illuminate\Http\Request;

class PhimController extends Controller
{
    /**
     * Hiển thị danh sách phim (có tìm kiếm + lọc)
     */
    public function index(Request $request)
    {
        // Truy vấn phim có kèm quan hệ
        $query = Phim::with(['theLoais', 'daoDiens', 'dienViens']);

        // --- TÌM KIẾM ---
        if ($request->filled('search')) {
            $query->where('TenPhim', 'like', '%' . $request->search . '%');
        }

        // --- LỌC THEO THỂ LOẠI ---
        if ($request->filled('theloai')) {
    $query->whereHas('theLoais', function ($q) use ($request) {
        $q->where('theloai.MaTheLoai', $request->theloai);
    });
}


        // --- LỌC THEO TRẠNG THÁI ---
        if ($request->filled('trangthai')) {
            $query->where('TrangThai', $request->trangthai);
        }

        // --- PHÂN TRANG (12 phim / trang) ---
        $phims = $query->orderBy('NgayKhoiChieu', 'desc')->paginate(12);

        // --- THỐNG KÊ (KHÔNG BỊ GIỚI HẠN BỞI PAGINATE) ---
        $phimDangChieuCount = Phim::where('TrangThai', 'DangChieu')->count();
        $phimSapChieuCount = Phim::where('TrangThai', 'SapChieu')->count();
        $phimNgungChieuCount = Phim::where('TrangThai', 'NgungChieu')->count();
        $tongPhim = Phim::count();

        // --- LẤY DANH SÁCH THỂ LOẠI ---
        $theLoais = TheLoai::all();

        // --- TRẢ VỀ VIEW ---
        return view('movies.index', compact(
            'phims',
            'theLoais',
            'phimDangChieuCount',
            'phimSapChieuCount',
            'phimNgungChieuCount',
            'tongPhim'
        ));
    }

    /**
     * Trang phim đang chiếu
     */
    public function dangChieu()
    {
        $phims = Phim::with(['theLoais', 'daoDiens'])
            ->where('TrangThai', 'DangChieu')
            ->orderBy('NgayKhoiChieu', 'desc')
            ->paginate(12);

        $theLoais = TheLoai::all();

        return view('movies.dang-chieu', compact('phims', 'theLoais'));
    }

    /**
     * Trang phim sắp chiếu
     */
    public function sapChieu()
    {
        $phims = Phim::with(['theLoais', 'daoDiens'])
            ->where('TrangThai', 'SapChieu')
            ->orderBy('NgayKhoiChieu', 'asc')
            ->paginate(12);

        $theLoais = TheLoai::all();

        return view('movies.sap-chieu', compact('phims', 'theLoais'));
    }

    /**
     * Hiển thị chi tiết phim
     */
    public function show($id)
    {
        $phim = Phim::with(['theLoais', 'daoDiens', 'dienViens', 'suatChieus.phongChieu.rapChieu'])
            ->findOrFail($id);

        return view('movies.show', compact('phim'));
    }
}
