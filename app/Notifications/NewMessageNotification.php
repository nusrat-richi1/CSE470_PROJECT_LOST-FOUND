<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewMessageNotification extends Notification
{
    use Queueable;

    public function __construct(public int $conversationId, public string $fromName, public string $snippet) {}

    public function via($notifiable) { return ['database']; }

    public function toArray($notifiable)
    {
        return [
            'title' => 'New message from '.$this->fromName,
            'body'  => $this->snippet,
            'url'   => route('messages.show', $this->conversationId),
        ];
    }
}
