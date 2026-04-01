<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Display list of notifications
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');

        $query = Notification::where('user_id', auth()->id())
            ->with(['actor', 'notifiable'])
            ->latest();

        if ($type === 'mentions') {
            $query->mentions();
        } elseif ($type === 'assignments') {
            $query->assignments();
        }

        $notifications = $query->paginate(20);
        $unreadCount = Notification::where('user_id', auth()->id())->unread()->count();

        return view('notifications.index', compact('notifications', 'type', 'unreadCount'));
    }

    /**
     * Get unread count for AJAX
     */
    public function unreadCount()
    {
        $count = Notification::where('user_id', auth()->id())->unread()->count();
        return response()->json(['count' => $count]);
    }

    /**
     * Mark a notification as read
     */
    public function markAsRead(Notification $notification)
    {
        // Ensure user owns this notification
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        $notification->markAsRead();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        // Redirect to the notifiable item
        if ($notification->notifiable) {
            $notifiable = $notification->notifiable;
            if ($notifiable instanceof \App\Models\Content) {
                return redirect()->route('contents.show', $notifiable);
            } elseif ($notifiable instanceof \App\Models\Plan) {
                return redirect()->route('plans.show', $notifiable);
            }
        }

        return redirect()->route('notifications.index');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        Notification::where('user_id', auth()->id())
            ->unread()
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('notifications.index')
            ->with('success', 'All notifications marked as read');
    }
}
