<?php

namespace Database\Seeders;

use App\Models\ConfiguracionFiscal;
use Illuminate\Database\Seeder;

class ConfiguracionFiscalSeeder extends Seeder
{
    public function run(): void
    {
        // Datos de DEMOSTRACIÓN. Un sistema real usa el CAI autorizado por el SAR.
        ConfiguracionFiscal::updateOrCreate(
            ['rtn' => '08019999999999'],
            [
                'razon_social' => 'Hotel Vista Mar (demostración)',
                'direccion' => 'Choluteca, Honduras',
                'cai' => 'A1B2C3-D4E5F6-A7B8C9-D0E1F2-A3B4C5-D6',
                'prefijo' => '000-001-01',
                'rango_inicial' => 1,
                'rango_final' => 500,
                'siguiente_numero' => 1,
                'fecha_limite' => now()->addYear()->toDateString(),
                'aplica_tasa_turistica' => true,
            ]
        );
    }
}