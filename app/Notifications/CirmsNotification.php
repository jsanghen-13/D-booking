<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/** One simple in-app (database) notification. Sent immediately, no queue worker needed. */
class CirmsNotification extends Notification
{
    public function __construct(public string $message, public ?int $reportId = null)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return ['message' => $this->message, 'report_id' => $this->reportId];
    }
}
