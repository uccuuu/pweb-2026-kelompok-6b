<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    /**
     * Menampilkan seluruh notifikasi milik Staf yang sedang login.
     */
    public function index(): View
    {
        $user = auth()->user();

        $notifications = $user->notifications()
            ->latest()
            ->paginate(10);

        $unreadCount = $user->unreadNotifications()->count();

        return view('staf.notifikasi', compact('notifications', 'unreadCount'));
    }

    /**
     * Menandai satu notifikasi milik Staf yang sedang login sebagai telah dibaca.
     */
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

    /**
     * Menandai seluruh notifikasi milik Staf yang sedang login sebagai telah dibaca.
     */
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
