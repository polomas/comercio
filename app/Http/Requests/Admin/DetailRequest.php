<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class DetailRequest extends FormRequest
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
            'name' => 'required|regex:/^[\pL\s\-]+$/u|max:255',
            'mobile' => 'required|numeric|digits:10',
            'image' => 'image'
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.regex' => 'El nombre solo puede contener letras y espacios.', 
            'name.max' => 'El nombre no puede exceder los 255 caracteres.',
            'mobile.required' => 'El número de móvil es obligatorio.',
            'mobile.numeric' => 'El número de móvil debe ser numérico.',
            'mobile.digits' => 'El número de móvil debe tener exactamente 10 dígitos.',
            'image.image' => 'El archivo debe ser una imagen válida.',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048' // Limita tipos y tamaño
        ];
    }
}
