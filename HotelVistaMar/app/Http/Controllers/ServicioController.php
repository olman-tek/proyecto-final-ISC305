<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;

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
}