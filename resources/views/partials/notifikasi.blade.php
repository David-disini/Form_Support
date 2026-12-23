@php
    $semuaNotif = auth()->user()->notifications;
    $jumlahBelumDibaca = $semuaNotif->whereNull('read_at')->count();
@endphp

<div class="card shadow-sm">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h3 class="h5 mb-0 d-flex align-items-center gap-2">
            Notifikasi
            <span
                class="badge rounded-pill {{ $jumlahBelumDibaca > 0 ? 'bg-primary' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                {{ $jumlahBelumDibaca }} belum dibaca
            </span>
        </h3>

        @if ($jumlahBelumDibaca > 0)
            <form action="{{ route('notif.readAll') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-primary btn-sm">Tandai semua sudah dibaca</button>
            </form>
        @endif
    </div>

    <div class="list-group list-group-flush">
        @forelse ($semuaNotif as $notif)
            <div class="list-group-item {{ is_null($notif->read_at) ? 'bg-primary-subtle' : '' }}">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                    <div>
                        <div class="fw-semibold">
                            {{ $notif->data['judul'] ?? 'Notifikasi' }}
                            @if (is_null($notif->read_at))
                                <span class="badge bg-primary ms-1">Baru</span>
                            @endif
                        </div>
                        <div class="small mb-1">{{ $notif->data['pesan'] ?? '-' }}</div>
                        <small class="text-body-secondary">
                            Status: <span class="text-capitalize">{{ $notif->data['status'] ?? '-' }}</span> |
                            {{ $notif->created_at?->diffForHumans() }}
                        </small>
                    </div>

                    @if (is_null($notif->read_at))
                        <form action="{{ route('notif.read', $notif->id) }}" method="POST" class="flex-shrink-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm">Tandai dibaca</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="list-group-item text-center text-body-secondary py-4">Belum ada notifikasi.</div>
        @endforelse
    </div>
</div>
