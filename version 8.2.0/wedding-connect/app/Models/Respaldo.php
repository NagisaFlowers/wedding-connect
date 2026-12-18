<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Respaldo extends Model
{
    protected $table = 'respaldos';

    public $timestamps = false;

    protected $fillable = ['admin_id', 'nombre_archivo', 'tamano'];

    protected $casts = [
        'fecha_respaldo' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(Administrador::class, 'admin_id');
    }
}