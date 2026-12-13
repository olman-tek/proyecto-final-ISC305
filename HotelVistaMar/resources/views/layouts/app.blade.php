<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111827">
    <title>@yield('titulo', 'Hotel Vista Mar')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="hvm-bg">
    @php
        $menu = [
            ['inicio', 'inicio', 'Inicio', 'bi-speedometer2'],
            ['habitaciones.*', 'habitaciones.index', 'Habitaciones', 'bi-door-closed'],
            ['clientes.*', 'clientes.index', 'Clientes', 'bi-people'],
            ['servicios.*', 'servicios.index', 'Servicios', 'bi-cup-hot'],
            ['reservaciones.*', 'reservaciones.index', 'Reservaciones', 'bi-calendar-check'],
            ['facturas.*', 'facturas.index', 'Facturación', 'bi-receipt-cutoff'],
            ['reportes.*', 'reportes.facturacion', 'Reportes', 'bi-bar-chart-line'],
        ];
    @endphp

    <nav class="navbar navbar-expand-xl navbar-dark hvm-navbar sticky-top">
        <div class="container-fluid px-3 px-xl-4">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('inicio') }}">
                <span class="hvm-logo"><i class="bi bi-buildings"></i></span>
                <span class="fw-bold">HOTEL VISTA MAR</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                    aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav mx-auto mb-2 mb-xl-0 hvm-menu">
                    @foreach ($menu as [$patron, $destino, $texto, $icono])
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs($patron) ? 'active' : '' }}" href="{{ route($destino) }}">
                                <i class="bi {{ $icono }}"></i><span>{{ $texto }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="d-flex align-items-center gap-3 text-white hvm-usuario">
                    <div class="text-end lh-sm">
                        <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                        <div class="small text-white-50">{{ auth()->user()->username }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm hvm-btn-salir">
                            <i class="bi bi-box-arrow-right"></i> Salir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container-xxl px-3 px-md-4 py-4">
        @if (session('exito'))
            <div class="alert alert-success hvm-alerta alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('exito') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger hvm-alerta alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="hvm-footer py-3">
        <div class="container-xxl px-3 px-md-4 small d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} Hotel Vista Mar &middot; Choluteca, Honduras</span>
            <span>Programación Web &middot; ISC-305 &middot; UNAH</span>
        </div>
    </footer>

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
