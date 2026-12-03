<?php

namespace App\Notifications;

use App\Channels\WebPushChannel;
use App\Models\Publication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PublicationWorkflowNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Publication $publication,
        private readonly string $title,
        private readonly string $message,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', WebPushChannel::class];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'publication_id' => $this->publication->id,
            'publication_number' => $this->publication->number,
            'url' => route('publications.show', $this->publication),
        ];
    }

    /** @return array{title: string, body: string, url: string} */
    public function toWebPush(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'body' => $this->message,
            'url' => route('publications.show', $this->publication),
        ];
    }
}
