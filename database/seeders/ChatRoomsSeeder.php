<?php

namespace Database\Seeders;

use App\Models\ChatRoom;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ChatRoomsSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'General Chat',
                'slug' => Str::slug('General Chat'),
                'description' => 'General discussion for everyone',
                'is_active' => true,
            ],
            [
                'name' => 'Tech Support',
                'slug' => Str::slug('Tech Support'),
                'description' => 'Get help with technical issues',
                'is_active' => true,
            ],
            [
                'name' => 'Announcements',
                'slug' => Str::slug('Announcements'),
                'description' => 'Important updates and announcements',
                'is_active' => true,
            ],
            [
                'name' => 'Random',
                'slug' => Str::slug('Random'),
                'description' => 'Off-topic discussions',
                'is_active' => true,
            ],
        ];

        foreach ($rooms as $room) {
            ChatRoom::create($room);
        }
    }
}