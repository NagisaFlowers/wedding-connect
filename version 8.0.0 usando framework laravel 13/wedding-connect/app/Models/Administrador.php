<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Administrador extends Authenticatable
{
    use Notifiable;

    protected $table = 'administradores';

    /**
     * La tabla no tiene created_at / updated_at
     */
    public $timestamps = false;

    protected $fillable = [
        'username', 'password_hash', 'email',
        'nombre_completo', 'activo', 'ultimo_acceso',
    ];

    protected $hidden = ['password_hash'];

    protected $casts = [
        'activo' => 'boolean',
        'ultimo_acceso' => 'datetime',
        'fecha_creacion' => 'datetime',
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}