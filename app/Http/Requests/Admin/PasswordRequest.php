<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PasswordRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'current_pwd' => ['required', 'string', 'min:6'],
            'new_pwd' => ['required', 'string', 'min:6', 'different:current_pwd'],
            'confirm_pwd' => ['required', 'string', 'same:new_pwd'],
        ];
    }
    public function messages(): array
    {
        return [
            'current_pwd.required' => 'El campo contraseña actual es obligatorio',
            'current_pwd.min' => 'La contraseña actual debe tener al menos 8 caracteres',
            'new_pwd.required' => 'El campo nueva contraseña es obligatorio',
            'new_pwd.min' => 'La nueva contraseña debe tener al menos 8 caracteres',
            'new_pwd.confirmed' => 'Las contraseñas deben coincidir',
            'confirm_pwd.required' => 'El campo confirmar contraseña es obligatorio',
            'confirm_pwd.same' => 'Las contraseñas deben coincidir',
        ];
    }
}
