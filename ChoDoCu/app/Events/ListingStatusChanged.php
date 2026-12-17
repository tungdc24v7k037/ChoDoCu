<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class ListingStatusChanged implements ShouldBroadcastNow
{
    use Dispatchable;

    public function __construct(
        public int $userId
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'App.Models.User.' . $this->userId
            )
        ];
    }

    public function broadcastAs(): string
    {
        return 'listing.status.changed';
    }

    public function broadcastWith(): array
    {
        return [];
    }
}