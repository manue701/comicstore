@extends('layouts.app')

@section('titulo', 'Editar empleado')

@section('contenido')
    <h1>Editar empleado</h1>

    <form method="POST" action="{{ route('empleados.update', $empleado) }}" novalidate>
        @csrf
        @method('PUT')
        @include('empleados._form')

        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('empleados.show', $empleado) }}">Cancelar</a>
        </div>
    </form>
@endsection