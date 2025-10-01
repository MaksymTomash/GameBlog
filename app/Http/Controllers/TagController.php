<?php

namespace App\Http\Controllers;

use App\Models\Tag;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount('posts')->get();
        return view('tags.index', compact('tags'));
    }

    public function show(Tag $tag)
    {
        $posts = $tag->posts()->paginate(10);
        return view('tags.show', compact('tag','posts'));
    }
}

