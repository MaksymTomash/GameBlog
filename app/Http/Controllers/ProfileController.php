<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{

    public function show()
    {
        $user = Auth::user();
        $posts = $user->posts()->with('category')->latest()->paginate(10);
        
        return view('profile.show', compact('user', 'posts'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'current_password' => ['nullable', 'string'],
            'password' => ['nullable', 'confirmed', Password::min(6)],
        ], [
            'name.required' => 'Ім\'я обов\'язкове для заповнення.',
            'email.required' => 'Email адреса обов\'язкова для заповнення.',
            'email.email' => 'Введіть коректну email адресу.',
            'email.unique' => 'Користувач з такою email адресою вже існує.',
            'current_password.required' => 'Введіть поточний пароль для зміни даних.',
            'password.min' => 'Пароль повинен містити мінімум 6 символів.',
            'password.confirmed' => 'Паролі не співпадають.',
        ]);

        // Якщо змінюється пароль
        if ($request->filled('password')) {
            if (!$request->filled('current_password')) {
                return back()->withErrors(['current_password' => 'Введіть поточний пароль для зміни даних.']);
            }

            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Неправильний поточний пароль.']);
            }

            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        unset($validated['current_password']);
        
        $user->update($validated);

        return redirect()->route('profile.show')
            ->with('success', 'Профіль успішно оновлено!');
    }
}
