<?php

namespace App\Http\Controllers\NhanVien;

use App\Http\Controllers\Controller;
use App\Models\DanhGia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DanhGiaController extends Controller
{
    public function index(Request $request): View
    {
        $trangThai = $request->query('trang_thai', 'tat-ca');
        $sapXep = $request->query('sap_xep', 'mac-dinh');

        $query = DanhGia::with(['khachHang', 'hoatDong', 'nhanVien']);

        if (in_array($trangThai, ['Chờ duyệt', 'Hiển thị', 'Ẩn'], true)) {
            $query->where('TrangThai', $trangThai);
        }

        // Sắp xếp theo lựa chọn của nhân viên (mặc định đưa "Chờ duyệt" lên đầu theo quy trình)
        match ($sapXep) {
            'moi-nhat' => $query->orderByDesc('TGDanhGia'),
            'cu-nhat'  => $query->orderBy('TGDanhGia', 'asc'),
            default    => $query
                ->orderByRaw("CASE WHEN TrangThai = 'Chờ duyệt' THEN 0 WHEN TrangThai = 'Hiển thị' THEN 1 ELSE 2 END")
                ->orderByDesc('TGDanhGia'),
        };

        $danhGias = $query->paginate(10)->withQueryString();

        $dem = [
            'tat_ca'    => DanhGia::count(),
            'cho_duyet' => DanhGia::where('TrangThai', 'Chờ duyệt')->count(),
            'hien_thi'  => DanhGia::where('TrangThai', 'Hiển thị')->count(),
            'an'        => DanhGia::where('TrangThai', 'Ẩn')->count(),
        ];

        return view('nhanvien.danh-gia.index', [
            'danhGias'  => $danhGias,
            'trangThai' => $trangThai,
            'sapXep'    => $sapXep,
            'dem'       => $dem,
        ]);
    }

    public function doiTrangThai(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'TrangThai' => 'required|in:Hiển thị,Ẩn',
        ]);

        $danhGia = DanhGia::with('khachHang')->findOrFail($id);
        $danhGia->update([
            'TrangThai' => $request->TrangThai,
            'MaNV'      => Auth::guard('staff')->id(),
        ]);

        $tenKhach = $danhGia->khachHang?->HoTen ?? 'khách hàng';
        $thongBao = $request->TrangThai === 'Hiển thị'
            ? "Đã duyệt hiển thị đánh giá của {$tenKhach}."
            : "Đã ẩn đánh giá của {$tenKhach}.";

        return back()->with('status', $thongBao);
    }

    public function phanHoi(Request $request, int $id): RedirectResponse
    {
        $danhGia = DanhGia::with('khachHang')->findOrFail($id);

        if ($danhGia->TrangThai !== 'Hiển thị') {
            return back()->with('error', 'Chỉ có thể phản hồi các đánh giá đang ở trạng thái Hiển thị.');
        }

        $validated = $request->validate([
            'NoiDungPH' => 'required|string|max:1000',
        ], [
            'NoiDungPH.required' => 'Vui lòng nhập nội dung phản hồi (không được để trống).',
            'NoiDungPH.max'      => 'Nội dung phản hồi không được vượt quá 1.000 ký tự.',
        ]);

        $danhGia->update([
            'NoiDungPH' => $validated['NoiDungPH'],
            'TGPhanHoi' => now(),
            'MaNV'      => Auth::guard('staff')->id(),
        ]);

        $tenKhach = $danhGia->khachHang?->HoTen ?? 'khách hàng';

        return back()->with('status', "Đã gửi phản hồi cho đánh giá của {$tenKhach}.");
    }
}