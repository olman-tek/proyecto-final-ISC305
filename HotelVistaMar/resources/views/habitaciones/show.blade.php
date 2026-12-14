@extends('layouts.app')

@section('titulo', 'Habitación ' . $habitacion->numero . ' | Hotel Vista Mar')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Habitación {{ $habitacion->numero }}</h1>
        <span class="badge text-bg-{{ $habitacion->claseEstado() }} fs-6">
            {{ $habitacion->estado }}
        </span>
    </div>

    <div class="card card-body">
        <dl class="row mb-0">
            <dt class="col-sm-4">Número</dt>
            <dd class="col-sm-8">{{ $habitacion->numero }}</dd>

            <dt class="col-sm-4">Tipo</dt>
            <dd class="col-sm-8">{{ $habitacion->tipo }}</dd>

            <dt class="col-sm-4">Capacidad</dt>
            <dd class="col-sm-8">{{ $habitacion->capacidad }} persona(s)</dd>

            <dt class="col-sm-4">Precio por noche</dt>
            <dd class="col-sm-8">L {{ number_format($habitacion->precio_noche, 2) }}</dd>

            <dt class="col-sm-4">Hora de check-in estándar</dt>
            <dd class="col-sm-8">{{ substr($habitacion->hora_checkin_estandar, 0, 5) }}</dd>

            <dt class="col-sm-4">Descripción</dt>
            <dd class="col-sm-8">{{ $habitacion->descripcion ?: 'Sin descripción.' }}</dd>
            <dt class="col-sm-4">Piso</dt><dd class="col-sm-8">{{ $habitacion->piso ?? '—' }}</dd>
            <dt class="col-sm-4">Observaciones</dt><dd class="col-sm-8">{{ $habitacion->observaciones ?: 'Sin observaciones.' }}</dd>
        </dl>
    </div>

    <div class="mt-3 d-flex flex-wrap gap-2">
        <a href="{{ route('habitaciones.index') }}" class="btn btn-outline-secondary">Volver</a>

        @if ($habitacion->puedeLimpiarse())
            <form method="POST" action="{{ route('habitaciones.limpiar', $habitacion) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-success">Marcar como limpia</button>
            </form>
        @endif

        @if ($habitacion->estado === 'Mantenimiento')
            <form method="POST" action="{{ route('habitaciones.mantenimiento', $habitacion) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline-success">Terminar mantenimiento</button>
            </form>
        @elseif ($habitacion->puedeEnviarseAMantenimiento())
            <form method="POST" action="{{ route('habitaciones.mantenimiento', $habitacion) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline-secondary">Enviar a mantenimiento</button>
            </form>
        @endif
    </div>
@endsection
