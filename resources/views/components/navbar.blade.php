<!-- ===== NAVBAR COMPONENT ===== -->
<nav class="navbar navbar-expand-lg navbar-patula" id="mainNavbar">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand" href="{{ url('/') }}">
            <span class="brand-icon">✦</span> PATULA
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarMain" aria-controls="navbarMain"
                aria-expanded="false" aria-label="Abrir menú de navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                        Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('quienes-somos') ? 'active' : '' }}" href="{{ url('/quienes-somos') }}">
                        Quiénes Somos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('catalogo') ? 'active' : '' }}" href="{{ url('/catalogo') }}">
                        Catálogo
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('comercializacion') ? 'active' : '' }}" href="{{ url('/comercializacion') }}">
                        Comercialización
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contacto') ? 'active' : '' }}" href="{{ url('/contacto') }}">
                        Contacto
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('consultas') ? 'active' : '' }}" href="{{ url('/consultas') }}">
                        Consultas
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
