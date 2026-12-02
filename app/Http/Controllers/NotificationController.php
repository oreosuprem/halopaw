<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = $user->appNotifications();
        if ($user->role === 'doctor') {
            $query->forDoctorAllowed();
        }
        $notifications = $query->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function markRead(AppNotification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->update(['is_read' => true]);

        if ($notification->link) {
            return redirect($notification->link);
        }

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead()
    {
        $query = AppNotification::where('user_id', Auth::id())->where('is_read', false);
        if (Auth::user()->role === 'doctor') {
            $query->forDoctorAllowed();
        }
        $query->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
