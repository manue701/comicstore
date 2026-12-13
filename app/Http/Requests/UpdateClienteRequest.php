<?php

namespace App\Http\Requests;

use App\Models\Empleado;
use Illuminate\Validation\Rule;

class UpdateEmpleadoRequest extends StoreEmpleadoRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();
        $empleado = $this->route('empleado');

        $reglas['dni'] = ['required', 'digits:8',
            Rule::unique('empleados', 'dni')->ignore($empleado)];
        $reglas['user_id'] = ['nullable',
            Rule::unique('empleados', 'user_id')->ignore($empleado),
            Rule::exists('users', 'id')
                ->whereIn('rol', Empleado::ROLES_DE_CUENTA)];

        return $reglas;
    }
}
