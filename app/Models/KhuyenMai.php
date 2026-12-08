<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhuyenMai extends Model
{
    protected $table = 'khuyen_mai';
    protected $primaryKey = 'MaKM';
    public $timestamps = false;

    protected $fillable = ['MaCode', 'TenKM', 'LoaiKM', 'DonToiThieu', 'GiamToiDa', 'NgayBD', 'NgayKT', 'SoTienGiam', 'PhanTramGiam', 'TrangThai', 'MaNV'];

    protected $casts = [
        'NgayBD' => 'datetime',
        'NgayKT' => 'datetime',
    ];

    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'MaNV', 'MaNV');
    }

    public function donDatLichs()
    {
        return $this->hasMany(DonDatLich::class, 'MaKM', 'MaKM');
    }
}
