<?php

namespace App\Http\Controllers;

use App\Models\Phim;
use Illuminate\Http\Request;
use App\Models\SuatChieu;
use App\Models\Ghe;
use App\Models\DonDatVe;
use App\Models\ChiTietDonDatVe;


class DatVeController extends Controller
{
    /**
     * Hiển thị danh sách suất chiếu của phim
     */
    public function create($phimId)
    {
        $phim = Phim::with(['suatChieus.phongChieu.rapChieu', 'theLoais'])->findOrFail($phimId);

        // Gom suất chiếu theo rạp và ngày
        // Gom suất chiếu theo rạp, sau đó theo ngày
$suatChieusGrouped = $phim->suatChieus
    ->groupBy(function ($suatChieu) {
        return $suatChieu->phongChieu->rapChieu->TenRap ?? 'Không rõ rạp';
    })
    ->map(function ($suatTheoRap) {
        return $suatTheoRap->groupBy(function ($suatChieu) {
            return date('Y-m-d', strtotime($suatChieu->NgayChieu));
        });
    });


        return view('dat-ve.chon-suat', compact('phim', 'suatChieusGrouped'));
    }
 public function chonGhe($suatId)
{
    $suatChieu = \App\Models\SuatChieu::with(['phongChieu.rapChieu', 'phim'])->findOrFail($suatId);

    // Lấy danh sách ghế theo phòng
    $dsGhe = \App\Models\Ghe::with('loaiGhe')
        ->where('MaPhong', $suatChieu->MaPhong)
        ->get();

    // Lấy danh sách ghế đã đặt trong suất chiếu này
    $gheDaDat = \App\Models\ChiTietDonDatVe::whereHas('donDatVe', function ($q) use ($suatId) {
        $q->where('MaSuatChieu', $suatId)
          ->where('TrangThai', '<>', 'DaHuy');
    })->pluck('MaGhe')->toArray();

    // Gom ghế theo hàng (A, B, C,...)
    $dsHang = $dsGhe->groupBy('HangGhe');

    return view('dat-ve.chon-ghe', compact('suatChieu', 'dsHang', 'gheDaDat'));
}

public function xacNhan(Request $request)
{
    $suatId = $request->input('suatId');
    $gheDaChon = explode(',', $request->input('gheDaChon'));
    $tongTien = $request->input('tongTien');

    $suatChieu = SuatChieu::with(['phim', 'phongChieu.rapChieu'])->findOrFail($suatId);
    $dsGhe = Ghe::whereIn('MaGhe', $gheDaChon)->with('loaiGhe')->get();

    return view('dat-ve.xac-nhan', compact('suatChieu', 'dsGhe', 'tongTien'));
}

public function hoanTat(Request $request)
{
    // Tạo đơn đặt vé mẫu
    $don = DonDatVe::create([
        'MaSuatChieu' => $request->suatId,
        'NgayDat' => now(),
        'TrangThai' => 'ChoThanhToan',
        'TongTien' => $request->tongTien,
    ]);

    // Thêm chi tiết từng ghế
    $gheDaChon = explode(',', $request->gheDaChon);
    foreach ($gheDaChon as $maGhe) {
        ChiTietDonDatVe::create([
            'MaDon' => $don->MaDon,
            'MaGhe' => $maGhe,
            'GiaVe' => $ghe->loaiGhe->GiaVe ?? 0,
        ]);
    }

    return view('dat-ve.hoan-tat', compact('don'));
}




}
