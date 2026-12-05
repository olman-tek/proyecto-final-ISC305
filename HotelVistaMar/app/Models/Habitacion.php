<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitacion extends Model
{
    protected $table = 'habitaciones';

    public const TIPOS = ['Sencilla', 'Doble', 'Junior Suite', 'Familiar', 'Suite'];

    public const ESTADOS = ['Disponible', 'Reservada', 'Ocupada', 'Mantenimiento'];

    protected $fillable = [
        'numero',
        'tipo',
        'capacidad',
        'descripcion',
        'precio_noche',
        'estado',
        'hora_checkin_estandar',
    ];
}