<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokMasukModel extends Model
{
    use HasFactory;

    protected $table = 'stok_masuk';
    protected $primaryKey = 'id_stok_masuk';
    public $timestamps = true;

    protected $fillable = ['id_pemasok', 'tanggal', 'id_bahan_baku', 'jumlah_masuk','harga','keterangan'];


    public function bahanBaku()
    {
        return $this->belongsTo(BahanBakuModel::class, 'id_bahan_baku', 'id_bahan_baku');
    }

    public function pemasok()
    {
        return $this->belongsTo(PemasokModel::class, 'id_pemasok', 'id_pemasok');
    }
}
