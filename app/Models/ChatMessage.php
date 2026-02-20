<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    use HasFactory;
    
    protected $table = 'chat_messages';
    
    protected $fillable = [
        'user_id', 
        'chat_room_id', 
        'message',
        'is_read'  // Add this
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'is_read' => 'boolean'  // Add this
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(ChatRoom::class, 'chat_room_id');
    }
}