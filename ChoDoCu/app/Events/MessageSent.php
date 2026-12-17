<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Message $message
    ) {}

    public function broadcastOn(): array
    {
        $conversation = $this->message->conversation;

        $receiverId =
            $conversation->buyer_id == $this->message->sender_id
                ? $conversation->seller_id
                : $conversation->buyer_id;

        return [
            new PrivateChannel(
                'chat.' . $conversation->id
            ),

            new PrivateChannel(
                'App.Models.User.' . $receiverId
            ),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        $message = $this->message;

        $message->loadMissing([
            'sender',
            'conversation.listing.primaryImage',
        ]);

        $conversation = $message->conversation;

        return [
            'id' => $message->id,

            'conversation_id' => $conversation->id,

            'sender_id' => $message->sender_id,

            'sender_name' => $message->sender?->name
                ?? 'Người dùng',

            'sender_avatar' => $message->sender?->avatar,

            'text' => $message->message,

            'time' => $message->created_at->format('H:i'),

            'is_read' => (bool) $message->is_read,

            'listing_title' => $conversation->listing?->title,

            'listing_image' => $conversation->listing
                ?->primaryImage?->image_path,

            'chat_url' => route(
                'chat.show',
                $conversation->id
            ),
        ];
    }
}