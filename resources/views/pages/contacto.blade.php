@extends('layouts.main')

@section('title', 'Contacto - Santería Patula')

@section('content')

    <!-- ===== PAGE HEADER ===== -->
    <section class="page-header">
        <div class="container">
            <h1>Contacto</h1>
            <hr class="gold-divider">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contacto</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- ===== DATOS DE CONTACTO ===== -->
    <section class="section-padding" id="datos-contacto" style="background: #fff;">
        <div class="container">
            <div class="row g-5">
                <!-- Información de contacto -->
                <div class="col-lg-5 animate-on-scroll">
                    <h2 class="section-title" style="text-align: left; font-size: 2rem;">Datos de Contacto</h2>
                    <hr class="gold-divider" style="margin-left: 0;">
                    <p class="about-text mb-4">
                        Estamos para ayudarte. Contactanos por cualquiera de estos medios
                        y te responderemos a la brevedad.
                    </p>

                    <div class="mb-4">
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div>
                                <h6 style="font-family: var(--font-heading); color: var(--color-primary); margin-bottom: 0.3rem;">Dirección</h6>
                                <p class="text-muted mb-0">Corrientes Capital, Corrientes, Argentina</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div>
                                <h6 style="font-family: var(--font-heading); color: var(--color-primary); margin-bottom: 0.3rem;">Teléfono</h6>
                                <p class="text-muted mb-0">(0379) 4XX-XXXX</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <i class="bi bi-whatsapp"></i>
                            </div>
                            <div>
                                <h6 style="font-family: var(--font-heading); color: var(--color-primary); margin-bottom: 0.3rem;">WhatsApp</h6>
                                <p class="text-muted mb-0">+54 379 XXX-XXXX</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div>
                                <h6 style="font-family: var(--font-heading); color: var(--color-primary); margin-bottom: 0.3rem;">Email</h6>
                                <p class="text-muted mb-0">info@patula.com.ar</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <div>
                                <h6 style="font-family: var(--font-heading); color: var(--color-primary); margin-bottom: 0.3rem;">Horarios</h6>
                                <p class="text-muted mb-0">Lunes a Viernes: 9:00 - 13:00 / 17:00 - 20:00</p>
                                <p class="text-muted mb-0">Sábados: 9:00 - 13:00</p>
                            </div>
                        </div>
                    <div class="mb-4">
                        <div class="about-feature">
                            <div class="about-feature-icon">
                                <i class="bi bi-info-square-fill"></i>
                            </div>
                            <div>
                                <h6 style="font-family: var(--font-heading); color: var(--color-primary); margin-bottom: 0.3rem;">Información Legal</h6>
                                <p class="text-muted mb-0"><strong>Razón Social:</strong> Santería Patula S.R.L.</p>
                                <p class="text-muted mb-0"><strong>Titular:</strong> Beaz Zimerman Victor Hugo</p>
                                <p class="text-muted mb-0"><strong>Domicilio Legal:</strong> Corrientes Capital, Argentina</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulario de Contacto -->
                <div class="col-lg-7 animate-on-scroll">
                    <div class="p-4 p-lg-5" style="background: var(--color-bg-warm); box-shadow: var(--shadow-soft);">
                        <h3 style="font-family: var(--font-heading); color: var(--color-primary);" class="mb-4">
                            Envianos un Mensaje
                        </h3>
                        <form class="form-patula" id="formContacto">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="contactNombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="contactNombre"
                                           placeholder="Tu nombre" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactApellido" class="form-label">Apellido</label>
                                    <input type="text" class="form-control" id="contactApellido"
                                           placeholder="Tu apellido" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactEmail" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="contactEmail"
                                           placeholder="tu@email.com" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactTelefono" class="form-label">Teléfono</label>
                                    <input type="tel" class="form-control" id="contactTelefono"
                                           placeholder="(0379) 4XX-XXXX">
                                </div>
                                <div class="col-12">
                                    <label for="contactAsunto" class="form-label">Asunto</label>
                                    <input type="text" class="form-control" id="contactAsunto"
                                           placeholder="Motivo de tu consulta" required>
                                </div>
                                <div class="col-12">
                                    <label for="contactMensaje" class="form-label">Mensaje</label>
                                    <textarea class="form-control" id="contactMensaje" rows="5"
                                              placeholder="Escribí tu mensaje acá..." required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-patula btn-patula-solid w-100">
                                        <i class="bi bi-send me-2"></i>Enviar Mensaje
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== MAPA ===== -->
    <section id="mapa">
        <div class="container-fluid p-0">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d113827.41718498498!2d-58.9008!3d-27.4697!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94456ca5d5741bf7%3A0x4bfe82e21d8a7e4e!2sCorrientes%2C%20Argentina!5e0!3m2!1ses-419!2sar!4v1"
                width="100%" height="400" style="border:0; filter: grayscale(50%) contrast(1.1);"
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                title="Ubicación de Santería Patula en Corrientes">
            </iframe>
        </div>
    </section>

@endsection
