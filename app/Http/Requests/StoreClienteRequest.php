<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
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
            'dni'       => ['required', 'digits:8', 'unique:clientes,dni'],
            'nombres'   => ['required', 'string', 'max:80'],
            'apellidos' => ['required', 'string', 'max:80'],
            'telefono'  => ['nullable', 'digits:9', 'starts_with:9'],
            'correo'    => ['nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'             => 'El campo :attribute es obligatorio.',
            'max'                  => 'El campo :attribute admite hasta :max caracteres.',
            'dni.digits'           => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique'           => 'Ya existe un cliente con este DNI.',
            'telefono.digits'      => 'El celular debe tener 9 dígitos.',
            'telefono.starts_with' => 'El celular debe empezar con 9.',
            'correo.email'         => 'El correo no tiene un formato válido.',
        ];
    }

    public function attributes(): array
    {
        return [
            'dni'       => 'DNI',
            'telefono'  => 'celular',
            'direccion' => 'dirección',
        ];
    }
}
