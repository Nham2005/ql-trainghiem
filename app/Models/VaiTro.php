<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaiTro extends Model
{
    protected $table = 'vai_tro';
    protected $primaryKey = 'MaVT';
    public $timestamps = false;

    protected $fillable = ['TenVT'];

    public function nhanViens()
    {
        return $this->hasMany(NhanVien::class, 'MaVT', 'MaVT');
    }
}
