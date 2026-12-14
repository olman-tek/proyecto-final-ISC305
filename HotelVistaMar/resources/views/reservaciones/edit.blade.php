@extends('layouts.app')

@section('titulo', 'Editar reservación #' . $reservacion->id . ' | Hotel Vista Mar')

@section('contenido')
    <h1 class="h3 mb-3">Editar reservación #{{ $reservacion->id }}</h1>

    <form method="POST" action="{{ route('reservaciones.update', $reservacion) }}" class="card card-body">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="canal" class="form-label">Canal</label>
                <select id="canal" name="canal" class="form-select @error('canal') is-invalid @enderror" required>
                    @foreach (\App\Models\Reservacion::CANALES as $canal)<option value="{{ $canal }}" @selected(old('canal', $reservacion->canal) === $canal)>{{ $canal }}</option>@endforeach
                </select>
                @error('canal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12 col-md-6">
                <label for="num_huespedes" class="form-label">Número de huéspedes</label>
                <input type="number" id="num_huespedes" name="num_huespedes" min="1" max="{{ $reservacion->habitacion->capacidad }}" value="{{ old('num_huespedes', $reservacion->num_huespedes) }}" class="form-control @error('num_huespedes') is-invalid @enderror" required>
                @error('num_huespedes') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12 col-md-6">
                <label for="cliente_id" class="form-label">Cliente</label>
                <select id="cliente_id" name="cliente_id"
                        class="form-select @error('cliente_id') is-invalid @enderror" required>
                    @foreach ($clientes as $c)
                        <option value="{{ $c->id }}"
                                @selected(old('cliente_id', $reservacion->cliente_id) == $c->id)>
                            {{ $c->nombre }} {{ $c->apellido }} - {{ $c->identidad }}
                        </option>
                    @endforeach
                </select>
                @error('cliente_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Habitación</label>
                <input type="text" class="form-control" disabled
                       value="{{ $reservacion->habitacion->numero }} - {{ $reservacion->habitacion->tipo }}">
                <div class="form-text">La habitación no se puede cambiar. Para otra habitación, cancelá y creá una nueva.</div>
            </div>

            <div class="col-6">
                <label for="fecha_entrada" class="form-label">Fecha de entrada</label>
                <input type="date" id="fecha_entrada" name="fecha_entrada"
                       value="{{ old('fecha_entrada', $reservacion->fecha_entrada->toDateString()) }}"
                       class="form-control @error('fecha_entrada') is-invalid @enderror" required>
                @error('fecha_entrada') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-6">
                <label for="fecha_salida" class="form-label">Fecha de salida</label>
                <input type="date" id="fecha_salida" name="fecha_salida"
                       value="{{ old('fecha_salida', $reservacion->fecha_salida->toDateString()) }}"
                       class="form-control @error('fecha_salida') is-invalid @enderror" required>
                @error('fecha_salida') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Servicios adicionales (cantidad)</label>
                <div class="row g-2">
                    @forelse ($servicios as $s)
                        <div class="col-12 col-md-6">
                            <div class="input-group">
                                <span class="input-group-text flex-fill text-start">
                                    {{ $s->nombre }} - L {{ number_format($s->precio, 2) }}
                                </span>
                                <input type="number" name="servicios[{{ $s->id }}]"
                                       value="{{ old('servicios.' . $s->id, $cantidades[$s->id] ?? 0) }}"
                                       min="0" max="99" style="max-width: 90px;"
                                       class="form-control @error('servicios.' . $s->id) is-invalid @enderror">
                            </div>
                            @error('servicios.' . $s->id) <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    @empty
                        <div class="col-12 text-muted">No hay servicios registrados.</div>
                    @endforelse
                </div>
                <div class="form-text">Los servicios ya contratados conservan su precio original.</div>
            </div>

            <div class="col-12">
                <label for="observaciones" class="form-label">Observaciones</label>
                <input type="text" id="observaciones" name="observaciones" maxlength="255"
                       value="{{ old('observaciones', $reservacion->observaciones) }}"
                       class="form-control @error('observaciones') is-invalid @enderror">
                @error('observaciones') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Actualizar reservación</button>
            <a href="{{ route('reservaciones.show', $reservacion) }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
@endsection
