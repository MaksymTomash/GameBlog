@extends('layouts.app')

@section('title', 'Тег: ' . $tag->name)

@section('content')
<div class="mb-6">
    <nav class="text-sm text-purple-300 mb-2">
        <a href="{{ route('home') }}" class="hover:text-gray-300">Головна</a> /
        <a href="{{ route('tags.index') }}" class="hover:text-gray-300">Теги</a> /
        <span class="text-gray-300">#{{ $tag->name }}</span>
    </nav>
    
    <div class="flex items-center gap-3">
        <h1 class="text-3xl font-bold glow-text">#{{ $tag->name }}</h1>
        <span class="bg-purple-500/20 text-gray-400 px-3 py-1 rounded-full text-sm">
            {{ $posts->total() }} {{ Str::plural('пост', $posts->total()) }}
        </span>
    </div>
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
                    
                    @if($post->category)
                        <a href="{{ route('categories.show', $post->category) }}" 
                           class="text-blue-500 hover:text-blue-700">
                            {{ $post->category->name }}
                        </a>
                    @endif
                    
                    @if($post->tags->count() > 1)
                        <div class="flex gap-1">
                            @foreach($post->tags->where('id', '!=', $tag->id) as $otherTag)
                                <a href="{{ route('tags.show', $otherTag) }}" 
                                   class="bg-purple-500/20 text-gray-400 px-2 py-1 rounded text-xs hover:bg-purple-500/30">
                                    #{{ $otherTag->name }}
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
        <p class="text-purple-300 text-lg">Постів з цим тегом поки що немає</p>
        <a href="{{ route('posts.create') }}" 
           class="inline-block mt-4 btn-game px-4 py-2 rounded hover:btn-game transition">
            Створити пост
        </a>
    </div>
@endif
@endsection