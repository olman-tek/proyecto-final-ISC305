<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    public function store(Request $request)
    {
        $datos = $request->validate(
            $this->reglas(),
            $this->mensajes()
        );

        Habitacion::create($datos);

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

    public function update(Request $request, Habitacion $habitacion)
    {
        $datos = $request->validate(
            $this->reglas($habitacion),
            $this->mensajes()
        );

        $habitacion->update($datos);

        return redirect()
            ->route('habitaciones.index')
            ->with('exito', 'Habitación actualizada correctamente.');
    }

    public function destroy(Habitacion $habitacion)
    {
        if (in_array($habitacion->estado, ['Reservada', 'Ocupada'])) {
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

    private function reglas(?Habitacion $habitacion = null): array
    {
        return [
            'numero' => [
                'required', 'string', 'max:10',
                Rule::unique('habitaciones', 'numero')->ignore($habitacion),
            ],
            'tipo' => ['required', Rule::in(Habitacion::TIPOS)],
            'capacidad' => ['required', 'integer', 'min:1', 'max:20'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'precio_noche' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'estado' => ['required', Rule::in(Habitacion::ESTADOS)],
            'hora_checkin_estandar' => ['required', 'date_format:H:i'],
        ];
    }

    private function mensajes(): array
    {
        return [
            'numero.required' => 'El número de habitación es obligatorio.',
            'numero.max' => 'El número no puede tener más de 10 caracteres.',
            'numero.unique' => 'Ya existe una habitación con ese número.',
            'tipo.required' => 'Seleccioná el tipo de habitación.',
            'tipo.in' => 'El tipo seleccionado no es válido.',
            'capacidad.required' => 'La capacidad es obligatoria.',
            'capacidad.integer' => 'La capacidad debe ser un número entero.',
            'capacidad.min' => 'La capacidad mínima es 1 persona.',
            'capacidad.max' => 'La capacidad máxima es 20 personas.',
            'descripcion.max' => 'La descripción no puede superar los 255 caracteres.',
            'precio_noche.required' => 'El precio por noche es obligatorio.',
            'precio_noche.numeric' => 'El precio debe ser un número.',
            'precio_noche.min' => 'El precio debe ser mayor que cero.',
            'estado.required' => 'Seleccioná el estado de la habitación.',
            'estado.in' => 'El estado seleccionado no es válido.',
            'hora_checkin_estandar.required' => 'La hora de check-in es obligatoria.',
            'hora_checkin_estandar.date_format' => 'La hora debe tener el formato HH:MM.',
        ];
    }

    
}