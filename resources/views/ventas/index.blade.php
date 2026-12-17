@extends('layouts.app')

@section('titulo', 'Ventas')

@section('contenido')
    <h1>Ventas</h1>

    <form method="GET" action="{{ route('ventas.index') }}" class="grid">
        <label>Fecha
            <input type="date" name="fecha" value="{{ request('fecha') }}">
        </label>

        @if (auth()->user()->tieneRol('administrador'))
            <label>Vendedor
                <select name="vendedor">
                    <option value="">Todos</option>
                    @foreach ($empleados as $e)
                        <option value="{{ $e->id }}" @selected(request('vendedor') == $e->id)>
                            {{ $e->apellidos }}, {{ $e->nombres }}
                        </option>
                    @endforeach
                </select>
            </label>
        @endif

        <label>Estado
            <select name="estado">
                <option value="">Todos</option>
                @foreach (\App\Models\Venta::ESTADOS as $e)
                    <option value="{{ $e }}" @selected(request('estado') === $e)>
                        {{ ucfirst($e) }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>Cliente
            <input type="search" name="buscar" placeholder="Apellidos o DNI"
                   value="{{ request('buscar') }}">
        </label>

        <button type="submit">Filtrar</button>
    </form>

    <div class="acciones">
        <a href="{{ route('ventas.index', ['fecha' => today()->toDateString()]) }}">Ventas de hoy</a>
        <a href="{{ route('ventas.index') }}">Quitar filtros</a>
        <a href="{{ route('ventas.create') }}" role="button">+ Registrar venta</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Fecha y hora</th>
                <th>Cliente</th>
                <th>Vendedor</th>
                <th>Total</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse ($ventas as $venta)
            <tr>
                <td>{{ $venta->fecha_hora->format('d/m/Y H:i') }}</td>
                <td>{{ $venta->cliente->apellidos }}, {{ $venta->cliente->nombres }}</td>
                <td>{{ $venta->empleado->apellidos }}</td>
                <td>S/ {{ number_format($venta->total, 2) }}</td>
                <td><x-estado-venta :estado="$venta->estado" /></td>
                <td><a href="{{ route('ventas.show', $venta) }}">Ver</a></td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No hay ventas con esos filtros.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $ventas->links() }}
@endsection
