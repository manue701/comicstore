@extends('layouts.app')

@section('titulo', 'Clientes')

@section('contenido')
<hgroup>
    <h1>Clientes</h1>
    <p>{{ $clientes->total() }} clientes encontrados</p>
</hgroup>

<form method="GET" action="{{ route('clientes.index') }}" role="search">
    <input type="search" name="buscar" value="{{ $buscar }}"
        placeholder="Buscar por DNI o apellidos">
    <button type="submit">Buscar</button>
</form>

@if (auth()->user()->tieneRol('administrador', 'atencion_cliente'))
<p><a href="{{ route('clientes.create') }}" role="button">+ Registrar cliente</a></p>
@endif

<table>
    <thead>
        <tr>
            <th>DNI</th>
            <th>Apellidos y nombres</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($clientes as $cliente)
        <tr>
            <td>{{ $cliente->dni }}</td>
            <td>{{ $cliente->apellidos }}, {{ $cliente->nombres }}</td>
            <td>{{ $cliente->telefono ?? '—' }}</td>
            <td>{{ $cliente->correo ?? '—' }}</td>
            <td><a href="{{ route('clientes.show', $cliente) }}">Ver</a></td>
        </tr>
        @empty
        <tr>
            <td colspan="5">No se encontraron clientes.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $clientes->links() }}
@endsection