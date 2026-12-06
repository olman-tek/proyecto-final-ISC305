<form method="GET" action="{{ route('clientes.index') }}" class="card card-body mb-3">
    <div class="row g-2">
        <div class="col-12 col-md-6">
            <input type="text" name="buscar" value="{{ $buscar }}"
                   class="form-control" placeholder="Buscar por nombre, apellido o identidad">
        </div>
        <div class="col-12 col-md-3">
            <select name="rtn" class="form-select">
                <option value="">Todos</option>
                <option value="con" @selected($rtn === 'con')>Con RTN</option>
                <option value="sin" @selected($rtn === 'sin')>Sin RTN</option>
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Filtrar</button>
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary flex-fill">Limpiar</a>
        </div>
    </div>
</form>