<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Comment;
use App\Notifications\NewCommentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{
    public function store(Request $request, Item $item)
    {
        $data = $request->validate([
            'body' => ['required','string','max:3000'],
        ]);

        $comment = Comment::create([
            'item_id' => $item->id,
            'user_id' => Auth::id(),
            'body'    => $data['body'],
        ]);

        // 🔔 notify item owner (if different)
        $snippet = mb_strimwidth($comment->body, 0, 120, '…');
        if ($item->user_id && $item->user_id !== Auth::id()) {
            optional($item->user)->notify(
                new NewCommentNotification($item->id, $item->title, Auth::user()->name, $snippet)
            );
        }

        return back()->with('success','Comment posted.');
    }

    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== Auth::id() && $comment->item->user_id !== Auth::id()) {
            abort(403);
        }
        $comment->delete();
        return back()->with('success','Comment deleted.');
    }
}
