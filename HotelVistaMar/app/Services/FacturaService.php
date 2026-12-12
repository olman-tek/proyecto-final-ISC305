<?php

namespace App\Services;

use App\Models\ConfiguracionFiscal;
use App\Models\Factura;
use App\Models\Reservacion;
use Illuminate\Support\Facades\DB;

class FacturaService
{
    /** @throws \DomainException cuando una regla de negocio no se cumple */
    public function generarBorrador(Reservacion $reservacion): Factura
    {
        return DB::transaction(function () use ($reservacion) {
            // Bloquea la reservación para evitar dos facturas por doble clic.
            $reservacion = Reservacion::lockForUpdate()
                ->with(['cliente', 'habitacion', 'servicios'])
                ->findOrFail($reservacion->id);

            if ($reservacion->estado === 'Cancelada') {
                throw new \DomainException('No se puede facturar una reservación cancelada.');
            }

            if ($reservacion->facturas()->whereIn('estado', ['Borrador', 'Emitida'])->exists()) {
                throw new \DomainException('Esta reservación ya tiene una factura vigente.');
            }

            $config = ConfiguracionFiscal::first();
            if (! $config) {
                throw new \DomainException('Falta la configuración fiscal del hotel.');
            }

            $subtotal = round($reservacion->total_alojamiento + $reservacion->total_servicios, 2);
            $isv = round($subtotal * Factura::TASA_ISV, 2);
            $tasaTuristica = $config->aplica_tasa_turistica
                ? round($reservacion->total_alojamiento * Factura::TASA_TURISTICA, 2)
                : 0;

            $cliente = $reservacion->cliente;

            $factura = Factura::create([
                'reservacion_id' => $reservacion->id,
                'cliente_id' => $cliente->id,
                'rtn_cliente' => $cliente->rtn,
                'nombre_cliente' => trim($cliente->nombre . ' ' . $cliente->apellido),
                'subtotal' => $subtotal,
                'isv' => $isv,
                'tasa_turistica' => $tasaTuristica,
                'total' => round($subtotal + $isv + $tasaTuristica, 2),
                'estado' => 'Borrador',
            ]);

            $factura->detalles()->create([
                'descripcion' => 'Alojamiento habitación ' . $reservacion->habitacion->numero,
                'cantidad' => $reservacion->noches,
                'precio_unitario' => $reservacion->precio_noche,
                'subtotal' => $reservacion->total_alojamiento,
            ]);

            foreach ($reservacion->servicios as $s) {
                $factura->detalles()->create([
                    'descripcion' => $s->nombre,
                    'cantidad' => $s->pivot->cantidad,
                    'precio_unitario' => $s->pivot->precio_unitario,
                    'subtotal' => $s->pivot->subtotal,
                ]);
            }

            return $factura;
        });
    }

    public function emitir(Factura $factura): Factura
    {
        return DB::transaction(function () use ($factura) {
            $actual = Factura::lockForUpdate()->findOrFail($factura->id);

            if (! $actual->puedeEmitirse()) {
                throw new \DomainException('Solo se pueden emitir facturas en borrador.');
            }

            // Bloquea la configuración: dos emisiones simultáneas no pueden tomar el mismo número.
            $config = ConfiguracionFiscal::lockForUpdate()->first();
            if (! $config) {
                throw new \DomainException('Falta la configuración fiscal del hotel.');
            }

            if ($config->fecha_limite->lt(today())) {
                throw new \DomainException('El CAI venció el ' . $config->fecha_limite->format('d/m/Y') . '.');
            }

            if ($config->siguiente_numero > $config->rango_final) {
                throw new \DomainException('Se agotó el rango de numeración autorizado.');
            }

            $actual->update([
                'numero' => $config->formatearNumero($config->siguiente_numero),
                'cai' => $config->cai,
                'rtn_emisor' => $config->rtn,
                'fecha_emision' => today()->toDateString(),
                'estado' => 'Emitida',
            ]);

            $config->increment('siguiente_numero');

            return $actual;
        });
    }

    public function anular(Factura $factura): Factura
    {
        return DB::transaction(function () use ($factura) {
            $actual = Factura::lockForUpdate()->findOrFail($factura->id);

            if (! $actual->puedeAnularse()) {
                throw new \DomainException('Solo se pueden anular facturas emitidas.');
            }

            $actual->update(['estado' => 'Anulada']);

            return $actual;
        });
    }
}