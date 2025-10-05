@extends('layouts.app')

@section('title', 'Редагувати профіль')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold glow-text">Редагувати профіль</h2>
        <a href="{{ route('profile.show') }}" 
           class="text-gray-300 hover:text-purple-400 transition-colors">
            ← Назад до профілю
        </a>
    </div>

    <div class="card-game rounded-xl p-6">
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            
            <div class="mb-6">
                <h3 class="text-lg font-medium text-purple-400 mb-4">Основні дані</h3>
                
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-1">
                        Ім'я
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $user->name) }}"
                           class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('name') border-red-500 @enderror"
                           required>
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
                           value="{{ old('email', $user->email) }}"
                           class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('email') border-red-500 @enderror"
                           required>
                    @error('email')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            
            <div class="mb-6 border-t border-purple-500/30 pt-6">
                <h3 class="text-lg font-medium text-purple-400 mb-4">Зміна паролю</h3>
                <p class="text-sm text-purple-300 mb-4">Залиште поля паролю порожніми, якщо не хочете змінювати пароль.</p>
                
                <div class="mb-4">
                    <label for="current_password" class="block text-sm font-medium text-gray-300 mb-1">
                        Поточний пароль
                    </label>
                    <input type="password" 
                           id="current_password" 
                           name="current_password"
                           class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('current_password') border-red-500 @enderror">
                    @error('current_password')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-1">
                        Новий пароль
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password"
                           class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1">
                        Підтвердження нового паролю
                    </label>
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation"
                           class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" 
                        class="btn-game text-white px-6 py-2 rounded-md hover:glow-text transition">
                    Зберегти зміни
                </button>
                <a href="{{ route('profile.show') }}" 
                   class="bg-gray-300 text-gray-300 px-6 py-2 rounded-md hover:bg-slate-500 transition">
                    Скасувати
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
