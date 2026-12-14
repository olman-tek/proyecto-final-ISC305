@extends('layouts.app')

@section('titulo', 'Inicio | Hotel Vista Mar')

@section('contenido')
    @php
        $fotos = [
            'Sencilla' => 'sencilla.jpg',
            'Doble' => 'doble.jpg',
            'Junior Suite' => 'junior-suite.jpg',
            'Familiar' => 'suite-familiar.jpg',
        ];
        $restantes = $config ? $config->rango_final - $config->siguiente_numero + 1 : 0;
        $diasCai = $config ? (int) now()->startOfDay()->diffInDays($config->fecha_limite, false) : 0;
    @endphp

    <section class="hvm-hero p-4 p-md-5 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="small text-uppercase fw-semibold text-white-50 mb-1">
                {{ ucfirst(now()->locale('es')->translatedFormat('l, d \d\e F \d\e Y')) }}
            </div>
            <h1 class="h3 mb-2">Panel de control &amp; ocupación</h1>
            <p class="mb-0">
                Bienvenido, <b class="text-white">{{ auth()->user()->name }}</b>.
                Estado del Hotel Vista Mar en tiempo real.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('reservaciones.create') }}" class="btn btn-hero rounded-pill px-4 py-2">
                <i class="bi bi-plus-lg"></i> Nueva reservación
            </a>
            <a href="{{ route('facturas.index') }}" class="btn btn-hero rounded-pill px-4 py-2">
                <i class="bi bi-receipt-cutoff"></i> Facturación
            </a>
        </div>
    </section>

    @if ($config && ($diasCai < 0 || $restantes <= 0))
        <div class="alert alert-danger hvm-alerta">
            <i class="bi bi-exclamation-octagon-fill"></i>
            <div>
                @if ($diasCai < 0)
                    El CAI venció el {{ $config->fecha_limite->format('d/m/Y') }}. No se pueden emitir facturas.
                @else
                    Se agotó el rango de numeración autorizado. No se pueden emitir facturas.
                @endif
            </div>
        </div>
    @elseif ($config && ($diasCai <= 30 || $restantes <= 20))
        <div class="alert alert-warning hvm-alerta">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>Atención: el CAI vence en {{ $diasCai }} día(s) y quedan {{ $restantes }} número(s) disponibles.</div>
        </div>
    @endif

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="card hvm-kpi hvm-kpi-verde"><div class="card-body">
                <div><div class="hvm-kpi-label">Disponibles</div><div class="hvm-kpi-value">{{ $porEstado['Disponible'] ?? 0 }}</div></div>
                <span class="hvm-kpi-icono"><i class="bi bi-door-open"></i></span>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card hvm-kpi hvm-kpi-ambar"><div class="card-body">
                <div><div class="hvm-kpi-label">Reservadas</div><div class="hvm-kpi-value">{{ $porEstado['Reservada'] ?? 0 }}</div></div>
                <span class="hvm-kpi-icono"><i class="bi bi-bookmark-check"></i></span>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card hvm-kpi hvm-kpi-rojo"><div class="card-body">
                <div><div class="hvm-kpi-label">Ocupadas</div><div class="hvm-kpi-value">{{ $porEstado['Ocupada'] ?? 0 }}</div></div>
                <span class="hvm-kpi-icono"><i class="bi bi-door-closed-fill"></i></span>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card hvm-kpi hvm-kpi-gris"><div class="card-body">
                <div><div class="hvm-kpi-label">Mantenimiento</div><div class="hvm-kpi-value">{{ $porEstado['Mantenimiento'] ?? 0 }}</div><div class="small text-muted">{{ $porEstado['Sucia'] ?? 0 }} por limpiar</div></div>
                <span class="hvm-kpi-icono"><i class="bi bi-wrench-adjustable"></i></span>
            </div></div>
        </div>
    </div>

    <div class="card hvm-total mb-4">
        <div class="card-body d-flex flex-wrap align-items-center gap-3">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-danger-subtle text-danger" style="width:44px;height:44px">
                <i class="bi bi-buildings"></i>
            </span>
            <div class="flex-grow-1" style="min-width: 220px">
                <div class="fw-semibold">Total de habitaciones del hotel</div>
                <div class="small text-muted">Ocupación actual: <b>{{ $ocupacion }} %</b> (reservadas y ocupadas)</div>
                <div class="hvm-barra-ocupacion mt-2"><div style="width: {{ $ocupacion }}%"></div></div>
            </div>
            <span class="hvm-total-numero">{{ $totalHabitaciones }}</span>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="row g-3">
                <div class="col-sm-6">
                    <a href="{{ route('reservaciones.index', ['estado' => 'Activa']) }}" class="hvm-kpi-link">
                        <div class="card hvm-kpi hvm-kpi-azul"><div class="card-body">
                            <div>
                                <div class="hvm-kpi-label">Reservaciones activas</div>
                                <div class="hvm-kpi-value">{{ $activas }}</div>
                                <div class="small text-muted">en curso o por llegar</div>
                            </div>
                            <span class="hvm-kpi-icono"><i class="bi bi-calendar-check"></i></span>
                        </div></div>
                    </a>
                </div>
                <div class="col-sm-6">
                    <a href="{{ route('facturas.index', ['estado' => 'Emitida']) }}" class="hvm-kpi-link">
                        <div class="card hvm-kpi hvm-kpi-rojo"><div class="card-body">
                            <div>
                                <div class="hvm-kpi-label">Facturas del mes</div>
                                <div class="hvm-kpi-value">{{ $facturasMes }}</div>
                                <div class="small text-muted">emitidas este mes</div>
                            </div>
                            <span class="hvm-kpi-icono"><i class="bi bi-receipt-cutoff"></i></span>
                        </div></div>
                    </a>
                </div>
                <div class="col-12">
                    <div class="card hvm-kpi hvm-kpi-verde"><div class="card-body">
                        <div>
                            <div class="hvm-kpi-label">Facturado en el mes</div>
                            <div class="hvm-kpi-value">L {{ number_format($ingresosMes, 2) }}</div>
                            <div class="small text-muted">suma de facturas emitidas (ISV y tasa turística incluidos)</div>
                            <a href="{{ route('reportes.facturacion') }}" class="small">Ver todos los meses y el total del año</a>
                        </div>
                        <span class="hvm-kpi-icono"><i class="bi bi-cash-stack"></i></span>
                    </div></div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold mb-3">Accesos rápidos</h2>
                    <div class="d-grid gap-2 hvm-accesos">
                        <a href="{{ route('reservaciones.create') }}" class="btn"><i class="bi bi-calendar-plus"></i> Nueva reservación</a>
                        <a href="{{ route('clientes.create') }}" class="btn"><i class="bi bi-person-plus"></i> Registrar cliente</a>
                        <a href="{{ route('habitaciones.index') }}" class="btn"><i class="bi bi-door-closed"></i> Ver habitaciones</a>
                        <a href="{{ route('facturas.index') }}" class="btn"><i class="bi bi-receipt-cutoff"></i> Facturas</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-end mt-4 mb-3">
        <div>
            <div class="hvm-tag">Recepción</div>
            <h2 class="h5 fw-bold mb-0">Próximas llegadas</h2>
        </div>
        <a href="{{ route('reservaciones.index') }}" class="small">Ver todas <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th>Cliente</th><th>Habitación</th><th>Entrada</th><th>Salida</th><th class="text-end">Total</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($llegadas as $r)
                        <tr>
                            <td>{{ $r->cliente->nombre }} {{ $r->cliente->apellido }}</td>
                            <td>{{ $r->habitacion->numero }}</td>
                            <td>{{ $r->fecha_entrada->format('d/m/Y') }}</td>
                            <td>{{ $r->fecha_salida->format('d/m/Y') }}</td>
                            <td class="text-end hvm-monto">L {{ number_format($r->total, 2) }}</td>
                            <td class="text-end"><a href="{{ route('reservaciones.show', $r) }}" class="btn btn-sm btn-outline-primary">Ver</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No hay llegadas próximas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($tipos->isNotEmpty())
        <div class="d-flex justify-content-between align-items-end mt-4 mb-3">
            <div>
                <div class="hvm-tag">Hotel Vista Mar</div>
                <h2 class="h5 fw-bold mb-0">Nuestras habitaciones</h2>
            </div>
            <a href="{{ route('habitaciones.index') }}" class="small">Administrar habitaciones <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            @foreach ($tipos as $t)
                <div class="col-sm-6 col-xl-3">
                    <div class="card h-100 overflow-hidden">
                        <div class="hvm-foto-marco">
                            <img src="{{ asset('img/habitaciones/' . ($fotos[$t->tipo] ?? 'generica.svg')) }}"
                                 alt="{{ $t->tipo }}" class="hvm-foto" loading="lazy">
                            <span class="hvm-foto-precio">Desde L {{ number_format($t->precio, 0) }} / noche</span>
                            <span class="hvm-foto-etiqueta">{{ (int) $t->libres }} disponible(s) ahora</span>
                        </div>
                        <div class="card-body">
                            <h3 class="h6 fw-bold mb-1">{{ $t->tipo }}</h3>
                            <div class="small"><i class="bi bi-people text-danger"></i> Hasta {{ $t->capacidad }} persona(s)</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
