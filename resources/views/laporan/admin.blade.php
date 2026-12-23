@extends('layout.style')
@section('isi')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 mb-0">Halo, {{ auth()->user()->name }} (Admin)</h2>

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

        <div class="mb-4">
            @include('partials.notifikasi')
        </div>

        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="h5 mb-0">Daftar Laporan Masuk</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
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
                                <td class="text-nowrap">{{ $item->users->name }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $item->judul }}</div>
                                    <small class="text-body-secondary">{{ $item->deskripsi }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis text-capitalize">
                                        {{ $item->kategori }}
                                    </span>
                                </td>
                                <td>
                                    <form action="{{ route('laporan.update', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm mb-2">
                                            <option value="menunggu" @selected($item->status === 'menunggu')>Menunggu</option>
                                            <option value="diproses" @selected($item->status === 'diproses')>Diproses</option>
                                            <option value="selesai" @selected($item->status === 'selesai')>Selesai</option>
                                        </select>
                                        <textarea name="tanggapan_admin" class="form-control form-control-sm mb-2" rows="2"
                                            placeholder="Tulis tanggapan...">{{ $item->tanggapan_admin }}</textarea>
                                        <button type="submit" class="btn btn-primary btn-sm w-100">Simpan & Kirim
                                            Notif</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-body-secondary py-4">Belum ada laporan masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
