<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'image' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'phone_number' => ['max:20'],
            'country' => ['max:255'],
            'city' => ['max:255'],
            'address1' => ['max:255'],
            'address2' => ['max:255'],
            'pincode' => ['max:255'],

        ];
    }
}
