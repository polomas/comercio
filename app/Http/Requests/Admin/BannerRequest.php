<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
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
            'type' => 'required|string|max:255',
            'link' => 'nullable|url|max:500',
            'title' => 'required|string|max:255',
            'alt' => 'nullable|string|max:255',
            'sort' => 'nullable|integer|min:0',
            'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'nullable|in:0,1',
        ];

        // For create or edit --validate image only if uploding
         // Requerido solo para creación
        if ($this->isMethod('post')) {
            $rules['image'] = 'required|' . ltrim($rules['image'], 'sometimes|');
        }
    }


    public function messages()
    {
        return [
            'type.required' => 'Please select the banner type .',
            'title.required' => 'Banner title is required.',
            'image.required' => 'The image field is required.',
            'image.image' => 'The image must be a valid image.',
            'image.mimes' => 'Allowed image types are jpeg, png, jpg, gif, webp.',
            'image.max' => 'The image must be less than 2MB.',
        ];
    }
}
