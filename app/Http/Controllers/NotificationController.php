<?php

namespace App\Http\Controllers;

use App\Models\CrmNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = CrmNotification::where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(CrmNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === auth()->id(), 403);
        $notification->update(['read' => true]);

        return back();
    }

    public function markAllAsRead(): RedirectResponse
    {
        CrmNotification::where('user_id', auth()->id())->update(['read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
