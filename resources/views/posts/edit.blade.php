@extends('layouts.app')

@section('title', 'Редагувати пост')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Редагувати пост</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block font-semibold mb-1">Заголовок</label>
            <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}"
                   class="w-full border p-2 rounded @error('title') border-red-500 @enderror" required>
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="excerpt" class="block font-semibold mb-1">Короткий опис</label>
            <textarea name="excerpt" id="excerpt"
                      class="w-full border p-2 rounded @error('excerpt') border-red-500 @enderror">{{ old('excerpt', $post->excerpt) }}</textarea>
            @error('excerpt')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="body" class="block font-semibold mb-1">Текст</label>
            <textarea name="body" id="body" rows="8"
                      class="w-full border p-2 rounded @error('body') border-red-500 @enderror" required>{{ old('body', $post->body) }}</textarea>
            @error('body')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="category_id" class="block font-semibold mb-1">Категорія</label>
            <select name="category_id" id="category_id" class="w-full border p-2 rounded">
                <option value="">—</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $post->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="tags" class="block font-semibold mb-1">Теги</label>
            <select name="tags[]" id="tags" multiple class="w-full border p-2 rounded">
                @foreach($tags as $tag)
                    <option value="{{ $tag->id }}" @selected(collect(old('tags', $post->tags->pluck('id')))->contains($tag->id))>{{ $tag->name }}</option>
                @endforeach
            </select>
            @error('tags')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
            Оновити
        </button>
    </form>
</div>
@endsection
