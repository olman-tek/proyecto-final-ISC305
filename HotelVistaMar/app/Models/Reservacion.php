<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservacion extends Model
{
    protected $table = 'reservaciones';

    public const ESTADOS = ['Activa', 'Finalizada', 'Cancelada'];
    public const CANALES = ['Directa', 'Teléfono', 'Web', 'Agencia'];

    protected $fillable = [
        'cliente_id', 'habitacion_id', 'canal', 'num_huespedes', 'fecha_entrada', 'fecha_salida', 'noches',
        'precio_noche', 'total_alojamiento', 'total_servicios', 'total',
        'estado', 'observaciones',
    ];

    protected function casts(): array
    {
        return ['fecha_entrada' => 'date', 'fecha_salida' => 'date'];
    }

    public function cliente()    { return $this->belongsTo(Cliente::class); }
    public function habitacion() { return $this->belongsTo(Habitacion::class); }
    public function facturas()   { return $this->hasMany(Factura::class); }

    public function servicios()
    {
        return $this->belongsToMany(Servicio::class, 'reservacion_servicio')
            ->withPivot('cantidad', 'precio_unitario', 'subtotal')
            ->withTimestamps();
    }

    public static function hayTraslape(int $habitacionId, string $entrada, string $salida, ?int $ignorarId = null): bool
    {
        return static::where('habitacion_id', $habitacionId)
            ->where('estado', 'Activa')
            ->where('fecha_entrada', '<', $salida)
            ->where('fecha_salida', '>', $entrada)
            ->when($ignorarId, fn ($q) => $q->where('id', '!=', $ignorarId))
            ->exists();
    }

    public function tieneFacturaVigente(): bool
    {
        return $this->facturas()->whereIn('estado', ['Borrador', 'Emitida'])->exists();
    }

    public function puedeEditarse(): bool
    {
        return $this->estado === 'Activa' && ! $this->tieneFacturaVigente();
    }

    public function puedeEliminarse(): bool
    {
        return $this->estado === 'Cancelada' && ! $this->facturas()->exists();
    }
}
