<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class WalletCreditRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Ajusta según tu sistema de autorización
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Map route param (for update) to input field
        if ($this->route('wallet_credit')) {
            $this->merge([
                'id' => $this->route('wallet_credit')->id,
            ]);
        }

        // Convert UI field 'amount_abs' to 'amount' for validation & service
        if ($this->filled('amount_abs')) {
            $abs = (float) $this->input('amount_abs');
            $sign = ($this->input('action') === 'debit') ? -1 : 1;
            $this->merge([
                'amount' => $sign * abs($abs) // CORRECCIÓN: abs() en lugar de $abs()
            ]);
        }

        // Agregar el ID del usuario que está haciendo la acción
        if (auth()->check()) {
            $this->merge([
                'added_by' => auth()->id()
            ]);
        }

        // Si no se envía is_active, establecerlo como true por defecto
        if (!$this->has('is_active')) {
            $this->merge([
                'is_active' => true
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'user_id' => [
                'required',
                'integer',
                'exists:users,id'
            ],
            'amount' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) {
                    // Permitir valores negativos para débitos
                    if ($value == 0) {
                        $fail('El monto no puede ser cero.');
                    }
                    if (abs($value) > 999999999999.99) {
                        $fail('El monto no puede ser mayor a 999,999,999,999.99');
                    }
                    if (abs($value) < 0.01) {
                        $fail('El monto mínimo es 0.01');
                    }
                }
            ],
            'expire_at' => [
                'nullable',
                'date',
                'after_or_equal:today'
            ],
            'reason' => [
                'nullable',
                'string',
                'max:500'
            ],
            'is_active' => [
                'sometimes',
                'boolean'
            ],
            'action' => [
                'sometimes',
                'in:credit,debit'
            ],
            'amount_abs' => [
                'sometimes',
                'numeric',
                'min:0.01',
                'max:999999999999.99'
            ]
        ];

        // Para actualización, hacer algunos campos opcionales
        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['user_id'] = ['sometimes', 'integer', 'exists:users,id'];
            $rules['amount'] = ['sometimes', 'numeric'];
        }

        return $rules;
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'usuario',
            'amount' => 'monto',
            'amount_abs' => 'monto absoluto',
            'expire_at' => 'fecha de expiración',
            'reason' => 'razón',
            'is_active' => 'estado activo',
            'action' => 'acción'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'El campo usuario es obligatorio.',
            'user_id.exists' => 'El usuario seleccionado no existe.',
            'amount.required' => 'El monto es obligatorio.',
            'amount.numeric' => 'El monto debe ser un valor numérico.',
            'amount_abs.required' => 'El monto absoluto es obligatorio.',
            'amount_abs.numeric' => 'El monto absoluto debe ser un valor numérico.',
            'amount_abs.min' => 'El monto absoluto debe ser al menos :min.',
            'amount_abs.max' => 'El monto absoluto no puede ser mayor a :max.',
            'expire_at.date' => 'La fecha de expiración debe ser una fecha válida.',
            'expire_at.after_or_equal' => 'La fecha de expiración debe ser igual o posterior a hoy.',
            'reason.max' => 'La razón no puede tener más de :max caracteres.',
            'is_active.boolean' => 'El estado activo debe ser verdadero o falso.',
            'action.in' => 'La acción debe ser crédito o débito.'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            redirect()->back()
                ->withErrors($validator)
                ->withInput()
        );
    }
}
