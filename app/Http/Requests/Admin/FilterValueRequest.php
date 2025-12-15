<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FilterValueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $filterValueId = $this->route('value');  // depende de tu Route::resource
        $filterId = $this->route('filter');

        return [
            'value'  => 'required|string|max:255|unique:filter_values,value,' . $filterValueId . ',id,filter_id,' . $filterId,
            'sort'   => 'nullable|integer',
            'status' => 'required|in:0,1',
        ];
    }

    public function messages()
    {
        return [
            'value.required' => 'El campo valor es requerido',
            'value.unique'   => 'El campo valor ya existe',
            'status.required'=> 'El estado es requerido',
            'status.in'      => 'El estado debe ser 0 o 1',
            'sort.integer'   => 'El campo orden debe ser un número entero',
        ];
    }
}
