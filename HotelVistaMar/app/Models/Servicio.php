<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $table = 'servicios';

    protected $fillable = [
        'nombre',
        'precio',
    ];

    public function puedeEliminarse(): bool
    {
        return true;
    }
}