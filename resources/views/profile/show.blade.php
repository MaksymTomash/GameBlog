@extends('layouts.app')

@section('title', 'Мій профіль')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Мій профіль</h2>
        <a href="{{ route('profile.edit') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
            Редагувати профіль
        </a>
    </div>

    <!-- Інформація користувача -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-blue-500 text-white rounded-full flex items-center justify-center text-2xl font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h3 class="text-xl font-semibold text-gray-800">{{ $user->name }}</h3>
                <p class="text-gray-600">{{ $user->email }}</p>
                <p class="text-sm text-gray-500">
                    Користувач з {{ $user->created_at->format('d.m.Y') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Статистика -->
    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <div class="text-3xl font-bold text-blue-600 mb-2">{{ $posts->total() }}</div>
            <div class="text-gray-600">Всього постів</div>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <div class="text-3xl font-bold text-green-600 mb-2">{{ $user->posts()->where('is_published', true)->count() }}</div>
            <div class="text-gray-600">Опубліковано</div>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <div class="text-3xl font-bold text-yellow-600 mb-2">{{ $user->posts()->where('is_published', false)->count() }}</div>
            <div class="text-gray-600">Чернетки</div>
        </div>
    </div>

    <!-- Список постів користувача -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-semibold text-gray-800">Мої пости</h3>
        </div>
        
        @if($posts->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($posts as $post)
                    <div class="p-6 hover:bg-gray-50 transition">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="text-lg font-medium text-gray-800 mb-2">
                                    <a href="{{ route('posts.show', $post) }}" 
                                       class="hover:text-blue-600">
                                        {{ $post->title }}
                                    </a>
                                </h4>
                                
                                @if($post->excerpt)
                                    <p class="text-gray-600 mb-2">{{ Str::limit($post->excerpt, 100) }}</p>
                                @endif
                                
                                <div class="flex items-center space-x-4 text-sm text-gray-500">
                                    @if($post->category)
                                        <span>{{ $post->category->name }}</span>
                                    @endif
                                    
                                    <span>{{ $post->created_at->format('d.m.Y') }}</span>
                                    
                                    @if($post->is_published)
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">
                                            Опубліковано
                                        </span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">
                                            Чернетка
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="ml-4 flex space-x-2">
                                <a href="{{ route('posts.edit', $post) }}" 
                                   class="text-blue-600 hover:text-blue-800 text-sm">
                                    Редагувати
                                </a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Видалити пост?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-800 text-sm">
                                        Видалити
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="p-6 border-t border-gray-200">
                {{ $posts->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <div class="text-gray-400 text-4xl mb-4">📝</div>
                <h4 class="text-lg font-medium text-gray-600 mb-2">Ви ще не написали жодного поста</h4>
                <p class="text-gray-500 mb-4">Створіть свій перший пост і почніть ділитися думками!</p>
                <a href="{{ route('posts.create') }}" 
                   class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition">
                    Створити пост
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
