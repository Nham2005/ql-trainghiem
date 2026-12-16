<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TinTuc;
use App\Models\DMTinTuc;

class TinTucController extends Controller
{
    public function index(Request $request)
    {
        $maDM   = $request->query('danh_muc');
        $tuKhoa = trim($request->query('tu_khoa', ''));

        $danhSachDanhMuc = DMTinTuc::orderBy('TenDM', 'asc')->get();

        // Chỉ hiện bài đã tới ngày đăng (Quản lý có thể hẹn ngày đăng trong tương lai)
        $query = TinTuc::with(['danhMuc', 'nhanVien'])
            ->where('NgayTao', '<=', now())
            ->orderBy('NgayTao', 'desc');

        if (!empty($maDM)) {
            $query->where('MaDM', $maDM);
        }

        if ($tuKhoa !== '') {
            $query->where(function ($q) use ($tuKhoa) {
                $q->where('TenTT', 'like', '%' . $tuKhoa . '%')
                  ->orWhere('NoiDung', 'like', '%' . $tuKhoa . '%');
            });
        }

        $baiNoiBat = null;
        if (empty($maDM) && $tuKhoa === '' && (int) $request->query('page', 1) === 1) {
            $baiNoiBat = (clone $query)->first();
            if ($baiNoiBat) {
                $query->where('MaTT', '!=', $baiNoiBat->MaTT);
            }
        }

        $danhSachTin = $query->paginate(6)->withQueryString();

        return view('khach-hang.tin-tuc.danh-sach', compact(
            'danhSachTin',
            'baiNoiBat',
            'danhSachDanhMuc',
            'maDM',
            'tuKhoa'
        ));
    }

    public function chiTiet($id)
    {
        $tinTuc = TinTuc::with(['danhMuc', 'nhanVien'])
            ->where('NgayTao', '<=', now())
            ->findOrFail($id);

        $soLuongCanLay = 6;

        $tinLienQuan = TinTuc::with(['danhMuc', 'nhanVien'])
            ->where('MaTT', '!=', $tinTuc->MaTT)
            ->where('NgayTao', '<=', now())
            ->when($tinTuc->MaDM, function ($q) use ($tinTuc) {
                $q->where('MaDM', $tinTuc->MaDM);
            })
            ->orderBy('NgayTao', 'desc')
            ->take($soLuongCanLay)
            ->get();

        if ($tinLienQuan->count() < $soLuongCanLay) {
            $daCoIds = $tinLienQuan->pluck('MaTT')->push($tinTuc->MaTT)->all();

            $tinBoSung = TinTuc::with(['danhMuc', 'nhanVien'])
                ->whereNotIn('MaTT', $daCoIds)
                ->where('NgayTao', '<=', now())
                ->orderBy('NgayTao', 'desc')
                ->take($soLuongCanLay - $tinLienQuan->count())
                ->get();

            $tinLienQuan = $tinLienQuan->concat($tinBoSung);
        }

        return view('khach-hang.tin-tuc.chi-tiet', compact('tinTuc', 'tinLienQuan'));
    }
}