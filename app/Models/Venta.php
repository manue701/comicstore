<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use App\Models\User;

class Venta extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'empleado_id',
        'fecha_hora',
        'total',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_hora' => 'datetime',
            'total' => 'decimal:2',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class);
    }

    public function detalleVentas(): HasMany
    {
        return $this->hasMany(DetalleVenta::class);
    }

    // Estados permitidos
    public const ESTADOS = ['pendiente', 'completada', 'cancelada'];

    // De qué estado a cuáles se puede pasar (RF12)
    public const TRANSICIONES = [
        'pendiente'  => ['completada', 'cancelada'],
        'completada' => ['cancelada'],   // solo administrador (RN07)
        'cancelada'  => [],
    ];

    public const ACCIONES = [
        'completada' => 'Completar venta',
        'cancelada'  => 'Cancelar venta',
    ];

    public function esEditable(): bool   // RN06
    {
        return $this->estado === 'pendiente';
    }

    public function transicionesPermitidas(): array
    {
        return self::TRANSICIONES[$this->estado] ?? [];
    }

    public function scopeDelDia(Builder $consulta, CarbonInterface $dia): void
    {
        $consulta->whereBetween('fecha_hora', [
            $dia->copy()->startOfDay(),
            $dia->copy()->endOfDay(),
        ]);
    }

    public function scopeVisiblesPara(Builder $consulta, User $usuario): void
    {
        if ($usuario->tieneRol('vendedor')) {
            $consulta->where('empleado_id', $usuario->empleado?->id ?? 0);
        }
    }
}


