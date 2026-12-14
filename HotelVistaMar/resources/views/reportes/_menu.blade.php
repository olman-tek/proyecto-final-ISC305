<ul class="nav nav-pills mb-3">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('reportes.facturacion') ? 'active' : '' }}" href="{{ route('reportes.facturacion') }}">Facturación</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('reportes.ocupacion') ? 'active' : '' }}" href="{{ route('reportes.ocupacion') }}">Ocupación</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('reportes.servicios') ? 'active' : '' }}" href="{{ route('reportes.servicios') }}">Servicios más vendidos</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('reportes.reservaciones-canal') ? 'active' : '' }}" href="{{ route('reportes.reservaciones-canal') }}">Reservaciones por canal</a>
    </li>
</ul>
