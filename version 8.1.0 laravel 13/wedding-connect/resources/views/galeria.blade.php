@extends('layouts.app')

@section('title', 'Galería - Cristina Gallo Wedding Planner')
@section('body-class', 'page-hero')

@section('content')

{{-- HERO --}}
<section class="hero-section" style="background-image: url('{{ asset('assets/images/galeria.jpg') }}');">
    <div class="container">
        <div class="hero-content" data-aos="fade-up">
            <span class="hero-subtitle">Wedding &amp; Event Planner</span>
            <h1 class="hero-title-fancy">Nuestra Galería</h1>
            <p class="hero-subtitle-fancy">Capturamos la magia de cada evento</p>
            <div class="hero-buttons">
                <a href="#galeria" class="btn-primary">Ver galería</a>
            </div>
        </div>
    </div>
</section>

{{-- GALERÍA --}}
<section id="galeria" class="gallery-section">
    <div class="container-fluid px-0">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Nuestro trabajo</span>
            <h2 class="section-title">Galería de Eventos</h2>
            <p class="section-description">Explora algunos de los momentos mágicos que hemos creado para nuestros clientes.</p>
        </div>

        {{-- FILTROS --}}
        <div class="gallery-filters" data-aos="fade-up">
            <button class="filter-btn active" data-filter="all">Todos</button>
            <button class="filter-btn" data-filter="bodas">Bodas</button>
            <button class="filter-btn" data-filter="xv">XV Años</button>
            <button class="filter-btn" data-filter="baby">Baby Shower</button>
            <button class="filter-btn" data-filter="bautizo">Bautizo</button>
            <button class="filter-btn" data-filter="empresarial">Empresarial</button>
            <button class="filter-btn" data-filter="personalizado">Personalizados</button>
        </div>

        {{-- GRID --}}
        <div class="gallery-grid" id="gallery-grid">

            {{-- BODAS --}}
            <div class="gallery-item" data-category="bodas" data-aos="fade-up">
                <img src="{{ asset('assets/images/bodas/01.jpg') }}" alt="Boda Claudia y Carlos" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Boda Claudia &amp; Carlos</h3>
                            <p>Gran Reserva Sabinos Residencial</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/bodas/01.jpg') }}" data-title="Boda Claudia & Carlos" data-desc="Gran Reserva Sabinos Residencial"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-category="bodas" data-aos="fade-up" data-aos-delay="100">
                <img src="{{ asset('assets/images/bodas/02.jpg') }}" alt="Boda Carolina y Miguel" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Boda Carolina &amp; Miguel</h3>
                            <p>Rancho El Cristo</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/bodas/02.jpg') }}" data-title="Boda Carolina & Miguel" data-desc="Rancho El Cristo"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-category="bodas" data-aos="fade-up" data-aos-delay="200">
                <img src="{{ asset('assets/images/bodas/03.jpg') }}" alt="Boda María y José" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Boda María &amp; José</h3>
                            <p>Jardín Real</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/bodas/03.jpg') }}" data-title="Boda María & José" data-desc="Jardín Real"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            {{-- XV --}}
            <div class="gallery-item" data-category="xv" data-aos="fade-up">
                <img src="{{ asset('assets/images/xv/08.jpg') }}" alt="XV Años Valeria" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>XV Años - Valeria</h3>
                            <p>Quinta Real</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/xv/08.jpg') }}" data-title="XV Años - Valeria" data-desc="Quinta Real"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-category="xv" data-aos="fade-up" data-aos-delay="100">
                <img src="{{ asset('assets/images/xv/09.jpg') }}" alt="XV Años Daniela" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>XV Años - Daniela</h3>
                            <p>Salón Versalles</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/xv/09.jpg') }}" data-title="XV Años - Daniela" data-desc="Salón Versalles"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-category="xv" data-aos="fade-up" data-aos-delay="200">
                <img src="{{ asset('assets/images/xv/10.jpg') }}" alt="XV Años Sofía" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>XV Años - Sofía</h3>
                            <p>Hacienda San Gabriel</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/xv/10.jpg') }}" data-title="XV Años - Sofía" data-desc="Hacienda San Gabriel"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            {{-- BABY SHOWER --}}
            <div class="gallery-item" data-category="baby" data-aos="fade-up">
                <img src="{{ asset('assets/images/baby/04.jpg') }}" alt="Baby Shower Juan Pablo" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Baby Shower - Juan Pablo</h3>
                            <p>Salón Versalles</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/baby/04.jpg') }}" data-title="Baby Shower - Juan Pablo" data-desc="Salón Versalles"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-category="baby" data-aos="fade-up" data-aos-delay="100">
                <img src="{{ asset('assets/images/baby/05.jpg') }}" alt="Baby Shower Valentina" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Baby Shower - Valentina</h3>
                            <p>Jardín Real</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/baby/05.jpg') }}" data-title="Baby Shower - Valentina" data-desc="Jardín Real"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-category="baby" data-aos="fade-up" data-aos-delay="200">
                <img src="{{ asset('assets/images/baby/06.jpg') }}" alt="Baby Shower Miranda" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Baby Shower - Miranda</h3>
                            <p>Quinta Real</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/baby/06.jpg') }}" data-title="Baby Shower - Miranda" data-desc="Quinta Real"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            {{-- BAUTIZO --}}
            <div class="gallery-item" data-category="bautizo" data-aos="fade-up">
                <img src="{{ asset('assets/images/bautizo/c.jpg') }}" alt="Bautizo Carlos" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Bautizo - Carlos</h3>
                            <p>Aguascalientes, México</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/bautizo/c.jpg') }}" data-title="Bautizo - Carlos" data-desc="Aguascalientes, México"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-category="bautizo" data-aos="fade-up" data-aos-delay="100">
                <img src="{{ asset('assets/images/bautizo/a.jpg') }}" alt="Bautizo" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Bautizo</h3>
                            <p>Aguascalientes</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/bautizo/a.jpg') }}" data-title="Bautizo" data-desc="Aguascalientes"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-category="bautizo" data-aos="fade-up" data-aos-delay="200">
                <img src="{{ asset('assets/images/bautizo/b.jpg') }}" alt="Detalles" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Detalles</h3>
                            <p>Nuestro trabajo</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/bautizo/b.jpg') }}" data-title="Detalles" data-desc="Nuestro trabajo"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            {{-- EMPRESARIAL --}}
            <div class="gallery-item" data-category="empresarial" data-aos="fade-up">
                <img src="{{ asset('assets/images/empresa/11.jpg') }}" alt="Convención Anual" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Convención Anual</h3>
                            <p>Centro de Convenciones</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/empresa/11.jpg') }}" data-title="Convención Anual" data-desc="Centro de Convenciones"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-category="empresarial" data-aos="fade-up" data-aos-delay="100">
                <img src="{{ asset('assets/images/empresa/12.jpg') }}" alt="Inauguración" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Inauguración</h3>
                            <p>Finverr</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/empresa/12.jpg') }}" data-title="Inauguración" data-desc="Finverr"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-category="empresarial" data-aos="fade-up" data-aos-delay="200">
                <img src="{{ asset('assets/images/empresa/14.jpg') }}" alt="Inauguración Finverr" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Inauguración</h3>
                            <p>Finverr</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/empresa/14.jpg') }}" data-title="Inauguración" data-desc="Finverr"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            {{-- PERSONALIZADOS --}}
            <div class="gallery-item" data-category="personalizado" data-aos="fade-up">
                <img src="{{ asset('assets/images/personalizado/18.jpg') }}" alt="Fiesta Temática" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Fiesta Temática</h3>
                            <p>Años 90s</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/personalizado/18.jpg') }}" data-title="Fiesta Temática" data-desc="Años 90s"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-category="personalizado" data-aos="fade-up" data-aos-delay="100">
                <img src="{{ asset('assets/images/personalizado/15.jpg') }}" alt="Celebración Navideña" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Celebración Navideña</h3>
                            <p>Salón de Eventos</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/personalizado/15.jpg') }}" data-title="Celebración Navideña" data-desc="Salón de Eventos"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-category="personalizado" data-aos="fade-up" data-aos-delay="200">
                <img src="{{ asset('assets/images/personalizado/e.jpeg') }}" alt="Drinks" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Drinks y más</h3>
                            <p>Nosotros te hacemos tu evento soñado</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/personalizado/e.jpeg') }}" data-title="Drinks" data-desc="Salón de Eventos"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-category="personalizado" data-aos="fade-up" data-aos-delay="300">
                <img src="{{ asset('assets/images/personalizado/gracias.png') }}" alt="Gracias" loading="lazy">
                <div class="gallery-overlay">
                    <div class="gallery-info">
                        <div>
                            <h3>Gracias</h3>
                            <p>Elegirme y formar parte de ti es todo un honor</p>
                        </div>
                        <button class="gallery-zoom" data-img="{{ asset('assets/images/personalizado/gracias.png') }}" data-title="Gracias" data-desc="Elegirme y formar parte de ti es todo un honor"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- MODAL --}}
<div id="gallery-modal" class="gallery-modal">
    <span class="modal-close">&times;</span>
    <img class="modal-content" id="modal-image" alt="Zoom">
    <div class="modal-caption" id="modal-caption"></div>
    <button class="modal-prev" aria-label="Anterior"><i class="bi bi-chevron-left"></i></button>
    <button class="modal-next" aria-label="Siguiente"><i class="bi bi-chevron-right"></i></button>
</div>

@endsection