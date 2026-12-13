<label>DNI
    <input name="dni" maxlength="8" value="{{ old('dni', $empleado->dni) }}"
           @error('dni') aria-invalid="true" @enderror>
    @error('dni') <small>{{ $message }}</small> @enderror
</label>

<div class="grid">
    <label>Nombres
        <input name="nombres" value="{{ old('nombres', $empleado->nombres) }}"
               @error('nombres') aria-invalid="true" @enderror>
        @error('nombres') <small>{{ $message }}</small> @enderror
    </label>
    <label>Apellidos
        <input name="apellidos" value="{{ old('apellidos', $empleado->apellidos) }}"
               @error('apellidos') aria-invalid="true" @enderror>
        @error('apellidos') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Cargo
        <select name="cargo" @error('cargo') aria-invalid="true" @enderror>
            <option value="">Seleccione…</option>
            @foreach (\App\Models\Empleado::CARGOS as $c)
                <option value="{{ $c }}"
                    @selected(old('cargo', $empleado->cargo) === $c)>{{ $c }}</option>
            @endforeach
        </select>
        @error('cargo') <small>{{ $message }}</small> @enderror
    </label>
    <label>Celular
        <input name="telefono" maxlength="9" value="{{ old('telefono', $empleado->telefono) }}"
               @error('telefono') aria-invalid="true" @enderror>
        @error('telefono') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>Cuenta de usuario (opcional)
    <select name="user_id" @error('user_id') aria-invalid="true" @enderror>
        <option value="">Sin cuenta</option>
        @foreach ($cuentas as $cuenta)
            <option value="{{ $cuenta->id }}"
                @selected(old('user_id', $empleado->user_id) == $cuenta->id)>
                {{ $cuenta->name }} ({{ $cuenta->email }})</option>
        @endforeach
    </select>
    @error('user_id') <small>{{ $message }}</small> @enderror
</label>