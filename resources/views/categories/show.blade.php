@extends('layouts.app')

@section('title', 'Категорія: ' . $category->name)

@section('content')
<div class="mb-6">
    <nav class="text-sm text-purple-300 mb-2">
        <a href="{{ route('home') }}" class="hover:text-gray-300">Головна</a> /
        <a href="{{ route('categories.index') }}" class="hover:text-gray-300">Категорії</a> /
        <span class="text-gray-300">{{ $category->name }}</span>
    </nav>
    
    <h1 class="text-3xl font-bold glow-text">{{ $category->name }}</h1>
    @if($category->description)
        <p class="text-gray-400 mt-2">{{ $category->description }}</p>
    @endif
    <p class="text-sm text-purple-300 mt-1">
        {{ $posts->total() }} {{ Str::plural('пост', $posts->total()) }} у цій категорії
    </p>
</div>

@if($posts->count() > 0)
    <div class="space-y-6">
        @foreach($posts as $post)
            <article class="card-game p-6 rounded-lg shadow-purple-900/50 hover:shadow-purple-800/70 transition">
                <h2 class="text-xl font-semibold mb-2">
                    <a href="{{ route('posts.show', $post) }}" 
                       class="glow-text hover:text-purple-400">
                        {{ $post->title }}
                    </a>
                </h2>
                
                @if($post->excerpt)
                    <p class="text-gray-400 mb-3">{{ $post->excerpt }}</p>
                @endif
                
                <div class="flex flex-wrap items-center gap-4 text-sm text-purple-300">
                    <span>Автор: {{ $post->author->name }}</span>
                    <span>{{ $post->created_at->format('d.m.Y') }}</span>
                    @if($post->tags->count() > 0)
                        <div class="flex gap-1">
                            @foreach($post->tags as $tag)
                                <a href="{{ route('tags.show', $tag) }}" 
                                   class="bg-purple-500/20 text-gray-400 px-2 py-1 rounded text-xs hover:bg-purple-500/30">
                                    #{{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
    
    <div class="mt-8">
        {{ $posts->links() }}
    </div>
@else
    <div class="text-center py-8">
        <p class="text-purple-300 text-lg">У цій категорії поки що немає постів</p>
        <a href="{{ route('posts.create') }}" 
           class="inline-block mt-4 btn-game px-4 py-2 rounded hover:btn-game transition">
            Створити перший пост
        </a>
    </div>
@endif
@endsection