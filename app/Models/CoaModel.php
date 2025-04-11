<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class coaModel extends Model
{
    protected $table = 'coa';
    protected $primaryKey = 'id_coa';
    public $timestamps = true;

    protected $fillable = [
        'no_coa',
        'nama_coa',
        'jenis_coa',
    ];

}
