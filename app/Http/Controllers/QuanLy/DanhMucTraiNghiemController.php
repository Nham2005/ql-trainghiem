<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\DMTraiNghiem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Quản lý danh mục hoạt động trải nghiệm (bảng dm_trai_nghiem).
// Danh sách và form thêm/sửa nằm chung một trang: index() mở form thêm, edit() mở form sửa.
class DanhMucTraiNghiemController extends Controller
{
    // Danh sách + form thêm mới
    public function index(Request $request)
    {
        return view('quanly.danh-muc-trai-nghiem.index', [
            'danhMucs' => $this->danhSach($request),
            'danhMuc'  => null,
        ]);
    }

    // Lưu danh mục mới
    public function store(Request $request)
    {
        $danhMuc = DMTraiNghiem::create($this->validated($request));

        return redirect()->route('quanly.danh-muc-trai-nghiem.index')
            ->with('status', "Đã thêm danh mục \"{$danhMuc->TenDM}\".");
    }

    // Danh sách + form sửa (Route Model Binding theo MaDM)
    public function edit(Request $request, DMTraiNghiem $danhMuc)
    {
        return view('quanly.danh-muc-trai-nghiem.index', [
            'danhMucs' => $this->danhSach($request),
            'danhMuc'  => $danhMuc,
        ]);
    }

    // Cập nhật danh mục
    public function update(Request $request, DMTraiNghiem $danhMuc)
    {
        $danhMuc->update($this->validated($request, $danhMuc));

        return redirect()->route('quanly.danh-muc-trai-nghiem.index')
            ->with('status', "Đã cập nhật danh mục \"{$danhMuc->TenDM}\".");
    }

    // Xóa danh mục: chỉ xóa được khi chưa có hoạt động trải nghiệm nào thuộc danh mục
    public function destroy(DMTraiNghiem $danhMuc)
    {
        if ($danhMuc->hoatDongs()->exists()) {
            return back()->with('error', "Không thể xóa \"{$danhMuc->TenDM}\" vì đang có hoạt động trải nghiệm. Hãy chuyển các hoạt động sang danh mục khác trước.");
        }

        $danhMuc->delete();

        return redirect()->route('quanly.danh-muc-trai-nghiem.index')
            ->with('status', "Đã xóa danh mục \"{$danhMuc->TenDM}\".");
    }

    // Lấy danh sách có tìm kiếm (tên hoặc mô tả), đếm số hoạt động, phân trang
    private function danhSach(Request $request)
    {
        $tuKhoa = trim((string) $request->query('tu_khoa'));

        return DMTraiNghiem::query()
            ->withCount('hoatDongs')
            ->when($tuKhoa !== '', function ($q) use ($tuKhoa) {
                $q->where(function ($q) use ($tuKhoa) {
                    $q->where('TenDM', 'like', "%{$tuKhoa}%")
                      ->orWhere('MoTa', 'like', "%{$tuKhoa}%");
                });
            })
            ->orderBy('MaDM')
            ->paginate(10)
            ->withQueryString();
    }

    // Kiểm tra dữ liệu dùng chung cho thêm và sửa (giống LAB 05)
    private function validated(Request $request, ?DMTraiNghiem $danhMuc = null): array
    {
        $tenRule = Rule::unique('dm_trai_nghiem', 'TenDM');

        if ($danhMuc) {
            $tenRule->ignore($danhMuc->MaDM, 'MaDM');
        }

        return $request->validate([
            'TenDM' => ['required', 'string', 'max:100', $tenRule],
            'MoTa'  => ['nullable', 'string', 'max:500'],
        ], [
            'TenDM.required' => 'Vui lòng nhập tên danh mục.',
            'TenDM.max'      => 'Tên danh mục tối đa 100 ký tự.',
            'TenDM.unique'   => 'Tên danh mục này đã tồn tại.',
            'MoTa.max'       => 'Mô tả tối đa 500 ký tự.',
        ]);
    }
}
