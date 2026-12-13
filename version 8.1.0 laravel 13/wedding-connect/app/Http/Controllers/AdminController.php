<?php

namespace App\Http\Controllers;

use App\Mail\CodigoRecuperacionMail;
use App\Models\Administrador;
use App\Models\AuditLog;
use App\Models\Cliente;
use App\Models\Cotizacion;
use App\Models\LoginAttempt;
use App\Models\RecuperacionPassword;
use App\Models\Respaldo;
use App\Models\TipoEvento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    /* ============================================================
       AUTENTICACIÓN
       ============================================================ */

    public function loginForm()
    {
        $adminEmails = [
            'cristinagallo.planner@gmail.com',
            'weddingconnectaguascalientes@gmail.com',
        ];

        if (Auth::check() && in_array(Auth::user()->email, $adminEmails)) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = Administrador::where('username', $request->username)
            ->where('activo', true)
            ->first();

        if (!$admin || !Hash::check($request->password, $admin->password_hash)) {
            LoginAttempt::registrar($request->username, false);
            return back()->withErrors(['login' => 'Usuario o contraseña incorrectos.'])
                ->onlyInput('username');
        }

        LoginAttempt::registrar($request->username, true);
        $admin->ultimo_acceso = now();
        $admin->save();
        Auth::login($admin);

        AuditLog::registrar('login', 'admin', $admin->id, 'Inicio de sesión');

        return redirect()->route('admin.dashboard');
    }

    /* ============================================================
       RECUPERACIÓN DE CONTRASEÑA
       ============================================================ */

    public function solicitarRecuperacion(Request $request)
    {
        $request->validate(['email_recuperacion' => 'required|email']);

        $admin = Administrador::where('email', $request->email_recuperacion)
            ->where('activo', true)->first();

        if (!$admin) {
            return back()->withErrors([
                'email_recuperacion' => 'El correo ingresado no está registrado como administrador.',
            ])->with('paso_recuperacion', 1);
        }

        $codigo = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        RecuperacionPassword::where('admin_id', $admin->id)->delete();
        RecuperacionPassword::create([
            'admin_id' => $admin->id,
            'codigo' => $codigo,
            'expiracion' => now()->addMinutes(10),
        ]);

        try {
            Mail::to($admin->email)->send(new CodigoRecuperacionMail($codigo, $admin->nombre_completo ?? $admin->username));
        } catch (\Exception $e) {
            \Log::error('Error enviando correo: ' . $e->getMessage());
        }

        session([
            'recuperacion_admin_id' => $admin->id,
            'paso_recuperacion' => 2,
        ]);

        return redirect()->route('admin.login.form')
            ->with('success', 'Código enviado a tu correo. Revisa tu bandeja de entrada.');
    }

    public function verificarCodigo(Request $request)
    {
        $request->validate(['codigo_verificacion' => 'required|digits:6']);

        $adminId = session('recuperacion_admin_id');

        if (!$adminId) {
            return redirect()->route('admin.login.form')
                ->withErrors(['login' => 'Sesión expirada. Vuelve a solicitar el código.'])
                ->with('paso_recuperacion', 1);
        }

        $rec = RecuperacionPassword::where('admin_id', $adminId)
            ->where('codigo', $request->codigo_verificacion)
            ->where('expiracion', '>=', now())
            ->first();

        if (!$rec) {
            return redirect()->route('admin.login.form')
                ->withErrors(['codigo_verificacion' => 'Código inválido o expirado.'])
                ->with('paso_recuperacion', 2);
        }

        session([
            'codigo_verificado_admin' => $adminId,
            'paso_recuperacion' => 3,
        ]);

        return redirect()->route('admin.login.form')
            ->with('success', 'Código verificado. Ingresa tu nueva contraseña.');
    }

    public function cambiarPassword(Request $request)
    {
        $request->validate([
            'nuevo_password' => 'required|min:4|confirmed',
        ]);

        $adminId = session('codigo_verificado_admin');

        if (!$adminId) {
            return redirect()->route('admin.login.form')
                ->withErrors(['login' => 'Debes verificar el código primero.'])
                ->with('paso_recuperacion', 1);
        }

        $admin = Administrador::find($adminId);
        if (!$admin) {
            return redirect()->route('admin.login.form')
                ->withErrors(['login' => 'Administrador no encontrado.'])
                ->with('paso_recuperacion', 1);
        }

        $admin->password_hash = Hash::make($request->nuevo_password);
        $admin->save();

        RecuperacionPassword::where('admin_id', $adminId)->delete();
        session()->forget([
            'recuperacion_admin_id',
            'codigo_verificado_admin',
            'paso_recuperacion',
        ]);

        return redirect()->route('admin.login.form')
            ->with('success', '✅ ¡Contraseña actualizada exitosamente! Ahora puedes iniciar sesión.');
    }

    /* ============================================================
       CAMBIO DE CONTRASEÑA DESDE EL PANEL
       ============================================================ */

    public function cambiarPasswordPanel(Request $request)
    {
        $request->validate([
            'password_actual' => 'required|string',
            'password_nuevo'  => 'required|string|min:4|confirmed',
        ], [
            'password_actual.required' => 'La contraseña actual es obligatoria.',
            'password_nuevo.required'  => 'La nueva contraseña es obligatoria.',
            'password_nuevo.min'       => 'La nueva contraseña debe tener al menos 4 caracteres.',
            'password_nuevo.confirmed' => 'Las contraseñas nuevas no coinciden.',
        ]);

        $admin = Auth::user();

        if (!Hash::check($request->password_actual, $admin->password_hash)) {
            return back()->withErrors(['password_actual' => 'La contraseña actual es incorrecta.']);
        }

        if (Hash::check($request->password_nuevo, $admin->password_hash)) {
            return back()->withErrors(['password_nuevo' => 'La nueva contraseña no puede ser igual a la actual.']);
        }

        $admin->password_hash = Hash::make($request->password_nuevo);
        $admin->save();

        AuditLog::registrar('cambio_password', 'admin', $admin->id, 'Contraseña cambiada');

        return back()->with('success', '¡Contraseña actualizada exitosamente!');
    }

    /* ============================================================
       DASHBOARD
       ============================================================ */

    public function dashboard()
    {
        $totalClientes = Cliente::count();
        $tiposEvento = TipoEvento::where('activo', true)->count();

        $proximoEvento = Cliente::where('fecha_evento', '>=', now()->toDateString())
            ->orderBy('fecha_evento', 'asc')->first();
        $ultimoEvento = Cliente::where('fecha_evento', '<', now()->toDateString())
            ->orderBy('fecha_evento', 'desc')->first();

        $clientesDashboard = Cliente::with('tipoEvento')
            ->orderBy('id', 'desc')->limit(10)->get();

        // Datos para gráficos
        $porTipo = Cliente::select('tipo_evento_id', DB::raw('count(*) as total'))
            ->with('tipoEvento')
            ->groupBy('tipo_evento_id')
            ->orderByDesc('total')
            ->limit(6)
            ->get()
            ->map(fn ($r) => [
                'label' => $r->tipoEvento->nombre ?? 'Sin tipo',
                'total' => $r->total,
            ]);

        $porMes = Cliente::select(
                DB::raw('YEAR(fecha_registro) as ano'),
                DB::raw('MONTH(fecha_registro) as mes'),
                DB::raw('count(*) as total')
            )
            ->where('fecha_registro', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('ano', 'mes')
            ->orderBy('ano')->orderBy('mes')
            ->get()
            ->map(fn ($r) => [
                'label' => \Carbon\Carbon::create($r->ano, $r->mes, 1)->format('M Y'),
                'total' => $r->total,
            ]);

        return view('admin.dashboard', compact(
            'totalClientes', 'tiposEvento', 'proximoEvento',
            'ultimoEvento', 'clientesDashboard', 'porTipo', 'porMes'
        ));
    }

    /* ============================================================
       CLIENTES
       ============================================================ */

    public function clientes()
    {
        $clientes = Cliente::with('tipoEvento')->orderBy('id', 'desc')->get();
        $tiposEvento = TipoEvento::where('activo', true)
            ->orderBy('categoria')->orderBy('nombre')->get();

        return view('admin.clientes', compact('clientes', 'tiposEvento'));
    }

    public function storeCliente(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|max:100',
            'telefono' => 'required|string|max:20',
            'fecha_evento' => 'required|date|after_or_equal:today',
            'tipo_evento_id' => 'required|exists:tipos_evento,id',
            'mensaje' => 'nullable|string',
        ], [
            'fecha_evento.after_or_equal' => 'La fecha del evento debe ser hoy o una fecha futura.',
        ]);

        $cliente = Cliente::create($request->only([
            'nombre', 'correo', 'telefono',
            'fecha_evento', 'tipo_evento_id', 'mensaje',
        ]));

        AuditLog::registrar('crear', 'cliente', $cliente->id, 'Cliente: ' . $cliente->nombre);

        return redirect()->route('admin.clientes')->with('success', 'Cliente agregado correctamente.');
    }

    public function updateCliente(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|max:100',
            'telefono' => 'required|string|max:20',
            'fecha_evento' => 'required|date',
            'tipo_evento_id' => 'required|exists:tipos_evento,id',
            'mensaje' => 'nullable|string',
        ]);

        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->only([
            'nombre', 'correo', 'telefono',
            'fecha_evento', 'tipo_evento_id', 'mensaje',
        ]));

        AuditLog::registrar('editar', 'cliente', $cliente->id, 'Cliente: ' . $cliente->nombre);

        return redirect()->route('admin.clientes')->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroyCliente($id)
    {
        $cliente = Cliente::findOrFail($id);
        $nombre = $cliente->nombre;
        $cliente->delete();

        AuditLog::registrar('eliminar', 'cliente', $id, 'Cliente eliminado: ' . $nombre);

        return redirect()->route('admin.clientes')->with('success', 'Cliente eliminado correctamente.');
    }

    /* ============================================================
       EXPORTAR CLIENTES
       ============================================================ */

    public function exportarClientesPDF()
    {
        $clientes = Cliente::with('tipoEvento')->orderBy('id', 'desc')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.pdf.clientes', compact('clientes'))
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);

        return $pdf->download('lista_clientes_' . date('Y-m-d_His') . '.pdf');
    }

    public function exportarClientesExcel()
    {
        $clientes = Cliente::with('tipoEvento')->orderBy('id', 'desc')->get();
        $filename = 'clientes_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($clientes) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['ID', 'Nombre', 'Correo', 'Teléfono', 'Tipo de Evento', 'Fecha del Evento', 'Mensaje', 'Fecha de Registro']);

            foreach ($clientes as $c) {
                fputcsv($file, [
                    $c->id, $c->nombre, $c->correo, $c->telefono,
                    $c->tipoEvento->nombre ?? '—',
                    $c->fecha_evento->format('d/m/Y'),
                    $c->mensaje ?? '',
                    $c->fecha_registro ? $c->fecha_registro->format('d/m/Y H:i') : '',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /* ============================================================
       EVENTOS
       ============================================================ */

    public function eventos(Request $request)
    {
        $hoy = now()->toDateString();
        $eventos = Cliente::with('tipoEvento')->orderBy('fecha_evento', 'asc')->get();

        $totalEventos = $eventos->count();
        $eventosFuturos = $eventos->where('fecha_evento', '>=', $hoy)->count();
        $eventosPasados = $eventos->where('fecha_evento', '<', $hoy)->count();
        $eventosHoy = $eventos->where('fecha_evento', $hoy)->count();

        $mes = (int) $request->get('mes', now()->month);
        $ano = (int) $request->get('ano', now()->year);
        if ($mes < 1) { $mes = 12; $ano--; }
        if ($mes > 12) { $mes = 1; $ano++; }

        return view('admin.eventos', compact(
            'eventos', 'totalEventos', 'eventosFuturos',
            'eventosPasados', 'eventosHoy', 'mes', 'ano'
        ));
    }

    /* ============================================================
       REPORTES
       ============================================================ */

    public function reportes()
    {
        $totalClientes = Cliente::count();

        $reportesStats = Cliente::select('tipo_evento_id', DB::raw('count(*) as cantidad'))
            ->with('tipoEvento')
            ->groupBy('tipo_evento_id')
            ->orderByDesc('cantidad')
            ->get()
            ->map(fn ($r) => [
                'nombre'     => $r->tipoEvento->nombre ?? 'Sin tipo',
                'cantidad'   => $r->cantidad,
                'porcentaje' => $totalClientes > 0 ? ($r->cantidad / $totalClientes) * 100 : 0,
            ]);

        $proximosEventos = Cliente::with('tipoEvento')
            ->where('fecha_evento', '>=', now()->toDateString())
            ->orderBy('fecha_evento')->limit(5)->get();

        $ultimosClientes = Cliente::with('tipoEvento')
            ->orderBy('id', 'desc')->limit(5)->get();

        // Datos para gráfico por mes
        $porMes = Cliente::select(
                DB::raw('YEAR(fecha_registro) as ano'),
                DB::raw('MONTH(fecha_registro) as mes'),
                DB::raw('count(*) as total')
            )
            ->where('fecha_registro', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('ano', 'mes')
            ->orderBy('ano')->orderBy('mes')
            ->get()
            ->map(fn ($r) => [
                'label' => \Carbon\Carbon::create($r->ano, $r->mes, 1)->format('M Y'),
                'total' => $r->total,
            ]);

        // Datos extra para reportes mejorados
        $totalCotizaciones = \App\Models\Cotizacion::count();
        $ingresosProyectados = \App\Models\Cotizacion::where('estado', 'aceptada')->sum('total');
        $tasaConversion = $totalClientes > 0
            ? ($totalCotizaciones / $totalClientes) * 100
            : 0;

        return view('admin.reportes', compact(
            'totalClientes', 'reportesStats',
            'proximosEventos', 'ultimosClientes',
            'porMes', 'totalCotizaciones',
            'ingresosProyectados', 'tasaConversion'
        ));
    }

    /* ============================================================
       COTIZACIONES
       ============================================================ */

    public function cotizaciones()
    {
        $cotizaciones = Cotizacion::with('cliente')->orderBy('id', 'desc')->get();
        $clientes = Cliente::orderBy('nombre')->get();

        return view('admin.cotizaciones.index', compact('cotizaciones', 'clientes'));
    }

    public function crearCotizacion()
    {
        $clientes = Cliente::orderBy('nombre')->get();
        return view('admin.cotizaciones.crear', compact('clientes'));
    }

    public function storeCotizacion(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'servicios' => 'required|string',
            'subtotal' => 'required|numeric|min:0',
            'anticipo' => 'nullable|numeric|min:0',
            'notas' => 'nullable|string',
            'fecha_validez' => 'nullable|date',
            'estado' => 'required|in:borrador,enviada,aceptada',
        ]);

        $servicios = json_decode($request->servicios, true) ?: [];
        $subtotal = (float) $request->subtotal;
        $anticipo = (float) ($request->anticipo ?? 0);
        $total = $subtotal;

        $ultimo = Cotizacion::orderBy('id', 'desc')->first();
        $numero = $ultimo ? $ultimo->id + 1 : 1;
        $folio = 'CG-' . date('Y') . '-' . str_pad($numero, 4, '0', STR_PAD_LEFT);

        $cotizacion = Cotizacion::create([
            'cliente_id' => $request->cliente_id,
            'folio' => $folio,
            'subtotal' => $subtotal,
            'descuento' => 0,
            'iva' => 0,
            'total' => $total,
            'anticipo' => $anticipo,
            'notas' => $request->notas,
            'servicios' => $servicios,
            'estado' => $request->estado,
            'fecha_validez' => $request->fecha_validez,
        ]);

        AuditLog::registrar('crear', 'cotizacion', $cotizacion->id, 'Folio: ' . $folio);

        return redirect()->route('admin.cotizaciones')
            ->with('success', 'Cotización ' . $folio . ' creada correctamente.');
    }

    public function verCotizacion($id)
    {
        $cotizacion = Cotizacion::with('cliente.tipoEvento')->findOrFail($id);
        return view('admin.cotizaciones.ver', compact('cotizacion'));
    }

    public function pdfCotizacion($id)
    {
        $cotizacion = Cotizacion::with('cliente.tipoEvento')->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.cotizaciones.pdf', compact('cotizacion'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);

        return $pdf->download('cotizacion_' . $cotizacion->folio . '.pdf');
    }

    public function destroyCotizacion($id)
    {
        $cot = Cotizacion::findOrFail($id);
        $folio = $cot->folio;
        $cot->delete();

        AuditLog::registrar('eliminar', 'cotizacion', $id, 'Folio: ' . $folio);

        return redirect()->route('admin.cotizaciones')
            ->with('success', 'Cotización eliminada.');
    }

    /* ============================================================
       RESPALDOS
       ============================================================ */

    public function backupDatabase()
    {
        $dbName   = config('database.connections.mysql.database');
        $filename = 'backup_' . $dbName . '_' . date('Y-m-d_His') . '.sql';

        try {
            $tables = DB::select('SHOW TABLES');
            $output = "-- ===========================================\n";
            $output .= "-- Respaldo de Base de Datos: {$dbName}\n";
            $output .= "-- Fecha: " . date('Y-m-d H:i:s') . "\n";
            $output .= "-- Generado por: " . (Auth::user()->nombre_completo ?? Auth::user()->username) . "\n";
            $output .= "-- ===========================================\n\n";

            foreach ($tables as $table) {
                $tableName = array_values((array) $table)[0];
                $output .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $create = DB::select("SHOW CREATE TABLE `{$tableName}`");
                $output .= array_values((array) $create[0])[1] . ";\n\n";

                $rows = DB::table($tableName)->get();
                if ($rows->count() > 0) {
                    $columns = array_keys((array) $rows->first());
                    $columnsList = "`" . implode("`, `", $columns) . "`";

                    foreach ($rows as $row) {
                        $values = array_map(function ($value) {
                            if ($value === null) return 'NULL';
                            return DB::getPdo()->quote($value);
                        }, (array) $row);

                        $output .= "INSERT INTO `{$tableName}` ({$columnsList}) VALUES (" . implode(", ", $values) . ");\n";
                    }
                    $output .= "\n";
                }
            }

            $output .= "-- ===========================================\n";
            $output .= "-- Respaldo completado: " . date('Y-m-d H:i:s') . "\n";
            $output .= "-- Total de tablas: " . count($tables) . "\n";
            $output .= "-- ===========================================\n";

            $tamano = strlen($output);

            Respaldo::create([
                'admin_id'       => Auth::id(),
                'nombre_archivo' => $filename,
                'tamano'         => $tamano,
            ]);

            AuditLog::registrar('respaldo', 'sistema', null, 'Respaldo: ' . $filename);

            return response($output)
                ->header('Content-Type', 'application/sql')
                ->header('Content-Disposition', "attachment; filename=\"{$filename}\"")
                ->header('Content-Length', $tamano);

        } catch (\Exception $e) {
            return back()->with('error', 'Error al generar respaldo: ' . $e->getMessage());
        }
    }

    public function verRespaldos()
    {
        $respaldos = Respaldo::with('admin')->orderBy('fecha_respaldo', 'desc')->limit(50)->get();

        $stats = [
            'total'       => Respaldo::count(),
            'total_size'  => Respaldo::sum('tamano') ?? 0,
            'ultimo'      => Respaldo::max('fecha_respaldo'),
            'dias'        => Respaldo::selectRaw('COUNT(DISTINCT DATE(fecha_respaldo)) as dias')->value('dias') ?? 0,
        ];

        return view('admin.respaldos', compact('respaldos', 'stats'));
    }

    /* ============================================================
       AUDIT LOG
       ============================================================ */

    public function audit()
    {
        $logs = AuditLog::with('admin')->orderBy('fecha', 'desc')->limit(100)->get();
        return view('admin.audit', compact('logs'));
    }

    /* ============================================================
       LOGIN ATTEMPTS
       ============================================================ */

    public function loginAttempts()
    {
        $attempts = LoginAttempt::orderBy('fecha', 'desc')->limit(200)->get();
        return view('admin.login-attempts', compact('attempts'));
    }

    /* ============================================================
       LOGOUT
       ============================================================ */

    public function logout(Request $request)
    {
        AuditLog::registrar('logout', 'admin', Auth::id(), 'Cierre de sesión');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login.form');
    }
}