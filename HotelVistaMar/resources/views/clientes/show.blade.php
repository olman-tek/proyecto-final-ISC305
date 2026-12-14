@extends('layouts.app')

@section('titulo', $cliente->nombre . ' ' . $cliente->apellido . ' | Hotel Vista Mar')

@php
    $claseReservacion = ['Activa' => 'success', 'Finalizada' => 'secondary', 'Cancelada' => 'danger'];
    $claseFactura = ['Borrador' => 'secondary', 'Emitida' => 'success', 'Anulada' => 'danger'];
@endphp

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">{{ $cliente->nombre }} {{ $cliente->apellido }}</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-outline-warning">Editar</a>
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Identidad</dt>
                <dd class="col-sm-9">{{ $cliente->identidad }}</dd>

                <dt class="col-sm-3">RTN</dt>
                <dd class="col-sm-9">{{ $cliente->rtn ?: '—' }}</dd>

                <dt class="col-sm-3">Teléfono</dt>
                <dd class="col-sm-9">{{ $cliente->telefono ?: '—' }}</dd>

                <dt class="col-sm-3">Correo</dt>
                <dd class="col-sm-9">{{ $cliente->correo ?: '—' }}</dd>
                <dt class="col-sm-3">País</dt>
                <dd class="col-sm-9">{{ $cliente->pais }}</dd>
            </dl>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            <div class="card hvm-kpi hvm-kpi-azul"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Reservaciones</div>
                    <div class="hvm-kpi-value">{{ $reservaciones->count() }}</div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-calendar-check"></i></span>
            </div></div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card hvm-kpi hvm-kpi-ambar"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Noches hospedado</div>
                    <div class="hvm-kpi-value">{{ $noches }}</div>
                    <div class="small text-muted">en estadías finalizadas</div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-moon-stars"></i></span>
            </div></div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card hvm-kpi hvm-kpi-verde"><div class="card-body">
                <div>
                    <div class="hvm-kpi-label">Total facturado</div>
                    <div class="hvm-kpi-value">L {{ number_format($facturado, 2) }}</div>
                    <div class="small text-muted">facturas emitidas</div>
                </div>
                <span class="hvm-kpi-icono"><i class="bi bi-cash-stack"></i></span>
            </div></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold">Historial de reservaciones</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>N.º</th>
                        <th>Habitación</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th class="text-end">Total</th>
                        <th>Estado</th>
                        <th class="text-end">Detalle</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservaciones as $r)
                        <tr>
                            <td>#{{ $r->id }}</td>
                            <td>{{ $r->habitacion->numero }} - {{ $r->habitacion->tipo }}</td>
                            <td>{{ $r->fecha_entrada->format('d/m/Y') }}</td>
                            <td>{{ $r->fecha_salida->format('d/m/Y') }}</td>
                            <td class="text-end">L {{ number_format($r->total, 2) }}</td>
                            <td><span class="badge text-bg-{{ $claseReservacion[$r->estado] ?? 'secondary' }}">{{ $r->estado }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('reservaciones.show', $r) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Este cliente todavía no tiene reservaciones.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white fw-semibold">Facturas</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Número</th>
                        <th>Fecha de emisión</th>
                        <th class="text-end">Total</th>
                        <th>Estado</th>
                        <th class="text-end">Detalle</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($facturas as $f)
                        <tr>
                            <td>{{ $f->numero ?: 'Sin número (borrador)' }}</td>
                            <td>{{ $f->fecha_emision ? $f->fecha_emision->format('d/m/Y') : '—' }}</td>
                            <td class="text-end">L {{ number_format($f->total, 2) }}</td>
                            <td><span class="badge text-bg-{{ $claseFactura[$f->estado] ?? 'secondary' }}">{{ $f->estado }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('facturas.show', $f) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Este cliente todavía no tiene facturas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
