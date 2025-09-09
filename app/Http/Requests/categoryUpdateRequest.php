<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class categoryUpdateRequest extends FormRequest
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
            'name' => 'string|max:255|required|unique:categories,name'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'name.max' => 'The maximum character for Name is 255 characters',
            'name.string' => 'the type input of Name must be words or characters',
            'name.unique' => 'the name of category already exist',
        ];
    }
}
