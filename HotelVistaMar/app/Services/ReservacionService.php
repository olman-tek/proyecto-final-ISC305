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

            $c = $this->calcular($datos, $habitacion->precio_noche);

            $reservacion = Reservacion::create([
                'cliente_id' => $datos['cliente_id'],
                'habitacion_id' => $habitacion->id,
                'canal' => $datos['canal'] ?? 'Directa',
                'num_huespedes' => $datos['num_huespedes'] ?? 1,
                'fecha_entrada' => $datos['fecha_entrada'],
                'fecha_salida' => $datos['fecha_salida'],
                'noches' => $c['noches'],
                'precio_noche' => $habitacion->precio_noche,
                'total_alojamiento' => $c['total_alojamiento'],
                'total_servicios' => $c['total_servicios'],
                'total' => $c['total'],
                'estado' => 'Activa',
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            $reservacion->servicios()->attach($c['pivote']);
            if ($habitacion->estado === 'Disponible') {
                $habitacion->update(['estado' => 'Reservada']);
            }

            return $reservacion;
        });
    }

    public function actualizar(Reservacion $reservacion, array $datos): Reservacion
    {
        return DB::transaction(function () use ($reservacion, $datos) {
            $actual = Reservacion::lockForUpdate()->with('servicios')->findOrFail($reservacion->id);

            if (! $actual->puedeEditarse()) {
                throw new \DomainException('Solo se pueden editar reservaciones activas sin factura vigente.');
            }

            $habitacion = Habitacion::lockForUpdate()->findOrFail($actual->habitacion_id);

            // El traslape se revisa ignorando esta misma reservación.
            if (Reservacion::hayTraslape($habitacion->id, $datos['fecha_entrada'], $datos['fecha_salida'], $actual->id)) {
                throw new \DomainException('La habitación ' . $habitacion->numero . ' ya está reservada en esas fechas.');
            }

            // Conserva el precio por noche y los precios de los servicios ya contratados.
            $c = $this->calcular($datos, $actual->precio_noche, $actual);

            $actual->update([
                'cliente_id' => $datos['cliente_id'],
                'canal' => $datos['canal'] ?? $actual->canal,
                'num_huespedes' => $datos['num_huespedes'] ?? $actual->num_huespedes,
                'fecha_entrada' => $datos['fecha_entrada'],
                'fecha_salida' => $datos['fecha_salida'],
                'noches' => $c['noches'],
                'total_alojamiento' => $c['total_alojamiento'],
                'total_servicios' => $c['total_servicios'],
                'total' => $c['total'],
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            $actual->servicios()->sync($c['pivote']);

            return $actual;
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

    private function calcular(array $datos, $precioNoche, ?Reservacion $existente = null): array
    {
        $noches = (int) Carbon::parse($datos['fecha_entrada'])
            ->diffInDays(Carbon::parse($datos['fecha_salida']));
        $totalAlojamiento = round($precioNoche * $noches, 2);

        // Servicios: llegan como [servicio_id => cantidad]
        $cantidades = collect($datos['servicios'] ?? [])->filter(fn ($c) => (int) $c > 0);
        $servicios = Servicio::whereIn('id', $cantidades->keys())->get();

        if ($servicios->count() !== $cantidades->count()) {
            throw new \DomainException('Alguno de los servicios seleccionados no existe.');
        }

        $previos = $existente ? $existente->servicios->keyBy('id') : collect();

        $pivote = [];
        $totalServicios = 0;
        foreach ($servicios as $s) {
            $cantidad = (int) $cantidades[$s->id];
            $precio = $previos->has($s->id) ? $previos[$s->id]->pivot->precio_unitario : $s->precio;
            $subtotal = round($precio * $cantidad, 2);
            $totalServicios += $subtotal;
            $pivote[$s->id] = [
                'cantidad' => $cantidad,
                'precio_unitario' => $precio,
                'subtotal' => $subtotal,
            ];
        }

        return [
            'noches' => $noches,
            'total_alojamiento' => $totalAlojamiento,
            'total_servicios' => $totalServicios,
            'total' => $totalAlojamiento + $totalServicios,
            'pivote' => $pivote,
        ];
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
                // Al finalizar (check-out) la habitación queda sucia hasta que se limpie;
                // si se cancela, vuelve a estar disponible (salvo que ya estuviera sucia).
                $nuevo = ($estado === 'Finalizada' || $habitacion->estado === 'Sucia') ? 'Sucia' : 'Disponible';
                $habitacion->update(['estado' => $nuevo]);
            }

            return $actual;
        });
    }
}
