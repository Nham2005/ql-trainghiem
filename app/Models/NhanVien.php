<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class NhanVien extends Authenticatable
{
    protected $table = 'nhan_vien';
    protected $primaryKey = 'MaNV';
    public $timestamps = false;

    protected $fillable = ['HoTen', 'MatKhau', 'Email', 'SDT', 'TrangThai', 'MaVT'];

    // Cột mật khẩu không tên là "password" nên phải khai báo
    protected $authPasswordName = 'MatKhau';
    protected $hidden = ['MatKhau'];
    // Bảng không có cột remember_token
    protected $rememberTokenName = '';

    public function vaiTro()
    {
        return $this->belongsTo(VaiTro::class, 'MaVT', 'MaVT');
    }

    public function lichs()
    {
        return $this->hasMany(LichTraiNghiem::class, 'MaNV', 'MaNV');
    }

    public function tinTucs()
    {
        return $this->hasMany(TinTuc::class, 'MaNV', 'MaNV');
    }

    public function khuyenMais()
    {
        return $this->hasMany(KhuyenMai::class, 'MaNV', 'MaNV');
    }

    public function hoanTiens()
    {
        return $this->hasMany(GDHoanTien::class, 'MaNV', 'MaNV');
    }

    public function danhGias()
    {
        return $this->hasMany(DanhGia::class, 'MaNV', 'MaNV');
    }

    public function tinNhans()
    {
        return $this->hasMany(TinNhan::class, 'MaNV', 'MaNV');
    }
}
