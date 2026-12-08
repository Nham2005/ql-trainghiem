<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiaDiem extends Model
{
    protected $table = 'dia_diem';
    protected $primaryKey = 'MaDD';
    public $timestamps = false;

    protected $fillable = ['TenTinh', 'TenDD', 'MoTa', 'HinhAnh'];

    public function hoatDongs()
    {
        return $this->hasMany(HDTraiNghiem::class, 'MaDD', 'MaDD');
    }
}
