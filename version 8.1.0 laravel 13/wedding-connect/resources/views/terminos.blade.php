@extends('layouts.app')

@section('title', 'Términos y Condiciones - Wedding Connect')
@section('body-class', 'page-hero')

@section('content')

{{-- HERO --}}
<section class="hero-section" style="background: linear-gradient(135deg, rgba(30, 30, 30, 0.7) 0%, rgba(30, 30, 30, 0.4) 100%), url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
    <div class="container">
        <div class="hero-content" data-aos="fade-up">
            <span class="hero-subtitle">Wedding &amp; Event Planner</span>
            <h1 class="hero-title-fancy">Términos y Condiciones</h1>
            <p class="hero-subtitle-fancy">Las reglas que rigen nuestros servicios</p>
        </div>
    </div>
</section>

{{-- CONTENIDO --}}
<section class="about-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="section-header" data-aos="fade-up">
                    <span class="section-tag">Marco Legal</span>
                    <h2 class="section-title">Código Civil Federal</h2>
                    <p class="section-description">Última actualización: Enero 2026</p>
                </div>

                <div class="about-quote" data-aos="fade-up">
                    <p>Estos Términos y Condiciones se rigen por las disposiciones del <strong>Código Civil Federal</strong> y la <strong>Ley Federal de Protección al Consumidor</strong> de los Estados Unidos Mexicanos.</p>
                </div>

                <div class="mt-5" data-aos="fade-up">
                    <ul class="nav nav-tabs mb-4" role="tablist">
                        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#general" type="button"><i class="bi bi-file-earmark-text"></i> Generales</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#services" type="button"><i class="bi bi-calendar-check"></i> Servicios</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#payment" type="button"><i class="bi bi-credit-card"></i> Pagos</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#responsibility" type="button"><i class="bi bi-shield"></i> Responsabilidad</button></li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="general">
                            <h4 class="mb-3">1. Aceptación de los Términos</h4>
                            <p>Al acceder y utilizar los servicios de Wedding Connect, usted acepta estar sujeto a estos Términos y Condiciones, así como a todas las leyes y regulaciones aplicables en los Estados Unidos Mexicanos.</p>

                            <h5 class="mt-4">1.1 Capacidad Legal</h5>
                            <p>Para hacer uso de nuestros servicios, declaras que eres mayor de 18 años y que cuentas con la capacidad legal necesaria para contratar.</p>

                            <h5 class="mt-4">1.2 Modificaciones</h5>
                            <p>Nos reservamos el derecho de modificar estos términos en cualquier momento. Las modificaciones entrarán en vigor inmediatamente después de su publicación.</p>
                        </div>

                        <div class="tab-pane fade" id="services">
                            <h4 class="mb-3">2. Servicios Ofrecidos</h4>
                            <p>Wedding Connect ofrece servicios de planificación y coordinación de eventos:</p>
                            <ul>
                                <li>Planificación integral de bodas</li>
                                <li>Coordinación de eventos sociales (XV años, aniversarios, bautizos)</li>
                                <li>Eventos corporativos y empresariales</li>
                                <li>Asesoría en protocolo y etiqueta</li>
                            </ul>
                        </div>

                        <div class="tab-pane fade" id="payment">
                            <h4 class="mb-3">3. Pagos y Cancelaciones</h4>

                            <h5 class="mt-4">3.1 Precios</h5>
                            <p>Todos los precios están expresados en Pesos Mexicanos (MXN) e incluyen IVA cuando corresponda.</p>

                            <h5 class="mt-4">3.2 Anticipos</h5>
                            <p>Para reservar nuestros servicios se requiere un anticipo del 30% al 50% del total.</p>

                            <h5 class="mt-4">3.3 Política de Cancelación</h5>
                            <table class="table table-sm">
                                <thead><tr><th>Tiempo</th><th>Reembolso</th></tr></thead>
                                <tbody>
                                    <tr><td>Más de 90 días antes</td><td>80% del anticipo</td></tr>
                                    <tr><td>90 a 60 días antes</td><td>50% del anticipo</td></tr>
                                    <tr><td>60 a 30 días antes</td><td>25% del anticipo</td></tr>
                                    <tr><td>Menos de 30 días</td><td>No reembolsable</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane fade" id="responsibility">
                            <h4 class="mb-3">4. Limitación de Responsabilidad</h4>
                            <p>Wedding Connect actuará con la diligencia profesional debida. Sin embargo, no seremos responsables por:</p>
                            <ul>
                                <li>Fuerza mayor o caso fortuito</li>
                                <li>Incumplimiento de proveedores externos</li>
                                <li>Decisiones del cliente</li>
                                <li>Daños o pérdidas de objetos personales</li>
                            </ul>
                            <div class="alert alert-warning mt-3">
                                <i class="bi bi-exclamation-triangle"></i> Recomendamos contratar un seguro de eventos.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5" data-aos="fade-up">
                    <div class="section-header">
                        <span class="section-tag">Contacto</span>
                        <h3 class="section-title">Asuntos Legales</h3>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="about-quote h-100">
                                <h6>Domicilio Convencional</h6>
                                <p class="mb-2 small">Enrique C. Rebsamen 405<br>Bulevares 1a Sección<br>Aguascalientes, AGS. C.P. 20120</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="about-quote h-100">
                                <h6>Contacto Legal</h6>
                                <p class="mb-1 small"><i class="bi bi-envelope"></i> cristinagallo.planner@gmail.com</p>
                                <p class="mb-1 small"><i class="bi bi-telephone"></i> +52 449 769 8371</p>
                                <p class="mb-0 small">Respuesta: 24 a 48 horas hábiles</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-success mt-5" data-aos="fade-up">
                    <h5>Aceptación de Términos</h5>
                    <p class="mb-0">Al contratar nuestros servicios, manifiestas haber leído y aceptado todos los términos aquí expuestos.</p>
                </div>

                <p class="text-center mt-4" style="font-size: 0.75rem; color: var(--color-gray);">
                    <i class="bi bi-check2-circle"></i> Actualizado el 15 de enero de 2026
                </p>

            </div>
        </div>
    </div>
</section>

@endsection