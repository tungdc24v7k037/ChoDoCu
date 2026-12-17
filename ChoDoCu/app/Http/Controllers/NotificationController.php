<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $notifications = $user->notifications()
            ->latest()
            ->limit(30)
            ->get();

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),

            'notifications' => $notifications->map(function ($item) {
                return [
                    'id' => $item->id,
                    'data' => $item->data,
                    'is_read' => $item->read_at !== null,
                    'time' => $item->created_at
                        ->locale('vi')
                        ->diffForHumans(),
                ];
            })->values(),
        ]);
    }

    public function markAsRead(Request $request, string $id)
    {
        $notification = $request->user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return response()->json([
            'success' => true,
        ]);
    }

    public function markAllAsRead(Request $request)
    {
        $request->user()
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);

        return response()->json([
            'success' => true,
        ]);
    }
}