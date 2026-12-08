@extends('layouts.app')

@section('titulo', 'Editar servicio | Hotel Vista Mar')

@section('contenido')
    <h1 class="h3 mb-3">Editar servicio: {{ $servicio->nombre }}</h1>

    <form method="POST" action="{{ route('servicios.update', $servicio) }}" class="card card-body">
        @csrf
        @method('PUT')

        @include('servicios._form')

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection