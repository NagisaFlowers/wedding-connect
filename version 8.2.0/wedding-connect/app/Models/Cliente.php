<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';

    public $timestamps = false;

    protected $fillable = [
        'nombre', 'correo', 'telefono',
        'fecha_evento', 'tipo_evento_id', 'mensaje',
    ];

    protected $casts = [
        'fecha_evento' => 'date',
        'fecha_registro' => 'datetime',
    ];

    public function tipoEvento()
    {
        return $this->belongsTo(TipoEvento::class, 'tipo_evento_id');
    }
}