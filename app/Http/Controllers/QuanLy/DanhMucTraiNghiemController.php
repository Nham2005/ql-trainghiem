<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\DMTraiNghiem;
use App\Models\HDTraiNghiem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Quản lý danh mục hoạt động trải nghiệm (bảng dm_trai_nghiem).
// - index/edit : danh sách + form thêm/sửa trên cùng một trang
// - show       : xem các hoạt động trải nghiệm thuộc danh mục
// - chuyen     : chuyển hoạt động sang danh mục khác (để có thể xóa danh mục cũ)
class DanhMucTraiNghiemController extends Controller
{
    // Danh sách + form thêm mới
    public function index(Request $request)
    {
        return view('quan-ly.danh-muc-trai-nghiem.danh-sach', [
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

    // Xem các hoạt động thuộc danh mục
    public function show(Request $request, DMTraiNghiem $danhMuc)
    {
        $tuKhoa = trim((string) $request->query('tu_khoa'));

        $hoatDongs = $danhMuc->hoatDongs()
            ->with('diaDiem')
            ->withCount(['lichs as ca_sap_toi' => fn ($q) => $q->whereDate('NgayDienRa', '>=', today())->where('TrangThai', '!=', 'Đã hủy')])
            ->when($tuKhoa !== '', fn ($q) => $q->where('TenTN', 'like', "%{$tuKhoa}%"))
            ->orderBy('TenTN')
            ->paginate(10)
            ->withQueryString();

        return view('quan-ly.danh-muc-trai-nghiem.chi-tiet', [
            'danhMuc'     => $danhMuc->loadCount('hoatDongs'),
            'hoatDongs'   => $hoatDongs,
            'danhMucKhac' => DMTraiNghiem::where('MaDM', '!=', $danhMuc->MaDM)->orderBy('TenDM')->get(),
        ]);
    }

    // Danh sách + form sửa (Route Model Binding theo MaDM)
    public function edit(Request $request, DMTraiNghiem $danhMuc)
    {
        return view('quan-ly.danh-muc-trai-nghiem.danh-sach', [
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

    // Chuyển hoạt động (đã chọn, hoặc tất cả) sang danh mục khác
    public function chuyen(Request $request, DMTraiNghiem $danhMuc)
    {
        $data = $request->validate([
            'MaDMMoi' => ['required', Rule::exists('dm_trai_nghiem', 'MaDM'), Rule::notIn([$danhMuc->MaDM])],
            'tat_ca'  => ['nullable', 'boolean'],
            'MaTN'    => ['required_without:tat_ca', 'array'],
            'MaTN.*'  => ['integer'],
        ], [
            'MaDMMoi.required'      => 'Vui lòng chọn danh mục muốn chuyển tới.',
            'MaDMMoi.exists'        => 'Danh mục muốn chuyển tới không tồn tại.',
            'MaDMMoi.not_in'        => 'Hãy chọn một danh mục khác danh mục hiện tại.',
            'MaTN.required_without' => 'Vui lòng tích chọn ít nhất một hoạt động cần chuyển.',
        ]);

        $truyVan = HDTraiNghiem::where('MaDM', $danhMuc->MaDM);
        if (! $request->boolean('tat_ca')) {
            $truyVan->whereIn('MaTN', $data['MaTN']);
        }
        $soHD = $truyVan->update(['MaDM' => $data['MaDMMoi']]);
        $tenMoi = DMTraiNghiem::find($data['MaDMMoi'])->TenDM;

        return redirect()->route('quanly.danh-muc-trai-nghiem.show', $danhMuc)
            ->with('status', "Đã chuyển {$soHD} hoạt động sang danh mục \"{$tenMoi}\".");
    }

    // Xóa danh mục: chỉ xóa được khi chưa có hoạt động trải nghiệm nào thuộc danh mục
    public function destroy(DMTraiNghiem $danhMuc)
    {
        if ($danhMuc->hoatDongs()->exists()) {
            return redirect()->route('quanly.danh-muc-trai-nghiem.show', $danhMuc)
                ->with('error', "Không thể xóa \"{$danhMuc->TenDM}\" vì đang có hoạt động trải nghiệm. Hãy chuyển các hoạt động bên dưới sang danh mục khác rồi xóa lại.");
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
