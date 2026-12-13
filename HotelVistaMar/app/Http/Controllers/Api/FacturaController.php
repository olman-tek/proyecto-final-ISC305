<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacturaRequest;
use App\Models\Factura;
use App\Models\Reservacion;
use App\Services\FacturaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacturaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'estado' => ['nullable', Rule::in(Factura::ESTADOS)],
            'desde' => ['nullable', 'date'],
        ]);

        $facturas = Factura::query()
            ->when($request->query('buscar'), function ($q, $v) {
                $q->where(function ($q) use ($v) {
                    $q->where('numero', 'like', "%{$v}%")
                      ->orWhere('nombre_cliente', 'like', "%{$v}%")
                      ->orWhere('rtn_cliente', 'like', "%{$v}%");
                });
            })
            ->when($request->query('estado'), fn ($q, $v) => $q->where('estado', $v))
            ->when($request->query('desde'), fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return response()->json($facturas, 200);
    }

    public function show(Factura $factura)
    {
        return response()->json($factura->load('detalles'), 200);
    }

    public function store(Request $request, FacturaService $servicio)
    {
        $datos = $request->validate([
            'reservacion_id' => ['required', 'integer', 'exists:reservaciones,id'],
        ], [
            'reservacion_id.required' => 'Indicá la reservación a facturar.',
            'reservacion_id.exists' => 'La reservación indicada no existe.',
        ]);

        $reservacion = Reservacion::findOrFail($datos['reservacion_id']);

        try {
            $factura = $servicio->generarBorrador($reservacion);
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }

        return response()->json($factura->load('detalles'), 201);
    }

    public function update(FacturaRequest $request, Factura $factura)
    {
        if (! $factura->puedeEditarse()) {
            return response()->json(['message' => 'Solo se pueden editar facturas en borrador.'], 409);
        }

        $factura->update($request->validated());

        return response()->json($factura->load('detalles'), 200);
    }

    public function destroy(Factura $factura)
    {
        if (! $factura->puedeEliminarse()) {
            return response()->json([
                'message' => 'Solo se pueden eliminar facturas en borrador. Las emitidas se anulan.',
            ], 409);
        }

        $factura->delete();

        return response()->noContent();
    }

    public function emitir(Factura $factura, FacturaService $servicio)
    {
        try {
            $factura = $servicio->emitir($factura);
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }

        return response()->json($factura->load('detalles'), 200);
    }

    public function anular(Factura $factura, FacturaService $servicio)
    {
        try {
            $factura = $servicio->anular($factura);
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }

        return response()->json($factura->load('detalles'), 200);
    }
}
