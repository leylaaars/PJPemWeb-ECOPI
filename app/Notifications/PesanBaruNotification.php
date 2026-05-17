<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PesanBaruNotification extends Notification
{
    use Queueable;

    public $message;

    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title'   => 'Pesan Baru',
            'message' => $this->message->sender->nama . ' mengirim pesan: ' . substr($this->message->message_text, 0, 50),
            'chat_id' => $this->message->chat_id,
        ];
    }
}
