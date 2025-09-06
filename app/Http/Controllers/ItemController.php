<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Conversation;
use App\Notifications\ItemStatusChangedNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function create() { return view('items.create'); }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required','string','max:255'],
            'description' => ['required','string'],
            'category'    => ['required','string','max:255'],
            'location'    => ['required','string','max:255'],
            'date'        => ['required','date'],
            'status'      => ['required','in:Lost,Found'],
            'image'       => ['nullable','image','mimes:jpeg,png,jpg,gif,webp','max:5120'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('items','public')
            : null;

        Item::create([
            'user_id'     => Auth::id(),
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'category'    => $validated['category'],
            'location'    => $validated['location'],
            'date'        => $validated['date'],
            'status'      => $validated['status'],
            'image'       => $imagePath,
        ]);

        return redirect()->route('items.index')->with('success', 'Item posted successfully!');
    }

    public function index(Request $request)
    {
        // Eager-load user and the reports COUNT for each item (visible to everyone)
        $query = Item::with('user')
            ->withCount('reports')
            ->latest();

        if ($search = trim($request->get('q',''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title','like',"%{$search}%")
                  ->orWhere('description','like',"%{$search}%")
                  ->orWhere('location','like',"%{$search}%");
            });
        }
        if ($status = $request->get('status'))   $query->where('status',$status);
        if ($category = $request->get('category')) $query->where('category',$category);
        if ($location = trim($request->get('location',''))) $query->where('location','like',"%{$location}%");
        if ($from = $request->get('from')) $query->whereDate('date','>=',$from);
        if ($to = $request->get('to'))     $query->whereDate('date','<=',$to);
        if ($state = $request->get('state')) {
            if ($state==='active') $query->whereNull('resolution');
            if ($state==='closed') $query->whereNotNull('resolution');
        }

        $items = $query->paginate(10)->withQueryString();
        $categories = Item::select('category')->distinct()->orderBy('category')->pluck('category');

        return view('items.index', compact('items','categories'));
    }

    public function show(Item $item) { return view('items.show', compact('item')); }

    public function close(Request $request, Item $item)
    {
        if ($item->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'resolution' => ['required','in:Claimed,Returned'],
        ]);

        if ($item->status==='Lost' && $validated['resolution']!=='Claimed')
            return back()->withErrors(['resolution'=>'Lost items can only be marked as Claimed.']);

        if ($item->status==='Found' && $validated['resolution']!=='Returned')
            return back()->withErrors(['resolution'=>'Found items can only be marked as Returned.']);

        $item->resolution = $validated['resolution'];
        $item->closed_at  = now();
        $item->save();

        // 🔔 notify conversation participants about this item (excluding actor)
        $this->notifyItemState($item, Auth::user()->name, $validated['resolution'].' (closed)');

        return back()->with('success','Item marked as '.$item->resolution.'.');
    }

    public function reopen(Item $item)
    {
        if ($item->user_id !== Auth::id()) abort(403);

        $item->resolution = null;
        $item->closed_at  = null;
        $item->save();

        // 🔔 notify participants
        $this->notifyItemState($item, Auth::user()->name, 'reopened');

        return back()->with('success','Item reopened.');
    }

    public function edit(Item $item)
    {
        if ($item->user_id !== Auth::id()) abort(403);
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        if ($item->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'title'        => ['required','string','max:255'],
            'description'  => ['required','string'],
            'category'     => ['required','string','max:255'],
            'location'     => ['required','string','max:255'],
            'date'         => ['required','date'],
            'status'       => ['required','in:Lost,Found'],
            'image'        => ['nullable','image','mimes:jpeg,png,jpg,gif,webp','max:5120'],
            'remove_image' => ['nullable','boolean'],
        ]);

        if ($request->boolean('remove_image') && $item->image) {
            if (str_starts_with($item->image,'items/')) Storage::disk('public')->delete($item->image);
            $item->image = null;
        }

        if ($request->hasFile('image')) {
            if ($item->image && str_starts_with($item->image,'items/')) Storage::disk('public')->delete($item->image);
            $item->image = $request->file('image')->store('items','public');
        }

        $item->fill([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'location' => $validated['location'],
            'date' => $validated['date'],
            'status' => $validated['status'],
        ])->save();

        return redirect()->route('items.index')->with('success','Item updated successfully!');
    }

    public function destroy(Item $item)
    {
        if ($item->user_id !== Auth::id()) abort(403);
        if ($item->image && str_starts_with($item->image,'items/')) Storage::disk('public')->delete($item->image);
        $item->delete();
        return redirect()->route('items.index')->with('success','Item deleted.');
    }

    /** Notify people who interacted with this item (DM participants) */
    private function notifyItemState(Item $item, string $byName, string $stateText): void
    {
        $convParticipants = Conversation::where('item_id',$item->id)
            ->with('participants:id,name')
            ->get()
            ->flatMap(fn($c)=>$c->participants)
            ->unique('id')
            ->reject(fn($u)=>$u->id===Auth::id());

        foreach ($convParticipants as $user) {
            $user->notify(new \App\Notifications\ItemStatusChangedNotification(
                $item->id, $item->title, $byName, $stateText
            ));
        }
    }
}
