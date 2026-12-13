<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Empleado extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'dni',
        'nombres',
        'apellidos',
        'cargo',
        'telefono',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }

    public const CARGOS = [
        'Administrador',
        'Vendedor',
        'Atención al cliente',
    ];

    public const ROLES_DE_CUENTA = ['vendedor', 'atencion_cliente'];

    public function scopeActivos(Builder $consulta): void
    {
        $consulta->where('activo', true);
    }

    public function scopeDeCargo(Builder $consulta, ?string $cargo): void
    {
        if ($cargo) {
            $consulta->where('cargo', $cargo);
        }
    }
}
