<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'slug' => ['required', 'string', 'min:2', 'max:50'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'short_description_ar' => ['required', 'min:10', 'max:150', 'string'],
            'short_description_en' => ['required', 'min:10', 'max:150', 'string'],
            'description_ar' => ['required', 'min:10', 'max:300', 'string'],
            'description_en' => ['required', 'min:10', 'max:300', 'string'],
            'is_showing' => ['required', 'in:0,1'],
            'is_popular' => ['required', 'in:0,1'],
            'price' => ['required', 'string'],
            'selling_price' => ['required', 'string'],
            'qty' => ['required', 'integer'],
            'tax' => ['required', 'integer'],
            'meta_title_ar' => ['required', 'string', 'min:3', 'max:50'],
            'meta_title_en' => ['required', 'string', 'min:3', 'max:50'],
            'meta_description_ar' => ['required', 'string', 'min:10', 'max:300'],
            'meta_description_en' => ['required', 'string', 'min:10', 'max:300'],
            'meta_keywords' => ['required', 'string'],
            'category_id' => ['exists:App\Models\Category,id'],
        ];
    }
}
