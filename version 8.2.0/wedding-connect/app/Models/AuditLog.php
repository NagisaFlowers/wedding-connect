<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';
    public $timestamps = false;

    protected $fillable = [
        'admin_id', 'accion', 'entidad', 'entidad_id', 'descripcion', 'ip', 'fecha',
    ];

    protected $casts = ['fecha' => 'datetime'];

    public function admin()
    {
        return $this->belongsTo(Administrador::class, 'admin_id');
    }

    public static function registrar($accion, $entidad, $entidad_id = null, $descripcion = null)
    {
        self::create([
            'admin_id' => auth()->id(),
            'accion' => $accion,
            'entidad' => $entidad,
            'entidad_id' => $entidad_id,
            'descripcion' => $descripcion,
            'ip' => request()->ip(),
        ]);
    }
}