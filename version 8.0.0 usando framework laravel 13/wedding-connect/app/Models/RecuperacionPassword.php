<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecuperacionPassword extends Model
{
    protected $table = 'recuperacion_password';

    public $timestamps = false;

    protected $fillable = ['admin_id', 'codigo', 'expiracion'];

    protected $casts = [
        'expiracion' => 'datetime',
        'fecha_creacion' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(Administrador::class, 'admin_id');
    }
}