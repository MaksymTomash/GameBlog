@extends('layouts.app')

@section('title', $post->title)

@section('content')
<article class="bg-white p-6 rounded shadow">
    <h1 class="text-3xl font-bold mb-2">{{ $post->title }}</h1>
    <p class="text-sm text-gray-500 mb-4">
        Категорія: {{ optional($post->category)->name ?? '—' }} • 
        Автор: {{ $post->author->name }} • 
        Опубліковано: {{ $post->published_at ? $post->published_at->format('d.m.Y') : '—' }}
    </p>
    <div class="prose max-w-none">
        {!! nl2br(e($post->body)) !!}
    </div>

    <div class="mt-4">
        <span class="font-semibold">Теги:</span>
        @foreach($post->tags as $tag)
            <span class="inline-block bg-gray-200 text-gray-700 px-2 py-1 rounded mr-2 mt-1 text-sm">
                #{{ $tag->name }}
            </span>
        @endforeach
    </div>
</article>

<hr class="my-6">

<section>
    <h2 class="text-xl font-bold mb-2">Коментарі</h2>

    <form action="{{ route('posts.comments.store', $post) }}" method="POST" class="mb-4 space-y-2">
        @csrf
        <textarea name="content" class="w-full border p-2 rounded" placeholder="Напишіть коментар..." required></textarea>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
            Надіслати
        </button>
    </form>

    <ul class="space-y-3">
        @forelse($post->comments as $comment)
            <li class="border p-3 rounded bg-gray-50">
                <p>{{ $comment->content }}</p>
                <p class="text-xs text-gray-500 mt-1">— {{ $comment->created_at->diffForHumans() }}</p>
            </li>
        @empty
            <li class="text-gray-500">Коментарів поки що немає.</li>
        @endforelse
    </ul>
</section>
@endsection
