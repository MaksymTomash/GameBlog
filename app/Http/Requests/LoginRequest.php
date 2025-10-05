<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
            'remember' => ['boolean']
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email адреса обов\'язкова для заповнення.',
            'email.email' => 'Введіть коректну email адресу.',
            'password.required' => 'Пароль обов\'язковий для заповнення.',
            'password.min' => 'Пароль повинен містити мінімум 6 символів.',
        ];
    }
}
