@extends('layouts.app')

@section('titulo', 'Reservación #' . $reservacion->id . ' | Hotel Vista Mar')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Reservación #{{ $reservacion->id }}</h1>
        <a href="{{ route('reservaciones.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Cliente</dt>
                <dd class="col-sm-9">{{ $reservacion->cliente->nombre }} {{ $reservacion->cliente->apellido }}
                    ({{ $reservacion->cliente->identidad }})</dd>

                <dt class="col-sm-3">Habitación</dt>
                <dd class="col-sm-9">{{ $reservacion->habitacion->numero }} - {{ $reservacion->habitacion->tipo }}</dd>

                <dt class="col-sm-3">Entrada</dt>
                <dd class="col-sm-9">{{ $reservacion->fecha_entrada->format('d/m/Y') }}</dd>

                <dt class="col-sm-3">Salida</dt>
                <dd class="col-sm-9">{{ $reservacion->fecha_salida->format('d/m/Y') }}</dd>

                <dt class="col-sm-3">Noches</dt>
                <dd class="col-sm-9">{{ $reservacion->noches }}</dd>

                <dt class="col-sm-3">Estado</dt>
                <dd class="col-sm-9">{{ $reservacion->estado }}</dd>
                <dt class="col-sm-3">Canal</dt>
                <dd class="col-sm-9">{{ $reservacion->canal }}</dd>
                <dt class="col-sm-3">Huéspedes</dt>
                <dd class="col-sm-9">{{ $reservacion->num_huespedes }}</dd>

                @if ($reservacion->observaciones)
                    <dt class="col-sm-3">Observaciones</dt>
                    <dd class="col-sm-9">{{ $reservacion->observaciones }}</dd>
                @endif
            </dl>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
        @if ($reservacion->puedeEditarse())
            <a href="{{ route('reservaciones.edit', $reservacion) }}" class="btn btn-warning">Editar</a>
        @endif

        @if ($reservacion->estado === 'Activa')
            <button type="button" class="btn btn-success"
                    data-bs-toggle="modal" data-bs-target="#modalAccion"
                    data-action="{{ route('reservaciones.finalizar', $reservacion) }}"
                    data-titulo="Finalizar reservación"
                    data-mensaje="¿Confirmás el check-out de esta reservación? La habitación quedará disponible."
                    data-boton="Sí, finalizar" data-clase="btn-success">Finalizar (check-out)</button>
            <button type="button" class="btn btn-outline-danger"
                    data-bs-toggle="modal" data-bs-target="#modalAccion"
                    data-action="{{ route('reservaciones.cancelar', $reservacion) }}"
                    data-titulo="Cancelar reservación"
                    data-mensaje="¿Seguro que querés cancelar esta reservación? La habitación quedará disponible."
                    data-boton="Sí, cancelar" data-clase="btn-danger">Cancelar reservación</button>
        @endif

        @if ($reservacion->estado !== 'Cancelada')
            <form method="POST" action="{{ route('reservaciones.facturar', $reservacion) }}">
                @csrf
                <button type="submit" class="btn btn-outline-primary">Generar factura</button>
            </form>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Concepto</th>
                        <th class="text-end">Cantidad</th>
                        <th class="text-end">Precio</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Alojamiento (habitación {{ $reservacion->habitacion->numero }})</td>
                        <td class="text-end">{{ $reservacion->noches }} noches</td>
                        <td class="text-end">L {{ number_format($reservacion->precio_noche, 2) }}</td>
                        <td class="text-end">L {{ number_format($reservacion->total_alojamiento, 2) }}</td>
                    </tr>
                    @foreach ($reservacion->servicios as $s)
                        <tr>
                            <td>{{ $s->nombre }}</td>
                            <td class="text-end">{{ $s->pivot->cantidad }}</td>
                            <td class="text-end">L {{ number_format($s->pivot->precio_unitario, 2) }}</td>
                            <td class="text-end">L {{ number_format($s->pivot->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <th colspan="3" class="text-end">Total</th>
                        <th class="text-end">L {{ number_format($reservacion->total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalAccion" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="formAccion" class="modal-content">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title" id="accionTitulo"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body" id="accionMensaje"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Volver</button>
                    <button type="submit" class="btn" id="accionBoton"></button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('modalAccion').addEventListener('show.bs.modal', function (event) {
            const b = event.relatedTarget;
            document.getElementById('formAccion').action = b.dataset.action;
            document.getElementById('accionTitulo').textContent = b.dataset.titulo;
            document.getElementById('accionMensaje').textContent = b.dataset.mensaje;
            const boton = document.getElementById('accionBoton');
            boton.textContent = b.dataset.boton;
            boton.className = 'btn ' + b.dataset.clase;
        });
    </script>
@endsection
