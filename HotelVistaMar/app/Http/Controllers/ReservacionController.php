<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservacionRequest;
use App\Models\Cliente;
use App\Models\Habitacion;
use App\Models\Reservacion;
use App\Models\Servicio;
use App\Services\ReservacionService;
use Illuminate\Http\Request;

class ReservacionController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');
        $estado = $request->query('estado');
        $desde = $request->query('desde');

        $reservaciones = Reservacion::with(['cliente', 'habitacion'])
            ->when($buscar, function ($q) use ($buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->whereHas('cliente', fn ($c) => $c
                            ->where('nombre', 'like', "%{$buscar}%")
                            ->orWhere('apellido', 'like', "%{$buscar}%")
                            ->orWhere('identidad', 'like', "%{$buscar}%"))
                      ->orWhereHas('habitacion', fn ($h) => $h->where('numero', 'like', "%{$buscar}%"));
                });
            })
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->when($desde, fn ($q) => $q->whereDate('fecha_entrada', '>=', $desde))
            ->orderByDesc('fecha_entrada')
            ->paginate(5)
            ->withQueryString();

        return view('reservaciones.index', [
            'reservaciones' => $reservaciones,
            'buscar' => $buscar,
            'estado' => $estado,
            'desde' => $desde,
            'estados' => Reservacion::ESTADOS,
        ]);
    }

    public function create()
    {
        return view('reservaciones.create', [
            'clientes' => Cliente::orderBy('apellido')->get(),
            'habitaciones' => Habitacion::where('estado', '!=', 'Mantenimiento')->orderBy('numero')->get(),
            'servicios' => Servicio::orderBy('nombre')->get(),
        ]);
    }

    public function store(ReservacionRequest $request, ReservacionService $servicio)
    {
        try {
            $reservacion = $servicio->crear($request->validated());
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('reservaciones.show', $reservacion)
            ->with('exito', 'Reservación creada correctamente.');
    }

    public function show(Reservacion $reservacion)
    {
        $reservacion->load(['cliente', 'habitacion', 'servicios']);

        return view('reservaciones.show', ['reservacion' => $reservacion]);
    }
}