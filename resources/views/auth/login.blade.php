@extends('layouts.app')

@section('title', 'Вхід до системи')

@section('content')
<div class="max-w-md mx-auto">
    <div class="card-game rounded-lg shadow-purple-900/50 p-6">
        <h2 class="text-2xl font-bold text-center glow-text mb-6">Вхід до системи</h2>
        
        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-300 mb-1">
                    Email адреса
                </label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}"
                       class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('email') border-red-500 @enderror"
                       required 
                       autofocus>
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
                <label class="flex items-center">
                    <input type="checkbox" 
                           name="remember" 
                           value="1"
                           class="rounded border-purple-500/30 text-purple-400 focus:ring-purple-500">
                    <span class="ml-2 text-sm text-gray-300">Запам'ятати мене</span>
                </label>
            </div>
            
            <button type="submit" 
                    class="w-full btn-game py-2 px-4 rounded-md hover:btn-game focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                Увійти
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-400">
                Ще немає акаунту? 
                <a href="{{ route('register') }}" class="text-blue-500 hover:text-blue-700 font-medium">
                    Зареєструватися
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
