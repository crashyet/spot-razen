<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    /** Menampilkan halaman daftar notifikasi internal pengguna (AK-04). */
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = $user->notifications();

        if ($request->query('status') === 'unread') {
            $query->whereNull('read_at');
        }

        $notifications = $query->paginate(20)->withQueryString();
        $unreadCount = $user->unreadNotifications()->count();

        return view('notifikasi.index', compact('notifications', 'unreadCount'));
    }

    /** Menandai satu notifikasi telah dibaca. */
    public function markAsRead(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $notification = $user->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->markAsRead();
        }

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success']);
        }

        return back()->with('status', 'Notifikasi telah ditandai dibaca.');
    }

    /** Menandai seluruh notifikasi pengguna telah dibaca. */
    public function markAllAsRead(Request $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $user->unreadNotifications->markAsRead();

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success']);
        }

        return back()->with('status', 'Semua notifikasi berhasil ditandai dibaca.');
    }

    /** Membuka notifikasi, menandai sebagai dibaca, dan mengarahkan ke target tautan. */
    public function open(Request $request, string $id): RedirectResponse
    {
        $user = $request->user();
        $notification = $user->notifications()->where('id', $id)->first();

        if (! $notification) {
            return redirect()->route('notifikasi.index');
        }

        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        $tautan = $notification->data['tautan'] ?? null;

        if ($tautan && (str_starts_with($tautan, '/') || filter_var($tautan, FILTER_VALIDATE_URL))) {
            return redirect($tautan);
        }

        return redirect()->route('notifikasi.index');
    }
}
