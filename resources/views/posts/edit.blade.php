@extends('layouts.app')

@section('title', 'Редагувати пост')

@section('content')
<div class="max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Редагувати пост</h2>
    
    <form action="{{ route('posts.update', $post) }}" method="POST" class="card-game p-6 rounded-lg shadow">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-300 mb-1">
                Заголовок *
            </label>
            <input type="text" 
                   id="title" 
                   name="title" 
                   value="{{ old('title', $post->title) }}"
                   class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('title') border-red-500 @enderror"
                   required>
            @error('title')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="excerpt" class="block text-sm font-medium text-gray-300 mb-1">
                Короткий опис
            </label>
            <textarea id="excerpt" 
                      name="excerpt" 
                      rows="2"
                      class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('excerpt') border-red-500 @enderror">{{ old('excerpt', $post->excerpt) }}</textarea>
            @error('excerpt')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="body" class="block text-sm font-medium text-gray-300 mb-1">
                Контент *
            </label>
            <textarea id="body" 
                      name="body" 
                      rows="10"
                      class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('body') border-red-500 @enderror"
                      required>{{ old('body', $post->body) }}</textarea>
            @error('body')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="category_id" class="block text-sm font-medium text-gray-300 mb-1">
                Категорія
            </label>
            <select id="category_id" 
                    name="category_id"
                    class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('category_id') border-red-500 @enderror">
                <option value="">Виберіть категорію</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" 
                            {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-300 mb-3">
                Теги (оберіть один або кілька)
            </label>
            @if($tags->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                    @foreach($tags as $tag)
                        <label class="flex items-center p-2 border border-purple-500/30 rounded-md hover:bg-purple-500/10 cursor-pointer">
                            <input type="checkbox" 
                                   name="tags[]" 
                                   value="{{ $tag->id }}"
                                   {{ in_array($tag->id, old('tags', $post->tags->pluck('id')->toArray())) ? 'checked' : '' }}
                                   class="rounded border-purple-500/30 text-purple-400 focus:ring-purple-500 mr-2">
                            <span class="text-sm text-gray-300">#{{ $tag->name }}</span>
                        </label>
                    @endforeach
                </div>
            @else
                <p class="text-purple-300 text-sm">Поки що немає доступних тегів</p>
            @endif
        </div>
        
        <div class="flex gap-3">
            <button type="submit" 
                    class="btn-game px-6 py-2 rounded-md hover:btn-game transition">
                Оновити пост
            </button>
            <a href="{{ route('posts.show', $post) }}" 
               class="bg-slate-600 text-gray-300 px-6 py-2 rounded-md hover:bg-slate-500 transition">
                Скасувати
            </a>
        </div>
    </form>
</div>
@endsection