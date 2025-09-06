<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\AdminAnnouncementNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class AdminAnnouncementController extends Controller
{
    public function create()
    {
        abort_unless((bool) (Auth::user()->is_admin ?? false), 403);
        return view('admin/announcements/create');
    }

    public function store(Request $request)
    {
        abort_unless((bool) (Auth::user()->is_admin ?? false), 403);

        $data = $request->validate([
            'title'   => ['nullable','string','max:255'],
            'message' => ['required','string','max:5000'],
        ]);

        $users = User::query()->get();
        Notification::send($users, new AdminAnnouncementNotification($data['title'] ?? '', $data['message']));

        return redirect()->route('admin.announcements.create')->with('success', 'Announcement sent.');
    }
}
