<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanhGia extends Model
{
    protected $table = 'danh_gia';
    protected $primaryKey = 'MaDG';
    public $timestamps = false;

    protected $fillable = ['MaKH', 'MaTN', 'MaNV', 'SoSao', 'NoiDung', 'TGDanhGia', 'NoiDungPH', 'TGPhanHoi', 'TrangThai'];

    protected $casts = [
        'TGDanhGia' => 'datetime',
        'TGPhanHoi' => 'datetime',
    ];

    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'MaKH', 'MaKH');
    }

    public function hoatDong()
    {
        return $this->belongsTo(HDTraiNghiem::class, 'MaTN', 'MaTN');
    }

    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'MaNV', 'MaNV');
    }
}
