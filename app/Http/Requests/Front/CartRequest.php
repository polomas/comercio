<?php

namespace App\Http\Requests\Front;

use Illuminate\Foundation\Http\FormRequest;

class CartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $routeName = $this->route() ? $this->route()->getName() : null;
        $method = $this->method();
        $rules = [];
        if ($routeName === 'cart.store' || ($method === 'POST' && $this->routels('cart.store'))) {
            $rules = [
                'product_id' => 'required|exists:products,id',
                'size' => 'required|string',
                'qty' => 'required|integer|min:1',
            ];
        } elseif ($routeName === 'cart.update' || ($method === 'PATCH' && $this->routels('cart.update'))) {
            $rules = [
                'qty' => 'required|integer|min:1',
            ];
        } elseif ($routeName === 'cart.destroy' || ($method === 'DELETE' && $this->routels('cart.destroy'))) {
            $rules = [
                ''
            ];
        }
        return $rules;
    }
    public function messages(): array
    {
        return  [
            'product_id.required' => 'Product is required',
            'product_id.exists' => 'Product not found.',
            'size.required' => 'Please select size.',
            'qty.required' => 'Please enter the quantity.',
        ];
    }
}
