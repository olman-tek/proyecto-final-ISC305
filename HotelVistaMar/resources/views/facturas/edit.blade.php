@extends('layouts.app')

@section('titulo', 'Editar borrador de factura | Hotel Vista Mar')

@section('contenido')
    <h1 class="h3 mb-3">Editar borrador de factura</h1>

    <form method="POST" action="{{ route('facturas.update', $factura) }}" class="card card-body">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-12 col-md-8">
                <label for="nombre_cliente" class="form-label">Nombre del cliente</label>
                <input type="text" id="nombre_cliente" name="nombre_cliente" maxlength="125"
                       value="{{ old('nombre_cliente', $factura->nombre_cliente) }}"
                       class="form-control @error('nombre_cliente') is-invalid @enderror" required>
                @error('nombre_cliente') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-4">
                <label for="rtn_cliente" class="form-label">RTN (14 dígitos, sin guiones)</label>
                <input type="text" id="rtn_cliente" name="rtn_cliente" maxlength="14" inputmode="numeric"
                       value="{{ old('rtn_cliente', $factura->rtn_cliente) }}"
                       class="form-control @error('rtn_cliente') is-invalid @enderror">
                @error('rtn_cliente') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <p class="small text-muted mt-3 mb-0">
            Solo se corrigen los datos de la factura. Los montos salen de la reservación y el cliente original no cambia.
        </p>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Actualizar borrador</button>
            <a href="{{ route('facturas.show', $factura) }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection