<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification
{
    use Queueable;

    public function __construct(public int $itemId, public string $itemTitle, public string $fromName, public string $snippet) {}

    public function via($notifiable) { return ['database']; }

    public function toArray($notifiable)
    {
        return [
            'title' => 'New comment by '.$this->fromName,
            'body'  => $this->snippet,
            'url'   => route('items.show', $this->itemId),
            'meta'  => ['item_title' => $this->itemTitle],
        ];
    }
}
