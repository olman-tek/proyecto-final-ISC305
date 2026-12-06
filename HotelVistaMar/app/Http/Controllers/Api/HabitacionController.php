<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\HabitacionRequest;
use App\Models\Habitacion;
use Illuminate\Http\Request;

class HabitacionController extends Controller
{
    public function index(Request $request)
    {
        $habitaciones = Habitacion::query()
            ->when($request->query('buscar'), fn ($q, $v) => $q->where('numero', 'like', "%{$v}%"))
            ->when($request->query('tipo'), fn ($q, $v) => $q->where('tipo', $v))
            ->when($request->query('estado'), fn ($q, $v) => $q->where('estado', $v))
            ->orderBy('numero')
            ->paginate(10)
            ->withQueryString();

        return response()->json($habitaciones, 200);
    }

    public function show(Habitacion $habitacion)
    {
        return response()->json($habitacion, 200);
    }

    public function store(HabitacionRequest $request)
    {
        $habitacion = Habitacion::create($request->validated())->fresh();

        return response()->json($habitacion, 201);
    }

    public function update(HabitacionRequest $request, Habitacion $habitacion)
    {
        $habitacion->update($request->validated());

        return response()->json($habitacion->fresh(), 200);
    }

    public function destroy(Habitacion $habitacion)
    {
        if (! $habitacion->puedeEliminarse()) {
            return response()->json([
                'message' => 'No se puede eliminar la habitación ' . $habitacion->numero
                    . ' porque está ' . strtolower($habitacion->estado) . '.',
            ], 409);
        }

        $habitacion->delete();

        return response()->noContent();
    }
}