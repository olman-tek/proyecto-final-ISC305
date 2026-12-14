@extends('layouts.app')

@section('titulo', 'Servicios adicionales | Hotel Vista Mar')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Servicios adicionales</h1>
        <a href="{{ route('servicios.create') }}" class="btn btn-primary">Nuevo servicio</a>
    </div>

    @include('servicios._filtros')

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($servicios as $s)
                        <tr>
                            <td>{{ $s->nombre }}</td>
                            <td>{{ $s->categoria }}</td>
                            <td>L {{ number_format($s->precio, 2) }}</td>
                            <td class="text-end">
                                <a href="{{ route('servicios.show', $s) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                <a href="{{ route('servicios.edit', $s) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                        data-action="{{ route('servicios.destroy', $s) }}"
                                        data-nombre="{{ $s->nombre }}">Eliminar</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No se encontraron servicios con esos criterios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $servicios->links() }}
    </div>
    @include('servicios._modal_eliminar')
@endsection
