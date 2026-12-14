<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    public const CATEGORIAS = ['Alimentos', 'Lavandería', 'Spa', 'Transporte', 'Otros'];
    protected $table = 'servicios';

    protected $fillable = [
        'nombre',
        'categoria',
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
