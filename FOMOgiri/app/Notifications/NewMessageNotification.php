<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewMessageNotification extends Notification
{
    use Queueable;

    public function __construct(public Message $message) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array{type: string, sender_id: int, sender_name: string, message_preview: string}
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_message',
            'sender_id' => $this->message->sender_id,
            'sender_name' => $this->message->sender->name,
            'message_preview' => substr($this->message->body, 0, 80),
        ];
    }
}
