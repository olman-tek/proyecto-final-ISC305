<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;
use App\Http\Requests\ServicioRequest;

class ServicioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');
        $precioMin = $request->query('precio_min');
        $precioMax = $request->query('precio_max');

        $servicios = Servicio::query()
            ->when($buscar, fn ($q, $v) => $q->where('nombre', 'like', "%{$v}%"))
            ->when(is_numeric($precioMin), fn ($q) => $q->where('precio', '>=', $precioMin))
            ->when(is_numeric($precioMax), fn ($q) => $q->where('precio', '<=', $precioMax))
            ->orderBy('nombre')
            ->paginate(5)
            ->withQueryString();

        return view('servicios.index', [
            'servicios' => $servicios,
            'buscar' => $buscar,
            'precioMin' => $precioMin,
            'precioMax' => $precioMax,
        ]);
    }
    
    public function create()
    {
        return view('servicios.create', [
            'servicio' => new Servicio(),
        ]);
    }

    public function store(ServicioRequest $request)
    {
        Servicio::create($request->validated());

        return redirect()
            ->route('servicios.index')
            ->with('exito', 'Servicio creado correctamente.');
    }

    public function edit(Servicio $servicio)
    {
        return view('servicios.edit', [
            'servicio' => $servicio,
        ]);
    }

    public function update(ServicioRequest $request, Servicio $servicio)
    {
        $servicio->update($request->validated());

        return redirect()
            ->route('servicios.index')
            ->with('exito', 'Servicio actualizado correctamente.');
    }

    public function destroy(Servicio $servicio)
    {
        if (! $servicio->puedeEliminarse()) {
            return redirect()
                ->route('servicios.index')
                ->with('error', 'No se puede eliminar el servicio "' . $servicio->nombre
                    . '" porque ya se usó en reservaciones.');
        }

        $servicio->delete();

        return redirect()
            ->route('servicios.index')
            ->with('exito', 'Servicio eliminado correctamente.');
    }
}