<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use App\Http\Requests\ClienteRequest;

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
            ->paginate(5)
            ->withQueryString();

        return view('clientes.index', [
            'clientes' => $clientes,
            'buscar' => $buscar,
            'rtn' => $rtn,
        ]);
    }

    public function create()
    {
        return view('clientes.create', [
            'cliente' => new Cliente(),
        ]);
    }

    public function store(ClienteRequest $request)
    {
        Cliente::create($request->validated());

        return redirect()
            ->route('clientes.index')
            ->with('exito', 'Cliente creado correctamente.');
    }

    public function show(Cliente $cliente)
    {
        $reservaciones = $cliente->reservaciones()
            ->with('habitacion')
            ->orderByDesc('fecha_entrada')
            ->get();

        $facturas = $cliente->facturas()->orderByDesc('id')->get();

        return view('clientes.show', [
            'cliente' => $cliente,
            'reservaciones' => $reservaciones,
            'facturas' => $facturas,
            'noches' => (int) $reservaciones->where('estado', 'Finalizada')->sum('noches'),
            'facturado' => (float) $facturas->where('estado', 'Emitida')->sum('total'),
        ]);
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', [
            'cliente' => $cliente,
        ]);
    }

    public function update(ClienteRequest $request, Cliente $cliente)
    {
        $cliente->update($request->validated());

        return redirect()
            ->route('clientes.index')
            ->with('exito', 'Cliente actualizado correctamente.');
    }

        public function destroy(Cliente $cliente)
    {
        if (! $cliente->puedeEliminarse()) {
            return redirect()
                ->route('clientes.index')
                ->with('error', 'No se puede eliminar a ' . $cliente->nombre . ' '
                    . $cliente->apellido . ' porque tiene reservaciones registradas.');
        }

        $cliente->delete();

        return redirect()
            ->route('clientes.index')
            ->with('exito', 'Cliente eliminado correctamente.');
    }
}