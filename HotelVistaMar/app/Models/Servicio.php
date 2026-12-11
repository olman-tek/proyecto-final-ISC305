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

    public function reservaciones() 
    { 
        return $this->belongsToMany(Reservacion::class, 'reservacion_servicio'); 
    }
    
    public function puedeEliminarse(): bool 
    { 
        return ! $this->reservaciones()->exists(); 
    }
}