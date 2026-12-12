<?php

namespace App\Http\Controllers;

use App\Models\ConfiguracionFiscal;
use App\Models\Factura;
use App\Models\Reservacion;
use App\Services\FacturaService;
use Illuminate\Http\Request;
use App\Http\Requests\FacturaRequest;

class FacturaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');
        $estado = $request->query('estado');
        $desde = $request->query('desde');

        $facturas = Factura::query()
            ->when($buscar, fn ($q) => $q->where(function ($q) use ($buscar) {
                $q->where('numero', 'like', "%{$buscar}%")
                  ->orWhere('nombre_cliente', 'like', "%{$buscar}%")
                  ->orWhere('rtn_cliente', 'like', "%{$buscar}%");
            }))
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->when($desde, fn ($q) => $q->whereDate('created_at', '>=', $desde))
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        return view('facturas.index', [
            'facturas' => $facturas,
            'buscar' => $buscar,
            'estado' => $estado,
            'desde' => $desde,
            'estados' => Factura::ESTADOS,
            'config' => ConfiguracionFiscal::first(),
        ]);
    }

    public function show(Factura $factura)
    {
        $factura->load(['detalles', 'reservacion.habitacion']);

        return view('facturas.show', [
            'factura' => $factura,
            'config' => ConfiguracionFiscal::first(),
        ]);
    }

    public function edit(Factura $factura)
    {
        if (! $factura->puedeEditarse()) {
            return redirect()
                ->route('facturas.show', $factura)
                ->with('error', 'Solo se pueden editar facturas en borrador.');
        }

        return view('facturas.edit', ['factura' => $factura]);
    }

    public function update(FacturaRequest $request, Factura $factura)
    {
        if (! $factura->puedeEditarse()) {
            return redirect()
                ->route('facturas.show', $factura)
                ->with('error', 'Solo se pueden editar facturas en borrador.');
        }

        $factura->update($request->validated());

        return redirect()
            ->route('facturas.show', $factura)
            ->with('exito', 'Borrador actualizado correctamente.');
    }

    public function generar(Reservacion $reservacion, FacturaService $servicio)
    {
        try {
            $factura = $servicio->generarBorrador($reservacion);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('facturas.show', $factura)
            ->with('exito', 'Borrador de factura generado. Revisalo y emitilo.');
    }

    public function emitir(Factura $factura, FacturaService $servicio)
    {
        try {
            $factura = $servicio->emitir($factura);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('facturas.show', $factura)
            ->with('exito', 'Factura emitida con el número ' . $factura->numero . '.');
    }

    public function anular(Factura $factura, FacturaService $servicio)
    {
        try {
            $servicio->anular($factura);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('facturas.show', $factura)
            ->with('exito', 'Factura anulada.');
    }

    public function destroy(Factura $factura)
    {
        if (! $factura->puedeEliminarse()) {
            return redirect()
                ->route('facturas.index')
                ->with('error', 'Solo se pueden eliminar facturas en borrador. Las emitidas se anulan.');
        }

        $factura->delete();

        return redirect()
            ->route('facturas.index')
            ->with('exito', 'Borrador eliminado correctamente.');
    }
}