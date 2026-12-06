@extends('layouts.app')

@section('titulo', 'Habitación ' . $habitacion->numero . ' | Hotel Vista Mar')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Habitación {{ $habitacion->numero }}</h1>
        <span class="badge text-bg-{{ $habitacion->estado === 'Disponible' ? 'success' : 'secondary' }} fs-6">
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
        </dl>
    </div>

    <div class="mt-3">
        <a href="{{ route('habitaciones.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>
@endsection