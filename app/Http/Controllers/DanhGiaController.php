<?php

namespace App\Http\Controllers;

use App\Models\DanhGia;
use App\Models\DonDatLich;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DanhGiaController extends Controller
{
    public function luuDanhGia(Request $request)
    {
        $kh = Auth::guard('web')->user();

        $validated = $request->validate([
            'MaDon'   => 'required',
            'SoSao'   => 'required|integer|min:1|max:5',
            'NoiDung' => 'required|string|min:5|max:1000',
        ], [
            'MaDon.required'   => 'Không tìm thấy thông tin đơn đặt lịch.',
            'SoSao.required'   => 'Vui lòng chọn số sao đánh giá từ 1 đến 5.',
            'SoSao.min'        => 'Vui lòng chọn ít nhất 1 sao.',
            'SoSao.max'        => 'Số sao đánh giá tối đa là 5 sao.',
            'NoiDung.required' => 'Vui lòng nhập nội dung nhận xét trải nghiệm.',
            'NoiDung.max'      => 'Nội dung đánh giá tối đa 1000 ký tự.',
        ]);

        $don = DonDatLich::with('lichTraiNghiem')
            ->where('MaDon', $validated['MaDon'])
            ->where('MaKH', $kh->MaKH)
            ->firstOrFail();

        $trangThaiDon = mb_strtolower(trim((string) ($don->TrangThai ?? '')));
        $duDieuKien = in_array($trangThaiDon, [
            'hoàn thành', 'đã hoàn thành', 'đã tham gia', 'completed', 'done'
        ], true);

        if (!$duDieuKien) {
            return back()->with('loi', 'Chỉ các đơn trải nghiệm đã hoàn thành mới có thể đánh giá.');
        }

        $maTN = $don->MaTN ?? optional($don->lichTraiNghiem)->MaTN;
        if (!$maTN) {
            return back()->with('loi', 'Không xác định được hoạt động trải nghiệm của đơn này.');
        }

        DanhGia::updateOrCreate(
            [
                'MaKH' => $kh->MaKH,
                'MaTN' => $maTN,
            ],
            [
                'SoSao'     => (int) $validated['SoSao'],
                'NoiDung'   => trim($validated['NoiDung']),
                'TGDanhGia' => now(),
                'TrangThai' => 'Chờ duyệt',
            ]
        );

        return back()->with('thanh_cong', 'Cảm ơn bạn đã gửi đánh giá! Đánh giá sẽ hiển thị công khai sau khi được Nét Việt kiểm duyệt.');
    }
}