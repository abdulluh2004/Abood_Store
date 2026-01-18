<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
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
            'name_ar' => ['required', 'string', 'min:3', 'max:30'],
            'name_en' => ['required', 'string', 'min:3', 'max:30'],
            'section' => ['required', 'string', 'min:3', 'max:30'],
            'slug' => ['required', 'string', 'min:2', 'max:50'],
            'description_ar' => ['required', 'min:10', 'max:300', 'string'],
            'description_en' => ['required', 'min:10', 'max:300', 'string'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_showing' => ['required', 'in:0,1'],
            'is_popular' => ['required', 'in:0,1'],
            'meta_title_ar' => ['required', 'string', 'min:3', 'max:30'],
            'meta_title_en' => ['required', 'string', 'min:3', 'max:30'],
            'meta_description_ar' => ['required', 'string', 'min:10', 'max:300'],
            'meta_description_en' => ['required', 'string', 'min:10', 'max:300'],
            'meta_keywords' => ['required', 'string']
        ];
    }
}
