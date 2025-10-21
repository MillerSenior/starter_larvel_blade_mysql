<?php

namespace App\Services;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class MessageService
{
    /**
     * Get messages between two users.
     */
    public function getConversation(int $user1Id, int $user2Id): Collection
    {
        return Message::where(function ($query) use ($user1Id, $user2Id) {
            $query->where('sender_id', $user1Id)
                  ->where('receiver_id', $user2Id);
        })->orWhere(function ($query) use ($user1Id, $user2Id) {
            $query->where('sender_id', $user2Id)
                  ->where('receiver_id', $user1Id);
        })->with(['sender', 'receiver'])
          ->orderBy('created_at', 'asc')
          ->get();
    }

    /**
     * Get all conversations for a user with the latest message.
     */
    public function getUserConversations(int $userId): Collection
    {
        $messages = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Group by conversation partner
        $conversations = $messages->groupBy(function ($message) use ($userId) {
            return $message->sender_id === $userId 
                ? $message->receiver_id 
                : $message->sender_id;
        })->map(function ($messages) {
            return $messages->first(); // Get the latest message
        });

        return $conversations->values();
    }

    /**
     * Send a message.
     */
    public function sendMessage(int $senderId, int $receiverId, string $content): Message
    {
        return Message::create([
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'content' => $content,
            'is_read' => false,
        ]);
    }

    /**
     * Mark messages as read.
     */
    public function markConversationAsRead(int $receiverId, int $senderId): void
    {
        Message::where('receiver_id', $receiverId)
            ->where('sender_id', $senderId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    /**
     * Get unread message count for a user.
     */
    public function getUnreadCount(int $userId): int
    {
        return Message::where('receiver_id', $userId)
            ->where('is_read', false)
            ->count();
    }
}

