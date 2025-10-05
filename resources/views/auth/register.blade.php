@extends('layouts.app')

@section('title', 'Реєстрація')

@section('content')
<div class="max-w-md mx-auto">
    <div class="card-game rounded-lg shadow-purple-900/50 p-6">
        <h2 class="text-2xl font-bold text-center glow-text mb-6">Реєстрація</h2>
        
        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-300 mb-1">
                    Ім'я
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}"
                       class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('name') border-red-500 @enderror"
                       required 
                       autofocus>
                @error('name')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-300 mb-1">
                    Email адреса
                </label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}"
                       class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('email') border-red-500 @enderror"
                       required>
                @error('email')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-300 mb-1">
                    Пароль
                </label>
                <input type="password" 
                       id="password" 
                       name="password"
                       class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('password') border-red-500 @enderror"
                       required>
                @error('password')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1">
                    Підтвердження паролю
                </label>
                <input type="password" 
                       id="password_confirmation" 
                       name="password_confirmation"
                       class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                       required>
            </div>
            
            <button type="submit" 
                    class="w-full btn-game py-2 px-4 rounded-md hover:btn-game focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                Зареєструватися
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-400">
                Вже є акаунт? 
                <a href="{{ route('login') }}" class="text-blue-500 hover:text-blue-700 font-medium">
                    Увійти
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
