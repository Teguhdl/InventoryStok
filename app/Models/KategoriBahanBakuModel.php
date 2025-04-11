<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBahanBakuModel extends Model
{
    protected $table = 'kategori_bahanbaku';  
    protected $primaryKey = 'id_kategori_bahan_baku';  
    public $timestamps = true; 

    protected $fillable = [
        'nama_kategori_bahan_baku',
    ];
}
