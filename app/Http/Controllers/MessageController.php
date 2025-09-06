<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Item;
use App\Models\Message;
use App\Models\User;
use App\Notifications\NewMessageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $conversations = Conversation::whereHas('participants', fn($q) => $q->where('users.id', $userId))
            ->with([
                'participants:id,name',
                'item:id,title',
                'messages' => fn($q) => $q->latest()->take(50),
                'messages.user:id,name',
            ])
            ->orderByDesc('last_message_at')
            ->paginate(15);

        return view('messages.index', compact('conversations','userId'));
    }

    public function show(Conversation $conversation)
    {
        $user = Auth::user();
        abort_unless($conversation->participants()->where('users.id',$user->id)->exists(), 403);

        $conversation->load(['participants:id,name', 'item:id,title', 'messages.user:id,name']);

        $conversation->participants()->updateExistingPivot($user->id, ['last_read_at' => now()]);

        return view('messages.show', compact('conversation','user'));
    }

    public function start(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'to_user_id' => ['required','integer'],
            'item_id'    => ['nullable','integer','exists:items,id'],
            'body'       => ['required','string','max:5000'],
        ]);

        $toUser = User::findOrFail($validated['to_user_id']);
        if ($toUser->id === $user->id) return back()->withErrors(['body' => 'You cannot message yourself.']);

        $itemId = $validated['item_id'] ?? null;
        if ($itemId) {
            $item = Item::findOrFail($itemId);
            if ($toUser->id !== $item->user_id) {
                return back()->withErrors(['body' => 'Recipient must be the owner of the selected item.']);
            }
        }

        $conversation = Conversation::query()
            ->when($itemId, fn($q) => $q->where('item_id', $itemId), fn($q)=>$q->whereNull('item_id'))
            ->whereHas('participants', fn($q) => $q->where('users.id',$user->id))
            ->whereHas('participants', fn($q) => $q->where('users.id',$toUser->id))
            ->withCount('participants')
            ->get()
            ->firstWhere('participants_count', 2);

        if (!$conversation) {
            $conversation = Conversation::create([
                'item_id' => $itemId,
                'last_message_at' => now(),
            ]);
            $conversation->participants()->attach([$user->id, $toUser->id], ['last_read_at' => null]);
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'user_id'         => $user->id,
            'body'            => $validated['body'],
        ]);

        $conversation->update(['last_message_at' => $message->created_at]);

        // 🔔 notify the other participant(s)
        $snippet = mb_strimwidth($validated['body'], 0, 120, '…');
        $recipients = $conversation->participants()->where('users.id','!=',$user->id)->get();
        foreach ($recipients as $recipient) {
            $recipient->notify(new NewMessageNotification($conversation->id, $user->name, $snippet));
        }

        return redirect()->route('messages.show', $conversation)->with('success','Message sent.');
    }

    public function send(Request $request, Conversation $conversation)
    {
        $user = Auth::user();
        abort_unless($conversation->participants()->where('users.id',$user->id)->exists(), 403);

        $validated = $request->validate([
            'body' => ['required','string','max:5000'],
        ]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'user_id'         => $user->id,
            'body'            => $validated['body'],
        ]);

        $conversation->update(['last_message_at' => $message->created_at]);

        // mark sender read
        $conversation->participants()->updateExistingPivot($user->id, ['last_read_at' => now()]);

        // 🔔 notify others
        $snippet = mb_strimwidth($validated['body'], 0, 120, '…');
        $recipients = $conversation->participants()->where('users.id','!=',$user->id)->get();
        foreach ($recipients as $recipient) {
            $recipient->notify(new NewMessageNotification($conversation->id, $user->name, $snippet));
        }

        return back()->with('success','Sent.');
    }
}
