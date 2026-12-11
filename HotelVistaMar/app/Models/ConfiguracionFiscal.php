<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfiguracionFiscal extends Model
{
    protected $table = 'configuracion_fiscal';

    protected $fillable = [
        'razon_social', 'rtn', 'direccion', 'cai', 'prefijo',
        'rango_inicial', 'rango_final', 'siguiente_numero', 'fecha_limite',
        'aplica_tasa_turistica',
    ];

    protected function casts(): array
    {
        return [
            'fecha_limite' => 'date',
            'aplica_tasa_turistica' => 'boolean',
        ];
    }

    public function formatearNumero(int $numero): string
    {
        return $this->prefijo . '-' . str_pad((string) $numero, 8, '0', STR_PAD_LEFT);
    }
}