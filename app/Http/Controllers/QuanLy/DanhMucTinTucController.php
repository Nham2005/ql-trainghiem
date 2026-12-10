<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\DMTinTuc;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Quản lý danh mục tin tức (bảng dm_tin_tuc).
// Danh sách và form thêm/sửa nằm chung một trang: index() mở form thêm, edit() mở form sửa.
class DanhMucTinTucController extends Controller
{
    // Danh sách + form thêm mới
    public function index(Request $request)
    {
        return view('quanly.danh-muc-tin-tuc.index', [
            'danhMucs' => $this->danhSach($request),
            'danhMuc'  => null,
        ]);
    }

    // Lưu danh mục mới
    public function store(Request $request)
    {
        $danhMuc = DMTinTuc::create($this->validated($request));

        return redirect()->route('quanly.danh-muc-tin-tuc.index')
            ->with('status', "Đã thêm danh mục \"{$danhMuc->TenDM}\".");
    }

    // Danh sách + form sửa (Route Model Binding: Laravel tự tìm theo MaDM trên URL)
    public function edit(Request $request, DMTinTuc $danhMuc)
    {
        return view('quanly.danh-muc-tin-tuc.index', [
            'danhMucs' => $this->danhSach($request),
            'danhMuc'  => $danhMuc,
        ]);
    }

    // Cập nhật danh mục
    public function update(Request $request, DMTinTuc $danhMuc)
    {
        $danhMuc->update($this->validated($request, $danhMuc));

        return redirect()->route('quanly.danh-muc-tin-tuc.index')
            ->with('status', "Đã cập nhật danh mục \"{$danhMuc->TenDM}\".");
    }

    // Xóa danh mục: chỉ xóa được khi chưa có bài viết nào thuộc danh mục
    public function destroy(DMTinTuc $danhMuc)
    {
        if ($danhMuc->tinTucs()->exists()) {
            return back()->with('error', "Không thể xóa \"{$danhMuc->TenDM}\" vì đang có bài viết. Hãy chuyển các bài viết sang danh mục khác trước.");
        }

        $danhMuc->delete();

        return redirect()->route('quanly.danh-muc-tin-tuc.index')
            ->with('status', "Đã xóa danh mục \"{$danhMuc->TenDM}\".");
    }

    // Lấy danh sách có tìm kiếm, đếm số bài viết, phân trang
    private function danhSach(Request $request)
    {
        $tuKhoa = trim((string) $request->query('tu_khoa'));

        return DMTinTuc::query()
            ->withCount('tinTucs')
            ->when($tuKhoa !== '', fn ($q) => $q->where('TenDM', 'like', "%{$tuKhoa}%"))
            ->orderBy('MaDM')
            ->paginate(10)
            ->withQueryString();
    }

    // Kiểm tra dữ liệu dùng chung cho thêm và sửa (giống LAB 05)
    private function validated(Request $request, ?DMTinTuc $danhMuc = null): array
    {
        $tenRule = Rule::unique('dm_tin_tuc', 'TenDM');

        if ($danhMuc) {
            $tenRule->ignore($danhMuc->MaDM, 'MaDM');
        }

        return $request->validate([
            'TenDM' => ['required', 'string', 'max:100', $tenRule],
        ], [
            'TenDM.required' => 'Vui lòng nhập tên danh mục.',
            'TenDM.max'      => 'Tên danh mục tối đa 100 ký tự.',
            'TenDM.unique'   => 'Tên danh mục này đã tồn tại.',
        ]);
    }
}
