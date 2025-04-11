<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraModel extends Model
{
    protected $table = 'mitra';
    protected $primaryKey = 'id_mitra';
    public $timestamps = true;

    protected $fillable = [
        'nama_mitra',
        'alamat_mitra',
        'no_hp_mitra',
    ];
}
