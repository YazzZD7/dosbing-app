<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // ✅ klik notif → mark as read → redirect
    public function open($id)
    {
        $notif = Notification::where('user_id', auth()->id())->findOrFail($id);

        // tandai sudah dibaca
        $notif->markAsRead();

        // redirect_url dari data JSON
        $redirectUrl = $notif->data['redirect_url'] ?? null;

        // kalau tidak ada redirect_url, coba url (versi lama)
        if (!$redirectUrl) {
            $redirectUrl = $notif->data['url'] ?? null;
        }

        return $redirectUrl ? redirect($redirectUrl) : back();
    }

    // ✅ tombol tandai semua sudah dibaca
    public function readAll()
    {
        auth()->user()->notifications()->unread()->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }
}
