<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserOnlineStatus implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $user;
    public $roomId;
    public $isOnline;

    public function __construct(User $user, $roomId, $isOnline = true)
    {
        $this->user = $user;
        $this->roomId = $roomId;
        $this->isOnline = $isOnline;
    }

    public function broadcastOn(): Channel
    {
        return new Channel('chat.' . $this->roomId);
    }

    public function broadcastAs(): string
    {
        return 'user.status';
    }

    public function broadcastWith(): array
    {
        return [
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ],
            'is_online' => $this->isOnline,
        ];
    }
}