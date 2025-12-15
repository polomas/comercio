<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
class UserFilterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Verificar si es admin autenticado en guard 'admin'
        if (auth()->guard('admin')->check()) {
            return true;
        }
        
        // Verificar si es usuario regular con flag is_admin
        if (auth()->check()) {
            $user = auth()->user();
            return isset($user->is_admin) && (bool)$user->is_admin;
        }

        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'search' => 'nullable|string|max:255', // ← Corregido: sin espacios alrededor de |
            'user_type' => 'nullable|in:Customer,Vendor',
            'status' => 'nullable|in:0,1',
            'per_page' => 'nullable|integer|min:10|max:100'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'search' => 'búsqueda',
            'user_type' => 'tipo de usuario',
            'status' => 'estado',
            'per_page' => 'registros por página'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'search.max' => 'La búsqueda no debe exceder los 255 caracteres.',
            'user_type.in' => 'El tipo de usuario seleccionado no es válido.',
            'status.in' => 'El estado seleccionado no es válido.',
            'per_page.integer' => 'Los registros por página deben ser un número entero.',
            'per_page.min' => 'Mínimo 10 registros por página.',
            'per_page.max' => 'Máximo 100 registros por página.'
        ];
    }
}