<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Post;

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

    public function destroy(Post $post, $commentId)
    {
        $comment = $post->comments()->findOrFail($commentId);
        $comment->delete();

        return redirect()->route('posts.show', $post)
            ->with('status','Коментар видалено');
    }
}
