@extends('layouts.app')

@section('title', 'Категорії')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Категорії</h2>
</div>

@if($categories->count() > 0)
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories as $category)
            <div class="card-game p-6 rounded-lg shadow-purple-900/50 hover:shadow-purple-800/70 transition">
                <h3 class="text-xl font-semibold mb-2">
                    <a href="{{ route('categories.show', $category) }}" 
                       class="glow-text hover:text-purple-400">
                        {{ $category->name }}
                    </a>
                </h3>
                @if($category->description)
                    <p class="text-gray-400 mb-3">{{ $category->description }}</p>
                @endif
                <div class="flex justify-between items-center text-sm text-purple-300">
                    <span>{{ $category->posts_count }} {{ Str::plural('пост', $category->posts_count) }}</span>
                    <a href="{{ route('categories.show', $category) }}" 
                       class="text-blue-500 hover:text-blue-700">
                        Переглянути →
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-8">
        <p class="text-purple-300 text-lg">Поки що немає категорій</p>
    </div>
@endif
@endsection