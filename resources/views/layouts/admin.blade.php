
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel administrativo')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { min-height: 100vh; }
        .sidebar { width: 250px; min-height: 100vh; }
        .sidebar .nav-link { color: #d5dbea; border-radius: 8px; }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: #34445f;
        }
        .main-content { min-width: 0; }
        @media (max-width: 767.98px) {
            .sidebar { width: 100%; min-height: auto; }
        }
    </style>
</head>
<body class="bg-light">
<div class="d-flex flex-column flex-md-row min-vh-100">

    <aside class="sidebar bg-dark text-white p-3">
        <a href="{{ route('dashboard') }}"
           class="text-white text-decoration-none fs-4 fw-bold">
            Mi Sistema
        </a>

        <div class="mt-4 mb-3 small text-secondary">
            NAVEGACIÓN
        </div>

        <nav class="nav flex-column gap-1">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('productos.index') }}"
               class="nav-link {{ request()->routeIs('productos.*') ? 'active' : '' }}">
                Productos
            </a>

            <a href="{{ route('areas.index') }}"
               class="nav-link {{ request()->routeIs('areas.*') ? 'active' : '' }}">
                Areas
            </a>
            <a href="{{ route('expedientes.index') }}"
               class="nav-link {{ request()->routeIs('expedientes.*') ? 'active' : '' }}">
                Expedientes
            </a>

            @if(auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('usuarios.index') }}"
                class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                    Gestionar usuarios
                </a>
            @endif

            @if(auth()->check() && auth()->user()->isAdmin())
                <a class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('control-expedientes.*') ? 'active' : '' }}"
                   data-bs-toggle="collapse"
                   href="#submenuControlExpedientes"
                   role="button"
                   aria-expanded="{{ request()->routeIs('control-expedientes.*') ? 'true' : 'false' }}"
                   aria-controls="submenuControlExpedientes">
                    Control entrada y salida
                    <span aria-hidden="true">▾</span>
                </a>
                <div class="collapse {{ request()->routeIs('control-expedientes.*') ? 'show' : '' }}" id="submenuControlExpedientes">
                    <nav class="nav flex-column ms-3 mt-1">
                        <a href="{{ route('control-expedientes.entrada') }}"
                           class="nav-link {{ request()->routeIs('control-expedientes.entrada') ? 'active' : '' }}">
                            Control Entrada
                        </a>
                        <a href="{{ route('control-expedientes.salida') }}"
                           class="nav-link {{ request()->routeIs('control-expedientes.salida') ? 'active' : '' }}">
                            Control Salida
                        </a>
                    </nav>
                </div>
            @endif

            @if(auth()->user()->isAdmin())
                <div class="mt-3 mb-1 small text-secondary">
                    ADMINISTRACIÓN
                </div>
                <span class="nav-link disabled">
                    Administrador
                </span>
            @endif
        </nav>

        <hr class="border-secondary">

        <div class="small text-white-50 mb-1">Sesión iniciada</div>
        <div class="fw-semibold text-break">{{ auth()->user()->name }}</div>
        <span class="badge {{ auth()->user()->isAdmin() ? 'text-bg-warning' : 'text-bg-info' }} mt-2">
            {{ auth()->user()->isAdmin() ? 'Administrador' : 'Usuario' }}
        </span>

        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100">
                Cerrar sesión
            </button>
        </form>
    </aside>

    <div class="main-content flex-grow-1">
        <header class="bg-white border-bottom px-4 py-3">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <span class="fw-semibold">@yield('heading', 'Panel administrativo')</span>
                <span class="text-secondary small d-none d-sm-inline">
                    {{ now()->format('d/m/Y') }}
                </span>
            </div>
        </header>

        <main class="container-fluid p-3 p-lg-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close"
                        data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close"
                        data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
