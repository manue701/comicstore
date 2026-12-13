@extends('layouts.app')

@section('titulo', 'Empleado')

@section('contenido')
<hgroup>
    <h1>{{ $empleado->apellidos }}, {{ $empleado->nombres }}</h1>
    <p>{{ $empleado->cargo }} · <x-estado :activo="$empleado->activo" /></p>
</hgroup>

<article>
    <p><strong>DNI:</strong> {{ $empleado->dni }}</p>
    <p><strong>Celular:</strong> {{ $empleado->telefono ?? '—' }}</p>
    <p><strong>Cuenta de usuario:</strong>
        {{ $empleado->user?->email ?? 'Sin cuenta vinculada' }}
    </p>
</article>

<h2>Últimas ventas</h2>
@forelse ($ventas as $venta)
<p>{{ $venta->fecha_hora->format('d/m/Y H:i') }} ·
    {{ $venta->cliente->apellidos }}, {{ $venta->cliente->nombres }} ·
    S/ {{ number_format($venta->total, 2) }} ·
    {{ ucfirst($venta->estado) }}
</p>
@empty
<p>No tiene ventas registradas.</p>
@endforelse

<div class="acciones">
    <a href="{{ route('empleados.edit', $empleado) }}" role="button">Editar</a>
    <form method="POST" action="{{ route('empleados.estado', $empleado) }}"
        onsubmit="return confirm('¿Cambiar el estado de este empleado?')">
        @csrf
        @method('PATCH')
        <button type="submit" class="secondary">
            {{ $empleado->activo ? 'Desactivar' : 'Activar' }}
        </button>
    </form>
    <a href="{{ route('empleados.index') }}">Volver al listado</a>
</div>
@endsection