@extends('layouts.app')

@section('title', 'Registro - Cristina Gallo Wedding Planner')
@section('body-class', 'page-hero')

@section('content')

{{-- ================= HERO ================= --}}
<section class="hero-section" style="background-image: url('{{ asset('assets/images/registro.jpeg') }}');">
    <div class="container">
        <div class="hero-content" data-aos="fade-up">
            <span class="hero-subtitle">Wedding &amp; Event Planner</span>
            <h1 class="hero-title-fancy">Solicita tu Cotización</h1>
            <p class="hero-subtitle-fancy">Comienza a planear tu evento especial con nosotros</p>
            <div class="hero-buttons">
                <a href="#registro-form" class="btn-primary">Completar Formulario</a>
            </div>
        </div>
    </div>
</section>

{{-- ================= FORMULARIO ================= --}}
<section id="registro-form" class="about-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="section-header" data-aos="fade-up">
                    <span class="section-tag">Solicitud</span>
                    <h2 class="section-title">Formulario de Contacto</h2>
                    <p class="section-description">Completa tus datos y te contactaremos a la brevedad</p>
                </div>

                <div class="form-container" data-aos="fade-up" style="padding: 3rem;">
                    <form method="POST" action="{{ route('registro.store') }}" id="registrationForm">
                        @csrf

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label"><i class="bi bi-person-fill"></i> Nombre completo *</label>
                                <div style="position: relative;">
                                    <i class="bi bi-person" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--color-gray); z-index: 1;"></i>
                                    <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                                        id="nombre" name="nombre" value="{{ old('nombre') }}"
                                        required placeholder="Ana García López" maxlength="40"
                                        style="padding-left: 45px; height: 55px;">
                                </div>
                                @error('nombre')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="correo" class="form-label"><i class="bi bi-envelope-fill"></i> Correo electrónico *</label>
                                <div style="position: relative;">
                                    <i class="bi bi-envelope" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--color-gray); z-index: 1;"></i>
                                    <input type="email" class="form-control @error('correo') is-invalid @enderror"
                                        id="correo" name="correo" value="{{ old('correo') }}"
                                        required placeholder="ana@email.com" maxlength="60"
                                        style="padding-left: 45px; height: 55px;">
                                </div>
                                @error('correo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="telefono" class="form-label"><i class="bi bi-telephone-fill"></i> Teléfono *</label>
                                <div style="position: relative;">
                                    <i class="bi bi-telephone" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--color-gray); z-index: 1;"></i>
                                    <input type="tel" class="form-control @error('telefono') is-invalid @enderror"
                                        id="telefono" name="telefono" value="{{ old('telefono') }}"
                                        required placeholder="449 123 4567"
                                        style="padding-left: 45px; height: 55px;">
                                </div>
                                @error('telefono')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="fecha_evento" class="form-label"><i class="bi bi-calendar-heart-fill"></i> Fecha del evento *</label>
                                <div style="position: relative;">
                                    <i class="bi bi-calendar" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--color-gray); z-index: 1;"></i>
                                    <input type="date" class="form-control @error('fecha_evento') is-invalid @enderror"
                                        id="fecha_evento" name="fecha_evento" value="{{ old('fecha_evento') }}"
                                        min="{{ date('Y-m-d') }}" required
                                        style="padding-left: 45px; height: 55px;">
                                </div>
                                @error('fecha_evento')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-12">
                                <label for="tipo_evento_id" class="form-label"><i class="bi bi-stars"></i> Tipo de evento *</label>
                                <div style="position: relative;">
                                    <i class="bi bi-tag" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--color-gray); z-index: 1;"></i>
                                    <select class="form-select @error('tipo_evento_id') is-invalid @enderror"
                                            id="tipo_evento_id" name="tipo_evento_id" required
                                            style="padding-left: 45px; height: 55px;">
                                        <option value="">Seleccionar tipo...</option>
                                        @php
                                            $labelsCategorias = [
                                                'bodas' => '🎭 Bodas',
                                                'xv_anos' => '👸 XV Años',
                                                'baby_shower' => '🎀 Baby Shower',
                                                'empresariales' => '🏢 Eventos Empresariales',
                                                'gubernamentales' => '🏛️ Eventos Gubernamentales',
                                                'anuales' => '📅 Eventos del Año',
                                                'otros' => '🎪 Otros Eventos',
                                            ];
                                        @endphp
                                        @foreach ($tiposEvento as $categoria => $tipos)
                                            @if ($tipos->isNotEmpty())
                                                <optgroup label="{{ $labelsCategorias[$categoria] ?? ucfirst($categoria) }}">
                                                    @foreach ($tipos as $tipo)
                                                        <option value="{{ $tipo->id }}" {{ old('tipo_evento_id') == $tipo->id ? 'selected' : '' }}>
                                                            {{ $tipo->nombre }}
                                                        </option>
                                                    @endforeach
                                                </optgroup>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                @error('tipo_evento_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label for="mensaje" class="form-label"><i class="bi bi-chat-text-fill"></i> Mensaje adicional</label>
                                <div style="position: relative;">
                                    <i class="bi bi-chat" style="position: absolute; left: 15px; top: 15px; color: var(--color-gray); z-index: 1;"></i>
                                    <textarea class="form-control @error('mensaje') is-invalid @enderror"
                                            id="mensaje" name="mensaje" rows="5"
                                            placeholder="Cuéntanos más sobre tus ideas, presupuesto aproximado, ubicación preferida..."
                                            style="padding-left: 45px;">{{ old('mensaje') }}</textarea>
                                </div>
                                <div class="form-text" style="font-size: 0.75rem; color: var(--color-gray); margin-top: 0.5rem;">
                                    <i class="bi bi-info-circle" style="color: var(--color-primary);"></i>
                                    Todos los campos marcados con * son obligatorios
                                </div>
                                @error('mensaje')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="text-center mt-5">
                            <button type="submit" class="btn-primary" style="padding: 1.1rem 3rem; background: var(--color-primary); color: #fff; border: none; letter-spacing: 4px; text-transform: uppercase; font-size: 0.75rem; font-weight: 500; cursor: pointer;">
                                Enviar Solicitud
                            </button>
                            <button type="reset" class="btn-elegant-outline">
                                Limpiar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= PROCESO ================= --}}
