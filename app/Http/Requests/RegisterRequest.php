<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Ім\'я обов\'язкове для заповнення.',
            'name.max' => 'Ім\'я не може бути довшим за 255 символів.',
            'email.required' => 'Email адреса обов\'язкова для заповнення.',
            'email.email' => 'Введіть коректну email адресу.',
            'email.unique' => 'Користувач з такою email адресою вже існує.',
            'password.required' => 'Пароль обов\'язковий для заповнення.',
            'password.min' => 'Пароль повинен містити мінімум 6 символів.',
            'password.confirmed' => 'Паролі не співпадають.',
        ];
    }
}
