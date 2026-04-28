<!-- ===== FOOTER COMPONENT ===== -->
<div class="footer-patula">
    <div class="container">
        <div class="row g-4">

            <!-- Columna 1: Marca y descripción -->
            <div class="col-lg-4 col-md-6">
                <span class="footer-brand">✦ Patula</span>
                <p>
                    Santería dedicada a la venta de artículos religiosos y regionales
                    en la ciudad de Corrientes. Tradición, fe y espiritualidad
                    desde el corazón del litoral argentino.
                </p>
                <div class="footer-social mt-3">
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <!-- Columna 2: Enlaces rápidos -->
            <div class="col-lg-2 col-md-6">
                <h5>Navegación</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/') }}">Inicio</a></li>
                    <li><a href="{{ url('/quienes-somos') }}">Quiénes Somos</a></li>
                    <li><a href="{{ url('/catalogo') }}">Catálogo</a></li>
                    <li><a href="{{ url('/comercializacion') }}">Comercialización</a></li>
                </ul>
            </div>

            <!-- Columna 3: Soporte -->
            <div class="col-lg-3 col-md-6">
                <h5>Soporte</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/contacto') }}">Contacto</a></li>
                    <li><a href="{{ url('/consultas') }}">Consultas</a></li>
                    <li><a href="{{ url('/terminos') }}">Términos y Condiciones</a></li>
                </ul>
            </div>

            <!-- Columna 4: Contacto -->
            <div class="col-lg-3 col-md-6">
                <h5>Contacto</h5>
                <ul class="list-unstyled">
                    <li>
                        <i class="bi bi-geo-alt me-2" style="color: var(--color-secondary);"></i>
                        Corrientes, Argentina
                    </li>
                    <li>
                        <i class="bi bi-telephone me-2" style="color: var(--color-secondary);"></i>
                        (0379) 4XX-XXXX
                    </li>
                    <li>
                        <i class="bi bi-envelope me-2" style="color: var(--color-secondary);"></i>
                        info@patula.com.ar
                    </li>
                    <li>
                        <i class="bi bi-clock me-2" style="color: var(--color-secondary);"></i>
                        Lun a Sáb: 9:00 - 19:00
                    </li>
                </ul>
            </div>

        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; {{ date('Y') }} Santería Patula. Todos los derechos reservados. | Proyecto académico - Taller</p>
        </div>
    </div>
</div>