<section class="services-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Proceso</span>
            <h2 class="section-title">¿Qué pasa después?</h2>
            <p class="section-description">Nuestro proceso después de recibir tu solicitud</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card h-100">
                    <div class="service-icon"><i class="bi bi-telephone-outbound"></i></div>
                    <h3 class="service-title">Contacto Inmediato</h3>
                    <p class="service-description">Te contactaremos en menos de 24 horas para confirmar los detalles de tu evento.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card h-100">
                    <div class="service-icon"><i class="bi bi-calendar-check"></i></div>
                    <h3 class="service-title">Reunión Personalizada</h3>
                    <p class="service-description">Agendaremos una cita para conocer tus expectativas y crear un plan a tu medida.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="service-card h-100">
                    <div class="service-icon"><i class="bi bi-file-earmark-text"></i></div>
                    <h3 class="service-title">Propuesta Detallada</h3>
                    <p class="service-description">Recibirás una cotización completa con todos los servicios y costos detallados.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= MODAL DE ÉXITO ================= --}}
@if (session('modal_success'))
<div class="modal fade" id="modalExito" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 0; box-shadow: 0 30px 80px rgba(0,0,0,0.25);">
            <div class="modal-body text-center" style="padding: 3rem 2.5rem;">

                <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: #f2f9f4; border: 2px solid #198754; border-radius: 50%; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.5s ease;">
                    <i class="bi bi-check-lg" style="font-size: 2.5rem; color: #198754;"></i>
                </div>

                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 400; margin: 0 0 0.75rem; color: #1a1a1a; letter-spacing: 1px;">
                    ¡Registro exitoso!
                </h3>

                <p style="font-size: 0.9rem; color: #666; line-height: 1.6; margin-bottom: 0.5rem;">
                    Tu solicitud ha sido recibida correctamente.
                </p>
                <p style="font-size: 0.9rem; color: #666; line-height: 1.6; margin-bottom: 2rem;">
                    Nos pondremos en contacto contigo en menos de 24 horas.
                </p>

                <div style="border-top: 1px solid #f0f0f0; padding-top: 1.5rem;">
                    <button type="button" class="btn" data-bs-dismiss="modal"
                            style="background: #1a1a1a; color: #fff; padding: 0.9rem 2.5rem; font-size: 0.7rem; letter-spacing: 3px; text-transform: uppercase; border: none; transition: all 0.3s ease; font-weight: 500;"
                            onmouseover="this.style.background='#c9a96e'"
                            onmouseout="this.style.background='#1a1a1a'">
                        Entendido
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ================= MODAL DE ERRORES ================= --}}
@if ($errors->any())
<div class="modal fade" id="modalError" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 0; box-shadow: 0 30px 80px rgba(0,0,0,0.25);">
            <div class="modal-body text-center" style="padding: 3rem 2.5rem;">

                <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: #fef5f5; border: 2px solid #dc3545; border-radius: 50%; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.5s ease;">
                    <i class="bi bi-exclamation-triangle" style="font-size: 2.2rem; color: #dc3545;"></i>
                </div>

                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 400; margin: 0 0 0.75rem; color: #1a1a1a; letter-spacing: 1px;">
                    Revisa los datos
                </h3>

                <p style="font-size: 0.85rem; color: #666; line-height: 1.6; margin-bottom: 1.5rem;">
                    Encontramos algunos problemas con tu información:
                </p>

                <div style="background: #fef5f5; padding: 1rem 1.5rem; margin-bottom: 2rem; text-align: left; max-height: 200px; overflow-y: auto;">
                    <ul style="margin: 0; padding-left: 1.2rem; font-size: 0.8rem; color: #842029; line-height: 1.8;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

                <div style="border-top: 1px solid #f0f0f0; padding-top: 1.5rem;">
                    <button type="button" class="btn" data-bs-dismiss="modal"
                            style="background: #1a1a1a; color: #fff; padding: 0.9rem 2.5rem; font-size: 0.7rem; letter-spacing: 3px; text-transform: uppercase; border: none; transition: all 0.3s ease; font-weight: 500;"
                            onmouseover="this.style.background='#c9a96e'"
                            onmouseout="this.style.background='#1a1a1a'">
                        Corregir
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

{{-- ================= ESTILOS Y SCRIPTS ================= --}}
@push('styles')
<style>
    @keyframes scaleIn {
        from { transform: scale(0.3); opacity: 0; }
        to   { transform: scale(1); opacity: 1; }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if (session('modal_success'))
            var modalExito = new bootstrap.Modal(document.getElementById('modalExito'));
            modalExito.show();
        @elseif ($errors->any())
            var modalError = new bootstrap.Modal(document.getElementById('modalError'));
            modalError.show();
        @endif
    });
</script>
@endpush