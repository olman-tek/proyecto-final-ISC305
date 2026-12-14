<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServicioRequest;
use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');
        $precioMin = $request->query('precio_min');
        $precioMax = $request->query('precio_max');
        $categoria = $request->query('categoria');

        $servicios = Servicio::query()
            ->when($buscar, fn ($q, $v) => $q->where('nombre', 'like', "%{$v}%"))
            ->when(is_numeric($precioMin), fn ($q) => $q->where('precio', '>=', $precioMin))
            ->when(is_numeric($precioMax), fn ($q) => $q->where('precio', '<=', $precioMax))
            ->when($categoria, fn ($q) => $q->where('categoria', $categoria))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return response()->json($servicios, 200);
    }

    public function show(Servicio $servicio)
    {
        return response()->json($servicio, 200);
    }

    public function store(ServicioRequest $request)
    {
        $servicio = Servicio::create($request->validated());

        return response()->json($servicio, 201);
    }

    public function update(ServicioRequest $request, Servicio $servicio)
    {
        $servicio->update($request->validated());

        return response()->json($servicio, 200);
    }

    public function destroy(Servicio $servicio)
    {
        if (! $servicio->puedeEliminarse()) {
            return response()->json([
                'message' => 'No se puede eliminar el servicio "' . $servicio->nombre
                    . '" porque ya se usó en reservaciones.',
            ], 409);
        }

        $servicio->delete();

        return response()->noContent();
    }
}
