<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TinTuc extends Model
{
    protected $table = 'tin_tuc';
    protected $primaryKey = 'MaTT';
    public $timestamps = false;

    protected $fillable = ['TenTT', 'NoiDung', 'HinhAnh', 'NgayTao', 'MaDM', 'MaNV'];

    protected $casts = [
        'NgayTao' => 'datetime',
    ];

    public function danhMuc()
    {
        return $this->belongsTo(DMTinTuc::class, 'MaDM', 'MaDM');
    }

    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'MaNV', 'MaNV');
    }
}
