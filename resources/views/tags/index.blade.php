
@extends('layouts.app')

@section('title', 'Теги')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Теги</h2>
</div>

@if($tags->count() > 0)
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex flex-wrap gap-3">
            @foreach($tags as $tag)
                <a href="{{ route('tags.show', $tag) }}" 
                   class="inline-flex items-center bg-gray-100 text-gray-700 px-4 py-2 rounded-full hover:bg-gray-200 transition group">
                    <span class="text-lg">#{{ $tag->name }}</span>
                    <span class="ml-2 text-sm text-gray-500 bg-gray-200 px-2 py-1 rounded-full group-hover:bg-gray-300">
                        {{ $tag->posts_count }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>
    
    <div class="mt-6">
        {{ $tags->links() }}
    </div>
@else
    <div class="text-center py-8">
        <p class="text-gray-500 text-lg">Поки що немає тегів</p>
        <p class="text-gray-400 mt-2">Теги створюються автоматично при додаванні постів</p>
    </div>
@endif
@endsection