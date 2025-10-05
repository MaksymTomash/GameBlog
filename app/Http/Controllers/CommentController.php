<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Post;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id() ?? null;

        $post->comments()->create($data);

        return redirect()->route('posts.show', $post)
            ->with('status','Коментар додано');
    }

    public function update(StoreCommentRequest $request, Post $post, Comment $comment)
    {
        // Перевірка прав: тільки автор коменту або адмін
        if (auth()->id() !== $comment->user_id && !auth()->user()->isAdmin()) {
            abort(403, 'Недостатньо прав для редагування цього коментаря');
        }

        $comment->update($request->validated());

        return redirect()->route('posts.show', $post)
            ->with('status','Коментар оновлено');
    }

    public function destroy(Post $post, Comment $comment)
    {
        // Перевірка прав: тільки автор коменту або адмін
        if (auth()->id() !== $comment->user_id && !auth()->user()->isAdmin()) {
            abort(403, 'Недостатньо прав для видалення цього коментаря');
        }

        $comment->delete();

        return redirect()->route('posts.show', $post)
            ->with('status','Коментар видалено');
    }
}
