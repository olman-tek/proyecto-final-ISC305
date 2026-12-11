<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacturaDetalle extends Model
{
    protected $table = 'factura_detalles';

    protected $fillable = ['factura_id', 'descripcion', 'cantidad', 'precio_unitario', 'subtotal'];

    public function factura() { return $this->belongsTo(Factura::class); }
}