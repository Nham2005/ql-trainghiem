<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TinNhan extends Model
{
    protected $table = 'tin_nhan';
    protected $primaryKey = 'MaTinNhan';
    public $timestamps = false;

    protected $fillable = ['MaNV', 'MaKH', 'NguoiGui', 'NoiDung', 'ThoiGian'];

    protected $casts = [
        'ThoiGian' => 'datetime',
    ];

    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'MaKH', 'MaKH');
    }

    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'MaNV', 'MaNV');
    }
}
