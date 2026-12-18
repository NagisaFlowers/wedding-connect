<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\AdminController;

/* ============================================
   REDIRIGIR LA RAÍZ A /index
   ============================================ */
Route::get('/', fn () => view('index'))->name('home');

/* ============================================
   RUTAS PÚBLICAS
   ============================================ */
Route::get('/index', fn () => view('index'))->name('index');
Route::get('/nosotros', fn () => view('nosotros'))->name('nosotros');
Route::get('/galeria', fn () => view('galeria'))->name('galeria');
Route::get('/politica', fn () => view('politica'))->name('politica');
Route::get('/terminos', fn () => view('terminos'))->name('terminos');

Route::get('/registro', [RegistroController::class, 'index'])->name('registro');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');

/* ============================================
   RUTAS SECRETAS DE ADMIN (/panel-yuno)
   ============================================ */

// Login (público pero oculto)
Route::get('/panel-yuno', [AdminController::class, 'loginForm'])->name('admin.login.form');
Route::post('/panel-yuno', [AdminController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login');

// Recuperación de contraseña (público con throttle)
Route::post('/panel-yuno/recuperar', [AdminController::class, 'solicitarRecuperacion'])
    ->middleware('throttle:3,1')
    ->name('admin.recuperar');
Route::post('/panel-yuno/verificar-codigo', [AdminController::class, 'verificarCodigo'])
    ->name('admin.verificar.codigo');
Route::post('/panel-yuno/cambiar-password', [AdminController::class, 'cambiarPassword'])
    ->name('admin.cambiar.password');

/* ============================================
   PANEL PROTEGIDO (requiere middleware admin)
   ============================================ */
Route::middleware(['admin'])->group(function () {

    /* ---------- Audit Logs ---------- */
    Route::get('/panel-yuno/audit', [AdminController::class, 'audit'])->name('admin.audit');

    /* ---------- Intentos de login ---------- */
    Route::get('/panel-yuno/login-attempts', [AdminController::class, 'loginAttempts'])->name('admin.login.attempts');

    /* ---------- Vistas principales ---------- */
    Route::get('/panel-yuno/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/panel-yuno/clientes', [AdminController::class, 'clientes'])->name('admin.clientes');
    Route::get('/panel-yuno/eventos', [AdminController::class, 'eventos'])->name('admin.eventos');
    Route::get('/panel-yuno/reportes', [AdminController::class, 'reportes'])->name('admin.reportes');

    /* ---------- Logout ---------- */
    Route::post('/panel-yuno/logout', [AdminController::class, 'logout'])->name('logout');

    /* ---------- CRUD de clientes ---------- */
    Route::post('/panel-yuno/clientes', [AdminController::class, 'storeCliente'])->name('admin.clientes.store');
    Route::put('/panel-yuno/clientes/{id}', [AdminController::class, 'updateCliente'])->name('admin.clientes.update');
    Route::delete('/panel-yuno/clientes/{id}', [AdminController::class, 'destroyCliente'])->name('admin.clientes.destroy');

    /* ---------- Exportar clientes ---------- */
    Route::get('/panel-yuno/clientes/pdf', [AdminController::class, 'exportarClientesPDF'])->name('admin.clientes.pdf');
    Route::get('/panel-yuno/clientes/excel', [AdminController::class, 'exportarClientesExcel'])->name('admin.clientes.excel');

    /* ---------- Cambio de contraseña desde el panel ---------- */
    Route::post('/panel-yuno/cambiar-password-panel', [AdminController::class, 'cambiarPasswordPanel'])
        ->name('admin.cambiar.password.panel');

    /* ---------- Respaldo de BD ---------- */
    Route::get('/panel-yuno/backup', [AdminController::class, 'backupDatabase'])->name('admin.backup');
    Route::get('/panel-yuno/respaldos', [AdminController::class, 'verRespaldos'])->name('admin.respaldos');

    /* ---------- COTIZACIONES ---------- */
    Route::get('/panel-yuno/cotizaciones', [AdminController::class, 'cotizaciones'])->name('admin.cotizaciones');
    Route::get('/panel-yuno/cotizaciones/crear', [AdminController::class, 'crearCotizacion'])->name('admin.cotizaciones.crear');
    Route::post('/panel-yuno/cotizaciones', [AdminController::class, 'storeCotizacion'])->name('admin.cotizaciones.store');
    Route::get('/panel-yuno/cotizaciones/{id}', [AdminController::class, 'verCotizacion'])->name('admin.cotizaciones.ver');
    Route::get('/panel-yuno/cotizaciones/{id}/pdf', [AdminController::class, 'pdfCotizacion'])->name('admin.cotizaciones.pdf');
    Route::delete('/panel-yuno/cotizaciones/{id}', [AdminController::class, 'destroyCotizacion'])->name('admin.cotizaciones.destroy');
});