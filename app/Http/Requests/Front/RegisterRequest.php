<?php

namespace App\Http\Requests\Front;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password as RulesPassword;

class RegisterRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', RulesPassword::min(8)->letters()->numbers()],
            'user_type' => ['required', 'in:Customer,Vendor'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'name', // ← Cambiado de 'nombre' a 'name'
            'email' => 'email', // ← Cambiado de 'correo electrónico' a 'email'
            'password' => 'password', // ← Cambiado de 'contraseña' a 'password'
            'user_type' => 'user_type', // ← Cambiado de 'tipo de usuario' a 'user_type'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already registered.',
            'password.confirmed' => 'Password confirmation does not match.',
            'user_type.in' => 'The selected user type is invalid.',
        ];
    }
}
