<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DMTraiNghiem extends Model
{
    protected $table = 'dm_trai_nghiem';
    protected $primaryKey = 'MaDM';
    public $timestamps = false;

    protected $fillable = ['TenDM', 'MoTa'];

    public function hoatDongs()
    {
        return $this->hasMany(HDTraiNghiem::class, 'MaDM', 'MaDM');
    }
}
