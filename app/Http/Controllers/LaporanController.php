<?php

namespace App\Http\Controllers;

use App\Models\LaporanKendala;
use App\Models\Users;
use App\Notifications\LaporanBaru;
use App\Notifications\StatusLaporanDiperbarui;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class LaporanController extends Controller
{
    public function indexUser()
    {
        $laporan = LaporanKendala::where('user_id', Auth::id())->latest()->get();
        return view('laporan.user', compact('laporan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'     => ['required', 'string', 'max:150'],
            'kategori'  => ['required', 'in:teknis,akun,pembayaran,lainnya'],
            'deskripsi' => ['required', 'string'],
        ]);

        $laporan = LaporanKendala::create([
            'user_id'   => Auth::id(),
            'judul'     => $validated['judul'],
            'kategori'  => $validated['kategori'],
            'deskripsi' => $validated['deskripsi'],
            'status'    => 'menunggu',
        ]);

        $admin = Users::where('role', 'admin')->get();
        Notification::send($admin, new LaporanBaru($laporan, Auth::user()->name));
        return back()->with('success', 'Laporan kendala berhasil dikirim.');
    }

    public function indexAdmin()
    {
        abort_unless(Auth::user()->role === 'admin', 403);
        $laporan = LaporanKendala::with('users')
            ->latest()
            ->get();

        return view('laporan.admin', compact('laporan'));
    }

    public function updateStatus(Request $request, LaporanKendala $laporan)
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $validated = $request->validate([
            'status'          => ['required', 'in:menunggu,diproses,selesai'],
            'tanggapan_admin' => ['nullable', 'string'],
        ]);

        $laporan->update($validated);

        $laporan->users->notify(new StatusLaporanDiperbarui($laporan));

        return back()->with('success', 'Status diperbarui & notifikasi terkirim ke user.');
    }

    public function readNotification(string $id)
    {
        /** @var \App\Models\Users $user */
        $user = Auth::user();

        $notification = $user->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        return back();
    }

    public function readAllNotifications()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return back();
    }
}
