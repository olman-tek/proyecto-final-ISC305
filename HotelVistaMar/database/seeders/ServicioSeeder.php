<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            ['Desayuno buffet', 150.00, 'Alimentos'],
            ['Lavandería', 200.00, 'Lavandería'],
            ['Transporte al aeropuerto', 500.00, 'Transporte'],
            ['Cena romántica', 900.00, 'Alimentos'],
            ['Tour a la isla', 650.00, 'Otros'],
            ['Spa y masajes', 800.00, 'Spa'],
            ['Alquiler de bicicletas', 120.00, 'Otros'],
            ['Desayuno a la habitación', 250.00, 'Alimentos'],
        ];

        foreach ($servicios as [$nombre, $precio, $categoria]) {
            Servicio::updateOrCreate(
                ['nombre' => $nombre],
                ['precio' => $precio, 'categoria' => $categoria]
            );
        }
    }
}
