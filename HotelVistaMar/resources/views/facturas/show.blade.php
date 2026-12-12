@extends('layouts.app')

@section('titulo', 'Factura | Hotel Vista Mar')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">
            Factura {{ $factura->numero ?? '(borrador)' }}
            <span class="badge text-bg-{{ match ($factura->estado) {
                'Emitida' => 'success',
                'Anulada' => 'danger',
                default => 'warning',
            } }} fs-6">{{ $factura->estado }}</span>
        </h1>
        <a href="{{ route('facturas.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>

    @if ($factura->puedeEmitirse() || $factura->puedeAnularse())
        <div class="d-flex gap-2 mb-3">
            @if ($factura->puedeEmitirse())
                            <a href="{{ route('facturas.edit', $factura) }}" class="btn btn-warning">Editar datos</a>
                <button type="button" class="btn btn-success"
                        data-bs-toggle="modal" data-bs-target="#modalAccion"
                        data-action="{{ route('facturas.emitir', $factura) }}"
                        data-titulo="Emitir factura"
                        data-mensaje="Se asignará el siguiente número del CAI y la factura ya no podrá eliminarse, solo anularse. ¿Continuar?"
                        data-boton="Sí, emitir" data-clase="btn-success">Emitir factura</button>
            @endif
            @if ($factura->puedeAnularse())
                <button type="button" class="btn btn-outline-danger"
                        data-bs-toggle="modal" data-bs-target="#modalAccion"
                        data-action="{{ route('facturas.anular', $factura) }}"
                        data-titulo="Anular factura"
                        data-mensaje="La factura quedará anulada y su número no se reutilizará. ¿Continuar?"
                        data-boton="Sí, anular" data-clase="btn-danger">Anular factura</button>
            @endif
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-12 col-md-6">
                    <h2 class="h6 text-muted">Emisor</h2>
                    <div><strong>{{ $config->razon_social ?? '-' }}</strong></div>
                    <div>RTN: {{ $factura->rtn_emisor ?? $config->rtn ?? '-' }}</div>
                    <div>{{ $config->direccion ?? '' }}</div>
                    <div class="small text-muted">CAI: {{ $factura->cai ?? 'Se asigna al emitir' }}</div>
                </div>
                <div class="col-12 col-md-6">
                    <h2 class="h6 text-muted">Cliente</h2>
                    <div><strong>{{ $factura->nombre_cliente }}</strong></div>
                    <div>RTN: {{ $factura->rtn_cliente ?? 'Consumidor final' }}</div>
                    <div>Fecha de emisión: {{ $factura->fecha_emision?->format('d/m/Y') ?? 'Pendiente' }}</div>
                    <div>Reservación:
                        <a href="{{ route('reservaciones.show', $factura->reservacion_id) }}">#{{ $factura->reservacion_id }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Descripción</th>
                        <th class="text-end">Cantidad</th>
                        <th class="text-end">Precio</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($factura->detalles as $d)
                        <tr>
                            <td>{{ $d->descripcion }}</td>
                            <td class="text-end">{{ $d->cantidad }}</td>
                            <td class="text-end">L {{ number_format($d->precio_unitario, 2) }}</td>
                            <td class="text-end">L {{ number_format($d->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end">Subtotal</td>
                        <td class="text-end">L {{ number_format($factura->subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end">ISV 15%</td>
                        <td class="text-end">L {{ number_format($factura->isv, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end">Tasa por servicios turísticos 4%</td>
                        <td class="text-end">L {{ number_format($factura->tasa_turistica, 2) }}</td>
                    </tr>
                    <tr class="table-light">
                        <th colspan="3" class="text-end">Total</th>
                        <th class="text-end">L {{ number_format($factura->total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <p class="small text-muted mt-3">
        Datos fiscales de demostración. Un sistema real requiere el CAI autorizado por el SAR.
    </p>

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