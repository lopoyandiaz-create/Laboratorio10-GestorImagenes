<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $table = 'album';
    protected $primaryKey = 'album_id';
    protected $fillable = [
        'album_nombre',
        'album_descripcion',
        'usuario_id',
    ];
}