<?php

namespace App\Http\Requests\Admin;

use App\Models\Brand;
use Illuminate\Contracts\Validation\Validator as ValidationValidator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class BrandRequest extends FormRequest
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
            'name' => 'required',
            'url' => 'required|regex:/^[\pL\s\-]+$/u'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Brand name is required',
            'url.required' => 'Brand URL is required',
            'url.regex' => 'Brand URL must contain only letters, spaces, and hyphens'
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->route('brand')) {
            $this->merge(['id' => $this->route('brand')]);
        }
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $brandCount = Brand::where('url', $this->input('url'));
            if ($this->filled('id')) {
                $brandCount->where('id','!=', $this->input('id'));
            }
            if ($brandCount->count() > 0) {
                $validator->errors()->add('url', 'Brand URL must be unique');
            }
                
        });
    }

    protected function failedValidation(ValidationValidator $validator): void
    {
        throw new HttpResponseException(
            redirect()->back()
                ->withErrors($validator)
                ->withInput()
        );
        
    }
}
