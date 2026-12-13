<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Empleado;
use Illuminate\Validation\Rule;

class StoreEmpleadoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'dni'       => ['required', 'digits:8', 'unique:empleados,dni'],
            'nombres'   => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:80'],
            'cargo'     => ['required', Rule::in(Empleado::CARGOS)],
            'telefono'  => ['nullable', 'digits:9', 'starts_with:9'],
            'user_id'   => [
                'nullable',
                'unique:empleados,user_id',
                Rule::exists('users', 'id')
                    ->whereIn('rol', Empleado::ROLES_DE_CUENTA)
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required'             => 'El campo :attribute es obligatorio.',
            'max'                  => 'El campo :attribute admite hasta :max caracteres.',
            'dni.digits'           => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique'           => 'Ya existe un empleado con este DNI.',
            'cargo.in'             => 'Seleccione un cargo de la lista.',
            'telefono.digits'      => 'El celular debe tener 9 dígitos.',
            'telefono.starts_with' => 'El celular debe empezar con 9.',
            'user_id.exists'       => 'La cuenta elegida no puede vincularse a un empleado.',
            'user_id.unique'       => 'Esa cuenta ya está vinculada a otro empleado.',
        ];
    }

    public function attributes(): array
    {
        return [
            'dni'      => 'DNI',
            'telefono' => 'celular',
            'user_id'  => 'cuenta de usuario',
        ];
    }
}
