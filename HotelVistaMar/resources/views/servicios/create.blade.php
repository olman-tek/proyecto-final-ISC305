@extends('layouts.app')

@section('titulo', 'Nuevo servicio | Hotel Vista Mar')

@section('contenido')
    <h1 class="h3 mb-3">Nuevo servicio</h1>

    <form method="POST" action="{{ route('servicios.store') }}" class="card card-body">
        @csrf

        @include('servicios._form')

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection