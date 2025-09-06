<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AdminAnnouncementNotification extends Notification
{
    use Queueable;

    public function __construct(public string $title, public string $message) {}

    public function via($notifiable) { return ['database']; }

    public function toArray($notifiable)
    {
        return [
            'title' => $this->title ?: 'Announcement',
            'body'  => $this->message,
            'url'   => route('home'),
        ];
    }
}
