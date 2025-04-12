<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokKeluarDetailModel extends Model
{
    use HasFactory;

    protected $table = 'stok_keluar_detail';

    protected $fillable = [
        'id_stok_keluar',
        'id_menu',
        'jumlah_keluar',
    ];

    public function stokKeluar()
    {
        return $this->belongsTo(StokKeluarModel::class, 'id_stok_keluar');
    }

    public function menu()
    {
        return $this->belongsTo(MenuModel::class, 'id_menu');
    }
}
