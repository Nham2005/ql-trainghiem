<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\HDTraiNghiem;
use App\Models\LichTraiNghiem;
use App\Models\TinTuc;
use App\Models\DMTinTuc;

class TraiNghiemController extends Controller
{
    // 1. Khớp với file: resources/views/client/chitiet_trainghiem.blade.php
    public function chiTiet($maTN)
    {
        $traiNghiem = HDTraiNghiem::with([
            'danhMuc',
            'diaDiem',
            'danhGias.khachHang',
            'danhGias.nhanVien',
        ])->findOrFail($maTN);

        $cacLich = LichTraiNghiem::with('huongDanVien')
            ->where('MaTN', $maTN)
            ->whereDate('NgayDienRa', '>=', Carbon::today())
            ->orderBy('NgayDienRa')
            ->orderBy('GioBD')
            ->get();

        foreach ($cacLich as $lich) {
            $lich->cho_trong = KhachHangController::tinhChoTrong($lich);
        }

        $lienQuan = HDTraiNghiem::with(['diaDiem', 'danhGias'])
            ->where('MaDM', $traiNghiem->MaDM)
            ->where('MaTN', '!=', $maTN)
            ->take(4)
            ->get();

        return view('client.chitiet_trainghiem', compact('traiNghiem', 'cacLich', 'lienQuan'));
    }

    // 2A. Khớp với file: resources/views/client/index.blade.php (Danh sách tin tức)
    public function danhSachTinTuc(Request $request)
    {
        $danhMucTin = DMTinTuc::withCount('tinTucs')->get();

        $query = TinTuc::with(['danhMuc', 'nhanVien']);

        if ($request->filled('danh_muc')) {
            $query->where('MaDM', $request->danh_muc);
        }

        if ($request->filled('q')) {
            $tuKhoa = $request->q;
            $query->where('TenTT', 'like', "%$tuKhoa%");
        }

        $tinTucs = $query->orderByDesc('NgayTao')->paginate(6);

        return view('client.index', compact('tinTucs', 'danhMucTin'));
    }

    // 2B. Khớp với file: resources/views/client/show.blade.php (Chi tiết bài viết tin tức)
    public function chiTietTinTuc($maTT)
    {
        $tinTuc = TinTuc::with(['danhMuc', 'nhanVien'])->findOrFail($maTT);

        $tinLienQuan = TinTuc::where('MaDM', $tinTuc->MaDM)
            ->where('MaTT', '!=', $maTT)
            ->orderByDesc('NgayTao')
            ->take(3)
            ->get();

        return view('client.show', compact('tinTuc', 'tinLienQuan'));
    }
}