@extends('layouts.main')

@section('title', 'Consultas - Santería Patula')

@section('content')

    <!-- ===== PAGE HEADER ===== -->
    <section class="page-header">
        <div class="container">
            <h1>Consultas</h1>
            <hr class="gold-divider">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Consultas</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- ===== FORMULARIO DE CONSULTAS ===== -->
    <section class="section-padding" id="formulario-consulta" style="background: #fff;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="section-title animate-on-scroll">Realizá tu Consulta</h2>
                    <hr class="gold-divider">
                    <p class="section-subtitle animate-on-scroll">
                        ¿Tenés alguna pregunta sobre nuestros productos? Completá el formulario
                        y te responderemos a la brevedad.
                    </p>

                    <div class="animate-on-scroll p-4 p-lg-5" style="background: var(--color-bg-warm); box-shadow: var(--shadow-soft);">
                        <form class="form-patula" id="formConsulta">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="consultaNombre" class="form-label">Nombre Completo</label>
                                    <input type="text" class="form-control" id="consultaNombre"
                                           placeholder="Tu nombre completo" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="consultaEmail" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="consultaEmail"
                                           placeholder="tu@email.com" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="consultaTelefono" class="form-label">Teléfono / WhatsApp</label>
                                    <input type="tel" class="form-control" id="consultaTelefono"
                                           placeholder="+54 379 XXX-XXXX">
                                </div>
                                <div class="col-md-6">
                                    <label for="consultaCategoria" class="form-label">Categoría</label>
                                    <select class="form-control" id="consultaCategoria" required>
                                        <option value="" disabled selected>Seleccioná una categoría</option>
                                        <option value="imagenes">Imágenes Religiosas</option>
                                        <option value="velas">Velas y Cirios</option>
                                        <option value="sahumerios">Sahumerios e Inciensos</option>
                                        <option value="rosarios">Rosarios y Medallas</option>
                                        <option value="regionales">Artículos Regionales</option>
                                        <option value="decoracion">Decoración Religiosa</option>
                                        <option value="otro">Otro</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="consultaProducto" class="form-label">Producto de Interés</label>
                                    <input type="text" class="form-control" id="consultaProducto"
                                           placeholder="Ej: Virgen de Itatí 30cm">
                                </div>
                                <div class="col-12">
                                    <label for="consultaMensaje" class="form-label">Tu Consulta</label>
                                    <textarea class="form-control" id="consultaMensaje" rows="5"
                                              placeholder="Describí tu consulta con el mayor detalle posible..."
                                              required></textarea>
                                </div>
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-patula btn-patula-solid w-100">
                                        <i class="bi bi-chat-dots me-2"></i>Enviar Consulta
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== PREGUNTAS FRECUENTES ===== -->
    <section class="section-padding section-about" id="faq">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Preguntas Frecuentes</h2>
            <hr class="gold-divider">

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <!-- FAQ 1 -->
                        <div class="accordion-item animate-on-scroll" style="border: none; border-bottom: 1px solid var(--color-border); border-radius: 0;">
                            <h2 class="accordion-header" id="faqHead1">
                                <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq1"
                                        aria-expanded="false" aria-controls="faq1"
                                        style="font-family: var(--font-heading); color: var(--color-primary); background: transparent;">
                                    ¿Hacen envíos al interior del país?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" aria-labelledby="faqHead1" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Sí, realizamos envíos a todo el país a través de Correo Argentino y
                                    servicios de transporte. Los costos y tiempos de envío varían según
                                    la localidad de destino. Consultanos para más detalles.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 2 -->
                        <div class="accordion-item animate-on-scroll" style="border: none; border-bottom: 1px solid var(--color-border); border-radius: 0;">
                            <h2 class="accordion-header" id="faqHead2">
                                <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq2"
                                        aria-expanded="false" aria-controls="faq2"
                                        style="font-family: var(--font-heading); color: var(--color-primary); background: transparent;">
                                    ¿Las imágenes son pintadas a mano?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" aria-labelledby="faqHead2" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Sí, todas nuestras imágenes de yeso y resina son pintadas a mano
                                    por artesanos especializados, garantizando la calidad y los detalles
                                    de cada pieza.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 3 -->
                        <div class="accordion-item animate-on-scroll" style="border: none; border-bottom: 1px solid var(--color-border); border-radius: 0;">
                            <h2 class="accordion-header" id="faqHead3">
                                <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq3"
                                        aria-expanded="false" aria-controls="faq3"
                                        style="font-family: var(--font-heading); color: var(--color-primary); background: transparent;">
                                    ¿Puedo hacer pedidos por WhatsApp?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" aria-labelledby="faqHead3" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    ¡Por supuesto! Podés enviarnos un mensaje por WhatsApp y te atenderemos
                                    personalmente. También podés hacer consultas sobre disponibilidad y
                                    precios por este medio.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 4 -->
                        <div class="accordion-item animate-on-scroll" style="border: none; border-bottom: 1px solid var(--color-border); border-radius: 0;">
                            <h2 class="accordion-header" id="faqHead4">
                                <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq4"
                                        aria-expanded="false" aria-controls="faq4"
                                        style="font-family: var(--font-heading); color: var(--color-primary); background: transparent;">
                                    ¿Aceptan pedidos especiales o encargos?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" aria-labelledby="faqHead4" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Sí, aceptamos encargos de artículos que no tengamos en stock.
                                    Podemos conseguir imágenes de santos específicos, velas de colores
                                    particulares y otros artículos bajo pedido. Consultanos y te informamos
                                    sobre plazos y disponibilidad.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
