<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function store(Request $request, Item $item)
    {
        $data = $request->validate([
            'reason' => ['nullable','string','max:2000'],
        ]);

        Report::create([
            'item_id'     => $item->id,
            'reporter_id' => Auth::id(),
            'reason'      => $data['reason'] ?? 'Flagged from list',
            'status'      => 'Open',
        ]);

        return back()->with('success', 'Thanks — your report was sent to admins.');
    }
}
