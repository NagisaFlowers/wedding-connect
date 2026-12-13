<?php

namespace App\Http\Middleware;

use App\Models\Administrador;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Si no está autenticado → al login
        if (!Auth::check()) {
            return redirect()->route('admin.login.form');
        }

        // 2. Verificar que el usuario sea un administrador activo en la BD
        $esAdmin = Administrador::where('id', Auth::id())
            ->where('activo', true)
            ->exists();

        if (!$esAdmin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login.form')
                ->withErrors(['login' => 'Tu cuenta no tiene permisos de administrador.']);
        }

        return $next($request);
    }
}