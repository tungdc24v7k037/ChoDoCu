<?php

namespace App\Notifications;

use App\Models\Listing;
use Illuminate\Notifications\Notification;

class ListingStatusNotification extends Notification
{
    public function __construct(
        public Listing $listing,
        public string $status,
        public ?string $reason = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $titles = [
            'published' => 'Tin đăng đã được duyệt',
            'rejected' => 'Tin đăng bị từ chối',
            'hidden' => 'Tin đăng đã bị ẩn',
            'pending' => 'Tin đăng đang chờ duyệt',
        ];

        $name = $this->listing->title;

        $messages = [
            'published' => "Tin đăng \"$name\" đã được phê duyệt.",
            'rejected' => "Tin đăng \"$name\" đã bị từ chối.",
            'hidden' => "Tin đăng \"$name\" đã bị ẩn.",
            'pending' => "Tin đăng \"$name\" đang chờ kiểm duyệt.",
        ];

        return [
            'listing_id' => $this->listing->id,
            'listing_title' => $name,
            'status' => $this->status,
            'title' => $titles[$this->status],
            'message' => $messages[$this->status],
            'reason' => $this->reason,
        ];
    }
}