@extends('layouts.app')

@section('title', 'Редагувати пост')

@section('content')
<div class="max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Редагувати пост</h2>
    
    <form action="{{ route('posts.update', $post) }}" method="POST" class="bg-white p-6 rounded-lg shadow">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                Заголовок *
            </label>
            <input type="text" 
                   id="title" 
                   name="title" 
                   value="{{ old('title', $post->title) }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror"
                   required>
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">
                Короткий опис
            </label>
            <textarea id="excerpt" 
                      name="excerpt" 
                      rows="2"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('excerpt') border-red-500 @enderror">{{ old('excerpt', $post->excerpt) }}</textarea>
            @error('excerpt')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="body" class="block text-sm font-medium text-gray-700 mb-1">
                Контент *
            </label>
            <textarea id="body" 
                      name="body" 
                      rows="10"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('body') border-red-500 @enderror"
                      required>{{ old('body', $post->body) }}</textarea>
            @error('body')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">
                Категорія
            </label>
            <select id="category_id" 
                    name="category_id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('category_id') border-red-500 @enderror">
                <option value="">Виберіть категорію</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" 
                            {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="tags" class="block text-sm font-medium text-gray-700 mb-1">
                Теги (через кому)
            </label>
            <input type="text" 
                   id="tags" 
                   name="tags" 
                   value="{{ old('tags', $post->tags->pluck('name')->implode(', ')) }}"
                   placeholder="наприклад: RPG, action, multiplayer"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        
        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" 
                       name="is_published" 
                       value="1" 
                       {{ old('is_published', $post->is_published) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <span class="ml-2 text-sm text-gray-700">Опублікований</span>
            </label>
        </div>
        
        <div class="flex gap-3">
            <button type="submit" 
                    class="bg-blue-500 text-white px-6 py-2 rounded-md hover:bg-blue-600 transition">
                Оновити пост
            </button>
            <a href="{{ route('posts.show', $post) }}" 
               class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400 transition">
                Скасувати
            </a>
        </div>
    </form>
</div>
@endsection