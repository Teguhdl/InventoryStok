<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserModel extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'id_user';
    public $timestamps = true;

    protected $fillable = [
        'nama_user',
        'username',
        'password',
        'akses',
    ];

    protected $hidden = [
        'password',
    ];

    
}
