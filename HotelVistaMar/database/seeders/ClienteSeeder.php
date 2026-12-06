<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = [
            ['0801-1990-12345', '08011990123450', 'Carlos',  'Martinez',  '9988-7766', 'carlos.martinez@example.com'],
            ['0801-1985-54321', '08011985543210', 'Ana',     'Rodriguez', '9977-6655', 'ana.rodriguez@example.com'],
            ['0501-1995-11223', null,             'Jose',    'Fernandez', '9966-5544', 'jose.fernandez@example.com'],
            ['0601-1988-33445', null,             'Maria',   'Lopez',     '9955-4433', 'maria.lopez@example.com'],
            ['0801-1992-55667', '08011992556670', 'Luis',    'Garcia',    '9944-3322', 'luis.garcia@example.com'],
            ['0301-1980-77889', null,             'Sofia',   'Mejia',     '9933-2211', 'sofia.mejia@example.com'],
            ['0101-1997-99001', '01011997990010', 'Daniel',  'Castillo',  '9922-1100', 'daniel.castillo@example.com'],
            ['0801-1983-22334', null,             'Karla',   'Zelaya',    null,        null],
        ];

        foreach ($clientes as [$identidad, $rtn, $nombre, $apellido, $telefono, $correo]) {
            Cliente::updateOrCreate(
                ['identidad' => $identidad],
                [
                    'rtn' => $rtn,
                    'nombre' => $nombre,
                    'apellido' => $apellido,
                    'telefono' => $telefono,
                    'correo' => $correo,
                ]
            );
        }
    }
}