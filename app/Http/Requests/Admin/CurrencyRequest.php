<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CurrencyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::guard('admin')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    // protected function prepareForValidation(){

    // }
    public function rules(): array
    {
        $currencyId = is_object($this->route('currency'))
            ? $this->route('currency')->id
            : $this->route('currency');

        return [
            'code' => [
                'required',
                'string',
                'size:3',
                'alpha',
                Rule::unique('currencies', 'code')->ignore($currencyId)
            ],
            'symbol' => 'required|string|max:10',
            'name' => 'required|string|max:100',
            'rate' => 'required|numeric|min:0.00000001|max:99999999.99999999',
            'status' => 'sometimes|boolean',
            'is_base' => 'sometimes|boolean',
            'flag' => 'sometimes|image|mimes:png,jpg,jpeg,svg|max:2048|dimensions:max_width=100,max_height=100'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'code.required' => 'El código de moneda es obligatorio.',
            'code.size' => 'El código debe tener exactamente 3 caracteres.',
            'code.alpha' => 'El código debe contener solo letras.',
            'code.unique' => 'Este código de moneda ya existe.',
            'symbol.required' => 'El símbolo de moneda es obligatorio.',
            'symbol.max' => 'El símbolo no puede tener más de 10 caracteres.',
            'name.required' => 'El nombre de la moneda es obligatorio.',
            'name.max' => 'El nombre no puede tener más de 100 caracteres.',
            'rate.required' => 'La tasa de cambio es obligatoria.',
            'rate.numeric' => 'La tasa de cambio debe ser un número.',
            'rate.min' => 'La tasa de cambio debe ser mayor a 0.',
            'flag.image' => 'El archivo debe ser una imagen.',
            'flag.mimes' => 'La imagen debe ser PNG, JPG, JPEG o SVG.',
            'flag.max' => 'La imagen no puede pesar más de 2MB.',
            'flag.dimensions' => 'La imagen no puede ser mayor a 100x100 píxeles.'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'code' => 'código de moneda',
            'symbol' => 'símbolo',
            'name' => 'nombre de moneda',
            'rate' => 'tasa de cambio',
            'flag' => 'bandera'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('code')) {
            $this->merge([
                'code' => strtoupper(trim($this->code))
            ]);
        }

        if ($this->has('rate')) {
            $this->merge([
                'rate' => (float) $this->rate
            ]);
        }

        // Si es moneda base, forzar rate = 1
        if ($this->boolean('is_base')) {
            $this->merge([
                'rate' => 1.00000000
            ]);
        }
    }
}
