@extends('layouts.app')

@section('title', 'Мій профіль')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold glow-text">Мій профіль</h2>
        <a href="{{ route('profile.edit') }}" 
           class="btn-game text-white px-4 py-2 rounded-lg hover:glow-text transition-all duration-300">
            Редагувати профіль
        </a>
    </div>

    
    <div class="card-game rounded-xl p-6 mb-8">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 text-white rounded-full flex items-center justify-center text-2xl font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h3 class="text-xl font-semibold text-gray-200 placeholder-gray-400">{{ $user->name }}</h3>
                <p class="text-gray-300">{{ $user->email }}</p>
                <p class="text-sm text-gray-400">
                    Користувач з {{ $user->created_at->format('d.m.Y') }}
                </p>
            </div>
        </div>
    </div>

    
    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <div class="card-game rounded-xl p-6 text-center">
            <div class="text-3xl font-bold text-purple-400 mb-2">{{ $posts->total() }}</div>
            <div class="text-gray-300">Всього постів</div>
        </div>
        <div class="card-game rounded-xl p-6 text-center">
            <div class="text-3xl font-bold text-green-400 mb-2">{{ $user->posts()->count() }}</div>
            <div class="text-gray-300">Всього постів</div>
        </div>
        <div class="card-game rounded-xl p-6 text-center">
            <div class="text-3xl font-bold text-blue-400 mb-2">{{ $user->posts()->with('comments')->get()->sum(function($post) { return $post->comments->count(); }) }}</div>
            <div class="text-gray-300">Коментарів</div>
        </div>
    </div>

    
    <div class="card-game rounded-xl">
        <div class="p-6 border-b border-purple-500/20">
            <h3 class="text-xl font-semibold text-purple-400">Мої пости</h3>
        </div>
        
        @if($posts->count() > 0)
            <div class="divide-y divide-purple-500/20">
                @foreach($posts as $post)
                    <div class="p-6 hover:bg-slate-700/30 transition">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="text-lg font-medium text-gray-200 mb-2">
                                    <a href="{{ route('posts.show', $post) }}" 
                                       class="hover:text-purple-400 transition-colors">
                                        {{ $post->title }}
                                    </a>
                                </h4>
                                
                                @if($post->excerpt)
                                    <p class="text-gray-300 mb-2">{{ Str::limit($post->excerpt, 100) }}</p>
                                @endif
                                
                                <div class="flex items-center space-x-4 text-sm text-gray-400">
                                    @if($post->category)
                                        <span class="bg-purple-500/20 text-purple-300 px-2 py-1 rounded">{{ $post->category->name }}</span>
                                    @endif
                                    
                                    <span>{{ $post->created_at->format('d.m.Y') }}</span>
                                </div>
                            </div>
                            
                            <div class="ml-4 flex space-x-2">
                                <a href="{{ route('posts.edit', $post) }}" 
                                   class="bg-orange-500/20 text-orange-400 hover:bg-orange-500/30 px-3 py-1 rounded text-sm transition-all">
                                    Редагувати
                                </a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Видалити пост?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-red-500/20 text-red-400 hover:bg-red-500/30 px-3 py-1 rounded text-sm transition-all">
                                        Видалити
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="p-6 border-t border-purple-500/20">
                {{ $posts->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <h4 class="text-lg font-medium text-gray-200 mb-2">Ви ще не написали жодного поста</h4>
                <p class="text-gray-400 mb-4">Створіть свій перший пост і почніть ділитися думками!</p>
                <a href="{{ route('posts.create') }}" 
                   class="btn-game text-white px-6 py-2 rounded-lg hover:glow-text transition-all duration-300">
                    Створити пост
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
