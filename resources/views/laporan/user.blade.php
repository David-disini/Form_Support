@extends('layout.style')
@section('isi')
    <h2>Halo, {{ auth()->user()->name }} (User)</h2>

    <form action="{{ url('logout') }}" method="POST" style="margin-bottom: 16px;">
        @csrf
        <button type="submit">Logout</button>
    </form>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <p style="color: red;">{{ $errors->first() }}</p>
    @endif

    @include('partials.notifikasi')

    <h3>Kirim Laporan Kendala</h3>
    <form action="{{ route('laporan.store') }}" method="POST">
        @csrf
        <div>
            <label>Judul</label><br>
            <input type="text" name="judul" value="{{ old('judul') }}" required>
        </div>
        <div style="margin-top: 8px;">
            <label>Kategori</label><br>
            <select name="kategori" required>
                <option value="teknis">Teknis</option>
                <option value="akun">Akun</option>
                <option value="pembayaran">Pembayaran</option>
                <option value="lainnya">Lainnya</option>
            </select>
        </div>
        <div style="margin-top: 8px;">
            <label>Deskripsi</label><br>
            <textarea name="deskripsi" rows="3" required>{{ old('deskripsi') }}</textarea>
        </div>
        <button type="submit" style="margin-top: 8px;">Kirim Laporan</button>
    </form>

    <h3 style="margin-top: 24px;">Riwayat Laporan Saya</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Tanggapan Admin</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan as $item)
                <tr>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->tanggapan_admin ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada laporan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
