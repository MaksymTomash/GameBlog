@extends('layouts.app')

@section('title', 'GameHub - Головна')

@section('content')

<div class="text-center mb-12">
    <div class="relative">
        <h2 class="text-5xl md:text-6xl font-bold glow-text mb-6 bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
            Вітаємо в GameHub!
        </h2>
        <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
            Твоє головне джерело ігрових новин, оглядів та гайдів. Занурюйся у світ гейміnga разом з нами!
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('posts.index') }}" 
               class="btn-game text-white px-8 py-4 rounded-lg text-lg font-semibold inline-flex items-center gap-3">
                Всі Пости
            </a>
            @guest
                <a href="{{ route('register') }}" 
                   class="bg-slate-700/50 text-gray-300 hover:text-purple-400 hover:bg-slate-700 px-8 py-4 rounded-lg text-lg font-semibold transition-all inline-flex items-center gap-3">
                    Приєднатися
                </a>
            @endguest
        </div>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-8 mb-12">
    
    <div class="card-game p-6 rounded-xl">
        <h3 class="text-2xl font-bold mb-6 flex items-center gap-3 text-purple-400">
            Гарячі Пости
        </h3>
        @if($latestPosts->count() > 0)
            <div class="space-y-4">
                @foreach($latestPosts as $post)
                    <div class="p-4 bg-slate-800/50 rounded-lg border border-purple-500/10 hover:border-purple-500/30 transition-all group">
                        <a href="{{ route('posts.show', $post) }}" 
                           class="text-gray-200 hover:text-purple-400 font-medium text-lg group-hover:glow-text transition-all">
                            {{ $post->title }}
                        </a>
                        <div class="flex items-center gap-4 mt-2 text-sm text-gray-400">
                            <span class="flex items-center gap-1">
                                {{ $post->created_at->format('d.m.Y') }}
                            </span>
                            @if($post->category)
                                <span class="flex items-center gap-1">
                                    {{ $post->category->name }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-gray-400">Поки що немає постів. Будь першим!</p>
            </div>
        @endif
    </div>

    
    <div class="card-game p-6 rounded-xl">
        <h3 class="text-2xl font-bold mb-6 flex items-center gap-3 text-purple-400">
            Популярні Категорії
        </h3>
        @if($categories->count() > 0)
            <div class="space-y-3">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category) }}" 
                       class="flex items-center justify-between p-3 bg-slate-800/50 rounded-lg border border-purple-500/10 hover:border-purple-500/30 transition-all group">
                        <span class="text-gray-200 group-hover:text-purple-400 transition-colors">{{ $category->name }}</span>
                        <span class="bg-purple-500/20 text-purple-300 px-3 py-1 rounded-full text-sm">
                            {{ $category->posts_count }} {{ $category->posts_count == 1 ? 'пост' : 'постів' }}
                        </span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-gray-400">Категорії з'являться незабаром</p>
            </div>
        @endif
    </div>
</div>


<div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
    <div class="card-game p-6 rounded-xl text-center">
        <div class="text-2xl font-bold text-purple-400">{{ $latestPosts->count() }}</div>
        <div class="text-gray-400 text-sm">Активних Постів</div>
    </div>
    <div class="card-game p-6 rounded-xl text-center">
        <div class="text-2xl font-bold text-purple-400">{{ $categories->count() }}</div>
        <div class="text-gray-400 text-sm">Категорій</div>
    </div>
    <div class="card-game p-6 rounded-xl text-center">
        <div class="text-2xl font-bold text-purple-400">∞</div>
        <div class="text-gray-400 text-sm">Пригод</div>
    </div>
    <div class="card-game p-6 rounded-xl text-center">
        <div class="text-2xl font-bold text-purple-400">24/7</div>
        <div class="text-gray-400 text-sm">Ігрова Зона</div>
    </div>
</div>
@endsection