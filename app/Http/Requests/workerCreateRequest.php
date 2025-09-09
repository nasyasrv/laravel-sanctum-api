<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class workerCreateRequest extends FormRequest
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
            'user_id' => 'required|exists:users,id',
            'phone' => 'required|unique:workers,phone',
            'address' =>'required|string|max:255',
            'position' =>'required|string|max:255',
            'description' =>'required|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'user_id.required' => 'this user is does not exists',
            'phone.required' => 'phone number can not be empty',
            'phone.unique' => 'this phone number already exists',
            'address.required' => 'address can not be empty',
            'address.max' => 'maximum length only 255 character',
            'position.required' => 'position can not be empty',
            'position.max' => 'maximum length only 255 character',
            'description.required' => 'please give us description about you',
            'description.max' => 'maximum length only 255 character',
        ];
    }
}
