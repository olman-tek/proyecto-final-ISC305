<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReservacionRequest;
use App\Models\Reservacion;
use App\Services\ReservacionService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservacionController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'estado' => ['nullable', Rule::in(Reservacion::ESTADOS)],
            'desde' => ['nullable', 'date'],
            'canal' => ['nullable', Rule::in(Reservacion::CANALES)],
        ]);

        $reservaciones = Reservacion::with(['cliente', 'habitacion'])
            ->when($request->query('buscar'), function ($q, $v) {
                $q->where(function ($q) use ($v) {
                    $q->whereHas('cliente', fn ($c) => $c
                            ->where('nombre', 'like', "%{$v}%")
                            ->orWhere('apellido', 'like', "%{$v}%")
                            ->orWhere('identidad', 'like', "%{$v}%"))
                      ->orWhereHas('habitacion', fn ($h) => $h->where('numero', 'like', "%{$v}%"));
                });
            })
            ->when($request->query('estado'), fn ($q, $v) => $q->where('estado', $v))
            ->when($request->query('desde'), fn ($q, $v) => $q->whereDate('fecha_entrada', '>=', $v))
            ->when($request->query('canal'), fn ($q, $v) => $q->where('canal', $v))
            ->orderByDesc('fecha_entrada')
            ->paginate(10)
            ->withQueryString();

        return response()->json($reservaciones, 200);
    }

    public function show(Reservacion $reservacion)
    {
        return response()->json($reservacion->load(['cliente', 'habitacion', 'servicios']), 200);
    }

    public function store(ReservacionRequest $request, ReservacionService $servicio)
    {
        try {
            $reservacion = $servicio->crear($request->validated());
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }

        return response()->json($reservacion->load(['cliente', 'habitacion', 'servicios']), 201);
    }

    public function update(ReservacionRequest $request, Reservacion $reservacion, ReservacionService $servicio)
    {
        try {
            $reservacion = $servicio->actualizar($reservacion, $request->validated());
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }

        return response()->json($reservacion->load(['cliente', 'habitacion', 'servicios']), 200);
    }

    public function destroy(Reservacion $reservacion)
    {
        if (! $reservacion->puedeEliminarse()) {
            return response()->json([
                'message' => 'Solo se pueden eliminar reservaciones canceladas y sin facturas.',
            ], 409);
        }

        $reservacion->delete();

        return response()->noContent();
    }

    public function cancelar(Reservacion $reservacion, ReservacionService $servicio)
    {
        try {
            $reservacion = $servicio->cancelar($reservacion);
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }

        return response()->json($reservacion, 200);
    }

    public function finalizar(Reservacion $reservacion, ReservacionService $servicio)
    {
        try {
            $reservacion = $servicio->finalizar($reservacion);
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }

        return response()->json($reservacion, 200);
    }
}
