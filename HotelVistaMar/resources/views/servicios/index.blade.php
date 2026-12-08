@extends('layouts.app')

@section('titulo', 'Servicios adicionales | Hotel Vista Mar')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Servicios adicionales</h1>
    </div>

    @include('servicios._filtros')

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Precio</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($servicios as $s)
                        <tr>
                            <td>{{ $s->nombre }}</td>
                            <td>L {{ number_format($s->precio, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted py-4">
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
@endsection