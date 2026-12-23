@php
    $semuaNotif = auth()->user()->notifications;
    $jumlahBelumDibaca = $semuaNotif->whereNull('read_at')->count();
@endphp

<div style="border: 1px solid #ccc; padding: 12px; margin-bottom: 16px;">
    <h3>Notifikasi ({{ $jumlahBelumDibaca }} belum dibaca)</h3>

    @if ($jumlahBelumDibaca > 0)
        <form action="{{ route('notif.readAll') }}" method="POST" style="margin-bottom: 8px;">
            @csrf
            <button type="submit">Tandai semua sudah dibaca</button>
        </form>
    @endif

    @forelse ($semuaNotif as $notif)
        <div
            style="padding: 8px; margin-bottom: 6px; border: 1px solid #ddd; background: {{ is_null($notif->read_at) ? '#eef6ff' : '#fff' }};">
            <strong>{{ $notif->data['judul'] ?? 'Notifikasi' }}</strong><br>
            <span>{{ $notif->data['pesan'] ?? '-' }}</span><br>
            <small>
                Status: {{ $notif->data['status'] ?? '-' }} |
                {{ $notif->created_at?->diffForHumans() }}
                @if (is_null($notif->read_at))
                    <strong>(Baru)</strong>
                @endif
            </small>

            @if (is_null($notif->read_at))
                <form action="{{ route('notif.read', $notif->id) }}" method="POST" style="margin-top: 4px;">
                    @csrf
                    <button type="submit">Tandai dibaca</button>
                </form>
            @endif
        </div>
    @empty
        <p>Belum ada notifikasi.</p>
    @endforelse
</div>
