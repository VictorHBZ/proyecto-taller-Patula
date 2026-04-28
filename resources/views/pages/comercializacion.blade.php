@extends('layouts.main')

@section('title', 'Comercialización - Santería Patula')

@section('content')

    <!-- ===== PAGE HEADER ===== -->
    <section class="page-header">
        <div class="container">
            <h1>Comercialización</h1>
            <hr class="gold-divider">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Comercialización</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- ===== FORMAS DE ENVÍO ===== -->
    <section class="section-padding" id="envios" style="background: #fff;">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Formas de Envío</h2>
            <hr class="gold-divider">
            <p class="section-subtitle animate-on-scroll">Llegamos a toda la provincia y al interior del país</p>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="p-4 text-center h-100" style="background: var(--color-bg-warm); box-shadow: var(--shadow-soft);">
                        <i class="bi bi-shop" style="font-size: 3rem; color: var(--color-secondary);"></i>
                        <h4 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Retiro en Local</h4>
                        <hr class="gold-divider">
                        <p class="text-muted">
                            Retirá tu pedido directamente en nuestro local de Corrientes Capital.
                            Sin costo adicional. Te lo tenemos listo para cuando vengas.
                        </p>
                        <span class="badge" style="background: var(--color-secondary); color: var(--color-bg-dark); font-size: 0.9rem; padding: 0.5rem 1rem;">Gratis</span>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="p-4 text-center h-100" style="background: var(--color-bg-warm); box-shadow: var(--shadow-soft);">
                        <i class="bi bi-truck" style="font-size: 3rem; color: var(--color-secondary);"></i>
                        <h4 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Envío Provincial</h4>
                        <hr class="gold-divider">
                        <p class="text-muted">
                            Enviamos a toda la provincia de Corrientes mediante servicio de
                            mensajería. El envío se coordina al momento de la compra.
                        </p>
                        <span class="badge" style="background: var(--color-primary); color: var(--color-text-light); font-size: 0.9rem; padding: 0.5rem 1rem;">24-48hs</span>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="p-4 text-center h-100" style="background: var(--color-bg-warm); box-shadow: var(--shadow-soft);">
                        <i class="bi bi-box-seam" style="font-size: 3rem; color: var(--color-secondary);"></i>
                        <h4 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Envío Nacional</h4>
                        <hr class="gold-divider">
                        <p class="text-muted">
                            Realizamos envíos al interior del país por Correo Argentino o
                            transporte. Consultá los costos según tu localidad.
                        </p>
                        <span class="badge" style="background: var(--color-primary); color: var(--color-text-light); font-size: 0.9rem; padding: 0.5rem 1rem;">3-7 días</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== MEDIOS DE PAGO ===== -->
    <section class="section-padding section-about" id="pagos">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Medios de Pago</h2>
            <hr class="gold-divider">
            <p class="section-subtitle animate-on-scroll">Múltiples opciones para tu comodidad</p>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6 animate-on-scroll">
                    <div class="p-4 text-center bg-white h-100" style="box-shadow: var(--shadow-soft);">
                        <i class="bi bi-cash-stack" style="font-size: 2.5rem; color: var(--color-secondary);"></i>
                        <h5 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Efectivo</h5>
                        <p class="text-muted small">Pagá en efectivo directamente en nuestro local.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate-on-scroll">
                    <div class="p-4 text-center bg-white h-100" style="box-shadow: var(--shadow-soft);">
                        <i class="bi bi-credit-card" style="font-size: 2.5rem; color: var(--color-secondary);"></i>
                        <h5 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Tarjeta de Débito</h5>
                        <p class="text-muted small">Aceptamos todas las tarjetas de débito.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate-on-scroll">
                    <div class="p-4 text-center bg-white h-100" style="box-shadow: var(--shadow-soft);">
                        <i class="bi bi-bank" style="font-size: 2.5rem; color: var(--color-secondary);"></i>
                        <h5 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Transferencia</h5>
                        <p class="text-muted small">Transferencia bancaria o por alias/CBU.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate-on-scroll">
                    <div class="p-4 text-center bg-white h-100" style="box-shadow: var(--shadow-soft);">
                        <i class="bi bi-phone" style="font-size: 2.5rem; color: var(--color-secondary);"></i>
                        <h5 class="mt-3" style="font-family: var(--font-heading); color: var(--color-primary);">Mercado Pago</h5>
                        <p class="text-muted small">Pagá con QR o link de Mercado Pago.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== POLÍTICA DE ENTREGAS ===== -->
    <section class="section-padding" id="politica" style="background: #fff;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 animate-on-scroll">
                    <h2 class="section-title">Política de Entregas</h2>
                    <hr class="gold-divider">
                    <div class="p-4" style="background: var(--color-bg-warm); box-shadow: var(--shadow-soft);">
                        <ul style="list-style: none; padding: 0;">
                            <li class="mb-3">
                                <i class="bi bi-check-circle-fill me-2" style="color: var(--color-secondary);"></i>
                                Los productos se embalan cuidadosamente para evitar daños durante el transporte.
                            </li>
                            <li class="mb-3">
                                <i class="bi bi-check-circle-fill me-2" style="color: var(--color-secondary);"></i>
                                El plazo de entrega comienza a correr una vez confirmado el pago.
                            </li>
                            <li class="mb-3">
                                <i class="bi bi-check-circle-fill me-2" style="color: var(--color-secondary);"></i>
                                Se envía un número de seguimiento por WhatsApp una vez despachado el pedido.
                            </li>
                            <li class="mb-3">
                                <i class="bi bi-check-circle-fill me-2" style="color: var(--color-secondary);"></i>
                                En caso de recibir un producto dañado, contactanos dentro de las 48hs.
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill me-2" style="color: var(--color-secondary);"></i>
                                Artículos frágiles (imágenes de yeso) llevan un embalaje especial sin costo extra.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
