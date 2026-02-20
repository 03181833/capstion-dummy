<?php

namespace App\Events;

use App\Models\PrivateMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PrivateMessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $sender;

    public function __construct(PrivateMessage $message)
    {
        $this->message = $message;
        $this->sender = $message->sender;
    }

    public function broadcastOn(): Channel
    {
        // Send to receiver's private channel
        return new Channel('private.user.' . $this->message->receiver_id);
    }

    public function broadcastAs(): string
    {
        return 'private.message';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'sender' => [
                'id' => $this->sender->id,
                'name' => $this->sender->name,
            ],
            'message' => $this->message->message,
            'time' => $this->message->created_at->format('h:i A'),
            'is_read' => $this->message->is_read,
        ];
    }
}