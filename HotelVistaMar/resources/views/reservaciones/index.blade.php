@extends('layouts.app')

@section('titulo', 'Reservaciones | Hotel Vista Mar')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Reservaciones</h1>
        <a href="{{ route('reservaciones.create') }}" class="btn btn-primary">Nueva reservación</a>
    </div>

    <form method="GET" action="{{ route('reservaciones.index') }}" class="card card-body mb-3">
        <div class="row g-2">
            <div class="col-12 col-md-4">
                <input type="text" name="buscar" value="{{ $buscar }}"
                       class="form-control" placeholder="Buscar por cliente, identidad o habitación">
            </div>
            <div class="col-6 col-md-3">
                <select name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    @foreach ($estados as $e)
                        <option value="{{ $e }}" @selected($estado === $e)>{{ $e }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <input type="date" name="desde" value="{{ $desde }}" class="form-control"
                       title="Entrada desde">
            </div>
            <div class="col-6 col-md-3">
                <select name="canal" class="form-select"><option value="">Todos los canales</option>@foreach ($canales as $c)<option value="{{ $c }}" @selected($canal === $c)>{{ $c }}</option>@endforeach</select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Filtrar</button>
                <a href="{{ route('reservaciones.index') }}" class="btn btn-outline-secondary flex-fill">Limpiar</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Habitación</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>Canal</th>
                        <th>Huéspedes</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservaciones as $r)
                        <tr>
                            <td>{{ $r->id }}</td>
                            <td>{{ $r->cliente->nombre }} {{ $r->cliente->apellido }}</td>
                            <td>{{ $r->habitacion->numero }}</td>
                            <td>{{ $r->fecha_entrada->format('d/m/Y') }}</td>
                            <td>{{ $r->fecha_salida->format('d/m/Y') }}</td>
                            <td>{{ $r->canal }}</td>
                            <td>{{ $r->num_huespedes }}</td>
                            <td>L {{ number_format($r->total, 2) }}</td>
                            <td>
                                <span class="badge text-bg-{{ match ($r->estado) {
                                    'Activa' => 'success',
                                    'Finalizada' => 'secondary',
                                    default => 'danger',
                                } }}">{{ $r->estado }}</span>
                            </td>
                            
                            <td class="text-end">
                                <a href="{{ route('reservaciones.show', $r) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                @if ($r->puedeEditarse())
                                <a href="{{ route('reservaciones.edit', $r) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                                 @endif
                                {{-- NUEVO: solo aparece si la reservación está cancelada --}}
                                @if ($r->puedeEliminarse())
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                            data-action="{{ route('reservaciones.destroy', $r) }}"
                                            data-numero="#{{ $r->id }}">Eliminar</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                No se encontraron reservaciones con esos criterios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $reservaciones->links() }}
    </div>

    {{-- NUEVO: modal de confirmación para eliminar --}}
    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="formEliminar" class="modal-content">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Eliminar reservación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    ¿Seguro que querés eliminar la reservación <strong id="numeroEliminar"></strong>?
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
