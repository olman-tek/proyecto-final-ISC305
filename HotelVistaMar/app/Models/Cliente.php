<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = [
        'identidad',
        'rtn',
        'nombre',
        'apellido',
        'telefono',
        'correo',
    ];

    public function puedeEliminarse(): bool
    {
        return true;
    }
}