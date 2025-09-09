<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class customerCreateRequest extends FormRequest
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
            'name' => 'required|string|max:255|unique:customers,name',
            'phone' => 'required|string|unique:customers,phone',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name cannot be empty',
            'name.string' => 'name must be text',
            'name.max' => 'maximum length for name cannot be more than 255 character',
            'name.unique' => 'name already exists',
            'phone.required' => 'phone number cannot be empty',
            'phone.unique' => 'phone number already exists',
            'address.required' => 'address cannot be empty',
            'address.string' => 'format address must be corrected',
            'address.max' => 'adress length cannot be more than 255 character',
            'city.required' => 'the hometown cannot be empty',
            'city.string' => 'the hometown name must be text',
            'city.max' => 'hometown length cannot be more than 255 character'
        ];
    }
}
