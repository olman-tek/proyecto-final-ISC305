<?php

namespace Database\Seeders;

use App\Models\ConfiguracionFiscal;
use App\Models\Factura;
use App\Models\Reservacion;
use App\Services\FacturaService;
use Illuminate\Database\Seeder;

class FacturaSeeder extends Seeder
{
    public function run(): void
    {
        // Solo siembra si no hay facturas: repetirlo no consume más números del CAI.
        if (Factura::count() > 0) {
            return;
        }

        if (! ConfiguracionFiscal::first()) {
            $this->command->warn('Falta la configuración fiscal. Ejecutá ConfiguracionFiscalSeeder.');
            return;
        }

        $servicio = app(FacturaService::class);

        $de = fn (string $numero) => Reservacion::whereHas(
            'habitacion', fn ($q) => $q->where('numero', $numero)
        )->orderBy('id')->first();

        // Reservación finalizada: factura emitida.
        if ($r = $de('104')) {
            $servicio->emitir($servicio->generarBorrador($r));
        }

        // Reservación activa: factura que queda en borrador.
        if ($r = $de('102')) {
            $servicio->generarBorrador($r);
        }

        // Reservación activa: factura emitida y luego anulada.
        if ($r = $de('105')) {
            $factura = $servicio->emitir($servicio->generarBorrador($r));
            $servicio->anular($factura);
        }
    }
}