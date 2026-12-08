<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class KhachHang extends Authenticatable
{
    protected $table = 'khach_hang';
    protected $primaryKey = 'MaKH';
    public $timestamps = false;

    protected $fillable = ['HoTen', 'Email', 'MatKhau', 'SDT', 'TrangThai'];

    // Cột mật khẩu không tên là "password" nên phải khai báo
    protected $authPasswordName = 'MatKhau';
    protected $hidden = ['MatKhau'];
    // Bảng không có cột remember_token
    protected $rememberTokenName = '';

    public function donDatLichs()
    {
        return $this->hasMany(DonDatLich::class, 'MaKH', 'MaKH');
    }

    public function danhGias()
    {
        return $this->hasMany(DanhGia::class, 'MaKH', 'MaKH');
    }

    public function tinNhans()
    {
        return $this->hasMany(TinNhan::class, 'MaKH', 'MaKH');
    }
}
