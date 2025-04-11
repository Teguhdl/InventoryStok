<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuModel extends Model
{
    use HasFactory;

    protected $table = 'menu';
    protected $primaryKey = 'id_menu';
    public $timestamps = true;

    protected $fillable = [
        'nama_menu',
        'harga_menu',
        'deskripsi_menu',
    ];

    public function bahanBaku()
    {
        return $this->belongsToMany(BahanBakuModel::class, 'menu_bahan_baku', 'id_menu', 'id_bahan_baku')
                    ->withPivot('kuantitas_bahan_baku')
                    ->withTimestamps();
    }
    
}
