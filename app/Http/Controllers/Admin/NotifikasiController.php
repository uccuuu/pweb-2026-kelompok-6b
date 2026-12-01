<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $notifications = $user->notifications()
            ->latest()
            ->paginate(10);

        $unreadCount = $user->unreadNotifications()->count();

        return view('admin.notifikasi', compact('notifications', 'unreadCount'));
    }

    public function markAsRead(string $notificationId): RedirectResponse
    {
        $notification = auth()->user()
            ->notifications()
            ->whereKey($notificationId)
            ->firstOrFail();

        if ($notification->read_at === null) {
            $notification->markAsRead();
        }

        return redirect()
            ->back()
            ->with('success', 'Notifikasi ditandai telah dibaca.');
    }

    public function markAllAsRead(): RedirectResponse
    {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return redirect()
            ->back()
            ->with('success', 'Semua notifikasi ditandai telah dibaca.');
    }
}
