@extends('layouts.main')

@section('title', 'Santería Patula - Inicio | Artículos Religiosos y Regionales en Corrientes')

@section('content')

    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section" id="hero">
        <div class="hero-content">
            <h1 class="hero-title">Santería Patula</h1>
            <div class="hero-divider"></div>
            <p class="hero-subtitle">Artículos Religiosos y Regionales</p>
            <p class="hero-description">
                Desde el corazón de Corrientes, llevamos tradición, fe y espiritualidad
                a cada rincón del litoral. Encontrá todo lo que necesitás para tus
                devociones y celebraciones.
            </p>
            <div class="d-flex gap-3 justify-content-center flex-wrap" style="animation: fadeInUp 1s ease 0.7s forwards; opacity: 0;">
                <a href="{{ url('/catalogo') }}" class="btn btn-patula-solid btn-patula">
                    <i class="bi bi-grid me-2"></i>Ver Catálogo
                </a>
                <a href="{{ url('/contacto') }}" class="btn btn-patula">
                    <i class="bi bi-envelope me-2"></i>Contactanos
                </a>
            </div>
        </div>
    </section>

    <!-- ===== SECCIÓN: BIENVENIDA ===== -->
    <section class="section-padding section-about" id="bienvenida">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 animate-on-scroll">
                    <h2 class="section-title" style="text-align: left;">
                        Bienvenidos a Patula
                    </h2>
                    <hr class="gold-divider" style="margin-left: 0;">
                    <p class="about-text">
                        Somos una santería con raíces en la tradición correntina, dedicada
                        a ofrecer artículos religiosos de la más alta calidad. Cada producto
                        que ofrecemos está seleccionado con cuidado y respeto por las
                        creencias y devociones de nuestra comunidad.
                    </p>
                    <div class="mt-4">
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <i class="bi bi-star"></i>
                            </div>
                            <div>
                                <h5 style="font-family: var(--font-heading); color: var(--color-primary);">Tradición</h5>
                                <p class="text-muted mb-0">Artículos seleccionados respetando las tradiciones religiosas y culturales.</p>
                            </div>
                        </div>
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <i class="bi bi-heart"></i>
                            </div>
                            <div>
                                <h5 style="font-family: var(--font-heading); color: var(--color-primary);">Devoción</h5>
                                <p class="text-muted mb-0">Cada producto acompaña tus momentos de fe y espiritualidad.</p>
                            </div>
                        </div>
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <i class="bi bi-shop"></i>
                            </div>
                            <div>
                                <h5 style="font-family: var(--font-heading); color: var(--color-primary);">Local</h5>
                                <p class="text-muted mb-0">Visitanos en nuestro local en Corrientes Capital.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 animate-on-scroll">
                    <div style="background: linear-gradient(135deg, var(--color-primary-dark), var(--color-accent)); padding: 2rem; position: relative;">
                        <img src="{{ asset('assets/img/local-patula.webp') }}" alt="Interior de Santería Patula"
                             class="w-100" style="mix-blend-mode: luminosity; opacity: 0.7;"
                             onerror="this.style.display='none'; this.parentElement.innerHTML='<div style=\'height:400px; display:flex; align-items:center; justify-content:center; color: var(--color-secondary); font-family: var(--font-heading); font-size: 1.5rem;\'>✦ Santería Patula ✦</div>';">
                        <div style="position: absolute; bottom: 2rem; right: 2rem; background: var(--color-secondary); color: var(--color-bg-dark); padding: 1rem 1.5rem; font-family: var(--font-heading); font-size: 1.1rem;">
                            Desde Corrientes
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECCIÓN: PRODUCTOS DESTACADOS ===== -->
    <section class="section-padding section-destacados" id="destacados">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Productos Destacados</h2>
            <hr class="gold-divider">
            <p class="section-subtitle animate-on-scroll">Los artículos más buscados por nuestra comunidad</p>

            <div class="row g-4">
                <!-- Producto 1 -->
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card card-patula h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('assets/img/producto-velas.webp') }}"
                                 class="card-img-top" alt="Velas Religiosas"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'250\' fill=\'%238B1A1A\'%3E%3Crect width=\'400\' height=\'250\' fill=\'%23F5EDE0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-size=\'40\' fill=\'%23C9A84C\'%3E🕯%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Velas Religiosas</h5>
                            <p class="card-text">Velas de distintas advocaciones, tamaños y colores para tus rituales y devociones diarias.</p>
                            <p class="card-price mt-3">Desde $1.500</p>
                        </div>
                    </div>
                </div>

                <!-- Producto 2 -->
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card card-patula h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('assets/img/producto-santos.webp') }}"
                                 class="card-img-top" alt="Imágenes de Santos"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'250\' fill=\'%238B1A1A\'%3E%3Crect width=\'400\' height=\'250\' fill=\'%23F5EDE0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-size=\'40\' fill=\'%23C9A84C\'%3E🙏%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Imágenes de Santos</h5>
                            <p class="card-text">Figuras de yeso y resina pintadas a mano. Vírgenes, santos patronales y advocaciones populares.</p>
                            <p class="card-price mt-3">Desde $5.000</p>
                        </div>
                    </div>
                </div>

                <!-- Producto 3 -->
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card card-patula h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('assets/img/producto-sahumerios.webp') }}"
                                 class="card-img-top" alt="Sahumerios e Inciensos"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'250\' fill=\'%238B1A1A\'%3E%3Crect width=\'400\' height=\'250\' fill=\'%23F5EDE0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-size=\'40\' fill=\'%23C9A84C\'%3E🌿%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Sahumerios e Inciensos</h5>
                            <p class="card-text">Sahumerios artesanales, inciensos de sándalo, mirra, lavanda y otras fragancias naturales.</p>
                            <p class="card-price mt-3">Desde $800</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5 animate-on-scroll">
                <a href="{{ url('/catalogo') }}" class="btn btn-patula">
                    <i class="bi bi-arrow-right me-2"></i>Ver Catálogo Completo
                </a>
            </div>
        </div>
    </section>

    <!-- ===== CTA BANNER ===== -->
    <section class="cta-banner" id="cta">
        <div class="container">
            <h2>¿Buscás algo especial?</h2>
            <hr class="gold-divider">
            <p>Hacenos tu consulta y te ayudamos a encontrar lo que necesitás.</p>
            <a href="{{ url('/consultas') }}" class="btn btn-patula" style="position: relative; z-index: 2;">
                <i class="bi bi-chat-dots me-2"></i>Realizá tu Consulta
            </a>
        </div>
    </section>

    <!-- ===== SECCIÓN: POR QUÉ ELEGIRNOS ===== -->
    <section class="section-padding" id="porqueelegirnos" style="background: #fff;">
        <div class="container">
            <h2 class="section-title animate-on-scroll">¿Por qué elegirnos?</h2>
            <hr class="gold-divider">
            <p class="section-subtitle animate-on-scroll">Razones para confiar en Santería Patula</p>

            <div class="row g-4 text-center">
                <div class="col-lg-3 col-md-6 animate-on-scroll">
                    <div class="p-4">
                        <i class="bi bi-truck" style="font-size: 3rem; color: var(--color-secondary);"></i>
                        <h5 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Envíos</h5>
                        <p class="text-muted">Realizamos envíos a toda la provincia y al interior del país.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate-on-scroll">
                    <div class="p-4">
                        <i class="bi bi-shield-check" style="font-size: 3rem; color: var(--color-secondary);"></i>
                        <h5 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Calidad</h5>
                        <p class="text-muted">Productos seleccionados con los más altos estándares de calidad.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate-on-scroll">
                    <div class="p-4">
                        <i class="bi bi-people" style="font-size: 3rem; color: var(--color-secondary);"></i>
                        <h5 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Atención</h5>
                        <p class="text-muted">Te asesoramos personalmente para que encuentres lo que buscás.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate-on-scroll">
                    <div class="p-4">
                        <i class="bi bi-wallet2" style="font-size: 3rem; color: var(--color-secondary);"></i>
                        <h5 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Precios</h5>
                        <p class="text-muted">Los mejores precios del mercado con opciones de pago flexibles.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
