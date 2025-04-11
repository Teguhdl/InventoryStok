<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanBakuModel extends Model
{
    use HasFactory;

    protected $table = 'bahan_baku';
    protected $primaryKey = 'id_bahan_baku';
    public $timestamps = true;

    protected $fillable = [
        'id_kategori_bahan_baku',
        'nama_bahan_baku',
        'stok_bahan_baku',
        'tipe_bahan_baku',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriBahanBakuModel::class, 'id_kategori_bahan_baku', 'id_kategori_bahan_baku');
    }
    
}

