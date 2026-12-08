<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DMTinTuc extends Model
{
    protected $table = 'dm_tin_tuc';
    protected $primaryKey = 'MaDM';
    public $timestamps = false;

    protected $fillable = ['TenDM'];

    public function tinTucs()
    {
        return $this->hasMany(TinTuc::class, 'MaDM', 'MaDM');
    }
}
