<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventModel extends Model
{
    use HasFactory;

    protected $table = 'events';
    protected $primaryKey = 'id_event';

    protected $fillable = [
        'nama_event',
        'tanggal_event',
        'tempat_event',
        'keterangan',
        'status',
    ];

    public function targets()
    {
        return $this->hasMany(EventTargetModel::class, 'id_event');
    }

    public function stokKeluar()
    {
        return $this->hasMany(StokKeluarModel::class, 'id_event');
    }

    /**
     * Hitung apakah event sudah memenuhi seluruh target menu.
     * Target dianggap tercapai jika SEMUA target menu nya realisasi >= target.
     */
    public function isTargetTercapai(): bool
    {
        $targets = $this->targets;
        if ($targets->isEmpty()) {
            return false;
        }
        foreach ($targets as $t) {
            if ($t->realisasi_qty < $t->target_qty) {
                return false;
            }
        }
        return true;
    }

    public function persentaseCapaian(): float
    {
        $targets = $this->targets;
        if ($targets->isEmpty()) {
            return 0;
        }
        $totalTarget = $targets->sum('target_qty');
        $totalRealisasi = $targets->sum('realisasi_qty');
        if ($totalTarget == 0) return 0;
        return min(100, round(($totalRealisasi / $totalTarget) * 100, 1));
    }
}
