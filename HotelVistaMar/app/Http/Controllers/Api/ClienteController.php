<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');
        $rtn = $request->query('rtn');

        $clientes = Cliente::query()
            ->when($buscar, function ($q, $valor) {
                $q->where(function ($q) use ($valor) {
                    $q->where('nombre', 'like', "%{$valor}%")
                        ->orWhere('apellido', 'like', "%{$valor}%")
                        ->orWhere('identidad', 'like', "%{$valor}%");
                });
            })
            ->when($rtn === 'con', fn ($q) => $q->whereNotNull('rtn'))
            ->when($rtn === 'sin', fn ($q) => $q->whereNull('rtn'))
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return response()->json($clientes, 200);
    }

    public function show(Cliente $cliente)
    {
        return response()->json($cliente, 200);
    }

    public function store(ClienteRequest $request)
    {
        $cliente = Cliente::create($request->validated());

        return response()->json($cliente, 201);
    }

    public function update(ClienteRequest $request, Cliente $cliente)
    {
        $cliente->update($request->validated());

        return response()->json($cliente, 200);
    }

    public function destroy(Cliente $cliente)
    {
        if (! $cliente->puedeEliminarse()) {
            return response()->json([
                'message' => 'No se puede eliminar a ' . $cliente->nombre . ' '
                    . $cliente->apellido . ' porque tiene reservaciones registradas.',
            ], 409);
        }

        $cliente->delete();

        return response()->noContent();
    }
}