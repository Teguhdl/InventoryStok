<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JurnalModel extends Model
{
    use HasFactory;

    protected $table = 'jurnal';
    protected $primaryKey = 'id_jurnal';
    public $timestamps = false; // jika tabel tidak menggunakan created_at dan updated_at

    protected $fillable = [
        'kode_akun',
        'nama_akun',
        'tgl_jurnal',
        'posisi_d_c',
        'nominal',
        'transaksi',
    ];
}
