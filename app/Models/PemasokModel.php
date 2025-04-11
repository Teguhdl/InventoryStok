<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemasokModel extends Model
{
    protected $table = 'pemasok';
    protected $primaryKey = 'id_pemasok';
    public $timestamps = true;

    protected $fillable = [
        'nama_pemasok',
        'alamat_pemasok',
        'no_hp_pemasok',
    ];
}
