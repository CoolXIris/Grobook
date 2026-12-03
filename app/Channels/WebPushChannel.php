<?php

namespace App\Channels;

use App\Models\User;
use App\Notifications\PublicationWorkflowNotification;
use App\Services\WebPushService;
use Illuminate\Notifications\Notification;

class WebPushChannel
{
    public function __construct(private readonly WebPushService $push) {}

    public function send(User $notifiable, Notification $notification): void
    {
        if ($notification instanceof PublicationWorkflowNotification) {
            $this->push->sendTo($notifiable, $notification->toWebPush($notifiable));
        }
    }
}
