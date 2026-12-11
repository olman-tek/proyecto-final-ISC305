@extends('layouts.app')

@section('titulo', 'Reservación #' . $reservacion->id . ' | Hotel Vista Mar')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Reservación #{{ $reservacion->id }}</h1>
        <a href="{{ route('reservaciones.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Cliente</dt>
                <dd class="col-sm-9">{{ $reservacion->cliente->nombre }} {{ $reservacion->cliente->apellido }}
                    ({{ $reservacion->cliente->identidad }})</dd>

                <dt class="col-sm-3">Habitación</dt>
                <dd class="col-sm-9">{{ $reservacion->habitacion->numero }} - {{ $reservacion->habitacion->tipo }}</dd>

                <dt class="col-sm-3">Entrada</dt>
                <dd class="col-sm-9">{{ $reservacion->fecha_entrada->format('d/m/Y') }}</dd>

                <dt class="col-sm-3">Salida</dt>
                <dd class="col-sm-9">{{ $reservacion->fecha_salida->format('d/m/Y') }}</dd>

                <dt class="col-sm-3">Noches</dt>
                <dd class="col-sm-9">{{ $reservacion->noches }}</dd>

                <dt class="col-sm-3">Estado</dt>
                <dd class="col-sm-9">{{ $reservacion->estado }}</dd>

                @if ($reservacion->observaciones)
                    <dt class="col-sm-3">Observaciones</dt>
                    <dd class="col-sm-9">{{ $reservacion->observaciones }}</dd>
                @endif
            </dl>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Concepto</th>
                        <th class="text-end">Cantidad</th>
                        <th class="text-end">Precio</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Alojamiento (habitación {{ $reservacion->habitacion->numero }})</td>
                        <td class="text-end">{{ $reservacion->noches }} noches</td>
                        <td class="text-end">L {{ number_format($reservacion->precio_noche, 2) }}</td>
                        <td class="text-end">L {{ number_format($reservacion->total_alojamiento, 2) }}</td>
                    </tr>
                    @foreach ($reservacion->servicios as $s)
                        <tr>
                            <td>{{ $s->nombre }}</td>
                            <td class="text-end">{{ $s->pivot->cantidad }}</td>
                            <td class="text-end">L {{ number_format($s->pivot->precio_unitario, 2) }}</td>
                            <td class="text-end">L {{ number_format($s->pivot->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <th colspan="3" class="text-end">Total</th>
                        <th class="text-end">L {{ number_format($reservacion->total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection