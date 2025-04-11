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
        'id_menu', 'tanggal', 'jumlah_keluar', 'keterangan'
    ];

    public function menu()
    {
        return $this->belongsTo(MenuModel::class, 'id_menu');
    }
}


?>