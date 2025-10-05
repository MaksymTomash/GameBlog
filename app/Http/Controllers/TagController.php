<?php


namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount('posts')
            ->having('posts_count', '>', 0)
            ->orderBy('posts_count', 'desc')
            ->paginate(20); // Змінено з get() на paginate()

        return view('tags.index', compact('tags'));
    }

    public function show(Tag $tag)
    {
        $posts = $tag->posts()
            ->with(['author', 'category', 'tags'])
            ->latest('created_at')
            ->paginate(10);

        return view('tags.show', compact('tag', 'posts'));
    }
}