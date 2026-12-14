
@extends('layouts.app')

@section('titulo', 'Cliente')

@section('contenido')
<hgroup>
    <h1>{{ $cliente->apellidos }}, {{ $cliente->nombres }}</h1>
    <p>DNI {{ $cliente->dni }}</p>
</hgroup>

<article>
    <p><strong>Celular:</strong> {{ $cliente->telefono ?? '—' }}</p>
    <p><strong>Correo:</strong> {{ $cliente->correo ?? '—' }}</p>
    <p><strong>Dirección:</strong> {{ $cliente->direccion ?? '—' }}</p>
</article>

<h2>Últimas ventas</h2>
@forelse ($ventas as $venta)
<p>{{ $venta->fecha_hora->format('d/m/Y H:i') }} ·
    {{ $venta->empleado->nombres }} {{ $venta->empleado->apellidos }} ·
    S/ {{ number_format($venta->total, 2) }} ·
    {{ ucfirst($venta->estado) }}
</p>
@empty
<p>Este cliente no tiene ventas registradas.</p>
@endforelse

<div class="acciones">
    @if (auth()->user()->tieneRol('administrador', 'atencion_cliente'))
        <a href="{{ route('clientes.edit', $cliente) }}" role="button">Editar</a>
    @endif

    @if (auth()->user()->tieneRol('administrador'))
        <form method="POST" action="{{ route('clientes.destroy', $cliente) }}"
            onsubmit="return confirm('¿Eliminar a este cliente?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary">Eliminar</button>
        </form>
    @endif

    <a href="{{ route('clientes.index') }}">Volver al listado</a>
</div>
@endsection
