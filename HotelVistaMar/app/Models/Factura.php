<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    public const ESTADOS = ['Borrador', 'Emitida', 'Anulada'];

    public const TASA_ISV = 0.15;
    public const TASA_TURISTICA = 0.04;

    protected $fillable = [
        'reservacion_id', 'cliente_id', 'numero', 'cai', 'rtn_emisor', 'rtn_cliente',
        'nombre_cliente', 'fecha_emision', 'subtotal', 'isv', 'tasa_turistica',
        'total', 'estado',
    ];

    protected function casts(): array
    {
        return ['fecha_emision' => 'date'];
    }

    public function reservacion() { return $this->belongsTo(Reservacion::class); }
    public function cliente()     { return $this->belongsTo(Cliente::class); }
    public function detalles()    { return $this->hasMany(FacturaDetalle::class); }

    public function puedeEditarse(): bool
    {
        return $this->estado === 'Borrador';
    }

    public function puedeEliminarse(): bool
    {
        return $this->estado === 'Borrador';
    }

    public function puedeEmitirse(): bool
    {
        return $this->estado === 'Borrador';
    }

    public function puedeAnularse(): bool
    {
        return $this->estado === 'Emitida';
    }
}