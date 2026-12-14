<form method="GET" action="{{ route('servicios.index') }}" class="card card-body mb-3">
    <div class="row g-2">
        <div class="col-12 col-md-4">
            <input type="text" name="buscar" value="{{ $buscar }}"
                   class="form-control" placeholder="Buscar por nombre">
        </div>
        <div class="col-6 col-md-2">
            <input type="number" name="precio_min" value="{{ $precioMin }}"
                   class="form-control" placeholder="Precio mín." min="0" step="0.01">
        </div>
        <div class="col-6 col-md-2">
            <input type="number" name="precio_max" value="{{ $precioMax }}"
                   class="form-control" placeholder="Precio máx." min="0" step="0.01">
        </div>
        <div class="col-12 col-md-4 d-flex gap-2">
            <select name="categoria" class="form-select">
                <option value="">Todas las categorías</option>
                @foreach ($categorias as $c)<option value="{{ $c }}" @selected($categoria === $c)>{{ $c }}</option>@endforeach
            </select>
            <button type="submit" class="btn btn-primary flex-fill">Filtrar</button>
            <a href="{{ route('servicios.index') }}" class="btn btn-outline-secondary flex-fill">Limpiar</a>
        </div>
    </div>
</form>
