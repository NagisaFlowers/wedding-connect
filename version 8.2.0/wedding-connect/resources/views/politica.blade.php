@extends('layouts.app')

@section('title', 'Política de Privacidad - Wedding Connect')
@section('body-class', 'page-hero')

@section('content')

{{-- HERO --}}
<section class="hero-section" style="background: linear-gradient(135deg, rgba(30, 30, 30, 0.7) 0%, rgba(30, 30, 30, 0.4) 100%), url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
    <div class="container">
        <div class="hero-content" data-aos="fade-up">
            <span class="hero-subtitle">Wedding &amp; Event Planner</span>
            <h1 class="hero-title-fancy">Política de Privacidad</h1>
            <p class="hero-subtitle-fancy">Cómo protegemos tu información</p>
        </div>
    </div>
</section>

{{-- CONTENIDO --}}
<section class="about-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="section-header" data-aos="fade-up">
                    <span class="section-tag">Cumplimiento LFPDPPP</span>
                    <h2 class="section-title">Marco Legal en México</h2>
                    <p class="section-description">Última actualización: Enero 2026</p>
                </div>

                <div class="about-quote" data-aos="fade-up">
                    <p>Esta Política de Privacidad se rige por la <strong>Ley Federal de Protección de Datos Personales en Posesión de los Particulares (LFPDPPP)</strong> de México.</p>
                </div>

                <div class="accordion mt-5" id="principlesAccordion" data-aos="fade-up">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrinciples">
                                <i class="bi bi-list-check me-2"></i> Principios de Protección de Datos
                            </button>
                        </h2>
                        <div id="collapsePrinciples" class="accordion-collapse collapse show" data-bs-parent="#principlesAccordion">
                            <div class="accordion-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Licitud</strong> — Tratamiento conforme a la ley</div>
                                    <div class="col-md-6 mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Consentimiento</strong> — Autorización informada y expresa</div>
                                    <div class="col-md-6 mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Información</strong> — Transparencia en el tratamiento</div>
                                    <div class="col-md-6 mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Calidad</strong> — Datos exactos y actualizados</div>
                                    <div class="col-md-6 mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Finalidad</strong> — Uso específico y legítimo</div>
                                    <div class="col-md-6 mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Proporcionalidad</strong> — Solo datos necesarios</div>
                                    <div class="col-md-6 mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Responsabilidad</strong> — Medidas de seguridad adecuadas</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5" data-aos="fade-up">
                    <h3 class="mb-4">Información Esencial</h3>

                    <ul class="nav nav-tabs mb-4" id="privacyTabs" role="tablist">
                        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#data" type="button"><i class="bi bi-database"></i> Datos Recopilados</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#rights" type="button"><i class="bi bi-shield-check"></i> Derechos ARCO</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#security" type="button"><i class="bi bi-lock"></i> Seguridad</button></li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="data">
                            <h5 class="mb-3">Datos Personales Recopilados</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="about-quote">
                                        <h6>Identificativos</h6>
                                        <ul class="small">
                                            <li>Nombre completo</li>
                                            <li>Dirección</li>
                                            <li>Teléfono / Email</li>
                                            <li>RFC</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="about-quote">
                                        <h6>Del Evento</h6>
                                        <ul class="small">
                                            <li>Fecha y lugar</li>
                                            <li>Número de invitados</li>
                                            <li>Presupuesto</li>
                                            <li>Preferencias</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="rights">
                            <h5 class="mb-3">Tus Derechos ARCO</h5>
                            <div class="row g-3">
                                <div class="col-md-3"><div class="about-quote text-center"><h6>A</h6><p class="small mb-0">Acceso</p></div></div>
                                <div class="col-md-3"><div class="about-quote text-center"><h6>R</h6><p class="small mb-0">Rectificación</p></div></div>
                                <div class="col-md-3"><div class="about-quote text-center"><h6>C</h6><p class="small mb-0">Cancelación</p></div></div>
                                <div class="col-md-3"><div class="about-quote text-center"><h6>O</h6><p class="small mb-0">Oposición</p></div></div>
                            </div>
                            <div class="alert alert-info mt-3">
                                <i class="bi bi-clock"></i> <strong>Plazo de respuesta:</strong> 20 días hábiles
                            </div>
                        </div>

                        <div class="tab-pane fade" id="security">
                            <h5 class="mb-3">Medidas de Seguridad</h5>
                            <div class="row">
                                <div class="col-md-4 mb-3"><div class="about-quote text-center"><i class="bi bi-lock" style="font-size: 2rem; color: var(--color-primary);"></i><h6 class="mt-2">Encriptación</h6><p class="small mb-0">SSL para transferencia</p></div></div>
                                <div class="col-md-4 mb-3"><div class="about-quote text-center"><i class="bi bi-shield" style="font-size: 2rem; color: var(--color-primary);"></i><h6 class="mt-2">Control de Acceso</h6><p class="small mb-0">Personal autorizado</p></div></div>
                                <div class="col-md-4 mb-3"><div class="about-quote text-center"><i class="bi bi-arrow-repeat" style="font-size: 2rem; color: var(--color-primary);"></i><h6 class="mt-2">Respaldos</h6><p class="small mb-0">Copias regulares</p></div></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5" data-aos="fade-up">
                    <div class="section-header">
                        <span class="section-tag">Contacto</span>
                        <h3 class="section-title">Ejercicio de Derechos</h3>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="about-quote h-100">
                                <h6>Nuestras Oficinas</h6>
                                <p class="mb-2 small">Enrique C. Rebsamen 405<br>Bulevares 1a Sección<br>Aguascalientes, AGS</p>
                                <p class="mb-1 small"><i class="bi bi-telephone"></i> +52 449 769 8371</p>
                                <p class="mb-0 small"><i class="bi bi-envelope"></i> cristinagallo.planner@gmail.com</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="about-quote h-100">
                                <h6>Autoridad Reguladora</h6>
                                <p class="mb-2 small"><strong>INAI</strong></p>
                                <p class="mb-2 small">Instituto Nacional de Transparencia</p>
                                <p class="mb-1 small"><i class="bi bi-telephone"></i> 800 835 4324</p>
                                <p class="mb-0 small"><a href="https://home.inai.org.mx/" target="_blank">home.inai.org.mx</a></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-success mt-5" data-aos="fade-up">
                    <h5>Consentimiento Informado</h5>
                    <p class="mb-0">Al utilizar nuestros servicios, aceptas el tratamiento de tus datos personales conforme a esta Política de Privacidad y la LFPDPPP.</p>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection