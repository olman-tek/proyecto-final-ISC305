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
        'pais',
    ];

    public function reservaciones() { return $this->hasMany(Reservacion::class); }
    public function facturas()      { return $this->hasMany(Factura::class); }
    
    public function puedeEliminarse(): bool { return ! $this->reservaciones()->exists(); }
}
