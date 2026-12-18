<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginAttempt extends Model
{
    protected $table = 'login_attempts';
    public $timestamps = false;

    protected $fillable = ['username', 'ip', 'exitoso', 'fecha'];

    protected $casts = ['exitoso' => 'boolean', 'fecha' => 'datetime'];

    public static function registrar($username, $exitoso)
    {
        self::create([
            'username' => $username,
            'ip' => request()->ip(),
            'exitoso' => $exitoso,
        ]);
    }
}