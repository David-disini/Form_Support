@extends('layout.style')
@section('isi')
    <h2>Halo, {{ auth()->user()->name }} (Admin)</h2>

    <form action="{{ url('logout') }}" method="POST" style="margin-bottom: 16px;">
        @csrf
        <button type="submit">Logout</button>
    </form>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @include('partials.notifikasi')

    <h3>Daftar Laporan Masuk</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Pelapor</th>
                <th>Judul & Deskripsi</th>
                <th>Kategori</th>
                <th>Status & Tanggapan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan as $item)
                <tr>
                    <td>{{ $item->users->name }}</td>
                    <td>
                        <strong>{{ $item->judul }}</strong><br>
                        <small>{{ $item->deskripsi }}</small>
                    </td>
                    <td>{{ $item->kategori }}</td>
                    <td>
                        <form action="{{ route('laporan.update', $item) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <select name="status">
                                <option value="menunggu" @selected($item->status === 'menunggu')>Menunggu</option>
                                <option value="diproses" @selected($item->status === 'diproses')>Diproses</option>
                                <option value="selesai" @selected($item->status === 'selesai')>Selesai</option>
                            </select><br>
                            <textarea name="tanggapan_admin" rows="2" placeholder="Tulis tanggapan...">{{ $item->tanggapan_admin }}</textarea><br>
                            <button type="submit">Simpan & Kirim Notif</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada laporan masuk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
