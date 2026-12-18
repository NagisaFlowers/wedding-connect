@extends('admin.layouts.adminApp')

@section('title', 'Intentos de login · Sistema de gestión Yuno 8.2.0')

@section('content')

<div class="table-container">
    <div class="table-header">
        <div>
            <h4>Intentos de login</h4>
            <small>Últimos 200 intentos</small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-admin">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Usuario</th>
                    <th>IP</th>
                    <th>Resultado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attempts as $a)
                    <tr>
                        <td>{{ $a->fecha->format('d/m/Y H:i:s') }}</td>
                        <td><strong>{{ $a->username }}</strong></td>
                        <td><small>{{ $a->ip }}</small></td>
                        <td>
                            @if($a->exitoso)
                                <span class="badge badge-success">✅ Éxito</span>
                            @else
                                <span class="badge badge-danger">❌ Fallo</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection