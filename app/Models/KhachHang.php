<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class KhachHang extends Authenticatable
{
    protected $table = 'khach_hang';
    protected $primaryKey = 'MaKH';
    public $timestamps = false;

    protected $fillable = ['HoTen', 'Email', 'MatKhau', 'SDT', 'TrangThai'];

    protected $authPasswordName = 'MatKhau';
    protected $hidden = ['MatKhau'];
    protected $rememberTokenName = 'remember_token';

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
