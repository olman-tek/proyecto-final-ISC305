@extends('layouts.app')

@section('titulo', 'Reservaciones por canal | Hotel Vista Mar')

@section('contenido')
    <h1 class="h3 mb-3">Reservaciones por canal</h1>
    @include('reportes._menu')
    <form method="GET" action="{{ route('reportes.reservaciones-canal') }}" class="card card-body mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-auto">
                <label for="anio" class="form-label">Año</label>
                <select id="anio" name="anio" class="form-select">
                    @foreach ($anios as $opcion)<option value="{{ $opcion }}" @selected((int) $anio === (int) $opcion)>{{ $opcion }}</option>@endforeach
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary">Filtrar</button></div>
        </div>
    </form>
    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light"><tr><th>Canal</th><th class="text-end">Reservaciones</th><th class="text-end">Ingreso</th></tr></thead>
                <tbody>
                    @foreach ($filas as $fila)
                        <tr><td>{{ $fila['canal'] }}</td><td class="text-end">{{ $fila['cantidad'] }}</td><td class="text-end">L {{ number_format($fila['ingreso'], 2) }}</td></tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light"><tr><th>Total</th><th class="text-end">{{ $cantidadTotal }}</th><th class="text-end">L {{ number_format($ingresoTotal, 2) }}</th></tr></tfoot>
            </table>
        </div>
    </div>
@endsection
