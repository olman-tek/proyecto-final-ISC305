@extends('layouts.app')

@section('titulo', 'Nueva habitación | Hotel Vista Mar')

@section('contenido')
    <h1 class="h3 mb-3">Nueva habitación</h1>

    <form method="POST" action="{{ route('habitaciones.store') }}" class="card card-body">
        @csrf

        @include('habitaciones._form')

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('habitaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection