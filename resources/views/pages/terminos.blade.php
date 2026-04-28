@extends('layouts.main')

@section('title', 'Términos y Condiciones - Santería Patula')

@section('content')

    <!-- ===== PAGE HEADER ===== -->
    <section class="page-header">
        <div class="container">
            <h1>Términos y Condiciones</h1>
            <hr class="gold-divider">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Términos y Condiciones</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- ===== CONTENIDO LEGAL ===== -->
    <section class="section-padding" id="terminos-contenido" style="background: #fff;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 animate-on-scroll">

                    <h2 style="font-family: var(--font-heading); color: var(--color-primary); font-size: 1.6rem;">
                        1. Información General
                    </h2>
                    <hr class="gold-divider" style="margin-left: 0;">
                    <p class="about-text mb-4">
                        El presente sitio web pertenece a <strong>Santería Patula</strong>,
                        un comercio dedicado a la venta de artículos religiosos y regionales
                        en la ciudad de Corrientes, Argentina. Al acceder y utilizar este
                        sitio, el usuario acepta los términos y condiciones aquí descritos.
                    </p>

                    <h2 style="font-family: var(--font-heading); color: var(--color-primary); font-size: 1.6rem;">
                        2. Productos y Precios
                    </h2>
                    <hr class="gold-divider" style="margin-left: 0;">
                    <p class="about-text mb-4">
                        Los precios publicados en el sitio web son orientativos y pueden
                        sufrir modificaciones sin previo aviso. Las imágenes de los productos
                        son ilustrativas y pueden presentar leves diferencias con el producto
                        real, especialmente en artículos pintados a mano. La disponibilidad
                        de los productos está sujeta a stock.
                    </p>

                    <h2 style="font-family: var(--font-heading); color: var(--color-primary); font-size: 1.6rem;">
                        3. Formas de Pago
                    </h2>
                    <hr class="gold-divider" style="margin-left: 0;">
                    <p class="about-text mb-4">
                        Aceptamos pagos en efectivo (en nuestro local), transferencia
                        bancaria, tarjeta de débito y Mercado Pago. El pago debe realizarse
                        de forma completa antes del envío del producto. En caso de retiro
                        en local, el pago se realiza al momento del retiro.
                    </p>

                    <h2 style="font-family: var(--font-heading); color: var(--color-primary); font-size: 1.6rem;">
                        4. Envíos y Entregas
                    </h2>
                    <hr class="gold-divider" style="margin-left: 0;">
                    <p class="about-text mb-4">
                        Los plazos de entrega son estimativos y pueden variar según la
                        localidad de destino y el servicio de correo utilizado. Santería
                        Patula no se responsabiliza por demoras ocasionadas por el servicio
                        de mensajería o correo. Los productos frágiles son embalados con
                        material especial, pero no nos hacemos responsables por daños
                        durante el transporte una vez entregado al correo.
                    </p>

                    <h2 style="font-family: var(--font-heading); color: var(--color-primary); font-size: 1.6rem;">
                        5. Cambios y Devoluciones
                    </h2>
                    <hr class="gold-divider" style="margin-left: 0;">
                    <p class="about-text mb-4">
                        Se aceptan cambios dentro de los 7 días corridos posteriores a la
                        recepción del producto, siempre que el mismo se encuentre en su
                        estado original, sin uso ni deterioro. Los costos de envío por
                        cambio o devolución corren por cuenta del comprador, salvo en
                        casos de error de nuestra parte.
                    </p>

                    <h2 style="font-family: var(--font-heading); color: var(--color-primary); font-size: 1.6rem;">
                        6. Privacidad de Datos
                    </h2>
                    <hr class="gold-divider" style="margin-left: 0;">
                    <p class="about-text mb-4">
                        Los datos personales proporcionados a través de los formularios del
                        sitio serán utilizados exclusivamente para responder consultas y
                        gestionar pedidos. No compartimos información personal con terceros.
                        El usuario puede solicitar la eliminación de sus datos en cualquier
                        momento contactándonos a través de nuestros canales de comunicación.
                    </p>

                    <h2 style="font-family: var(--font-heading); color: var(--color-primary); font-size: 1.6rem;">
                        7. Propiedad Intelectual
                    </h2>
                    <hr class="gold-divider" style="margin-left: 0;">
                    <p class="about-text mb-4">
                        Todo el contenido del sitio web (textos, imágenes, logotipos y
                        diseño) es propiedad de Santería Patula o se utiliza con la debida
                        autorización. Queda prohibida la reproducción total o parcial sin
                        consentimiento previo por escrito.
                    </p>

                    <h2 style="font-family: var(--font-heading); color: var(--color-primary); font-size: 1.6rem;">
                        8. Contacto
                    </h2>
                    <hr class="gold-divider" style="margin-left: 0;">
                    <p class="about-text">
                        Para cualquier consulta relacionada con estos términos y condiciones,
                        podés comunicarte con nosotros a través de nuestra página de
                        <a href="{{ url('/contacto') }}" style="color: var(--color-secondary); font-weight: 700;">Contacto</a>
                        o enviarnos un email a info@patula.com.ar.
                    </p>

                    <div class="mt-5 p-4 text-center" style="background: var(--color-bg-warm);">
                        <p class="text-muted mb-0">
                            <i class="bi bi-info-circle me-2" style="color: var(--color-secondary);"></i>
                            Última actualización: {{ date('d/m/Y') }}
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection
