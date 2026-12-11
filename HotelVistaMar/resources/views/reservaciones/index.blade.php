@extends('layouts.app')

@section('titulo', 'Reservaciones | Hotel Vista Mar')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Reservaciones</h1>
        <a href="{{ route('reservaciones.create') }}" class="btn btn-primary">Nueva reservación</a>
    </div>

    <form method="GET" action="{{ route('reservaciones.index') }}" class="card card-body mb-3">
        <div class="row g-2">
            <div class="col-12 col-md-4">
                <input type="text" name="buscar" value="{{ $buscar }}"
                       class="form-control" placeholder="Buscar por cliente, identidad o habitación">
            </div>
            <div class="col-6 col-md-3">
                <select name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    @foreach ($estados as $e)
                        <option value="{{ $e }}" @selected($estado === $e)>{{ $e }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <input type="date" name="desde" value="{{ $desde }}" class="form-control"
                       title="Entrada desde">
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Filtrar</button>
                <a href="{{ route('reservaciones.index') }}" class="btn btn-outline-secondary flex-fill">Limpiar</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Habitación</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservaciones as $r)
                        <tr>
                            <td>{{ $r->id }}</td>
                            <td>{{ $r->cliente->nombre }} {{ $r->cliente->apellido }}</td>
                            <td>{{ $r->habitacion->numero }}</td>
                            <td>{{ $r->fecha_entrada->format('d/m/Y') }}</td>
                            <td>{{ $r->fecha_salida->format('d/m/Y') }}</td>
                            <td>L {{ number_format($r->total, 2) }}</td>
                            <td>
                                <span class="badge text-bg-{{ match ($r->estado) {
                                    'Activa' => 'success',
                                    'Finalizada' => 'secondary',
                                    default => 'danger',
                                } }}">{{ $r->estado }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('reservaciones.show', $r) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No se encontraron reservaciones con esos criterios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $reservaciones->links() }}
    </div>
@endsection