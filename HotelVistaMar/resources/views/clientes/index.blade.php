@extends('layouts.app')

@section('titulo', 'Clientes | Hotel Vista Mar')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Clientes</h1>
        <a href="{{ route('clientes.create') }}" class="btn btn-primary">Nuevo cliente</a>
    </div>

    @include('clientes._filtros')

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Identidad</th>
                        <th>Nombre</th>
                        <th>RTN</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>País</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clientes as $c)
                        <tr>
                            <td>{{ $c->identidad }}</td>
                            <td>{{ $c->nombre }} {{ $c->apellido }}</td>
                            <td>{{ $c->rtn ?: '—' }}</td>
                            <td>{{ $c->telefono ?: '—' }}</td>
                            <td>{{ $c->correo ?: '—' }}</td>
                            <td>{{ $c->pais }}</td>
                            <td class="text-end">
                                <a href="{{ route('clientes.show', $c) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                <a href="{{ route('clientes.edit', $c) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                        data-action="{{ route('clientes.destroy', $c) }}"
                                        data-nombre="{{ $c->nombre }} {{ $c->apellido }}">Eliminar</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No se encontraron clientes con esos criterios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $clientes->links() }}
    </div>
    @include('clientes._modal_eliminar')
@endsection
