<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="identidad" class="form-label">Identidad</label>
        <input type="text" id="identidad" name="identidad" maxlength="15" placeholder="0801-1990-12345"
               class="form-control @error('identidad') is-invalid @enderror"
               value="{{ old('identidad', $cliente->identidad) }}" required>
        @error('identidad')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="rtn" class="form-label">RTN (opcional)</label>
        <input type="text" id="rtn" name="rtn" maxlength="14" placeholder="14 dígitos, sin guiones"
               class="form-control @error('rtn') is-invalid @enderror"
               value="{{ old('rtn', $cliente->rtn) }}">
        @error('rtn')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" id="nombre" name="nombre" maxlength="60"
               class="form-control @error('nombre') is-invalid @enderror"
               value="{{ old('nombre', $cliente->nombre) }}" required>
        @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="apellido" class="form-label">Apellido</label>
        <input type="text" id="apellido" name="apellido" maxlength="60"
               class="form-control @error('apellido') is-invalid @enderror"
               value="{{ old('apellido', $cliente->apellido) }}" required>
        @error('apellido')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="telefono" class="form-label">Teléfono (opcional)</label>
        <input type="text" id="telefono" name="telefono" maxlength="20" placeholder="9988-7766"
               class="form-control @error('telefono') is-invalid @enderror"
               value="{{ old('telefono', $cliente->telefono) }}">
        @error('telefono')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="correo" class="form-label">Correo (opcional)</label>
        <input type="text" id="correo" name="correo" maxlength="100"
               class="form-control @error('correo') is-invalid @enderror"
               value="{{ old('correo', $cliente->correo) }}">
        @error('correo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-12 col-md-6">
        <label for="pais" class="form-label">País</label>
        <input type="text" id="pais" name="pais" maxlength="80" value="{{ old('pais', $cliente->pais ?: 'Honduras') }}" class="form-control @error('pais') is-invalid @enderror" required>
        @error('pais') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
