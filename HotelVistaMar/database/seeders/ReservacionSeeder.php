<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Habitacion;
use App\Models\Reservacion;
use App\Models\Servicio;
use App\Services\ReservacionService;
use Illuminate\Database\Seeder;

class ReservacionSeeder extends Seeder
{
    public function run(): void
    {
        // Solo siembra si no hay reservaciones: repetirlo no duplica datos.
        if (Reservacion::count() > 0) {
            return;
        }

        $clientes = Cliente::orderBy('id')->take(3)->get();
        $servicios = Servicio::orderBy('id')->take(2)->pluck('id')->values();

        if ($clientes->count() < 3 || Habitacion::count() < 5) {
            $this->command->warn('Faltan clientes o habitaciones. Ejecutá antes los seeders de esos módulos.');
            return;
        }

        $servicio = app(ReservacionService::class);
        $hoy = now()->startOfDay();

        // Traduce [posición => cantidad] a [servicio_id => cantidad].
        $lineas = function (array $cantidades) use ($servicios) {
            $resultado = [];
            foreach ($cantidades as $i => $cantidad) {
                if (isset($servicios[$i])) {
                    $resultado[$servicios[$i]] = $cantidad;
                }
            }
            return $resultado;
        };

        $crear = function (string $numero, int $cliente, int $desde, int $hasta, array $cantidades) use ($servicio, $clientes, $hoy, $lineas) {
            $habitacion = Habitacion::where('numero', $numero)->first();

            if (! $habitacion) {
                $this->command->warn("No existe la habitación {$numero}; se omite su reservación.");
                return null;
            }

            return $servicio->crear([
                'cliente_id' => $clientes[$cliente]->id,
                'habitacion_id' => $habitacion->id,
                'fecha_entrada' => $hoy->copy()->addDays($desde)->toDateString(),
                'fecha_salida' => $hoy->copy()->addDays($hasta)->toDateString(),
                'servicios' => $lineas($cantidades),
                'observaciones' => 'Reservación de demostración',
            ]);
        };

        $crear('101', 0, 2, 4, [0 => 2]);
        $crear('102', 1, 5, 8, [0 => 1, 1 => 1]);
        $cancelada = $crear('103', 2, 10, 12, []);
        $finalizada = $crear('104', 0, 1, 3, [1 => 1]);
        $crear('105', 1, 14, 16, []);

        if ($cancelada) {
            $servicio->cancelar($cancelada);
        }

        if ($finalizada) {
            $servicio->finalizar($finalizada);
        }
    }
}