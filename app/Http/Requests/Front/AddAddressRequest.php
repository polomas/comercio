<?php

namespace App\Http\Requests\Front;

use Illuminate\Foundation\Http\FormRequest;

class AddAddressRequest extends FormRequest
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
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:20',
            'address_line_1' => 'required|string|max:500',
            'address_line_2' => 'nullable|string|max:500',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'county' => 'nullable|string|max:255',
            'county_text' => 'nullable|string|max:255',
            'postcode' => 'required|string|max:20',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'The first name field is required.',
            'first_name.string' => 'The first name must be a string.',
            'first_name.max' => 'The first name may not be greater than 255 characters.',

            'last_name.required' => 'The last name field is required.',
            'last_name.string' => 'The last name must be a string.',
            'last_name.max' => 'The last name may not be greater than 255 characters.',

            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'The email may not be greater than 255 characters.',

            'mobile.required' => 'The mobile number field is required.',
            'mobile.string' => 'The mobile number must be a string.',
            'mobile.max' => 'The mobile number may not be greater than 20 characters.',

            'address_line_1.required' => 'The address line 1 field is required.',
            'address_line_1.string' => 'The address line 1 must be a string.',
            'address_line_1.max' => 'The address line 1 may not be greater than 500 characters.',

            'address_line_2.string' => 'The address line 2 must be a string.',
            'address_line_2.max' => 'The address line 2 may not be greater than 500 characters.',

            'city.required' => 'The city field is required.',
            'city.string' => 'The city must be a string.',
            'city.max' => 'The city may not be greater than 255 characters.',

            'country.required' => 'The country field is required.',
            'country.string' => 'The country must be a string.',
            'country.max' => 'The country may not be greater than 255 characters.',

            'county.string' => 'The county must be a string.',
            'county.max' => 'The county may not be greater than 255 characters.',

            'county_text.string' => 'The county/state must be a string.',
            'county_text.max' => 'The county/state may not be greater than 255 characters.',

            'postcode.required' => 'The postcode field is required.',
            'postcode.string' => 'The postcode must be a string.',
            'postcode.max' => 'The postcode may not be greater than 20 characters.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'first_name' => 'first name',
            'last_name' => 'last name',
            'email' => 'email address',
            'mobile' => 'mobile number',
            'address_line_1' => 'address line 1',
            'address_line_2' => 'address line 2',
            'city' => 'city',
            'country' => 'country',
            'county' => 'county',
            'county_text' => 'county/state',
            'postcode' => 'postcode',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Trim all string inputs
        $this->merge([
            'first_name' => trim($this->first_name),
            'last_name' => trim($this->last_name),
            'email' => trim($this->email),
            'mobile' => trim($this->mobile),
            'address_line_1' => trim($this->address_line_1),
            'address_line_2' => trim($this->address_line_2),
            'city' => trim($this->city),
            'country' => trim($this->country),
            'county' => trim($this->county),
            'county_text' => trim($this->county_text),
            'postcode' => trim($this->postcode),
        ]);
    }

    /**
     * Get the validated data from the request.
     */
    public function validatedData(): array
    {
        $validated = $this->validated();

        // Determine which county field to use
        $county = $validated['county'] ?? $validated['county_text'] ?? null;

        return [
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'mobile' => $validated['mobile'],
            'address_line_1' => $validated['address_line_1'],
            'address_line_2' => $validated['address_line_2'] ?? null,
            'city' => $validated['city'],
            'state' => $county,
            'country' => $validated['country'],
            'zip' => $validated['postcode'],
        ];
    }
}
