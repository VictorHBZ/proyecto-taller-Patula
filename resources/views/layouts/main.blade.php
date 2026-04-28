<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Santería Patula - Artículos religiosos y regionales en Corrientes, Argentina. Tradición, espiritualidad y fe.">
    <meta name="author" content="Santería Patula">
    <title>@yield('title', 'Santería Patula - Artículos Religiosos y Regionales')</title>

    <!-- Bootstrap 5 Local -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Bootstrap Icons (CDN permitido para iconos) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Estilos Personalizados -->
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">

    @yield('styles')
</head>
<body>

    <!-- ===== HEADER / NAVBAR ===== -->
    <header>
        @include('components.navbar')
    </header>

    <!-- ===== CONTENIDO PRINCIPAL ===== -->
    <main>
        @yield('content')
    </main>

    <!-- ===== FOOTER ===== -->
    <footer>
        @include('components.footer')
    </footer>

    <!-- Botón Scroll to Top -->
    <button class="btn-scroll-top" id="btnScrollTop" aria-label="Volver arriba">
        <i class="bi bi-chevron-up"></i>
    </button>

    <!-- Bootstrap 5 JS Local -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Script Global -->
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-patula');
            const scrollTop = document.getElementById('btnScrollTop');

            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }

            // Mostrar/ocultar botón scroll-to-top
            if (window.scrollY > 400) {
                scrollTop.classList.add('visible');
            } else {
                scrollTop.classList.remove('visible');
            }
        });

        // Scroll to top
        document.getElementById('btnScrollTop').addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Animación al hacer scroll (Intersection Observer)
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });
    </script>

    @yield('scripts')
</body>
</html>
