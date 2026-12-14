<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\Habitacion;
use App\Models\Reservacion;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function reservacionesPorCanal(Request $request)
    {
        $anio = (int) $request->query('anio', today()->year);
        $anio = min(max($anio, 2000), 2100);
        $filas = collect(Reservacion::CANALES)->map(function ($canal) use ($anio) {
            $reservaciones = Reservacion::where('canal', $canal)->whereYear('fecha_entrada', $anio);
            return [
                'canal' => $canal,
                'cantidad' => (clone $reservaciones)->count(),
                'ingreso' => (float) (clone $reservaciones)->where('estado', '!=', 'Cancelada')->sum('total'),
            ];
        });
        $anios = Reservacion::query()->selectRaw('YEAR(fecha_entrada) as anio')->distinct()->pluck('anio')
            ->push(today()->year, $anio)->unique()->sortDesc()->values();

        return view('reportes.reservaciones_canal', [
            'anio' => $anio, 'anios' => $anios, 'filas' => $filas,
            'cantidadTotal' => $filas->sum('cantidad'), 'ingresoTotal' => $filas->sum('ingreso'),
        ]);
    }

    public function facturacion(Request $request)
    {
        $anio = (int) $request->query('anio', today()->year);
        $anio = min(max($anio, 2000), 2100);

        $emitidas = Factura::where('estado', 'Emitida')
            ->whereYear('fecha_emision', $anio)
            ->get();

        $meses = collect(range(1, 12))->map(function ($mes) use ($emitidas, $anio) {
            $delMes = $emitidas->filter(fn ($f) => $f->fecha_emision->month === $mes);

            return [
                'mes' => ucfirst(Carbon::create($anio, $mes, 1)->locale('es')->translatedFormat('F')),
                'facturas' => $delMes->count(),
                'subtotal' => (float) $delMes->sum('subtotal'),
                'isv' => (float) $delMes->sum('isv'),
                'tasa' => (float) $delMes->sum('tasa_turistica'),
                'total' => (float) $delMes->sum('total'),
            ];
        });

        $anios = Factura::whereNotNull('fecha_emision')->get(['fecha_emision'])
            ->map(fn ($f) => $f->fecha_emision->year)
            ->push(today()->year, $anio)
            ->unique()->sortDesc()->values();

        return view('reportes.facturacion', [
            'anio' => $anio,
            'anios' => $anios,
            'meses' => $meses,
            'maximo' => (float) $meses->max('total'),
            'mejorMes' => $meses->sortByDesc('total')->first(),
            'totales' => [
                'facturas' => $emitidas->count(),
                'subtotal' => (float) $emitidas->sum('subtotal'),
                'isv' => (float) $emitidas->sum('isv'),
                'tasa' => (float) $emitidas->sum('tasa_turistica'),
                'total' => (float) $emitidas->sum('total'),
            ],
            'anuladas' => Factura::where('estado', 'Anulada')->whereYear('fecha_emision', $anio)->count(),
        ]);
    }

    /** Noches vendidas frente a las noches disponibles de cada mes (las reservaciones canceladas no cuentan). */
    public function ocupacion(Request $request)
    {
        $anio = (int) $request->query('anio', today()->year);
        $anio = min(max($anio, 2000), 2100);

        $habitaciones = Habitacion::count();
        $inicioAnio = Carbon::create($anio, 1, 1)->startOfDay();
        $finAnio = Carbon::create($anio + 1, 1, 1)->startOfDay();

        $reservaciones = Reservacion::where('estado', '!=', 'Cancelada')
            ->whereDate('fecha_entrada', '<', $finAnio->toDateString())
            ->whereDate('fecha_salida', '>', $inicioAnio->toDateString())
            ->get(['fecha_entrada', 'fecha_salida']);

        $meses = collect(range(1, 12))->map(function ($mes) use ($reservaciones, $habitaciones, $anio) {
            $inicio = Carbon::create($anio, $mes, 1)->startOfDay();
            $fin = $inicio->copy()->addMonth();

            $noches = 0;
            foreach ($reservaciones as $r) {
                $desde = $r->fecha_entrada->gt($inicio) ? $r->fecha_entrada : $inicio;
                $hasta = $r->fecha_salida->lt($fin) ? $r->fecha_salida : $fin;

                if ($hasta->gt($desde)) {
                    $noches += (int) $desde->diffInDays($hasta);
                }
            }

            $disponibles = $habitaciones * $inicio->daysInMonth;

            return [
                'mes' => ucfirst($inicio->copy()->locale('es')->translatedFormat('F')),
                'noches' => $noches,
                'disponibles' => $disponibles,
                'porcentaje' => $disponibles > 0 ? round($noches / $disponibles * 100, 1) : 0.0,
            ];
        });

        $totalNoches = (int) $meses->sum('noches');
        $totalDisponibles = (int) $meses->sum('disponibles');

        $anios = Reservacion::get(['fecha_entrada'])
            ->map(fn ($r) => $r->fecha_entrada->year)
            ->push(today()->year, $anio)
            ->unique()->sortDesc()->values();

        return view('reportes.ocupacion', [
            'anio' => $anio,
            'anios' => $anios,
            'meses' => $meses,
            'habitaciones' => $habitaciones,
            'totalNoches' => $totalNoches,
            'totalDisponibles' => $totalDisponibles,
            'porcentajeAnual' => $totalDisponibles > 0 ? round($totalNoches / $totalDisponibles * 100, 1) : 0.0,
            'mejorMes' => $meses->sortByDesc('porcentaje')->first(),
        ]);
    }

    /** Servicios adicionales ordenados por lo que más ingreso dejaron (sin reservaciones canceladas). */
    public function servicios(Request $request)
    {
        $anio = $request->query('anio');
        $anio = is_numeric($anio) ? min(max((int) $anio, 2000), 2100) : null;

        $filas = DB::table('reservacion_servicio as rs')
            ->join('servicios as s', 's.id', '=', 'rs.servicio_id')
            ->join('reservaciones as r', 'r.id', '=', 'rs.reservacion_id')
            ->where('r.estado', '!=', 'Cancelada')
            ->when($anio, fn ($q) => $q->whereYear('r.fecha_entrada', $anio))
            ->groupBy('s.id', 's.nombre')
            ->selectRaw('s.nombre as nombre, SUM(rs.cantidad) as cantidad, SUM(rs.subtotal) as total, COUNT(DISTINCT rs.reservacion_id) as reservaciones')
            ->orderByDesc('total')
            ->get();

        $anios = Reservacion::get(['fecha_entrada'])
            ->map(fn ($r) => $r->fecha_entrada->year)
            ->push(today()->year)
            ->unique()->sortDesc()->values();

        return view('reportes.servicios', [
            'anio' => $anio,
            'anios' => $anios,
            'filas' => $filas,
            'maximo' => (float) $filas->max('total'),
            'totalVendido' => (float) $filas->sum('total'),
            'unidades' => (int) $filas->sum('cantidad'),
        ]);
    }
}
