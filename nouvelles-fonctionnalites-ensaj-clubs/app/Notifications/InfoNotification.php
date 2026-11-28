<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/** Notification interne générique : un message et un lien (adhésions, commentaires…). */
class InfoNotification extends Notification
{
    use Queueable;

    public function __construct(public string $message, public string $link) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return ['message' => $this->message, 'link' => $this->link];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
