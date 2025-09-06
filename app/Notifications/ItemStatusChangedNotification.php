<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ItemStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(public int $itemId, public string $itemTitle, public string $byName, public string $stateText) {}

    public function via($notifiable) { return ['database']; }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Item status updated',
            'body'  => "{$this->itemTitle} was {$this->stateText} by {$this->byName}.",
            'url'   => route('items.show', $this->itemId),
        ];
    }
}
