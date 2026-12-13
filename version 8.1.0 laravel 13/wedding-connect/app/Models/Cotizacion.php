<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    protected $table = 'cotizaciones';
    public $timestamps = false;

    protected $fillable = [
        'cliente_id', 'folio', 'subtotal', 'descuento',
        'iva', 'total', 'anticipo', 'notas', 'servicios',
        'estado', 'fecha_validez',
    ];

    protected $casts = [
        'servicios' => 'array',
        'fecha_validez' => 'date',
        'fecha_creacion' => 'datetime',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
}