<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventTargetModel extends Model
{
    use HasFactory;

    protected $table = 'event_targets';
    protected $primaryKey = 'id_event_target';

    protected $fillable = [
        'id_event',
        'id_menu',
        'target_qty',
        'realisasi_qty',
    ];

    public function event()
    {
        return $this->belongsTo(EventModel::class, 'id_event');
    }

    public function menu()
    {
        return $this->belongsTo(MenuModel::class, 'id_menu');
    }
}
