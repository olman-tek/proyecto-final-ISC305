<?php

namespace App\Http\Controllers;

use App\Models\ConfiguracionFiscal;
use App\Models\Factura;
use App\Models\Habitacion;
use App\Models\Reservacion;

class InicioController extends Controller
{
    public function __invoke()
    {
        $porEstado = Habitacion::selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $totalHabitaciones = (int) $porEstado->sum();
        $ocupadas = (int) ($porEstado['Reservada'] ?? 0) + (int) ($porEstado['Ocupada'] ?? 0);

        $emitidasMes = Factura::where('estado', 'Emitida')
            ->whereYear('fecha_emision', today()->year)
            ->whereMonth('fecha_emision', today()->month);

        return view('inicio', [
            'porEstado' => $porEstado,
            'totalHabitaciones' => $totalHabitaciones,
            'ocupacion' => $totalHabitaciones ? (int) round($ocupadas / $totalHabitaciones * 100) : 0,
            'activas' => Reservacion::where('estado', 'Activa')->count(),
            'llegadas' => Reservacion::with(['cliente', 'habitacion'])
                ->where('estado', 'Activa')
                ->whereDate('fecha_entrada', '>=', today())
                ->orderBy('fecha_entrada')
                ->take(5)
                ->get(),
            'facturasMes' => (clone $emitidasMes)->count(),
            'ingresosMes' => (clone $emitidasMes)->sum('total'),
            'config' => ConfiguracionFiscal::first(),
            'tipos' => Habitacion::selectRaw("tipo, MIN(precio_noche) as precio, SUM(estado = 'Disponible') as libres, MAX(capacidad) as capacidad")
                ->groupBy('tipo')
                ->orderBy('precio')
                ->get(),
        ]);
    }
}
