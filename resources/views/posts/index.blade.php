@extends('layouts.app')

@section('title', 'Список постів')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
    <h2 class="text-2xl font-bold">Пости</h2>
    @auth
        <a href="{{ route('posts.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
            Створити пост
        </a>
    @endauth
</div>

@if($posts->count() > 0)
    <ul class="space-y-4">
        @foreach($posts as $post)
            <li class="bg-white p-4 rounded shadow hover:shadow-md transition flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                <div>
                    <a href="{{ route('posts.show', $post) }}" 
                       class="text-lg font-semibold text-gray-800 hover:text-blue-600">
                        {{ $post->title }}
                    </a>
                    <p class="text-sm text-gray-500 mt-1">
                        Категорія: <span class="font-medium">{{ optional($post->category)->name ?? '—' }}</span> • 
                        Автор: <span class="font-medium">{{ $post->author->name }}</span> • 
                        Опубліковано: <span class="font-medium">{{ $post->published_at ? $post->published_at->format('d.m.Y') : '—' }}</span>
                    </p>
                </div>
                @auth
                    @if(Auth::id() === $post->user_id || Auth::user()->isAdmin())
                        <div class="flex gap-2 mt-2 sm:mt-0">
                            <a href="{{ route('posts.edit', $post) }}" 
                               class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500 transition text-sm">
                                Редагувати
                            </a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" 
                                  onsubmit="return confirm('Видалити пост?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition text-sm">
                                    Видалити
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </li>
        @endforeach
    </ul>

    <div class="mt-6">
        {{ $posts->links() }}
    </div>
@else
    <div class="text-center py-12">
        <div class="text-gray-400 text-6xl mb-4">📝</div>
        <h3 class="text-xl font-medium text-gray-600 mb-2">Постів поки що немає</h3>
        <p class="text-gray-500 mb-6">
            @auth
                Створіть свій перший пост, щоб розпочати ведення блогу
            @else
                Зареєструйтеся, щоб почати писати пости
            @endauth
        </p>
        @auth
            <a href="{{ route('posts.create') }}" 
               class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition">
                Створити перший пост
            </a>
        @else
            <a href="{{ route('register') }}" 
               class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition">
                Зареєструватися
            </a>
        @endauth
    </div>
@endif
@endsection