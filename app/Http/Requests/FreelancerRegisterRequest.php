<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FreelancerRegisterRequest extends FormRequest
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
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:25',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'category_id'=> 'required|exists:categories,id',
            'years_of_experience' => 'required|integer|min:0',
            'about_you' => 'required|string',
            'profile_photo' => 'required|image|max:5120',
            'id_card' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'professional_license' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ];
    }
}
