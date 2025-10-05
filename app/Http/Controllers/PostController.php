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
        
        $post->load(['author', 'category', 'tags', 'comments']);

        
        $previousPost = Post::where('id', '<', $post->id)
            ->orderBy('id', 'desc')
            ->first();

        
        $nextPost = Post::where('id', '>', $post->id)
            ->orderBy('id', 'asc')
            ->first();

        return view('posts.show', compact('post', 'previousPost', 'nextPost'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::orderBy('name')->get();
        return view('posts.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'nullable|max:500',
            'body' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id'
        ]);

        
        $validated['slug'] = \Str::slug($validated['title']) . '-' . time();

        
        $validated['user_id'] = Auth::id();

        $post = Post::create($validated);

        
        if ($request->has('tags') && is_array($request->tags)) {
            $post->tags()->sync($request->tags);
        }

        return redirect()->route('posts.show', $post)
            ->with('success', 'Пост успішно створено!');
    }

    public function edit(Post $post)
    {
        
        if (Auth::id() !== $post->user_id && !Auth::user()->isAdmin()) {
            abort(403, 'Ви не маєте права редагувати цей пост.');
        }

        $categories = Category::all();
        $tags = Tag::orderBy('name')->get();
        return view('posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(Request $request, Post $post)
    {
        
        if (Auth::id() !== $post->user_id && !Auth::user()->isAdmin()) {
            abort(403, 'Ви не маєте права редагувати цей пост.');
        }
        $validated = $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'nullable|max:500',
            'body' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id'
        ]);

        
        if ($validated['title'] !== $post->title) {
            $validated['slug'] = \Str::slug($validated['title']) . '-' . time();
        }

        $post->update($validated);

        
        if ($request->has('tags') && is_array($request->tags)) {
            $post->tags()->sync($request->tags);
        } else {
            $post->tags()->sync([]);
        }

        return redirect()->route('posts.show', $post)
            ->with('success', 'Пост успішно оновлено!');
    }

    public function destroy(Post $post)
    {
        
        if (Auth::id() !== $post->user_id && !Auth::user()->isAdmin()) {
            abort(403, 'Ви не маєте права видаляти цей пост.');
        }

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Пост успішно видалено!');
    }
}