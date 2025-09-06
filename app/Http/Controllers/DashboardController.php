<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Items owned by the user
        $activeCount = Item::where('user_id', $user->id)
            ->whereNull('resolution')
            ->count();

        $closedCount = Item::where('user_id', $user->id)
            ->whereNotNull('resolution')
            ->count();

        // Reports the user submitted (reports table uses reporter_id)
        $reportsSubmittedCount = Report::where('reporter_id', $user->id)->count();

        $submittedReports = Report::with(['item'])
            ->where('reporter_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Reports on the user's items
        $reportsOnMineCount = Report::whereHas('item', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count();

        $reportsOnMine = Report::with(['item', 'reporter'])
            ->whereHas('item', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->latest()
            ->take(5)
            ->get();

        // Your items list (the blade uses $myItems)
        $myItems = Item::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('dashboard.index', compact(
            'user',
            'activeCount',
            'closedCount',
            'reportsSubmittedCount',
            'submittedReports',
            'reportsOnMineCount',
            'reportsOnMine',
            'myItems'
        ));
    }
}
