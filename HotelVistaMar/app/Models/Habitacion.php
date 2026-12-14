<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitacion extends Model
{
    protected $table = 'habitaciones';

    public const TIPOS = ['Sencilla', 'Doble', 'Junior Suite', 'Familiar', 'Suite'];

    public const ESTADOS = ['Disponible', 'Reservada', 'Ocupada', 'Sucia', 'Mantenimiento'];

    protected $fillable = [
        'numero',
        'tipo',
        'capacidad',
        'descripcion',
        'piso',
        'observaciones',
        'precio_noche',
        'estado',
        'hora_checkin_estandar',
    ];
    
    public function reservaciones() { return $this->hasMany(Reservacion::class); }

    public function puedeEliminarse(): bool
    {
        return ! in_array($this->estado, ['Reservada', 'Ocupada'])
            && ! $this->reservaciones()->exists();
    }

    /** Estado al que vuelve la habitación cuando termina la limpieza o el mantenimiento. */
    public function estadoListo(): string
    {
        return $this->reservaciones()->where('estado', 'Activa')->exists()
            ? 'Reservada'
            : 'Disponible';
    }

    public function puedeLimpiarse(): bool
    {
        return $this->estado === 'Sucia';
    }

    public function puedeEnviarseAMantenimiento(): bool
    {
        return in_array($this->estado, ['Disponible', 'Sucia']);
    }

    /** Color de la etiqueta (badge de Bootstrap) según el estado. */
    public function claseEstado(): string
    {
        return match ($this->estado) {
            'Disponible' => 'success',
            'Reservada' => 'info',
            'Ocupada' => 'danger',
            'Sucia' => 'warning',
            default => 'secondary',
        };
    }

}
