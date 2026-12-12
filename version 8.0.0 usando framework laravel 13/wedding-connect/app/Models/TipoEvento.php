<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoEvento extends Model
{
    protected $table = 'tipos_evento';
    public $timestamps = false;   // 👈 AGREGAR

    protected $fillable = [
        'codigo', 'nombre', 'categoria', 'descripcion', 'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'fecha_creacion' => 'datetime',
    ];

    public function clientes()
    {
        return $this->hasMany(Cliente::class, 'tipo_evento_id');
    }
}