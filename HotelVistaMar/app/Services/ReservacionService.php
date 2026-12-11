<?php

namespace App\Services;

use App\Models\Habitacion;
use App\Models\Reservacion;
use App\Models\Servicio;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReservacionService
{
    /** @throws \DomainException cuando una regla de negocio no se cumple */
    public function crear(array $datos): Reservacion
    {
        return DB::transaction(function () use ($datos) {
            // Bloquea la habitación: dos recepcionistas no pueden reservarla a la vez.
            $habitacion = Habitacion::lockForUpdate()->findOrFail($datos['habitacion_id']);

            if ($habitacion->estado === 'Mantenimiento') {
                throw new \DomainException('La habitación ' . $habitacion->numero . ' está en mantenimiento.');
            }

            if (Reservacion::hayTraslape($habitacion->id, $datos['fecha_entrada'], $datos['fecha_salida'])) {
                throw new \DomainException('La habitación ' . $habitacion->numero . ' ya está reservada en esas fechas.');
            }

            $noches = (int) Carbon::parse($datos['fecha_entrada'])
                ->diffInDays(Carbon::parse($datos['fecha_salida']));
            $totalAlojamiento = round($habitacion->precio_noche * $noches, 2);

            // Servicios: llegan como [servicio_id => cantidad]
            $cantidades = collect($datos['servicios'] ?? [])->filter(fn ($c) => (int) $c > 0);
            $servicios = Servicio::whereIn('id', $cantidades->keys())->get();

            if ($servicios->count() !== $cantidades->count()) {
                throw new \DomainException('Alguno de los servicios seleccionados no existe.');
            }

            $pivote = [];
            $totalServicios = 0;
            foreach ($servicios as $s) {
                $cantidad = (int) $cantidades[$s->id];
                $subtotal = round($s->precio * $cantidad, 2);
                $totalServicios += $subtotal;
                $pivote[$s->id] = [
                    'cantidad' => $cantidad,
                    'precio_unitario' => $s->precio,
                    'subtotal' => $subtotal,
                ];
            }

            $reservacion = Reservacion::create([
                'cliente_id' => $datos['cliente_id'],
                'habitacion_id' => $habitacion->id,
                'fecha_entrada' => $datos['fecha_entrada'],
                'fecha_salida' => $datos['fecha_salida'],
                'noches' => $noches,
                'precio_noche' => $habitacion->precio_noche,
                'total_alojamiento' => $totalAlojamiento,
                'total_servicios' => $totalServicios,
                'total' => $totalAlojamiento + $totalServicios,
                'estado' => 'Activa',
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            $reservacion->servicios()->attach($pivote);
            $habitacion->update(['estado' => 'Reservada']);

            return $reservacion;
        });
    }

    public function cancelar(Reservacion $reservacion): Reservacion
    {
        return $this->cerrar($reservacion, 'Cancelada');
    }

    public function finalizar(Reservacion $reservacion): Reservacion
    {
        return $this->cerrar($reservacion, 'Finalizada');
    }

    private function cerrar(Reservacion $reservacion, string $estado): Reservacion
    {
        return DB::transaction(function () use ($reservacion, $estado) {
            $actual = Reservacion::lockForUpdate()->findOrFail($reservacion->id);

            if ($actual->estado !== 'Activa') {
                throw new \DomainException('Solo se pueden modificar reservaciones activas.');
            }

            $actual->update(['estado' => $estado]);

            // Libera la habitación, salvo que tenga otra reservación activa o esté en mantenimiento.
            $habitacion = Habitacion::lockForUpdate()->findOrFail($actual->habitacion_id);
            $tieneOtraActiva = Reservacion::where('habitacion_id', $habitacion->id)
                ->where('estado', 'Activa')
                ->exists();

            if (! $tieneOtraActiva && $habitacion->estado !== 'Mantenimiento') {
                $habitacion->update(['estado' => 'Disponible']);
            }

            return $actual;
        });
    }
}