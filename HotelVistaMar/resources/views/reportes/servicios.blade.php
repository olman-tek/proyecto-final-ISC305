@extends('layouts.app')

@section('titulo', 'Servicios más vendidos | Hotel Vista Mar')

@section('contenido')
    @include('reportes._menu')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Servicios más vendidos</h1>
        <form method="GET" action="{{ route('reportes.servicios') }}" class="d-flex align-items-center gap-2">
            <label for="anio" class="form-label mb-0 small text-muted">Año</label>
            <select id="anio" name="anio" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                <option value="">Todos los años</option>
                @foreach ($anios as $a)
                    <option value="{{ $a }}" @selected($a === $anio)>{{ $a }}</option>
                @endforeach
            </select>
            <noscript><button class="btn btn-sm btn-primary">Ver</button></noscript>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card hvm-kpi hvm-kpi-verde"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Vendido en servicios</div>
                    <div class="hvm-kpi-value">L {{ number_format($totalVendido, 2) }}</div>
                    <div class="small text-muted">sin impuestos</div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-cash-stack"></i></span>
            </div></div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card hvm-kpi hvm-kpi-azul"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Unidades vendidas</div>
                    <div class="hvm-kpi-value">{{ number_format($unidades) }}</div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-bag-check"></i></span>
            </div></div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card hvm-kpi hvm-kpi-ambar"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Servicio líder</div>
                    <div class="hvm-kpi-value">{{ $filas->isNotEmpty() ? $filas->first()->nombre : '—' }}</div>
                    <div class="small text-muted">
                        {{ $filas->isNotEmpty() ? 'L ' . number_format((float) $filas->first()->total, 2) : 'sin ventas' }}
                    </div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-trophy"></i></span>
            </div></div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-white fw-semibold">Ingreso por servicio</div>
        <div class="card-body">
            @forelse ($filas as $f)
                <div class="hvm-barra-fila">
                    <span>{{ $f->nombre }}</span>
                    <div class="hvm-barra-fondo">
                        <div class="hvm-barra" style="width: {{ $maximo > 0 ? round((float) $f->total / $maximo * 100) : 0 }}%"></div>
                    </div>
                    <span class="hvm-barra-texto">L {{ number_format((float) $f->total, 2) }}</span>
                </div>
            @empty
                <p class="text-muted mb-0">No hay servicios vendidos en el período elegido.</p>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Servicio</th>
                        <th class="text-end">Unidades</th>
                        <th class="text-end">Reservaciones</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($filas as $f)
                        <tr>
                            <td>{{ $f->nombre }}</td>
                            <td class="text-end">{{ number_format((int) $f->cantidad) }}</td>
                            <td class="text-end">{{ number_format((int) $f->reservaciones) }}</td>
                            <td class="text-end">L {{ number_format((float) $f->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No hay servicios vendidos en el período elegido.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <p class="small text-muted mt-2">No incluye reservaciones canceladas. El año se toma de la fecha de entrada.</p>
@endsection
