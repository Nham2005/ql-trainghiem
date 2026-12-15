<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LichTraiNghiem extends Model
{
    protected $table = 'lich_trai_nghiem';
    protected $primaryKey = 'MaLich';
    public $timestamps = false;

    protected $fillable = ['NgayDienRa', 'GioBD', 'SoChoToiDa', 'TrangThai', 'MaTN', 'MaHDV', 'MaNV', 'LyDoDoi', 'MaLichMoi'];

    protected $casts = [
        'NgayDienRa' => 'date',
    ];

    public function hoatDong()
    {
        return $this->belongsTo(HDTraiNghiem::class, 'MaTN', 'MaTN');
    }

    public function huongDanVien()
    {
        return $this->belongsTo(HuongDanVien::class, 'MaHDV', 'MaHDV');
    }

    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'MaNV', 'MaNV');
    }

    public function donDatLichs()
    {
        return $this->hasMany(DonDatLich::class, 'MaLich', 'MaLich');
    }
}
