@extends('layouts.app')

@section('titulo', 'Editar habitación | Hotel Vista Mar')

@section('contenido')
    <h1 class="h3 mb-3">Editar habitación {{ $habitacion->numero }}</h1>

    <form method="POST" action="{{ route('habitaciones.update', $habitacion) }}" class="card card-body">
        @csrf
        @method('PUT')

        @include('habitaciones._form')

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ route('habitaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection