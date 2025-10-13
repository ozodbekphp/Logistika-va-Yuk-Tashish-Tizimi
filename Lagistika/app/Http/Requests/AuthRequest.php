<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthRequest extends FormRequest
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
            "first_name" => 'required|string|max:30',
            'email' => 'required|string:max:50',
            'password' => 'required|string|max:20',
            'phone' => 'required|string|max:20'
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => "Ism to‘ldirish shart",
            'email.required' => 'Email kiritish majburiy',
            'password.required' => 'Parol kiritish majburiy',
            'phone                                                                                                                          .required' => 'Telefon raqamini kiritish majburiy',
        ];
    }
}
