<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use Illuminate\Http\Request;

class HabitacionController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');
        $tipo = $request->query('tipo');
        $estado = $request->query('estado');

        $habitaciones = Habitacion::query()
            ->when($buscar, fn ($q) => $q->where('numero', 'like', "%{$buscar}%"))
            ->when($tipo, fn ($q) => $q->where('tipo', $tipo))
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->orderBy('numero')
            ->paginate(5)
            ->withQueryString();

        return view('habitaciones.index', [
            'habitaciones' => $habitaciones,
            'buscar' => $buscar,
            'tipo' => $tipo,
            'estado' => $estado,
            'tipos' => Habitacion::TIPOS,
            'estados' => Habitacion::ESTADOS,
        ]);
    }
}