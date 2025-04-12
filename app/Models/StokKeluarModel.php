<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokKeluarModel extends Model
{
    use HasFactory;

    protected $table = 'stok_keluar';
    protected $primaryKey = 'id_stok_keluar';

    protected $fillable = [
        'tanggal',
        'keterangan', // hanya di sini
    ];

    public function detail()
    {
        return $this->hasMany(StokKeluarDetailModel::class, 'id_stok_keluar');
    }
}
