<?php

namespace App\Http\Requests\Admin;

// use App\Http\Middleware\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Http;
use App\Models\Admin;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

class SubadminRequest extends FormRequest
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
    $adminId = $this->input('id'); // Obtén el id para ignorarlo en la regla unique

    return [
        'name' => 'required',
        'mobile' => 'required|numeric',
        'image' => 'image',
        'email' => [
            'required',
            'email',
            Rule::unique('admins')->ignore($adminId),
        ],
    ];
}

public function messages(): array
{
    return [
        'name.required' => 'Name is required',
        'mobile.required' => 'Mobile number is required',
        'mobile.numeric' => 'Mobile number must be numeric',
        'email.required' => 'Email is required',
        'email.email' => 'Email must be a valid email address',
        'email.unique' => 'This email is already taken.',
        'image.image' => 'Image must be a valid image file',
    ];
}

// withValidator method to handle custom validation logic
public function withValidator(Validator $validator){
    $validator->after(function($validator) {
        if($this->input('id') == "") {
            $subadminCount = Admin::where('email', $this->input('email'))->count();
            if ($subadminCount > 0) {
                $validator->errors()->add('email', 'Subadmin already exists!.');
            }
        }
        
    });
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
