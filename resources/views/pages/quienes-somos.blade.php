@extends('layouts.main')

@section('title', 'Quiénes Somos - Santería Patula')

@section('content')

    <!-- ===== PAGE HEADER ===== -->
    <section class="page-header">
        <div class="container">
            <h1>Quiénes Somos</h1>
            <hr class="gold-divider">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Quiénes Somos</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- ===== NUESTRA HISTORIA ===== -->
    <section class="section-padding" id="historia">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 animate-on-scroll">
                    <h2 class="section-title" style="text-align: left;">Nuestra Historia</h2>
                    <hr class="gold-divider" style="margin-left: 0;">
                    <p class="about-text">
                        <strong>Santería Patula</strong> nació en el corazón de la ciudad de Corrientes
                        como un emprendimiento familiar dedicado a acercar artículos religiosos
                        y regionales a la comunidad. Con el paso de los años, nos consolidamos
                        como un referente en la venta de imágenes, velas, sahumerios y todo lo
                        necesario para la práctica devocional.
                    </p>
                    <p class="about-text mt-3">
                        Nuestro compromiso con la calidad y el respeto por las tradiciones
                        nos ha permitido crecer y ganarnos la confianza de cientos de familias
                        en toda la provincia.
                    </p>
                </div>
                <div class="col-lg-6 animate-on-scroll">
                    <div style="background: var(--color-bg-warm); padding: 3rem; text-align: center;">
                        <i class="bi bi-shop" style="font-size: 5rem; color: var(--color-secondary);"></i>
                        <h4 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Santería Patula</h4>
                        <p class="text-muted">Corrientes, Argentina</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== MISIÓN Y VISIÓN ===== -->
    <section class="section-padding section-about" id="mision-vision">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6 animate-on-scroll">
                    <div class="p-4 bg-white h-100" style="box-shadow: var(--shadow-soft);">
                        <div class="text-center mb-4">
                            <i class="bi bi-compass" style="font-size: 3rem; color: var(--color-secondary);"></i>
                        </div>
                        <h3 class="text-center" style="font-family: var(--font-heading); color: var(--color-primary);">
                            Nuestra Misión
                        </h3>
                        <hr class="gold-divider">
                        <p class="about-text text-center">
                            Proveer artículos religiosos y regionales de calidad, contribuyendo
                            a la preservación de las tradiciones espirituales y culturales de
                            nuestra comunidad correntina, con un servicio cercano y personalizado.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6 animate-on-scroll">
                    <div class="p-4 bg-white h-100" style="box-shadow: var(--shadow-soft);">
                        <div class="text-center mb-4">
                            <i class="bi bi-eye" style="font-size: 3rem; color: var(--color-secondary);"></i>
                        </div>
                        <h3 class="text-center" style="font-family: var(--font-heading); color: var(--color-primary);">
                            Nuestra Visión
                        </h3>
                        <hr class="gold-divider">
                        <p class="about-text text-center">
                            Ser la santería de referencia en el litoral argentino, reconocida
                            por la variedad de nuestros productos, la calidez de nuestra atención
                            y nuestro compromiso con las raíces culturales de la región.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== VALORES ===== -->
    <section class="section-padding" id="valores" style="background: #fff;">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Nuestros Valores</h2>
            <hr class="gold-divider">
            <div class="row g-4 mt-4">
                <div class="col-md-4 animate-on-scroll">
                    <div class="text-center p-4">
                        <i class="bi bi-heart-fill" style="font-size: 2.5rem; color: var(--color-secondary);"></i>
                        <h5 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Respeto</h5>
                        <p class="text-muted">Valoramos todas las creencias y tradiciones con profundo respeto.</p>
                    </div>
                </div>
                <div class="col-md-4 animate-on-scroll">
                    <div class="text-center p-4">
                        <i class="bi bi-hand-thumbs-up-fill" style="font-size: 2.5rem; color: var(--color-secondary);"></i>
                        <h5 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Compromiso</h5>
                        <p class="text-muted">Nos comprometemos con la calidad y la satisfacción de cada cliente.</p>
                    </div>
                </div>
                <div class="col-md-4 animate-on-scroll">
                    <div class="text-center p-4">
                        <i class="bi bi-people-fill" style="font-size: 2.5rem; color: var(--color-secondary);"></i>
                        <h5 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Comunidad</h5>
                        <p class="text-muted">Somos parte activa de la comunidad correntina y sus tradiciones.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== NUESTRO EQUIPO / STAFF ===== -->
    <section class="section-padding" id="equipo" style="background: var(--color-bg-warm);">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Nuestro Equipo</h2>
            <hr class="gold-divider">
            <p class="section-subtitle animate-on-scroll">Las personas que hacen posible Santería Patula</p>
            
            <div class="row g-4 justify-content-center">
                <div class="col-md-4 animate-on-scroll">
                    <div class="text-center p-4 bg-white" style="box-shadow: var(--shadow-soft);">
                        <div class="mb-3 mx-auto" style="width: 120px; height: 120px; border-radius: 50%; background: var(--color-bg-light); display: flex; align-items: center; justify-content: center; border: 2px solid var(--color-secondary);">
                            <i class="bi bi-person-fill" style="font-size: 4rem; color: var(--color-text-muted);"></i>
                        </div>
                        <h5 style="font-family: var(--font-heading); color: var(--color-primary);">Fundador</h5>
                        <p class="text-muted small">Encargado de mantener la tradición y el legado de la santería.</p>
                    </div>
                </div>
                <div class="col-md-4 animate-on-scroll">
                    <div class="text-center p-4 bg-white" style="box-shadow: var(--shadow-soft);">
                        <div class="mb-3 mx-auto" style="width: 120px; height: 120px; border-radius: 50%; background: var(--color-bg-light); display: flex; align-items: center; justify-content: center; border: 2px solid var(--color-secondary);">
                            <i class="bi bi-person-fill" style="font-size: 4rem; color: var(--color-text-muted);"></i>
                        </div>
                        <h5 style="font-family: var(--font-heading); color: var(--color-primary);">Atención al Cliente</h5>
                        <p class="text-muted small">Especialistas en asesoramiento sobre artículos religiosos y devociones.</p>
                    </div>
                </div>
                <div class="col-md-4 animate-on-scroll">
                    <div class="text-center p-4 bg-white" style="box-shadow: var(--shadow-soft);">
                        <div class="mb-3 mx-auto" style="width: 120px; height: 120px; border-radius: 50%; background: var(--color-bg-light); display: flex; align-items: center; justify-content: center; border: 2px solid var(--color-secondary);">
                            <i class="bi bi-person-fill" style="font-size: 4rem; color: var(--color-text-muted);"></i>
                        </div>
                        <h5 style="font-family: var(--font-heading); color: var(--color-primary);">Logística</h5>
                        <p class="text-muted small">Responsable de que tus pedidos lleguen seguros a todo el país.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
