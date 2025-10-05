@extends('layouts.app')

@section('title', 'GameHub - Всі Пости')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
    <div>
        <h2 class="text-3xl font-bold glow-text mb-2">Всі Пости</h2>
        <p class="text-gray-400">Досліджуй світ ігор разом з нами</p>
    </div>
    @auth
        <a href="{{ route('posts.create') }}" 
           class="btn-game text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center gap-2">
            Створити Пост
        </a>
    @endauth
</div>

@if($posts->count() > 0)
    <div class="space-y-6">
        @foreach($posts as $post)
            <article class="card-game p-6 rounded-xl hover:scale-[1.02] transition-all duration-300">
                <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
                    <div class="flex-1">
                        <h3 class="text-xl font-bold mb-3">
                            <a href="{{ route('posts.show', $post) }}" 
                               class="text-gray-100 hover:text-purple-400 transition-colors hover:glow-text">
                                {{ $post->title }}
                            </a>
                        </h3>
                        
                        @if($post->excerpt)
                            <p class="text-gray-300 mb-4 line-clamp-2">{{ $post->excerpt }}</p>
                        @endif
                        
                        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-400">
                            @if($post->category)
                                <span class="flex items-center gap-1 bg-purple-500/20 text-purple-300 px-3 py-1 rounded-full">
                                    {{ $post->category->name }}
                                </span>
                            @endif
                            <span class="flex items-center gap-1">
                                {{ $post->author->name }}
                            </span>
                            <span class="flex items-center gap-1">
                                {{ $post->created_at->format('d.m.Y') }}
                            </span>
                            @if($post->tags->count() > 0)
                                <div class="flex flex-wrap gap-1">
                                    @foreach($post->tags->take(3) as $tag)
                                        <span class="bg-slate-700/50 text-gray-300 px-2 py-1 rounded text-xs">
                                            #{{ $tag->name }}
                                        </span>
                                    @endforeach
                                    @if($post->tags->count() > 3)
                                        <span class="text-purple-300 text-xs">+{{ $post->tags->count() - 3 }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    @auth
                        @if(Auth::id() === $post->user_id || Auth::user()->isAdmin())
                            <div class="flex gap-3 mt-4 lg:mt-0">
                                <a href="{{ route('posts.edit', $post) }}" 
                                   class="flex items-center gap-2 bg-orange-500/20 text-orange-400 hover:bg-orange-500/30 px-4 py-2 rounded-lg transition-all text-sm font-medium">
                                    Редагувати
                                </a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" 
                                      onsubmit="return confirm('Видалити пост?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="flex items-center gap-2 bg-red-500/20 text-red-400 hover:bg-red-500/30 px-4 py-2 rounded-lg transition-all text-sm font-medium">
                                        Видалити
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </article>
        @endforeach
    </div>

    
    <div class="mt-8">
        {{ $posts->links() }}
    </div>
@else
    <div class="text-center py-16">
        <div class="card-game p-12 rounded-xl max-w-md mx-auto">
            <h3 class="text-2xl font-bold text-gray-200 mb-4">Поки що тут порожньо</h3>
            <p class="text-gray-400 mb-8">
                @auth
                    Стань першим, хто поділиться ігровими пригодами!
                @else
                    Приєднуйся до спільноти геймерів і діли своїми враженнями
                @endauth
            </p>
            @auth
                <a href="{{ route('posts.create') }}" 
                   class="btn-game text-white px-8 py-4 rounded-lg font-semibold inline-flex items-center gap-2">
                    Створити Перший Пост
                </a>
            @else
                <a href="{{ route('register') }}" 
                   class="btn-game text-white px-8 py-4 rounded-lg font-semibold inline-flex items-center gap-2">
                    Приєднатися До GameHub
                </a>
            @endauth
        </div>
    </div>
@endif
@endsection