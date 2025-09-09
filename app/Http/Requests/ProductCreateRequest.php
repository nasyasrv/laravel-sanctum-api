<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductCreateRequest extends FormRequest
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
            'name'=>'string|required|unique:products,name',
            'description'=>'required|max:1000',
            'price'=>'required',
            'category_id'=>'required|exists:categories,id',
            'image'=>'required|image|mimes:png,jpg,jpeg',
        ];
    }

    public function messages()
    {
        return[
            'name.required' => 'name can not be empty',
            'name.string' => 'name must be text not number',
            'name.unique' => 'name already exists',
            'description.required' => 'description can not be empty',
            'description.max' => 'maximal length for description only 1000 character',
            'price.required' => 'price can not be empty',
            'category_id.required' => 'category can not be empty',
            'image.required' => 'image can not be empty',
            'image.image' => 'file must be type of image',
            'image.mimes' => 'the picture type only png, jpg, jpeg',
        ];
    }
}
