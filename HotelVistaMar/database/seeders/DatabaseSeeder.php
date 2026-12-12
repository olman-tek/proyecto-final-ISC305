<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UsuarioSeeder::class,
            HabitacionSeeder::class,
            ClienteSeeder::class,
            ServicioSeeder::class,
            ConfiguracionFiscalSeeder::class,
            ReservacionSeeder::class,
            FacturaSeeder::class,
        ]);
    }
}