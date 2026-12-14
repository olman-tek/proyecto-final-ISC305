<?php

namespace App\Http\Controllers;

use App\Http\Requests\HabitacionRequest;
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

    public function create()
    {
        $habitacion = new Habitacion([
            'estado' => 'Disponible',
            'hora_checkin_estandar' => '15:00',
        ]);

        return view('habitaciones.create', [
            'habitacion' => $habitacion,
            'tipos' => Habitacion::TIPOS,
            'estados' => Habitacion::ESTADOS,
        ]);
    }

    public function store(HabitacionRequest $request)
    {
        Habitacion::create($request->validated());

        return redirect()
            ->route('habitaciones.index')
            ->with('exito', 'Habitación creada correctamente.');
    }

    public function show(Habitacion $habitacion)
    {
        return view('habitaciones.show', [
            'habitacion' => $habitacion,
        ]);
    }

    public function edit(Habitacion $habitacion)
    {
        return view('habitaciones.edit', [
            'habitacion' => $habitacion,
            'tipos' => Habitacion::TIPOS,
            'estados' => Habitacion::ESTADOS,
        ]);
    }

    public function update(HabitacionRequest $request, Habitacion $habitacion)
    {
        $habitacion->update($request->validated());

        return redirect()
            ->route('habitaciones.index')
            ->with('exito', 'Habitación actualizada correctamente.');
    }

    /** Limpieza terminada: la habitación vuelve a estar lista para usarse. */
    public function limpiar(Habitacion $habitacion)
    {
        if (! $habitacion->puedeLimpiarse()) {
            return back()->with('error', 'Solo se pueden marcar como limpias las habitaciones sucias.');
        }

        $habitacion->update(['estado' => $habitacion->estadoListo()]);

        return back()->with('exito', 'Habitación ' . $habitacion->numero . ' limpia y lista para usarse.');
    }

    /** Envía la habitación a mantenimiento o, si ya está en él, lo da por terminado. */
    public function mantenimiento(Habitacion $habitacion)
    {
        if ($habitacion->estado === 'Mantenimiento') {
            $habitacion->update(['estado' => $habitacion->estadoListo()]);

            return back()->with('exito', 'Mantenimiento terminado en la habitación ' . $habitacion->numero . '.');
        }

        if (! $habitacion->puedeEnviarseAMantenimiento()) {
            return back()->with('error', 'Solo se envían a mantenimiento habitaciones disponibles o sucias, no las reservadas u ocupadas.');
        }

        $habitacion->update(['estado' => 'Mantenimiento']);

        return back()->with('exito', 'Habitación ' . $habitacion->numero . ' enviada a mantenimiento.');
    }

    public function destroy(Habitacion $habitacion)
    {
        if (! $habitacion->puedeEliminarse()) {
            return redirect()
                ->route('habitaciones.index')
                ->with('error', 'No se puede eliminar la habitación ' . $habitacion->numero
                    . ' porque está ' . strtolower($habitacion->estado) . '.');
        }

        $habitacion->delete();

        return redirect()
            ->route('habitaciones.index')
            ->with('exito', 'Habitación eliminada correctamente.');
    }
}