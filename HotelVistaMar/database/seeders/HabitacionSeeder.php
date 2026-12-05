<?php

namespace Database\Seeders;

use App\Models\Habitacion;
use Illuminate\Database\Seeder;

class HabitacionSeeder extends Seeder
{
    public function run(): void
    {
        $habitaciones = [
            ['101', 'Sencilla',     1, 'Habitación sencilla individual con vista al jardín', 600.00],
            ['102', 'Doble',        2, 'Habitación doble con dos camas matrimoniales',       900.00],
            ['103', 'Junior Suite', 2, 'Junior Suite confort vista al mar',                  2200.00],
            ['104', 'Familiar',     5, 'Habitación amplia para familias',                    1800.00],
            ['105', 'Doble',        2, 'Habitación doble vista a la piscina',                1300.00],
            ['195', 'Suite',        2, 'Suite ejecutiva con jacuzzi',                        2000.00],
            ['201', 'Sencilla',     1, 'Habitación sencilla económica',                       700.00],
            ['202', 'Suite',        3, 'Suite de lujo con vista panorámica',                 3200.00],
        ];

        foreach ($habitaciones as [$numero, $tipo, $capacidad, $descripcion, $precio]) {
            Habitacion::updateOrCreate(
                ['numero' => $numero],
                [
                    'tipo' => $tipo,
                    'capacidad' => $capacidad,
                    'descripcion' => $descripcion,
                    'precio_noche' => $precio,
                    'estado' => 'Disponible',
                ]
            );
        }
    }
}