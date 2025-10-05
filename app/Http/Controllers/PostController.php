<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['author', 'category'])
            ->latest()
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        // Завантажуємо зв'язки
        $post->load(['author', 'category', 'tags', 'comments']);

        // Попередній пост
        $previousPost = Post::where('id', '<', $post->id)
            ->where('is_published', true)
            ->orderBy('id', 'desc')
            ->first();

        // Наступний пост
        $nextPost = Post::where('id', '>', $post->id)
            ->where('is_published', true)
            ->orderBy('id', 'asc')
            ->first();

        return view('posts.show', compact('post', 'previousPost', 'nextPost'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'nullable|max:500',
            'body' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'tags' => 'nullable|string',
            'is_published' => 'boolean'
        ]);

        // Генеруємо slug з заголовка
        $validated['slug'] = \Str::slug($validated['title']) . '-' . time();

        // Встановлюємо автора - поточного авторизованого користувача
        $validated['user_id'] = Auth::id();

        // Встановлюємо дату публікації якщо пост публікується
        if ($request->has('is_published') && $request->is_published) {
            $validated['published_at'] = now();
        }

        $post = Post::create($validated);

        // Обробка тегів
        if ($request->filled('tags')) {
            $tagNames = array_map('trim', explode(',', $request->tags));
            $tagIds = [];

            foreach ($tagNames as $tagName) {
                if (!empty($tagName)) {
                    $tag = Tag::firstOrCreate(['name' => $tagName]);
                    $tagIds[] = $tag->id;
                }
            }

            $post->tags()->sync($tagIds);
        }

        return redirect()->route('posts.show', $post)
            ->with('success', 'Пост успішно створено!');
    }

    public function edit(Post $post)
    {
        // Перевіряємо, чи користувач є автором поста або адміном
        if (Auth::id() !== $post->user_id && !Auth::user()->isAdmin()) {
            abort(403, 'Ви не маєте права редагувати цей пост.');
        }

        $categories = Category::all();
        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        // Перевіряємо, чи користувач є автором поста або адміном
        if (Auth::id() !== $post->user_id && !Auth::user()->isAdmin()) {
            abort(403, 'Ви не маєте права редагувати цей пост.');
        }
        $validated = $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'nullable|max:500',
            'body' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'tags' => 'nullable|string',
            'is_published' => 'boolean'
        ]);

        // Оновлюємо slug якщо змінився заголовок
        if ($validated['title'] !== $post->title) {
            $validated['slug'] = \Str::slug($validated['title']) . '-' . time();
        }

        // Встановлюємо дату публікації якщо пост публікується вперше
        if ($request->has('is_published') && $request->is_published && !$post->published_at) {
            $validated['published_at'] = now();
        } elseif (!$request->has('is_published')) {
            $validated['is_published'] = false;
            $validated['published_at'] = null;
        }

        $post->update($validated);

        // Обробка тегів
        if ($request->filled('tags')) {
            $tagNames = array_map('trim', explode(',', $request->tags));
            $tagIds = [];

            foreach ($tagNames as $tagName) {
                if (!empty($tagName)) {
                    $tag = Tag::firstOrCreate(['name' => $tagName]);
                    $tagIds[] = $tag->id;
                }
            }

            $post->tags()->sync($tagIds);
        } else {
            $post->tags()->sync([]);
        }

        return redirect()->route('posts.show', $post)
            ->with('success', 'Пост успішно оновлено!');
    }

    public function destroy(Post $post)
    {
        // Перевіряємо, чи користувач є автором поста або адміном
        if (Auth::id() !== $post->user_id && !Auth::user()->isAdmin()) {
            abort(403, 'Ви не маєте права видаляти цей пост.');
        }

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Пост успішно видалено!');
    }
}