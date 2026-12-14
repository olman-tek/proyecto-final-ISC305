@extends('layouts.app')

@section('titulo', 'Habitaciones | Hotel Vista Mar')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Habitaciones</h1>
        <a href="{{ route('habitaciones.create') }}" class="btn btn-primary">Nueva habitación</a>
    </div>

    <form method="GET" action="{{ route('habitaciones.index') }}" class="card card-body mb-3">
        <div class="row g-2">
            <div class="col-12 col-md-4">
                <input type="text" name="buscar" value="{{ $buscar }}"
                       class="form-control" placeholder="Buscar por número">
            </div>
            <div class="col-6 col-md-3">
                <select name="tipo" class="form-select">
                    <option value="">Todos los tipos</option>
                    @foreach ($tipos as $t)
                        <option value="{{ $t }}" @selected($tipo === $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    @foreach ($estados as $e)
                        <option value="{{ $e }}" @selected($estado === $e)>{{ $e }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Filtrar</button>
                <a href="{{ route('habitaciones.index') }}" class="btn btn-outline-secondary flex-fill">Limpiar</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Número</th>
                        <th>Tipo</th>
                        <th>Piso</th>
                        <th>Capacidad</th>
                        <th>Precio por noche</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($habitaciones as $h)
                        <tr>
                            <td>{{ $h->numero }}</td>
                            <td>{{ $h->tipo }}</td>
                            <td>{{ $h->piso ?? '—' }}</td>
                            <td>{{ $h->capacidad }}</td>
                            <td>L {{ number_format($h->precio_noche, 2) }}</td>
                            <td>
                                <span class="badge text-bg-{{ $h->claseEstado() }}">
                                    {{ $h->estado }}
                                </span>
                            </td>
                                <td class="text-end">
                                @if ($h->puedeLimpiarse())
                                    <form method="POST" action="{{ route('habitaciones.limpiar', $h) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success">Marcar limpia</button>
                                    </form>
                                @endif
                                <a href="{{ route('habitaciones.show', $h) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                <a href="{{ route('habitaciones.edit', $h) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                        data-action="{{ route('habitaciones.destroy', $h) }}"
                                        data-numero="{{ $h->numero }}">Eliminar</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No se encontraron habitaciones con esos criterios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $habitaciones->links() }}
    </div>
    
    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="formEliminar" class="modal-content">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Eliminar habitación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    ¿Seguro que querés eliminar la habitación <strong id="numeroEliminar"></strong>?
                    Esta acción no se puede deshacer.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Sí, eliminar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('modalEliminar').addEventListener('show.bs.modal', function (event) {
            const boton = event.relatedTarget;
            document.getElementById('formEliminar').action = boton.dataset.action;
            document.getElementById('numeroEliminar').textContent = boton.dataset.numero;
        });
    </script>    
@endsection
