@extends('layout.style')
@section('isi')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 mb-0">Halo, {{ auth()->user()->name }} (User)</h2>

            <form action="{{ url('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mb-4">
            @include('partials.notifikasi')
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h3 class="h5 mb-0">Kirim Laporan Kendala</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('laporan.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul</label>
                        <input type="text" id="judul" name="judul" class="form-control" value="{{ old('judul') }}"
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select id="kategori" name="kategori" class="form-select" required>
                            <option value="teknis" @selected(old('kategori') === 'teknis')>Teknis</option>
                            <option value="akun" @selected(old('kategori') === 'akun')>Akun</option>
                            <option value="pembayaran" @selected(old('kategori') === 'pembayaran')>Pembayaran</option>
                            <option value="lainnya" @selected(old('kategori') === 'lainnya')>Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim Laporan</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="h5 mb-0">Riwayat Laporan Saya</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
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
                                <td class="fw-semibold">{{ $item->judul }}</td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis text-capitalize">
                                        {{ $item->kategori }}
                                    </span>
                                </td>
                                <td>
                                    <span
                                        class="badge {{ match ($item->status) {'selesai' => 'bg-success-subtle text-success-emphasis','diproses' => 'bg-warning-subtle text-warning-emphasis',default => 'bg-secondary-subtle text-secondary-emphasis'} }} text-capitalize">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="text-body-secondary">{{ $item->tanggapan_admin ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-body-secondary py-4">Belum ada laporan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
