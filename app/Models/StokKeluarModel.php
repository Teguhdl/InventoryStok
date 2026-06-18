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
        'keterangan',
        'jenis_pemakaian',
        'id_event',
    ];

    public function detail()
    {
        return $this->hasMany(StokKeluarDetailModel::class, 'id_stok_keluar');
    }

    public function event()
    {
        return $this->belongsTo(EventModel::class, 'id_event');
    }
}
