<?php

namespace App\Http\Controllers;

use App\Models\ChatRoom;
use App\Models\ChatMessage;
use App\Models\ChatRoomUser;
use App\Models\PrivateMessage;
use App\Models\User;
use App\Events\NewMessage;
use App\Events\PrivateMessageSent;
use App\Events\UserOnlineStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /**
     * Display the main chat page with rooms
     */
    public function index()
    {
        try {
            if (!Auth::check()) {
                return redirect()->route('login');
            }
            
            // Create default rooms if none exist
            $this->createDefaultRooms();
            
            $rooms = ChatRoom::where('is_active', true)->get();
            
            if ($rooms->isEmpty()) {
                return view('chat.chat-page', [
                    'rooms' => collect(),
                    'currentRoom' => null,
                    'messages' => collect(),
                    'onlineUsers' => collect()
                ]);
            }
            
            $currentRoom = $rooms->first();
            
            $messages = ChatMessage::with('user')
                ->where('chat_room_id', $currentRoom->id)
                ->orderBy('created_at', 'asc')
                ->limit(100)
                ->get();
                
            $onlineUsers = ChatRoomUser::with('user')
                ->where('chat_room_id', $currentRoom->id)
                ->where('last_seen_at', '>=', now()->subMinutes(5))
                ->get()
                ->pluck('user');
            
            return view('chat.chat-page', compact('rooms', 'currentRoom', 'messages', 'onlineUsers'));
            
        } catch (\Exception $e) {
            \Log::error('Chat index error: ' . $e->getMessage());
            return redirect()->route('dashboard')->with('error', 'Chat module error');
        }
    }
    
    /**
     * Display a specific chat room
     */
    public function showRoom($id)
    {
        try {
            if (!Auth::check()) {
                return redirect()->route('login');
            }
            
            $room = ChatRoom::where('is_active', true)->findOrFail($id);
            $rooms = ChatRoom::where('is_active', true)->get();
            
            // Set currentRoom for the view
            $currentRoom = $room;
            
            $messages = ChatMessage::with('user')
                ->where('chat_room_id', $room->id)
                ->orderBy('created_at', 'asc')
                ->limit(100)
                ->get();
                
            $onlineUsers = ChatRoomUser::with('user')
                ->where('chat_room_id', $room->id)
                ->where('last_seen_at', '>=', now()->subMinutes(5))
                ->get()
                ->pluck('user');
            
            return view('chat.chat-page', compact('room', 'rooms', 'currentRoom', 'messages', 'onlineUsers'));
            
        } catch (\Exception $e) {
            \Log::error('Chat showRoom error: ' . $e->getMessage());
            return redirect()->route('chat.index')->with('error', 'Room not found');
        }
    }
    
    /**
     * Send a message to a chat room
     */
    public function sendMessage(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            
            $request->validate([
                'room_id' => 'required|exists:chat_rooms,id',
                'message' => 'required|string|max:2000',
            ]);
            
            $message = ChatMessage::create([
                'user_id' => Auth::id(),
                'chat_room_id' => $request->room_id,
                'message' => trim($request->message),
            ]);
            
            $message->load('user');
            
            broadcast(new NewMessage($message))->toOthers();
            
            // Update last seen
            ChatRoomUser::updateOrCreate(
                ['user_id' => Auth::id(), 'chat_room_id' => $request->room_id],
                ['last_seen_at' => now()]
            );
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'html' => view('chat.partials.message-item', ['message' => $message])->render(),
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Send message error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Join a chat room
     */
    public function joinRoom($roomId)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            
            ChatRoomUser::updateOrCreate(
                ['user_id' => Auth::id(), 'chat_room_id' => $roomId],
                ['last_seen_at' => now()]
            );
            
            broadcast(new UserOnlineStatus(Auth::user(), $roomId, true));
            
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            \Log::error('Join room error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Leave a chat room
     */
    public function leaveRoom(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            
            $request->validate([
                'room_id' => 'required|exists:chat_rooms,id',
            ]);
            
            ChatRoomUser::where('user_id', Auth::id())
                ->where('chat_room_id', $request->room_id)
                ->delete();
            
            broadcast(new UserOnlineStatus(Auth::user(), $request->room_id, false));
            
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            \Log::error('Leave room error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get online users in a room
     */
    public function getOnlineUsers($roomId)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            
            $users = ChatRoomUser::with('user')
                ->where('chat_room_id', $roomId)
                ->where('last_seen_at', '>=', now()->subMinutes(5))
                ->get()
                ->pluck('user');
            
            return response()->json([
                'success' => true,
                'users' => $users,
                'count' => $users->count(),
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Get online users error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Update last seen timestamp (ping)
     */
    public function ping(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            
            $request->validate([
                'room_id' => 'sometimes|exists:chat_rooms,id',
            ]);
            
            // Use default room ID 1 for online status tracking
            ChatRoomUser::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'chat_room_id' => 1 // Default room
                ],
                ['last_seen_at' => now()]
            );
            
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Test API endpoint
     */
    public function test(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'API is working',
            'user' => Auth::check() ? Auth::user()->name : 'Not logged in',
            'user_id' => Auth::check() ? Auth::id() : null,
            'timestamp' => now()->toDateTimeString(),
        ]);
    }
    
    /**
     * ============================================
     * PRIVATE MESSAGING METHODS (User-to-User)
     * ============================================
     */
    
    /**
     * Get all users with online/offline status
     */
    public function getAllUsers()
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            
            $currentUserId = Auth::id();
            
            // Get all users except current user
            $allUsers = User::where('id', '!=', $currentUserId)
                ->orderBy('name')
                ->get();
            
            $online = [];
            $offline = [];
            
            foreach ($allUsers as $user) {
                // Check if user is online (active in last 5 minutes) using default room 1
                $isOnline = ChatRoomUser::where('user_id', $user->id)
                    ->where('chat_room_id', 1)
                    ->where('last_seen_at', '>=', now()->subMinutes(5))
                    ->exists();
                
                // Get unread count from private messages
                $unreadCount = PrivateMessage::where('sender_id', $user->id)
                    ->where('receiver_id', $currentUserId)
                    ->where('is_read', false)
                    ->count();
                
                $userData = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'unread_count' => $unreadCount
                ];
                
                if ($isOnline) {
                    $online[] = $userData;
                } else {
                    $offline[] = $userData;
                }
            }
            
            return response()->json([
                'success' => true,
                'online' => $online,
                'offline' => $offline,
                'total_online' => count($online),
                'total_offline' => count($offline)
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Get all users error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error loading users: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get conversation between current user and another user
     */
    public function getConversation($userId)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            
            $currentUserId = Auth::id();
            
            // Verify the other user exists
            $otherUser = User::find($userId);
            if (!$otherUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }
            
            // Get ONLY private messages between these two specific users
            $messages = PrivateMessage::with('sender')
                ->where(function($query) use ($currentUserId, $userId) {
                    $query->where('sender_id', $currentUserId)
                          ->where('receiver_id', $userId);
                })
                ->orWhere(function($query) use ($currentUserId, $userId) {
                    $query->where('sender_id', $userId)
                          ->where('receiver_id', $currentUserId);
                })
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function($message) {
                    return [
                        'id' => $message->id,
                        'sender_id' => $message->sender_id,
                        'receiver_id' => $message->receiver_id,
                        'message' => $message->message,
                        'time' => $message->created_at->format('h:i A'),
                        'date' => $message->created_at->format('Y-m-d'),
                        'is_read' => $message->is_read,
                        'sender' => [
                            'id' => $message->sender->id,
                            'name' => $message->sender->name
                        ]
                    ];
                });
            
            // Mark messages as read
            PrivateMessage::where('sender_id', $userId)
                ->where('receiver_id', $currentUserId)
                ->where('is_read', false)
                ->update(['is_read' => true]);
            
            return response()->json([
                'success' => true,
                'messages' => $messages,
                'count' => $messages->count(),
                'with_user' => [
                    'id' => $otherUser->id,
                    'name' => $otherUser->name
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Get conversation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error loading conversation: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Send a private message to another user
     */
    public function sendPrivateMessage(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            
            $request->validate([
                'receiver_id' => 'required|exists:users,id',
                'message' => 'required|string|max:2000'
            ]);
            
            $senderId = Auth::id();
            $receiverId = $request->receiver_id;
            
            // Don't allow sending to self
            if ($senderId == $receiverId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot send message to yourself'
                ], 400);
            }
            
            // Create private message in the private_messages table
            $message = PrivateMessage::create([
                'sender_id' => $senderId,
                'receiver_id' => $receiverId,
                'message' => trim($request->message),
                'is_read' => false
            ]);
            
            // Load sender relationship
            $message->load('sender');
            
            // Update sender's last seen in chat_room_users (use default room ID 1)
            ChatRoomUser::updateOrCreate(
                [
                    'user_id' => $senderId,
                    'chat_room_id' => 1 // Default room for online status
                ],
                ['last_seen_at' => now()]
            );
            
            // Broadcast to receiver's private channel
            broadcast(new PrivateMessageSent($message))->toOthers();
            
            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->id,
                    'sender_id' => $message->sender_id,
                    'receiver_id' => $message->receiver_id,
                    'message' => $message->message,
                    'time' => $message->created_at->format('h:i A'),
                    'date' => $message->created_at->format('Y-m-d'),
                    'is_read' => $message->is_read,
                    'sender' => [
                        'id' => $message->sender->id,
                        'name' => $message->sender->name
                    ]
                ]
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Send private message error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error sending message: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Mark messages as read
     */
    public function markAsRead(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            
            $request->validate([
                'sender_id' => 'required|exists:users,id',
            ]);
            
            $currentUserId = Auth::id();
            $senderId = $request->sender_id;
            
            // Mark all messages from sender to current user as read
            PrivateMessage::where('sender_id', $senderId)
                ->where('receiver_id', $currentUserId)
                ->where('is_read', false)
                ->update(['is_read' => true]);
            
            return response()->json([
                'success' => true,
                'message' => 'Messages marked as read'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get unread message count
     */
    public function getUnreadCount()
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            
            $currentUserId = Auth::id();
            
            $unreadCount = PrivateMessage::where('receiver_id', $currentUserId)
                ->where('is_read', false)
                ->count();
            
            return response()->json([
                'success' => true,
                'unread_count' => $unreadCount
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Search users
     */
    public function searchUsers(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            
            $request->validate([
                'query' => 'required|string|min:2'
            ]);
            
            $currentUserId = Auth::id();
            $searchQuery = $request->query('query');
            
            $users = User::where('id', '!=', $currentUserId)
                ->where(function($q) use ($searchQuery) {
                    $q->where('name', 'LIKE', "%{$searchQuery}%")
                      ->orWhere('email', 'LIKE', "%{$searchQuery}%");
                })
                ->limit(10)
                ->get();
            
            return response()->json([
                'success' => true,
                'users' => $users
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get user's online status
     */
    public function getUserStatus($userId)
    {
        try {
            $isOnline = ChatRoomUser::where('user_id', $userId)
                ->where('chat_room_id', 1)
                ->where('last_seen_at', '>=', now()->subMinutes(5))
                ->exists();
            
            return response()->json([
                'success' => true,
                'user_id' => $userId,
                'is_online' => $isOnline,
                'last_seen' => $isOnline ? 'Online' : 'Offline'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Create default chat rooms if none exist
     */
    private function createDefaultRooms()
    {
        try {
            if (ChatRoom::count() === 0) {
                $rooms = [
                    ['name' => 'General Chat', 'slug' => 'general-chat', 'description' => 'General discussion for everyone', 'is_active' => true],
                    ['name' => 'Tech Support', 'slug' => 'tech-support', 'description' => 'Get help with technical issues', 'is_active' => true],
                    ['name' => 'Announcements', 'slug' => 'announcements', 'description' => 'Important updates and announcements', 'is_active' => true],
                    ['name' => 'Random', 'slug' => 'random', 'description' => 'Off-topic discussions', 'is_active' => true],
                ];
                
                foreach ($rooms as $room) {
                    ChatRoom::create($room);
                }
            }
        } catch (\Exception $e) {
            \Log::error('Create default rooms error: ' . $e->getMessage());
        }
    }
}