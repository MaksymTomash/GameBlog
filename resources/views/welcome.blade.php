@extends('layouts.app')

@section('title', 'Головна')

@section('content')
<div class="text-center mb-8">
    <h2 class="text-4xl font-bold text-gray-800 mb-4">Ласкаво просимо до VideoGames Blog!</h2>
    <p class="text-lg text-gray-600 mb-6">Найкращі новини та огляди ігор</p>
    <a href="{{ route('posts.index') }}" 
       class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition text-lg">
        Переглянути всі пости
    </a>
</div>

<div class="grid md:grid-cols-2 gap-8 mb-8">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-xl font-semibold mb-4">Останні пости</h3>
        @if($latestPosts->count() > 0)
            <ul class="space-y-3">
                @foreach($latestPosts as $post)
                    <li>
                        <a href="{{ route('posts.show', $post) }}" 
                           class="text-blue-600 hover:text-blue-800 font-medium">
                            {{ $post->title }}
                        </a>
                        <p class="text-sm text-gray-500">{{ $post->published_at->format('d.m.Y') }}</p>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-500">Поки що немає постів</p>
        @endif
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-xl font-semibold mb-4">Категорії</h3>
        @if($categories->count() > 0)
            <div class="flex flex-wrap gap-2">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category) }}" 
                       class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm hover:bg-gray-200 transition">
                        {{ $category->name }} ({{ $category->posts_count }})
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">Поки що немає категорій</p>
        @endif
    </div>
</div>
@endsection