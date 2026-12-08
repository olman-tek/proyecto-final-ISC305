<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            ['Desayuno buffet', 150.00],
            ['Lavandería', 200.00],
            ['Transporte al aeropuerto', 500.00],
            ['Cena romántica', 900.00],
            ['Tour a la isla', 650.00],
            ['Spa y masajes', 800.00],
            ['Alquiler de bicicletas', 120.00],
            ['Desayuno a la habitación', 250.00],
        ];

        foreach ($servicios as [$nombre, $precio]) {
            Servicio::updateOrCreate(
                ['nombre' => $nombre],
                ['precio' => $precio]
            );
        }
    }
}