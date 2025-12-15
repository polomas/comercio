<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;


class CategoryRequest extends FormRequest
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
            'category_level' => 'required',
            'name' => 'required',
            'url' => 'required|regex:/^[\pL\s\-]+$/u'
        ];
    }
    public function messages()
    {
        return [
            'category_level.required' => 'Category Level is required',
            'name.required' => 'Category name is required',
            'url.required' => 'Category url is required',
        ];
    }
    protected function prepareForValidation()
    {
        if($this->route('category')){
            $this->merge(['id' => $this->route('category'),
                'id' => $this->route('category')
            ]);
        }   
    }
    public function withValidator($validator){
        $validator->after(function ($validator) {
            $categoryCount = Category::where('url', $this->input('url'));
            if($this->filled('id')){
                $categoryCount->where('id', '!=', $this->input('id'));
            }
            if($categoryCount->count() > 0){
                $validator->errors()->add('url', 'Category url already exists');
            }
            
    });
    
}

protected function failedValidation(Validator $validator)
{
    throw new HttpResponseException(
        redirect()->back()->withErrors($validator)->withInput(),
        
    );
       
}
}