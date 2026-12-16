<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\DMTinTuc;
use App\Models\TinTuc;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Quản lý danh mục tin tức (bảng dm_tin_tuc).
// - index/edit : danh sách + form thêm/sửa trên cùng một trang
// - show       : xem các bài viết thuộc danh mục
// - chuyen     : chuyển bài viết sang danh mục khác (để có thể xóa danh mục cũ)
class DanhMucTinTucController extends Controller
{
    // Danh sách + form thêm mới
    public function index(Request $request)
    {
        return view('quan-ly.danh-muc-tin-tuc.danh-sach', [
            'danhMucs' => $this->danhSach($request),
            'danhMuc'  => null,
        ]);
    }

    // Lưu danh mục mới
    public function store(Request $request)
    {
        $danhMuc = DMTinTuc::create($this->validated($request));

        // Quay lại đúng trang đã gửi form (trang Danh mục tin hoặc ô "Thêm danh mục" ở trang Bài viết)
        return back()
            ->with('status', "Đã thêm danh mục \"{$danhMuc->TenDM}\".");
    }

    // Xem các bài viết thuộc danh mục
    public function show(Request $request, DMTinTuc $danhMuc)
    {
        $tuKhoa = trim((string) $request->query('tu_khoa'));

        $baiViets = $danhMuc->tinTucs()
            ->with('nhanVien')
            ->when($tuKhoa !== '', fn ($q) => $q->where('TenTT', 'like', "%{$tuKhoa}%"))
            ->orderByDesc('NgayTao')
            ->paginate(10)
            ->withQueryString();

        return view('quan-ly.danh-muc-tin-tuc.chi-tiet', [
            'danhMuc'   => $danhMuc->loadCount('tinTucs'),
            'baiViets'  => $baiViets,
            'danhMucKhac' => DMTinTuc::where('MaDM', '!=', $danhMuc->MaDM)->orderBy('TenDM')->get(),
        ]);
    }

    // Danh sách + form sửa (Route Model Binding: Laravel tự tìm theo MaDM trên URL)
    public function edit(Request $request, DMTinTuc $danhMuc)
    {
        return view('quan-ly.danh-muc-tin-tuc.danh-sach', [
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

    // Chuyển bài viết (đã chọn, hoặc tất cả) sang danh mục khác
    public function chuyen(Request $request, DMTinTuc $danhMuc)
    {
        $data = $request->validate([
            'MaDMMoi'  => ['required', Rule::exists('dm_tin_tuc', 'MaDM'), Rule::notIn([$danhMuc->MaDM])],
            'tat_ca'   => ['nullable', 'boolean'],
            'MaTT'     => ['required_without:tat_ca', 'array'],
            'MaTT.*'   => ['integer'],
        ], [
            'MaDMMoi.required'      => 'Vui lòng chọn danh mục muốn chuyển tới.',
            'MaDMMoi.exists'        => 'Danh mục muốn chuyển tới không tồn tại.',
            'MaDMMoi.not_in'        => 'Hãy chọn một danh mục khác danh mục hiện tại.',
            'MaTT.required_without' => 'Vui lòng tích chọn ít nhất một bài viết cần chuyển.',
        ]);

        $truyVan = TinTuc::where('MaDM', $danhMuc->MaDM);
        if (! $request->boolean('tat_ca')) {
            $truyVan->whereIn('MaTT', $data['MaTT']);
        }
        $soBai = $truyVan->update(['MaDM' => $data['MaDMMoi']]);
        $tenMoi = DMTinTuc::find($data['MaDMMoi'])->TenDM;

        return redirect()->route('quanly.danh-muc-tin-tuc.show', $danhMuc)
            ->with('status', "Đã chuyển {$soBai} bài viết sang danh mục \"{$tenMoi}\".");
    }

    // Xóa danh mục: chỉ xóa được khi chưa có bài viết nào thuộc danh mục
    public function destroy(DMTinTuc $danhMuc)
    {
        if ($danhMuc->tinTucs()->exists()) {
            return redirect()->route('quanly.danh-muc-tin-tuc.show', $danhMuc)
                ->with('error', "Không thể xóa \"{$danhMuc->TenDM}\" vì đang có bài viết. Hãy chuyển các bài viết bên dưới sang danh mục khác rồi xóa lại.");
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
            ->withMax('tinTucs as bai_moi_nhat', 'NgayTao')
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
