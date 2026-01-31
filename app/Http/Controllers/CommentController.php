<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'commentable_type' => 'required|string|in:App\Models\Article,App\Models\Startup',
            'commentable_id' => 'required|integer',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        $commentableClass = $request->commentable_type;
        $commentable = $commentableClass::findOrFail($request->commentable_id);

        $comment = new Comment();
        $comment->content = $request->content;
        $comment->user_id = auth()->id();
        $comment->commentable()->associate($commentable);
        
        if ($request->parent_id) {
            $parent = Comment::findOrFail($request->parent_id);
            $comment->parent_id = $parent->id;
        }

        $comment->save();

        return redirect()->back()->with('success', 'Comment added successfully!');
    }

    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update', $comment);

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment->update(['content' => $request->content]);

        return redirect()->back()->with('success', 'Comment updated successfully!');
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);
        $comment->delete();

        return redirect()->back()->with('success', 'Comment deleted successfully!');
    }
}
