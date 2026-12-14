@extends('layouts.app')

@section('titulo', $servicio->nombre . ' | Hotel Vista Mar')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ $servicio->nombre }}</h1>
        <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>
    <div class="card card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Categoría</dt><dd class="col-sm-9">{{ $servicio->categoria }}</dd>
            <dt class="col-sm-3">Precio</dt><dd class="col-sm-9">L {{ number_format($servicio->precio, 2) }}</dd>
        </dl>
    </div>
@endsection
