<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistroRequest;
use App\Mail\NuevoClienteMail;
use App\Models\Cliente;
use App\Models\TipoEvento;
use Illuminate\Support\Facades\Mail;

class RegistroController extends Controller
{
    public function index()
    {
        $tiposEvento = TipoEvento::where('activo', true)
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get()
            ->groupBy('categoria');

        return view('registro', compact('tiposEvento'));
    }

    public function store(RegistroRequest $request)
    {
        // Crear el cliente
        $cliente = Cliente::create($request->validated());

        // Cargar la relación del tipo de evento
        $cliente->load('tipoEvento');

        // Enviar correo de notificación a weddingconnect
        try {
            Mail::to('weddingconnectags@gmail.com')->send(new NuevoClienteMail($cliente));
        } catch (\Exception $e) {
            \Log::error('Error enviando correo de nuevo cliente: ' . $e->getMessage());
        }

        return redirect()
            ->route('registro')
            ->with('modal_success', '¡Registro exitoso! Te contactaremos pronto.');
    }
}