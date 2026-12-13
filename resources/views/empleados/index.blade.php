@extends('layouts.app')

@section('titulo', 'Empleados')

@section('contenido')
    <hgroup>
        <h1>Empleados</h1>
        <p>{{ $empleados->total() }} empleados encontrados</p>
    </hgroup>

    <form method="GET" action="{{ route('empleados.index') }}">
        <div class="grid">
            <input type="search" name="buscar" value="{{ $buscar }}"
                   placeholder="Apellidos o DNI">
            <select name="cargo">
                <option value="">Todos los cargos</option>
                @foreach (\App\Models\Empleado::CARGOS as $c)
                    <option value="{{ $c }}" @selected($cargo === $c)>{{ $c }}</option>
                @endforeach
            </select>
            <select name="estado">
                <option value="activos" @selected($estado === 'activos')>Activos</option>
                <option value="inactivos" @selected($estado === 'inactivos')>Inactivos</option>
                <option value="todos" @selected($estado === 'todos')>Todos</option>
            </select>
            <button type="submit">Filtrar</button>
        </div>
    </form>

    <p><a href="{{ route('empleados.create') }}" role="button">+ Registrar empleado</a></p>

    <table>
        <thead>
            <tr><th>DNI</th><th>Apellidos y nombres</th><th>Cargo</th>
                <th>Ventas</th><th>Estado</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($empleados as $empleado)
                <tr>
                    <td>{{ $empleado->dni }}</td>
                    <td>{{ $empleado->apellidos }}, {{ $empleado->nombres }}</td>
                    <td>{{ $empleado->cargo }}</td>
                    <td>{{ $empleado->ventas_count }}</td>
                    <td><x-estado :activo="$empleado->activo" /></td>
                    <td><a href="{{ route('empleados.show', $empleado) }}">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="6">No se encontraron empleados.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $empleados->links() }}
@endsection