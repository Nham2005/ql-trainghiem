<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\DMTinTuc;
use App\Models\NhanVien;
use App\Models\TinTuc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

// Quản lý bài viết tin tức (bảng tin_tuc), theo mockup B15 (danh sách) và B16 (form viết bài).
// Mỗi bài thuộc 1 danh mục tin tức (dm_tin_tuc) và do 1 nhân viên đăng (MaNV).
// Ảnh bìa lưu ở storage/app/public/tin-tuc, hiển thị bằng asset('storage/' . HinhAnh).
class TinTucController extends Controller
{
    // Danh sách: tìm theo tiêu đề, lọc theo danh mục và người đăng; bên phải là khung danh mục (giống B15)
    public function index(Request $request)
    {
        $tuKhoa = trim((string) $request->query('tu_khoa'));

        $baiViets = TinTuc::with(['danhMuc', 'nhanVien'])
            ->when($tuKhoa !== '', fn ($q) => $q->where('TenTT', 'like', "%{$tuKhoa}%"))
            ->when($request->filled('MaDM'), fn ($q) => $q->where('MaDM', $request->query('MaDM')))
            ->when($request->filled('MaNV'), fn ($q) => $q->where('MaNV', $request->query('MaNV')))
            ->orderByDesc('NgayTao')
            ->paginate(10)
            ->withQueryString();

        return view('quan-ly.tin-tuc.danh-sach', [
            'baiViets'  => $baiViets,
            'danhMucs'  => DMTinTuc::withCount('tinTucs')->orderBy('MaDM')->get(),
            // Chỉ liệt kê những người đã từng đăng bài để lọc
            'nguoiDangs' => NhanVien::whereIn('MaNV', TinTuc::select('MaNV'))->orderBy('HoTen')->get(['MaNV', 'HoTen']),
        ]);
    }

    // Form viết bài mới (có thể chọn sẵn danh mục qua ?MaDM=)
    public function create(Request $request)
    {
        return view('quan-ly.tin-tuc.bieu-mau', [
            'tinTuc'   => null,
            'danhMucs' => DMTinTuc::orderBy('TenDM')->get(),
            'maDMChon' => $request->query('MaDM'),
        ]);
    }

    // Lưu bài mới: người đăng là tài khoản đang đăng nhập
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['MaNV'] = Auth::guard('staff')->id();

        if ($request->hasFile('HinhAnh')) {
            $data['HinhAnh'] = $request->file('HinhAnh')->store('tin-tuc', 'public');
        }

        $tinTuc = TinTuc::create($data);

        return redirect()->route('quanly.tin-tuc.show', $tinTuc)
            ->with('status', "Đã đăng bài \"{$tinTuc->TenTT}\".");
    }

    // Xem bài viết giống như khách hàng sẽ thấy
    public function show(TinTuc $tinTuc)
    {
        $tinTuc->load(['danhMuc', 'nhanVien']);

        return view('quan-ly.tin-tuc.chi-tiet', [
            'tinTuc' => $tinTuc,
            // Bài khác cùng danh mục để quản lý dễ chuyển qua lại
            'cungDanhMuc' => TinTuc::where('MaDM', $tinTuc->MaDM)->where('MaTT', '!=', $tinTuc->MaTT)
                ->orderByDesc('NgayTao')->limit(4)->get(),
        ]);
    }

    // Form sửa (dùng chung form.blade.php với thêm mới)
    public function edit(TinTuc $tinTuc)
    {
        return view('quan-ly.tin-tuc.bieu-mau', [
            'tinTuc'   => $tinTuc->load('nhanVien'),
            'danhMucs' => DMTinTuc::orderBy('TenDM')->get(),
            'maDMChon' => null,
        ]);
    }

    // Cập nhật bài: giữ nguyên người đăng ban đầu
    public function update(Request $request, TinTuc $tinTuc)
    {
        $data = $this->validated($request, $tinTuc);
        unset($data['HinhAnh']);

        if ($request->hasFile('HinhAnh')) {
            $this->xoaAnh($tinTuc->HinhAnh);
            $data['HinhAnh'] = $request->file('HinhAnh')->store('tin-tuc', 'public');
        } elseif ($request->boolean('XoaAnh')) {
            $this->xoaAnh($tinTuc->HinhAnh);
            $data['HinhAnh'] = null;
        }

        $tinTuc->update($data);

        return redirect()->route('quanly.tin-tuc.show', $tinTuc)
            ->with('status', "Đã cập nhật bài \"{$tinTuc->TenTT}\".");
    }

    // Xóa bài và ảnh bìa đi kèm
    public function destroy(TinTuc $tinTuc)
    {
        $this->xoaAnh($tinTuc->HinhAnh);
        $tinTuc->delete();

        return redirect()->route('quanly.tin-tuc.index')
            ->with('status', "Đã xóa bài \"{$tinTuc->TenTT}\".");
    }

    // Kiểm tra dữ liệu dùng chung cho thêm và sửa
    private function validated(Request $request, ?TinTuc $tinTuc = null): array
    {
        return $request->validate([
            'TenTT'   => ['required', 'string', 'max:200'],
            'MaDM'    => ['required', Rule::exists('dm_tin_tuc', 'MaDM')],
            'NgayTao' => ['required', 'date'],
            'NoiDung' => ['required', 'string', 'min:30'],
            'HinhAnh' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'TenTT.required'   => 'Vui lòng nhập tiêu đề bài viết.',
            'TenTT.max'        => 'Tiêu đề tối đa 200 ký tự.',
            'MaDM.required'    => 'Vui lòng chọn danh mục tin.',
            'MaDM.exists'      => 'Danh mục đã chọn không tồn tại.',
            'NgayTao.required' => 'Vui lòng chọn ngày đăng.',
            'NgayTao.date'     => 'Ngày đăng không hợp lệ.',
            'NoiDung.required' => 'Vui lòng nhập nội dung bài viết.',
            'NoiDung.min'      => 'Nội dung quá ngắn (tối thiểu 30 ký tự).',
            'HinhAnh.image'    => 'Ảnh bìa phải là tệp hình ảnh.',
            'HinhAnh.mimes'    => 'Ảnh bìa chỉ nhận JPG, PNG hoặc WEBP.',
            'HinhAnh.max'      => 'Ảnh bìa tối đa 2MB.',
        ]);
    }

    private function xoaAnh(?string $duongDan): void
    {
        if ($duongDan && Storage::disk('public')->exists($duongDan)) {
            Storage::disk('public')->delete($duongDan);
        }
    }
}
