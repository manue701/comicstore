@extends('layouts.app')

@section('titulo', 'Registrar empleado')

@section('contenido')
    <h1>Registrar empleado</h1>

    <form method="POST" action="{{ route('empleados.store') }}" novalidate>
        @csrf
        @include('empleados._form')

        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('empleados.index') }}">Cancelar</a>
        </div>
    </form>
@endsection