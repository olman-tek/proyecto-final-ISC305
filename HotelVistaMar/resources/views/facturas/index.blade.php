@extends('layouts.app')

@section('titulo', 'Facturación | Hotel Vista Mar')

@section('contenido')
    <h1 class="h3 mb-3">Facturación</h1>

    @if ($config)
        @php
            $dias = (int) now()->startOfDay()->diffInDays($config->fecha_limite, false);
            $restantes = $config->rango_final - $config->siguiente_numero + 1;
        @endphp
        @if ($dias < 0)
            <div class="alert alert-danger">El CAI venció el {{ $config->fecha_limite->format('d/m/Y') }}. No se pueden emitir facturas.</div>
        @elseif ($restantes <= 0)
            <div class="alert alert-danger">Se agotó el rango de numeración autorizado.</div>
        @elseif ($dias <= 30 || $restantes <= 20)
            <div class="alert alert-warning">
                Atención: el CAI vence en {{ $dias }} día(s) y quedan {{ $restantes }} número(s) disponibles.
            </div>
        @endif
    @else
        <div class="alert alert-danger">Falta la configuración fiscal del hotel.</div>
    @endif

    <form method="GET" action="{{ route('facturas.index') }}" class="card card-body mb-3">
        <div class="row g-2">
            <div class="col-12 col-md-4">
                <input type="text" name="buscar" value="{{ $buscar }}"
                       class="form-control" placeholder="Buscar por número, cliente o RTN">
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
                       title="Creada desde">
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Filtrar</button>
                <a href="{{ route('facturas.index') }}" class="btn btn-outline-secondary flex-fill">Limpiar</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Número</th>
                        <th>Cliente</th>
                        <th>Emisión</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($facturas as $f)
                        <tr>
                            <td>{{ $f->numero ?? 'Sin número (borrador)' }}</td>
                            <td>{{ $f->nombre_cliente }}</td>
                            <td>{{ $f->fecha_emision?->format('d/m/Y') ?? '-' }}</td>
                            <td>L {{ number_format($f->total, 2) }}</td>
                            <td>
                                <span class="badge text-bg-{{ match ($f->estado) {
                                    'Emitida' => 'success',
                                    'Anulada' => 'danger',
                                    default => 'warning',
                                } }}">{{ $f->estado }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('facturas.show', $f) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                @if ($f->puedeEliminarse())
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal" data-bs-target="#modalEliminar"
                                            data-action="{{ route('facturas.destroy', $f) }}"
                                            data-numero="del cliente {{ $f->nombre_cliente }}">Eliminar</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No se encontraron facturas con esos criterios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $facturas->links() }}
    </div>

    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="formEliminar" class="modal-content">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Eliminar borrador</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    ¿Seguro que querés eliminar el borrador <strong id="numeroEliminar"></strong>?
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