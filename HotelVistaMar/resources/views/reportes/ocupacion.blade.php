@extends('layouts.app')

@section('titulo', 'Reporte de ocupación | Hotel Vista Mar')

@section('contenido')
    @include('reportes._menu')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Ocupación por mes</h1>
        <form method="GET" action="{{ route('reportes.ocupacion') }}" class="d-flex align-items-center gap-2">
            <label for="anio" class="form-label mb-0 small text-muted">Año</label>
            <select id="anio" name="anio" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                @foreach ($anios as $a)
                    <option value="{{ $a }}" @selected($a === $anio)>{{ $a }}</option>
                @endforeach
            </select>
            <noscript><button class="btn btn-sm btn-primary">Ver</button></noscript>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card hvm-kpi hvm-kpi-azul"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Ocupación de {{ $anio }}</div>
                    <div class="hvm-kpi-value">{{ number_format($porcentajeAnual, 1) }}%</div>
                    <div class="small text-muted">noches vendidas / disponibles</div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-graph-up"></i></span>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card hvm-kpi hvm-kpi-verde"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Noches vendidas</div>
                    <div class="hvm-kpi-value">{{ number_format($totalNoches) }}</div>
                    <div class="small text-muted">de {{ number_format($totalDisponibles) }} disponibles</div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-moon-stars"></i></span>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card hvm-kpi hvm-kpi-gris"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Habitaciones</div>
                    <div class="hvm-kpi-value">{{ $habitaciones }}</div>
                    <div class="small text-muted">en el inventario</div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-door-open"></i></span>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card hvm-kpi hvm-kpi-ambar"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Mejor mes</div>
                    <div class="hvm-kpi-value">{{ $mejorMes['porcentaje'] > 0 ? $mejorMes['mes'] : '—' }}</div>
                    <div class="small text-muted">
                        {{ $mejorMes['porcentaje'] > 0 ? number_format($mejorMes['porcentaje'], 1) . '% de ocupación' : 'sin reservaciones' }}
                    </div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-trophy"></i></span>
            </div></div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-white fw-semibold">Porcentaje de ocupación por mes</div>
        <div class="card-body">
            @foreach ($meses as $m)
                <div class="hvm-barra-fila">
                    <span>{{ $m['mes'] }}</span>
                    <div class="hvm-barra-fondo">
                        <div class="hvm-barra" style="width: {{ min(100, round($m['porcentaje'])) }}%"></div>
                    </div>
                    <span class="hvm-barra-texto">{{ number_format($m['porcentaje'], 1) }}%</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mes</th>
                        <th class="text-end">Noches vendidas</th>
                        <th class="text-end">Noches disponibles</th>
                        <th class="text-end">Ocupación</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($meses as $m)
                        <tr @class(['text-muted' => $m['noches'] === 0])>
                            <td>{{ $m['mes'] }}</td>
                            <td class="text-end">{{ number_format($m['noches']) }}</td>
                            <td class="text-end">{{ number_format($m['disponibles']) }}</td>
                            <td class="text-end">{{ number_format($m['porcentaje'], 1) }}%</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td>Total {{ $anio }}</td>
                        <td class="text-end">{{ number_format($totalNoches) }}</td>
                        <td class="text-end">{{ number_format($totalDisponibles) }}</td>
                        <td class="text-end">{{ number_format($porcentajeAnual, 1) }}%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <p class="small text-muted mt-2">Cuenta las noches de las reservaciones activas y finalizadas; las canceladas no se incluyen.</p>
@endsection
