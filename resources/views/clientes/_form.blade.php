<label>DNI
    <input name="dni" maxlength="8" value="{{ old('dni', $cliente->dni) }}"
           @error('dni') aria-invalid="true" @enderror>
    @error('dni') <small>{{ $message }}</small> @enderror
</label>

<div class="grid">
    <label>Nombres
        <input name="nombres" value="{{ old('nombres', $cliente->nombres) }}"
               @error('nombres') aria-invalid="true" @enderror>
        @error('nombres') <small>{{ $message }}</small> @enderror
    </label>
    <label>Apellidos
        <input name="apellidos" value="{{ old('apellidos', $cliente->apellidos) }}"
               @error('apellidos') aria-invalid="true" @enderror>
        @error('apellidos') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Celular
        <input name="telefono" maxlength="9" value="{{ old('telefono', $cliente->telefono) }}"
               @error('telefono') aria-invalid="true" @enderror>
        @error('telefono') <small>{{ $message }}</small> @enderror
    </label>
    <label>Correo
        <input type="email" name="correo" value="{{ old('correo', $cliente->correo) }}"
               @error('correo') aria-invalid="true" @enderror>
        @error('correo') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>Dirección
    <input name="direccion" value="{{ old('direccion', $cliente->direccion) }}"
           @error('direccion') aria-invalid="true" @enderror>
    @error('direccion') <small>{{ $message }}</small> @enderror
</label>