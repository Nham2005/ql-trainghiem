<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HuongDanVien extends Model
{
    protected $table = 'huong_dan_vien';
    protected $primaryKey = 'MaHDV';
    public $timestamps = false;

    protected $fillable = ['TenHDV', 'SDT', 'Email', 'GioiThieu', 'HinhAnh', 'TrangThai'];

    public function lichs()
    {
        return $this->hasMany(LichTraiNghiem::class, 'MaHDV', 'MaHDV');
    }
}
