<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HDTraiNghiem extends Model
{
    protected $table = 'hd_trai_nghiem';
    protected $primaryKey = 'MaTN';
    public $timestamps = false;

    protected $fillable = ['TenTN', 'MoTa', 'GiaNguoiLon', 'GiaTreEm', 'ThoiLuong', 'HinhAnh', 'TrangThai', 'NgayBD', 'NgayKT', 'MaDM', 'MaDD'];

    protected $casts = [
        'NgayBD' => 'date',
        'NgayKT' => 'date',
    ];

    public function danhMuc()
    {
        return $this->belongsTo(DMTraiNghiem::class, 'MaDM', 'MaDM');
    }

    public function diaDiem()
    {
        return $this->belongsTo(DiaDiem::class, 'MaDD', 'MaDD');
    }

    public function lichs()
    {
        return $this->hasMany(LichTraiNghiem::class, 'MaTN', 'MaTN');
    }

    public function danhGias()
    {
        return $this->hasMany(DanhGia::class, 'MaTN', 'MaTN');
    }
}
