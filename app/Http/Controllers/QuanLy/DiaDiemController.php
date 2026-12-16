<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\DiaDiem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DiaDiemController extends Controller
{
    public function index(Request $request)
    {
        $tuKhoa = trim((string) $request->query('tu_khoa'));
        $tinh   = $request->query('tinh');

        $diaDiems = DiaDiem::query()
            ->withCount('hoatDongs')
            ->when($tuKhoa !== '', fn ($q) =>
                $q->where(fn ($q) =>
                    $q->where('TenDD', 'like', "%{$tuKhoa}%")
                      ->orWhere('TenTinh', 'like', "%{$tuKhoa}%")
                ))
            ->when($tinh, fn ($q) => $q->where('TenTinh', $tinh))
            ->orderBy('TenTinh')
            ->orderBy('TenDD')
            ->paginate(12)
            ->withQueryString();

        $dsTinh = DiaDiem::select('TenTinh')
            ->distinct()
            ->orderBy('TenTinh')
            ->pluck('TenTinh');

        return view('quan-ly.dia-diem.danh-sach', [
            'diaDiems' => $diaDiems,
            'tongSo'   => DiaDiem::count(),
            'dsTinh'   => $dsTinh,
        ]);
    }

    public function create()
    {
        return view('quan-ly.dia-diem.bieu-mau', ['diaDiem' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('HinhAnh')) {
            $data['HinhAnh'] = $request->file('HinhAnh')->store('dia-diem', 'public');
        }

        $diaDiem = DiaDiem::create($data);

        return redirect()
            ->route('quanly.dia-diem.show', $diaDiem)
            ->with('status', "Đã thêm địa điểm \"{$diaDiem->TenDD}\".");
    }

    public function show(Request $request, DiaDiem $diaDiem)
    {
        $tuKhoa = trim((string) $request->query('tu_khoa'));

        $hoatDongs = $diaDiem->hoatDongs()
            ->withCount(['lichs as so_lich_sap_toi' => fn ($q) =>
                $q->whereDate('NgayDienRa', '>=', today())->where('TrangThai', '!=', 'Đã hủy')
            ])
            ->when($tuKhoa !== '', fn ($q) => $q->where('TenTN', 'like', "%{$tuKhoa}%"))
            ->orderBy('TenTN')
            ->paginate(10)
            ->withQueryString();

        return view('quan-ly.dia-diem.chi-tiet', [
            'diaDiem'   => $diaDiem->loadCount('hoatDongs'),
            'hoatDongs' => $hoatDongs,
        ]);
    }

    public function edit(DiaDiem $diaDiem)
    {
        return view('quan-ly.dia-diem.bieu-mau', compact('diaDiem'));
    }

    public function update(Request $request, DiaDiem $diaDiem)
    {
        $data = $this->validated($request, $diaDiem);

        if ($request->hasFile('HinhAnh')) {
            // Xóa ảnh cũ nếu có
            if ($diaDiem->HinhAnh && Storage::disk('public')->exists($diaDiem->HinhAnh)) {
                Storage::disk('public')->delete($diaDiem->HinhAnh);
            }
            $data['HinhAnh'] = $request->file('HinhAnh')->store('dia-diem', 'public');
        } elseif ($request->boolean('XoaAnh')) {
            if ($diaDiem->HinhAnh && Storage::disk('public')->exists($diaDiem->HinhAnh)) {
                Storage::disk('public')->delete($diaDiem->HinhAnh);
            }
            $data['HinhAnh'] = null;
        }

        $diaDiem->update($data);

        return redirect()
            ->route('quanly.dia-diem.show', $diaDiem)
            ->with('status', "Đã cập nhật địa điểm \"{$diaDiem->TenDD}\".");
    }

    public function destroy(DiaDiem $diaDiem)
    {
        // Không xóa nếu còn hoạt động tham chiếu
        if ($diaDiem->hoatDongs()->exists()) {
            return back()->with(
                'loi',
                "Không thể xóa \"{$diaDiem->TenDD}\" vì còn {$diaDiem->hoatDongs()->count()} hoạt động đang dùng địa điểm này."
            );
        }

        $ten = $diaDiem->TenDD;
        if ($diaDiem->HinhAnh && Storage::disk('public')->exists($diaDiem->HinhAnh)) {
            Storage::disk('public')->delete($diaDiem->HinhAnh);
        }
        $diaDiem->delete();

        return redirect()
            ->route('quanly.dia-diem.index')
            ->with('status', "Đã xóa địa điểm \"{$ten}\".");
    }

    private function validated(Request $request, ?DiaDiem $diaDiem = null): array
    {
        return $request->validate(
            [
                'TenTinh' => ['required', 'string', 'max:50'],
                'TenDD'   => [
                    'required', 'string', 'max:150',
                    Rule::unique('dia_diem', 'TenDD')->ignore($diaDiem?->MaDD, 'MaDD'),
                ],
                'MoTa'    => ['nullable', 'string', 'max:1000'],
                'HinhAnh' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'TenTinh.required' => 'Vui lòng nhập tên tỉnh/thành phố.',
                'TenDD.required'   => 'Vui lòng nhập tên địa điểm.',
                'TenDD.unique'     => 'Tên địa điểm này đã tồn tại.',
                'HinhAnh.image'    => 'File phải là hình ảnh.',
                'HinhAnh.max'      => 'Ảnh tối đa 2MB.',
            ]
        );
    }
}
