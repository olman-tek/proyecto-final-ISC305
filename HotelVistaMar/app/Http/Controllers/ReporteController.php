<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReporteController extends Controller
{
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
}
