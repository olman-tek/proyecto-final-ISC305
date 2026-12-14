@extends('layouts.app')

@section('titulo', 'Reporte de facturación | Hotel Vista Mar')

@section('contenido')
    @include('reportes._menu')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Facturación por mes</h1>
        <form method="GET" action="{{ route('reportes.facturacion') }}" class="d-flex align-items-center gap-2">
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
            <div class="card hvm-kpi hvm-kpi-verde"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Facturado en {{ $anio }}</div>
                    <div class="hvm-kpi-value">L {{ number_format($totales['total'], 2) }}</div>
                    <div class="small text-muted">con ISV y tasa turística</div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-cash-stack"></i></span>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card hvm-kpi hvm-kpi-azul"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Ingreso del hotel</div>
                    <div class="hvm-kpi-value">L {{ number_format($totales['subtotal'], 2) }}</div>
                    <div class="small text-muted">sin impuestos</div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-wallet2"></i></span>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card hvm-kpi hvm-kpi-rojo"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Facturas emitidas</div>
                    <div class="hvm-kpi-value">{{ $totales['facturas'] }}</div>
                    <div class="small text-muted">{{ $anuladas }} anulada(s) no cuentan</div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-receipt-cutoff"></i></span>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card hvm-kpi hvm-kpi-ambar"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Mejor mes</div>
                    <div class="hvm-kpi-value">{{ $mejorMes['total'] > 0 ? $mejorMes['mes'] : '—' }}</div>
                    <div class="small text-muted">
                        {{ $mejorMes['total'] > 0 ? 'L ' . number_format($mejorMes['total'], 2) : 'sin facturas' }}
                    </div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-trophy"></i></span>
            </div></div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-white fw-semibold">Total facturado por mes</div>
        <div class="card-body">
            @foreach ($meses as $m)
                <div class="hvm-barra-fila">
                    <span>{{ $m['mes'] }}</span>
                    <div class="hvm-barra-fondo">
                        <div class="hvm-barra" style="width: {{ $maximo > 0 ? round($m['total'] / $maximo * 100) : 0 }}%"></div>
                    </div>
                    <span class="hvm-barra-texto">L {{ number_format($m['total'], 2) }}</span>
                </div>
            @endforeach
        </div>
    </div>

    @include('reportes._tabla_meses')
@endsection
