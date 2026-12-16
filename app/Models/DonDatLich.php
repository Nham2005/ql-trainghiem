<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonDatLich extends Model
{
    protected $table = 'don_dat_lich';
    protected $primaryKey = 'MaDon';
    public $timestamps = false;

    protected $fillable = [
    'MaVe',
    'MaKH',
    'MaLich',
    'MaLichDeXuat',
    'TrangThaiXacNhanDoi',
    'MaKM',
    'SLNguoiLon',
    'SLTreEm',
    'GiaNguoiLon',
    'GiaTreEm',
    'TongTien',
    'ThoiGianDat',
    'GhiChu',
    'TGCheckin',
    'LyDoHuy',
    'ThoiGianTT',
    'TrangThai',
];

    protected $casts = [
        'ThoiGianDat' => 'datetime',
        'TGCheckin' => 'datetime',
        'ThoiGianTT' => 'datetime',
    ];

    public function lichDeXuat()
    {
        return $this->belongsTo(LichTraiNghiem::class, 'MaLichDeXuat', 'MaLich');
    }

    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'MaKH', 'MaKH');
    }

    public function lich()
    {
        return $this->belongsTo(LichTraiNghiem::class, 'MaLich', 'MaLich');
    }

    public function khuyenMai()
    {
        return $this->belongsTo(KhuyenMai::class, 'MaKM', 'MaKM');
    }

    public function hoanTien()
    {
        return $this->hasOne(GDHoanTien::class, 'MaDon', 'MaDon');
    }
}
