<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\Comment;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $activeItems = Item::withCount([
                'reports as open_reports_count' => fn($q) => $q->where('status','Open')
            ])
            ->where('user_id', $user->id)->whereNull('resolution')
            ->latest()->take(10)->get();

        $closedItems = Item::withCount([
                'reports as open_reports_count' => fn($q) => $q->where('status','Open')
            ])
            ->where('user_id', $user->id)->whereNotNull('resolution')
            ->latest()->take(10)->get();

        $recentComments = Comment::with('item')
            ->where('user_id', $user->id)
            ->latest()->take(10)->get();

        $myReports = Report::with('item')
            ->where('reporter_id', $user->id)
            ->latest()->take(10)->get();

        $openReportsAgainstMyItems = Report::whereHas('item', fn($q) => $q->where('user_id',$user->id))
            ->where('status','Open')->count();

        return view('dashboard.index', compact(
            'user','activeItems','closedItems','recentComments','myReports','openReportsAgainstMyItems'
        ));
    }
}
