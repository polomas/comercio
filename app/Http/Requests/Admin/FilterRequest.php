<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FilterRequest extends FormRequest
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
        // Si tu Route::resource usa {filter}, esto funciona.
        // Si usa {id}, cámbialo por $this->route('id')
        $filterId = $this->route('filter');

        return [
            'filter_name'   => 'required|max:100|unique:filters,filter_name,' . $filterId,
            'filter_column' => 'required|string|max:100|unique:filters,filter_column,' . $filterId,
            'category_ids'  => 'required|array|min:1',
            'category_ids.*'=> 'exists:categories,id',
            'sort'          => 'nullable|integer|min:0',
            'status'        => 'nullable|in:0,1',
        ];
    }

    public function messages()
    {
        return [
            'filter_name.required'   => 'El nombre del filtro es requerido',
            'filter_name.unique'     => 'El nombre del filtro ya existe',
            'filter_column.required' => 'El campo de columna es requerido',
            'filter_column.unique'   => 'El campo de columna ya existe',
            'category_ids.required'  => 'El campo de categoría es requerido',
            'category_ids.*.exists'  => 'Una de las categorías seleccionadas no es válida',
        ];
    }
}
