<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Display listing of notifications for authenticated user.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $notifications = $user->appNotifications()
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Mark a single notification as read and redirect to its destination.
     */
    public function markAsRead(AppNotification $notification): RedirectResponse
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->markAsRead();

        if ($notification->url) {
            return redirect($notification->url);
        }

        return back();
    }

    /**
     * Mark all unread notifications of the user as read.
     */
    public function markAllRead(): RedirectResponse
    {
        Auth::user()->appNotifications()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back()->with('success', 'Semua notifikasi berhasil ditandai telah dibaca.');
    }

    /**
     * Delete a single notification.
     */
    public function destroy(AppNotification $notification): RedirectResponse
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }

    /**
     * Dispatch a test notification across Email, WhatsApp, and in-app database.
     */
    public function testDispatch(Request $request): RedirectResponse
    {
        $user = Auth::user();

        AppNotification::send(
            user: $user,
            title: 'Uji Coba Notifikasi Multi-Channel',
            message: 'Halo '.$user->name.'! Ini adalah pesan pengujian notifikasi terpadu (In-App, Email, dan WhatsApp Gateway) dari sistem SIM-UKM Universitas Siliwangi.',
            type: 'system_test',
            url: route('notifications.index'),
            channels: ['database', 'mail', 'whatsapp']
        );

        return back()->with('success', 'Notifikasi uji coba berhasil dikirimkan ke Email ('.$user->email.') dan WhatsApp ('.($user->phone ?: 'Belum diisi').')!');
    }
}
