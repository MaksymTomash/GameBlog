@extends('layouts.app')

@section('title', $post->title)

@section('content')
<article class="max-w-4xl mx-auto">
    <!-- Навігація -->
    <nav class="text-sm text-gray-500 mb-4">
        <a href="{{ route('home') }}" class="hover:text-gray-700">Головна</a> /
        <a href="{{ route('posts.index') }}" class="hover:text-gray-700">Пости</a> /
        <span class="text-gray-700">{{ Str::limit($post->title, 30) }}</span>
    </nav>
    
    <!-- Заголовок та мета-інформація -->
    <header class="mb-6">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">{{ $post->title }}</h1>
        
        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-4">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                </svg>
                <span>{{ $post->author->name }}</span>
            </div>
            
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                </svg>
                <span>{{ $post->published_at ? $post->published_at->format('d.m.Y') : 'Не опубліковано' }}</span>
            </div>
            
            @if($post->category)
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"></path>
                    </svg>
                    <a href="{{ route('categories.show', $post->category) }}" 
                       class="text-blue-600 hover:text-blue-800">
                        {{ $post->category->name }}
                    </a>
                </div>
            @endif
        </div>
        
        <!-- Теги -->
        @if($post->tags->count() > 0)
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach($post->tags as $tag)
                    <a href="{{ route('tags.show', $tag) }}" 
                       class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm hover:bg-gray-200 transition">
                        #{{ $tag->name }}
                    </a>
                @endforeach
            </div>
        @endif
        
        <!-- Кнопки редагування -->
        @auth
            @if(Auth::id() === $post->user_id || Auth::user()->isAdmin())
                <div class="flex gap-2">
                    <a href="{{ route('posts.edit', $post) }}" 
                       class="bg-yellow-400 text-white px-4 py-2 rounded hover:bg-yellow-500 transition text-sm">
                        Редагувати
                    </a>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline"
                          onsubmit="return confirm('Ви впевнені, що хочете видалити цей пост?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition text-sm">
                            Видалити
                        </button>
                    </form>
                </div>
            @endif
        @endauth
    </header>
    
    <!-- Контент -->
    <div class="bg-white p-6 md:p-8 rounded-lg shadow">
        @if($post->excerpt)
            <div class="text-lg text-gray-600 italic mb-6 pb-6 border-b border-gray-200">
                {{ $post->excerpt }}
            </div>
        @endif
        
        <div class="prose max-w-none">
            {!! nl2br(e($post->body)) !!}
        </div>
    </div>
    
    <!-- Коментарі -->
    <section class="mt-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-semibold mb-6">
                Коментарі ({{ $post->comments->count() }})
            </h3>
            
            <!-- Форма додавання коментаря -->
            @auth
                <form action="{{ route('posts.comments.store', $post) }}" method="POST" class="mb-8">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="author_name" class="block text-sm font-medium text-gray-700 mb-1">
                            Ваше ім'я
                        </label>
                        <input type="text" 
                               id="author_name" 
                               name="author_name" 
                               value="{{ old('author_name', Auth::user()->name) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('author_name') border-red-500 @enderror"
                               placeholder="Введіть ваше ім'я"
                               readonly>
                        @error('author_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                
                <div class="mb-4">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-1">
                        Коментар *
                    </label>
                    <textarea id="content" 
                              name="content" 
                              rows="4"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('content') border-red-500 @enderror"
                              placeholder="Напишіть ваш коментар..."
                              required>{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <button type="submit" 
                        class="bg-blue-500 text-white px-6 py-2 rounded-md hover:bg-blue-600 transition">
                    Додати коментар
                </button>
            </form>
            @else
                <div class="mb-8 p-4 bg-gray-50 rounded-lg text-center">
                    <p class="text-gray-600 mb-3">Щоб залишити коментар, увійдіть до системи</p>
                    <div class="space-x-3">
                        <a href="{{ route('login') }}" 
                           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                            Увійти
                        </a>
                        <a href="{{ route('register') }}" 
                           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
                            Реєстрація
                        </a>
                    </div>
                </div>
            @endauth
            
            <!-- Список коментарів -->
            @if($post->comments->count() > 0)
                <div class="space-y-6">
                    @foreach($post->comments->sortByDesc('created_at') as $comment)
                        <div class="border-l-4 border-blue-200 pl-4 pb-4 border-b border-gray-100 last:border-b-0" id="comment-{{ $comment->id }}">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm font-semibold">
                                        {{ strtoupper(substr($comment->author_name ?: 'Анонім', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">
                                            {{ $comment->author_name ?: 'Анонім' }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ $comment->created_at->format('d.m.Y H:i') }}
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- Кнопки редагування/видалення коментаря - тільки для автора або адміна -->
                                @auth
                                    @if(Auth::id() === $comment->user_id || Auth::user()->isAdmin())
                                        <div class="flex gap-2">
                                            <button onclick="toggleEdit({{ $comment->id }})" 
                                                    class="text-blue-500 hover:text-blue-700 text-xs">
                                                Редагувати
                                            </button>
                                            <form action="{{ route('posts.comments.destroy', [$post, $comment]) }}" 
                                                  method="POST" 
                                                  class="inline"
                                                  onsubmit="return confirm('Видалити коментар?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="text-red-500 hover:text-red-700 text-xs">
                                                    Видалити
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @endauth
                            </div>
                            
                            <!-- Відображення коментаря -->
                            <div class="text-gray-700 ml-11" id="comment-content-{{ $comment->id }}">
                                {!! nl2br(e($comment->content)) !!}
                            </div>
                            
                            <!-- Форма редагування коментаря (спочатку прихована) -->
                            @auth
                                @if(Auth::id() === $comment->user_id || Auth::user()->isAdmin())
                                    <div class="ml-11 mt-3 hidden" id="edit-form-{{ $comment->id }}">
                                        <form action="{{ route('posts.comments.update', [$post, $comment]) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="mb-3">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Ім'я автора</label>
                                                <input type="text" 
                                                       name="author_name" 
                                                       value="{{ $comment->author_name }}"
                                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 mb-2">
                                            </div>
                                            <div class="mb-3">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Коментар</label>
                                                <textarea name="content" 
                                                          rows="3"
                                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                          required>{{ $comment->content }}</textarea>
                                            </div>
                                            <div class="flex gap-2">
                                                <button type="submit" 
                                                        class="bg-blue-500 text-white px-4 py-1 rounded text-sm hover:bg-blue-600 transition">
                                                    Зберегти
                                                </button>
                                                <button type="button" 
                                                        onclick="toggleEdit({{ $comment->id }})"
                                                        class="bg-gray-300 text-gray-700 px-4 py-1 rounded text-sm hover:bg-gray-400 transition">
                                                    Скасувати
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="text-gray-400 text-4xl mb-2">💬</div>
                    <p class="text-gray-500">Поки що немає коментарів</p>
                    <p class="text-gray-400 text-sm mt-1">Будьте першим, хто залишить коментар!</p>
                </div>
            @endif
        </div>
    </section>
    
    <!-- Навігація між постами -->
    @if($previousPost || $nextPost)
        <nav class="mt-8 flex justify-between items-center">
            @if($previousPost)
                <a href="{{ route('posts.show', $previousPost) }}" 
                   class="flex items-center text-blue-600 hover:text-blue-800 group">
                    <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span>{{ Str::limit($previousPost->title, 30) }}</span>
                </a>
            @else
                <div></div>
            @endif
            
            @if($nextPost)
                <a href="{{ route('posts.show', $nextPost) }}" 
                   class="flex items-center text-blue-600 hover:text-blue-800 group text-right">
                    <span>{{ Str::limit($nextPost->title, 30) }}</span>
                    <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                </a>
            @endif
        </nav>
    @endif
</article>

<script>
function toggleEdit(commentId) {
    const content = document.getElementById('comment-content-' + commentId);
    const editForm = document.getElementById('edit-form-' + commentId);
    
    if (editForm.classList.contains('hidden')) {
        // Показати форму редагування
        content.style.display = 'none';
        editForm.classList.remove('hidden');
    } else {
        // Приховати форму редагування
        content.style.display = 'block';
        editForm.classList.add('hidden');
    }
}
</script>
@endsection