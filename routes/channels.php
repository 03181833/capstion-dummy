<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\ChatRoom;

// Public chat room channel
Broadcast::channel('chat.{roomId}', function ($user, $roomId) {
    $room = ChatRoom::where('id', $roomId)->where('is_active', true)->first();
    
    if ($room) {
        return [
            'id' => $user->id,
            'name' => $user->name,
        ];
    }
    
    return false;
});

// Private channel for user-to-user messaging
Broadcast::channel('private.user.{userId}', function ($user, $userId) {
    // Only allow if the authenticated user matches the channel user ID
    return (int) $user->id === (int) $userId;
});

// Private channel for user-specific notifications
Broadcast::channel('user.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});