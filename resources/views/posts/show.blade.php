@extends('layouts.app')

@section('title', $post->title . ' - GameHub')

@section('content')
<article class="max-w-5xl mx-auto">
    
    <nav class="text-sm text-gray-400 mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-purple-400 transition-colors">Головна</a>
        <span>/</span>
        <a href="{{ route('posts.index') }}" class="hover:text-purple-400 transition-colors">Пости</a>
        <span>/</span>
        <span class="text-gray-300">{{ Str::limit($post->title, 40) }}</span>
    </nav>
    
    
    <header class="card-game p-8 rounded-xl mb-8">
        <h1 class="text-4xl md:text-5xl font-bold glow-text mb-6 leading-tight">{{ $post->title }}</h1>
        
        <div class="flex flex-wrap items-center gap-6 text-sm text-gray-300 mb-6">
            <div class="flex items-center gap-2 bg-slate-700/50 px-3 py-2 rounded-lg">
                <span class="font-medium">{{ $post->author->name }}</span>
            </div>
            
            <div class="flex items-center gap-2 bg-slate-700/50 px-3 py-2 rounded-lg">
                <span>{{ $post->created_at->format('d.m.Y H:i') }}</span>
            </div>
            
            @if($post->category)
                <div class="flex items-center gap-2">
                    <a href="{{ route('categories.show', $post->category) }}" 
                       class="flex items-center gap-2 bg-purple-500/20 text-purple-300 px-3 py-2 rounded-lg hover:bg-purple-500/30 transition-all">
                        {{ $post->category->name }}
                    </a>
                </div>
            @endif
        </div>
        
        
        @if($post->tags->count() > 0)
            <div class="flex flex-wrap gap-3 mb-6">
                @foreach($post->tags as $tag)
                    <a href="{{ route('tags.show', $tag) }}" 
                       class="bg-gradient-to-r from-purple-500/20 to-pink-500/20 text-gray-300 hover:text-white px-4 py-2 rounded-full text-sm border border-purple-500/30 hover:border-purple-400 transition-all">
                        #{{ $tag->name }}
                    </a>
                @endforeach
            </div>
        @endif
        
        
        @auth
            @if(Auth::id() === $post->user_id || Auth::user()->isAdmin())
                <div class="flex gap-3 pt-4 border-t border-purple-500/20">
                    <a href="{{ route('posts.edit', $post) }}" 
                       class="flex items-center gap-2 bg-orange-500/20 text-orange-400 hover:bg-orange-500/30 px-4 py-2 rounded-lg transition-all font-medium">
                        Редагувати
                    </a>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline"
                          onsubmit="return confirm('Ви впевнені, що хочете видалити цей пост?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="flex items-center gap-2 bg-red-500/20 text-red-400 hover:bg-red-500/30 px-4 py-2 rounded-lg transition-all font-medium">
                            Видалити
                        </button>
                    </form>
                </div>
            @endif
        @endauth
    </header>
    
    
    <div class="card-game p-8 md:p-12 rounded-xl mb-8">
        @if($post->excerpt)
            <div class="text-xl text-gray-300 italic mb-8 pb-8 border-b border-purple-500/20 font-light leading-relaxed">
                "{{ $post->excerpt }}"
            </div>
        @endif
        
        <div class="prose prose-lg prose-invert max-w-none">
            <div class="text-gray-200 leading-relaxed text-lg">
                {!! nl2br(e($post->body)) !!}
            </div>
        </div>
    </div>
    
    
    <section class="mt-12">
        <div class="card-game p-8 rounded-xl">
            <h3 class="text-2xl font-bold mb-8 flex items-center gap-3 text-purple-400">
                Коментарі ({{ $post->comments->count() }})
            </h3>
            
            
            @auth
                <div class="mb-10 card-game p-6 rounded-lg border border-purple-500/20">
                    <h4 class="text-lg font-semibold mb-4 text-gray-200 placeholder-gray-400">Залишити коментар</h4>
                    <form action="{{ route('posts.comments.store', $post) }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="author_name" class="block text-sm font-medium text-gray-300 mb-2">
                                Ваше ім'я
                            </label>
                            <input type="text" 
                                   id="author_name" 
                                   name="author_name" 
                                   value="{{ old('author_name', Auth::user()->name) }}"
                                   class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-gray-200 @error('author_name') border-red-500 @enderror"
                                   placeholder="Введіть ваше ім'я"
                                   readonly>
                            @error('author_name')
                                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    
                        <div class="mb-6">
                            <label for="content" class="block text-sm font-medium text-gray-300 mb-2">
                                Коментар *
                            </label>
                            <textarea id="content" 
                                      name="content" 
                                      rows="4"
                                      class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-gray-200 placeholder-gray-400 @error('content') border-red-500 @enderror"
                                      placeholder="Поділіться своїми думками про цей пост..."
                                      required>{{ old('content') }}</textarea>
                            @error('content')
                                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    
                        <div class="text-right">
                            <button type="submit" 
                                    class="btn-game px-6 py-3 text-white font-medium rounded-lg hover:glow-text transition-all duration-300">
                                Відправити коментар
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="card-game p-6 rounded-lg border border-purple-500/20 text-center mb-10">
                    <p class="text-gray-300 mb-4">Щоб залишити коментар, потрібно увійти</p>
                    <a href="{{ route('login') }}" 
                       class="btn-game px-6 py-3 text-white font-medium rounded-lg hover:glow-text transition-all duration-300 inline-block">
                        Увійти в систему
                    </a>
                </div>
            @endauth
            
            
            <div class="space-y-6">
                @forelse($post->comments as $comment)
                    <div class="card-game p-6 rounded-lg border border-purple-500/20">
                        
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ substr($comment->author_name, 0, 1) }}
                                </div>
                                <div>
                                    <h5 class="font-semibold text-gray-200 placeholder-gray-400">{{ $comment->author_name }}</h5>
                                    <p class="text-sm text-gray-400">
                                        {{ $comment->created_at->format('d.m.Y H:i') }}
                                        @if($comment->created_at != $comment->updated_at)
                                            <span class="text-purple-400">(редаговано)</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            
                            
                            @auth
                                @if(Auth::user()->is_admin || Auth::user()->id === $comment->user_id)
                                    <div class="flex items-center gap-2">
                                        
                                        <button onclick="toggleEdit({{ $comment->id }})" 
                                                class="text-purple-400 hover:text-purple-300 transition-colors p-2 rounded-lg hover:bg-purple-500/10"
                                                title="Редагувати коментар">
                                            Редагувати
                                        </button>
                                        
                                        
                                        <form action="{{ route('posts.comments.destroy', [$post, $comment]) }}" 
                                              method="POST" 
                                              class="inline"
                                              onsubmit="return confirm('Ви впевнені, що хочете видалити цей коментар?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-400 hover:text-red-300 transition-colors p-2 rounded-lg hover:bg-red-500/10"
                                                    title="Видалити коментар">
                                                Видалити
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>
                        
                        
                        <div id="comment-content-{{ $comment->id }}" class="text-gray-300 leading-relaxed">
                            {!! nl2br(e($comment->content)) !!}
                        </div>
                        
                        
                        @auth
                            @if(Auth::user()->is_admin || Auth::user()->id === $comment->user_id)
                                <div id="edit-form-{{ $comment->id }}" style="display: none;" class="mt-4">
                                    <form action="{{ route('posts.comments.update', [$post, $comment]) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-300 mb-2">Ім'я автора</label>
                                            <input type="text" 
                                                   name="author_name" 
                                                   value="{{ $comment->author_name }}"
                                                   class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-gray-200 mb-3">
                                        </div>
                                        
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-300 mb-2">Коментар</label>
                                            <textarea name="content" 
                                                      rows="3"
                                                      class="w-full px-4 py-3 bg-slate-800/50 border border-purple-500/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-gray-200 placeholder-gray-400"
                                                      placeholder="Редагувати коментар..."
                                                      required>{{ $comment->content }}</textarea>
                                        </div>
                                        
                                        <div class="flex justify-end gap-3">
                                            <button type="button" 
                                                    onclick="toggleEdit({{ $comment->id }})"
                                                    class="px-4 py-2 text-gray-400 hover:text-gray-300 transition-colors">
                                                Скасувати
                                            </button>
                                            <button type="submit" 
                                                    class="btn-game px-6 py-2 text-white font-medium rounded-lg hover:glow-text transition-all duration-300">
                                                Зберегти
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>
                @empty
                    <div class="card-game p-8 rounded-lg border border-purple-500/20 text-center">
                        <h4 class="text-xl font-semibold text-gray-200 mb-2">Коментарів поки немає</h4>
                        <p class="text-gray-400">Будьте першим, хто залишить коментар до цього посту!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    
    
    @if($previousPost || $nextPost)
        <nav class="mt-12">
            <div class="card-game p-6 rounded-xl">
                <h3 class="text-lg font-bold mb-6 text-center text-purple-400">Інші пости</h3>
                <div class="flex justify-between items-center gap-4">
                    @if($previousPost)
                        <a href="{{ route('posts.show', $previousPost) }}" 
                           class="flex items-center text-purple-400 hover:text-purple-300 group flex-1 p-4 rounded-lg hover:bg-purple-500/10 transition-all duration-300">
                            <svg class="w-5 h-5 mr-3 group-hover:-translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <div class="text-xs text-gray-400 mb-1">Попередній</div>
                                <div class="font-medium">{{ Str::limit($previousPost->title, 35) }}</div>
                            </div>
                        </a>
                    @else
                        <div class="flex-1"></div>
                    @endif
                    
                    @if($nextPost)
                        <a href="{{ route('posts.show', $nextPost) }}" 
                           class="flex items-center text-purple-400 hover:text-purple-300 group flex-1 p-4 rounded-lg hover:bg-purple-500/10 transition-all duration-300 text-right">
                            <div class="flex-1">
                                <div class="text-xs text-gray-400 mb-1">Наступний</div>
                                <div class="font-medium">{{ Str::limit($nextPost->title, 35) }}</div>
                            </div>
                            <svg class="w-5 h-5 ml-3 group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </a>
                    @else
                        <div class="flex-1"></div>
                    @endif
                </div>
            </div>
        </nav>
    @endif
</article>

<script>
function toggleEdit(commentId) {
    const content = document.getElementById('comment-content-' + commentId);
    const editForm = document.getElementById('edit-form-' + commentId);
    
    if (editForm.style.display === 'none' || editForm.style.display === '') {
        content.style.display = 'none';
        editForm.style.display = 'block';
    } else {
        content.style.display = 'block';
        editForm.style.display = 'none';
    }
}
</script>
@endsection