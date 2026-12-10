<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DMTraiNghiem;
use App\Models\HDTraiNghiem;
use App\Models\DiaDiem;
use App\Models\DanhGia;
use App\Models\TinTuc;
use App\Models\KhuyenMai;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Lấy danh sách danh mục kèm đếm số lượng hoạt động
        $danhMucs = DMTraiNghiem::withCount('hoatDongs')->take(6)->get();

        // 2. Lấy 8 trải nghiệm nổi bật (kèm danh mục, địa điểm, đánh giá để hiển thị)
        $query = HDTraiNghiem::with(['danhMuc', 'diaDiem', 'danhGias']);

        // Nếu người dùng bấm lọc theo danh mục hoặc tìm kiếm trên trang chủ
        if ($request->filled('danh_muc')) {
            $query->where('MaDM', $request->danh_muc);
        }
        if ($request->filled('dia_diem')) {
            $tuKhoa = $request->dia_diem;
            $query->whereHas('diaDiem', function ($q) use ($tuKhoa) {
                $q->where('TenTinh', 'like', "%$tuKhoa%")
                  ->orWhere('TenDD', 'like', "%$tuKhoa%");
            });
        }

        $traiNghiems = $query->take(8)->get();

        // 3. Lấy 5 địa điểm / vùng miền kèm đếm số hoạt động
        $diaDiems = DiaDiem::withCount('hoatDongs')->take(5)->get();

        // 4. Lấy 3 đánh giá 5 sao mới nhất của khách hàng
        $danhGias = DanhGia::with(['khachHang', 'hoatDong'])
            ->where('SoSao', '>=', 4)
            ->take(3)
            ->get();

        // 5. Lấy 3 tin tức / câu chuyện làng nghề
        $tinTucs = TinTuc::with('danhMuc')->take(3)->get();

        // 6. Lấy 1 khuyến mãi đang hoạt động
        $khuyenMai = KhuyenMai::first();

        return view('client.home', compact(
            'danhMucs',
            'traiNghiems',
            'diaDiems',
            'danhGias',
            'tinTucs',
            'khuyenMai'
        ));
    }
}