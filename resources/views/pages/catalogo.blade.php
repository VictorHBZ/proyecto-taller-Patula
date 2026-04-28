@extends('layouts.main')

@section('title', 'Catálogo - Santería Patula')

@section('content')

    <!-- ===== PAGE HEADER ===== -->
    <section class="page-header">
        <div class="container">
            <h1>Catálogo</h1>
            <hr class="gold-divider">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Catálogo</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- ===== CATEGORÍAS ===== -->
    <section class="section-padding" id="categorias" style="background: #fff;">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Nuestras Categorías</h2>
            <hr class="gold-divider">
            <p class="section-subtitle animate-on-scroll">Explorá nuestras líneas de productos</p>

            <div class="row g-4">
                <!-- Categoría 1: Imágenes Religiosas -->
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card card-patula h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('assets/img/cat-imagenes.webp') }}"
                                 class="card-img-top" alt="Imágenes Religiosas"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'250\'%3E%3Crect width=\'400\' height=\'250\' fill=\'%23F5EDE0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-size=\'40\' fill=\'%23C9A84C\'%3E🙏%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title">Imágenes Religiosas</h5>
                            <p class="card-text">Santos, vírgenes, cristos y ángeles en yeso y resina pintados a mano.</p>
                        </div>
                    </div>
                </div>

                <!-- Categoría 2: Velas y Cirios -->
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card card-patula h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('assets/img/cat-velas.webp') }}"
                                 class="card-img-top" alt="Velas y Cirios"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'250\'%3E%3Crect width=\'400\' height=\'250\' fill=\'%23F5EDE0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-size=\'40\' fill=\'%23C9A84C\'%3E🕯%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title">Velas y Cirios</h5>
                            <p class="card-text">Velas de devoción, cirios pascuales, velones de colores y velas decorativas.</p>
                        </div>
                    </div>
                </div>

                <!-- Categoría 3: Sahumerios e Inciensos -->
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card card-patula h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('assets/img/cat-sahumerios.webp') }}"
                                 class="card-img-top" alt="Sahumerios e Inciensos"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'250\'%3E%3Crect width=\'400\' height=\'250\' fill=\'%23F5EDE0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-size=\'40\' fill=\'%23C9A84C\'%3E🌿%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title">Sahumerios e Inciensos</h5>
                            <p class="card-text">Inciensos naturales, sahumerios artesanales y hornillos para aromaterapia.</p>
                        </div>
                    </div>
                </div>

                <!-- Categoría 4: Rosarios y Medallas -->
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card card-patula h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('assets/img/cat-rosarios.webp') }}"
                                 class="card-img-top" alt="Rosarios y Medallas"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'250\'%3E%3Crect width=\'400\' height=\'250\' fill=\'%23F5EDE0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-size=\'40\' fill=\'%23C9A84C\'%3E📿%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title">Rosarios y Medallas</h5>
                            <p class="card-text">Rosarios de madera, cristal y metal. Medallas de santos y vírgenes.</p>
                        </div>
                    </div>
                </div>

                <!-- Categoría 5: Artículos Regionales -->
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card card-patula h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('assets/img/cat-regionales.webp') }}"
                                 class="card-img-top" alt="Artículos Regionales"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'250\'%3E%3Crect width=\'400\' height=\'250\' fill=\'%23F5EDE0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-size=\'40\' fill=\'%23C9A84C\'%3E🏵%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title">Artículos Regionales</h5>
                            <p class="card-text">Productos típicos del litoral argentino, artesanías y souvenirs de Corrientes.</p>
                        </div>
                    </div>
                </div>

                <!-- Categoría 6: Decoración Religiosa -->
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card card-patula h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('assets/img/cat-decoracion.webp') }}"
                                 class="card-img-top" alt="Decoración Religiosa"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'250\'%3E%3Crect width=\'400\' height=\'250\' fill=\'%23F5EDE0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-size=\'40\' fill=\'%23C9A84C\'%3E⛪%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title">Decoración Religiosa</h5>
                            <p class="card-text">Cuadros, crucifijos, portarretratos y adornos para el hogar con temática religiosa.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== LISTADO DE PRODUCTOS ===== -->
    <section class="section-padding section-about" id="productos">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Productos Populares</h2>
            <hr class="gold-divider">
            <p class="section-subtitle animate-on-scroll">Algunos de nuestros artículos más solicitados</p>

            <div class="row g-4">
                <!-- Producto 1 -->
                <div class="col-lg-3 col-md-6 animate-on-scroll">
                    <div class="card card-patula h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('assets/img/prod-virgen.webp') }}" class="card-img-top"
                                 alt="Virgen de Itatí"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'250\'%3E%3Crect width=\'300\' height=\'250\' fill=\'%23F5EDE0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-size=\'30\' fill=\'%23C9A84C\'%3E✦%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Virgen de Itatí</h5>
                            <p class="card-text">Imagen de yeso 30cm pintada a mano.</p>
                            <p class="card-price">$8.500</p>
                        </div>
                    </div>
                </div>
                <!-- Producto 2 -->
                <div class="col-lg-3 col-md-6 animate-on-scroll">
                    <div class="card card-patula h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('assets/img/prod-gauchito.webp') }}" class="card-img-top"
                                 alt="Gauchito Gil"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'250\'%3E%3Crect width=\'300\' height=\'250\' fill=\'%23F5EDE0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-size=\'30\' fill=\'%23C9A84C\'%3E✦%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Gauchito Gil</h5>
                            <p class="card-text">Imagen de resina 25cm con base decorada.</p>
                            <p class="card-price">$7.200</p>
                        </div>
                    </div>
                </div>
                <!-- Producto 3 -->
                <div class="col-lg-3 col-md-6 animate-on-scroll">
                    <div class="card card-patula h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('assets/img/prod-rosario.webp') }}" class="card-img-top"
                                 alt="Rosario de Madera"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'250\'%3E%3Crect width=\'300\' height=\'250\' fill=\'%23F5EDE0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-size=\'30\' fill=\'%23C9A84C\'%3E📿%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Rosario de Madera</h5>
                            <p class="card-text">Rosario artesanal de madera de cedro.</p>
                            <p class="card-price">$3.800</p>
                        </div>
                    </div>
                </div>
                <!-- Producto 4 -->
                <div class="col-lg-3 col-md-6 animate-on-scroll">
                    <div class="card card-patula h-100">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('assets/img/prod-kit-sahumerio.webp') }}" class="card-img-top"
                                 alt="Kit de Sahumerios"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'250\'%3E%3Crect width=\'300\' height=\'250\' fill=\'%23F5EDE0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' font-size=\'30\' fill=\'%23C9A84C\'%3E🌿%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Kit de Sahumerios</h5>
                            <p class="card-text">Set de 12 sahumerios artesanales variados.</p>
                            <p class="card-price">$2.500</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
