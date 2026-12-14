<div class="row g-3">
    <div class="col-12 col-md-4">
        <label for="numero" class="form-label">Número</label>
        <input type="text" id="numero" name="numero"
               class="form-control @error('numero') is-invalid @enderror"
               value="{{ old('numero', $habitacion->numero) }}" maxlength="10" required>
        @error('numero')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="tipo" class="form-label">Tipo</label>
        <select id="tipo" name="tipo"
                class="form-select @error('tipo') is-invalid @enderror" required>
            <option value="">Seleccionar...</option>
            @foreach ($tipos as $t)
                <option value="{{ $t }}" @selected(old('tipo', $habitacion->tipo) === $t)>{{ $t }}</option>
            @endforeach
        </select>
        @error('tipo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="capacidad" class="form-label">Capacidad (personas)</label>
        <input type="number" id="capacidad" name="capacidad" min="1" max="20"
               class="form-control @error('capacidad') is-invalid @enderror"
               value="{{ old('capacidad', $habitacion->capacidad) }}" required>
        @error('capacidad')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="precio_noche" class="form-label">Precio por noche (L)</label>
        <input type="number" id="precio_noche" name="precio_noche" step="0.01" min="0.01"
               class="form-control @error('precio_noche') is-invalid @enderror"
               value="{{ old('precio_noche', $habitacion->precio_noche) }}" required>
        @error('precio_noche')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="estado" class="form-label">Estado</label>
        <select id="estado" name="estado"
                class="form-select @error('estado') is-invalid @enderror" required>
            @foreach ($estados as $e)
                <option value="{{ $e }}" @selected(old('estado', $habitacion->estado) === $e)>{{ $e }}</option>
            @endforeach
        </select>
        @error('estado')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="hora_checkin_estandar" class="form-label">Hora de check-in estándar</label>
        <input type="time" id="hora_checkin_estandar" name="hora_checkin_estandar"
               class="form-control @error('hora_checkin_estandar') is-invalid @enderror"
               value="{{ old('hora_checkin_estandar', substr($habitacion->hora_checkin_estandar ?? '15:00', 0, 5)) }}" required>
        @error('hora_checkin_estandar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="descripcion" class="form-label">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="2" maxlength="255"
                  class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $habitacion->descripcion) }}</textarea>
        @error('descripcion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-12 col-md-4">
        <label for="piso" class="form-label">Piso (opcional)</label>
        <input type="number" id="piso" name="piso" min="0" max="200" value="{{ old('piso', $habitacion->piso) }}" class="form-control @error('piso') is-invalid @enderror">
        @error('piso') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="observaciones" class="form-label">Observaciones (opcional)</label>
        <textarea id="observaciones" name="observaciones" rows="3" maxlength="2000" class="form-control @error('observaciones') is-invalid @enderror">{{ old('observaciones', $habitacion->observaciones) }}</textarea>
        @error('observaciones') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
