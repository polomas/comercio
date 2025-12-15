<?php

namespace App\Http\Requests\Front;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class CheckoutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = Auth::user();

        return [
            'address_id' => [
                'required',
                'exists:addresses,id',
                function ($attribute, $value, $fail) use ($user) {
                    // Verificar que la dirección pertenece al usuario
                    $addressExists = \App\Models\Address::where('id', $value)
                        ->where('user_id', $user->id)
                        ->exists();

                    if (!$addressExists) {
                        $fail('The selected address is invalid.');
                    }
                }
            ],
            'payment_method' => 'required|in:paypal,banktransfer,cod,stripe',
            'payment_intent_id' => 'nullable|string',
            'paypal_order_id' => 'nullable|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'address_id.required' => 'Please select a delivery address.',
            'address_id.exists' => 'The selected address is invalid.',
            'payment_method.required' => 'Please select a payment method.',
            'payment_method.in' => 'The selected payment method is invalid.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'address_id' => 'delivery address',
            'payment_method' => 'payment method',
        ];
    }
}
