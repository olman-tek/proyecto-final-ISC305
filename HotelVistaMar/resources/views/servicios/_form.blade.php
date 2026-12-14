<div class="row g-3">
    <div class="col-12 col-md-8">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" id="nombre" name="nombre" maxlength="60"
               class="form-control @error('nombre') is-invalid @enderror"
               value="{{ old('nombre', $servicio->nombre) }}" required>
        @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="precio" class="form-label">Precio (L)</label>
        <input type="number" id="precio" name="precio" step="0.01" min="0.01"
               class="form-control @error('precio') is-invalid @enderror"
               value="{{ old('precio', $servicio->precio) }}" required>
        @error('precio')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-12 col-md-4">
        <label for="categoria" class="form-label">Categoría</label>
        <select id="categoria" name="categoria" class="form-select @error('categoria') is-invalid @enderror" required>
            @foreach (\App\Models\Servicio::CATEGORIAS as $c)
                <option value="{{ $c }}" @selected(old('categoria', $servicio->categoria ?? 'Otros') === $c)>{{ $c }}</option>
            @endforeach
        </select>
        @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
