<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GDHoanTien extends Model
{
    protected $table = 'gd_hoan_tien';
    protected $primaryKey = 'MaHT';
    public $timestamps = false;

    protected $fillable = ['MaDon', 'MaNV', 'SoTienHoan', 'MaGDHoan', 'AnhGDHoan', 'TGHoanTien'];

    protected $casts = [
        'TGHoanTien' => 'datetime',
    ];

    public function donDatLich()
    {
        return $this->belongsTo(DonDatLich::class, 'MaDon', 'MaDon');
    }

    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'MaNV', 'MaNV');
    }
}
