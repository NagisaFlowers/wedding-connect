<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Wedding Connect')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Parisienne&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="@yield('body-class')">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg" id="mainNav">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="{{ route('index') }}">
                <span class="brand-icon">✦</span>
                <span class="brand-text">Cristina Gallo</span>
                <span class="brand-tagline">Planner</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('index') ? 'active' : '' }}" href="{{ route('index') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('nosotros') ? 'active' : '' }}" href="{{ route('nosotros') }}">Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('galeria') ? 'active' : '' }}" href="{{ route('galeria') }}">Galería</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-nav {{ request()->routeIs('registro') ? 'active' : '' }}" href="{{ route('registro') }}">Registro</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="footer">
        <div class="container">
            <div class="row g-4">

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <h4 class="footer-logo"><span class="brand-icon">✦</span> Cristina Gallo</h4>
                    <p class="footer-description">
                        Transformamos cada evento en una experiencia única y memorable.
                        Profesionalismo, creatividad y pasión en cada detalle.
                    </p>
                    <div class="footer-social">
                        <a href="https://www.facebook.com/PlannerCristinaGallo/" target="_blank" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="https://www.instagram.com/cristinagallo_planner/" target="_blank" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.linkedin.com/in/mar%C3%ADa-cristina-gallo-medina-020328191/" target="_blank" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <a href="https://api.whatsapp.com/send/?phone=524497698371" target="_blank" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <h5 class="footer-subtitle">Ubicación</h5>
                    <div class="map-container">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3732.506789624638!2d-102.29893768457715!3d21.88253258554442!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8429ee6d8c8b1c8d%3A0x8c7b8c8c8c8c8c8c!2sEnrique%20C%20Rebsamen%20405%2C%20Bulevares%201a%20Secci%C3%B3n%2C%2020120%20Aguascalientes%2C%20Ags.!5e0!3m2!1ses!2smx!4v1620000000000!5m2!1ses!2smx"
                            width="100%"
                            height="200"
                            allowfullscreen=""
                            loading="lazy">
                        </iframe>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <h5 class="footer-subtitle">Contacto</h5>
                    <ul class="footer-contact">
                        <li>
                            <i class="bi bi-telephone"></i>
                            <a href="tel:+524497698371">+52 449 769 8371</a>
                        </li>
                        <li>
                            <i class="bi bi-envelope"></i>
                            <a href="mailto:cristinagallo.planner@gmail.com">cristinagallo.planner@gmail.com</a>
                        </li>
                        <li>
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>Enrique C Rebsamen 405, Bulevares, Aguascalientes</span>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="copyright">
                            &copy; {{ date('Y') }} Cristina Gallo Planner. Todos los derechos reservados.
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="{{ route('politica') }}" class="footer-link">Política de Privacidad</a>
                        <span class="separator">|</span>
                        <a href="{{ route('terminos') }}" class="footer-link">Términos y Condiciones</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <button class="back-to-top" id="backToTop" aria-label="Volver arriba">
        <i class="bi bi-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    @stack('scripts')
</body>
</html>