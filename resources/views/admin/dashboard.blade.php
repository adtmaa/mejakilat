@extends('layouts.admin')

@section('title', 'Dashboard - MejaKilat')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Daftar Pesanan</h4>
        <a href="{{ route('admin.dashboard', ['tampil' => $tampil]) }}" class="btn btn-sm btn-outline-secondary">Refresh</a>
    </div>

    <ul class="nav nav-pills mb-3">
        <li class="nav-item">
            <a class="nav-link {{ $tampil === 'aktif' ? 'active' : '' }}"
               href="{{ route('admin.dashboard', ['tampil' => 'aktif']) }}">
                Aktif <span class="badge bg-light text-dark">{{ $jumlah['aktif'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tampil === 'selesai' ? 'active' : '' }}"
               href="{{ route('admin.dashboard', ['tampil' => 'selesai']) }}">
                Selesai <span class="badge bg-light text-dark">{{ $jumlah['selesai'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tampil === 'semua' ? 'active' : '' }}"
               href="{{ route('admin.dashboard', ['tampil' => 'semua']) }}">Semua</a>
        </li>
    </ul>

    @forelse ($pesanans as $pesanan)
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <span class="fw-bold">Pesanan #{{ $pesanan->id }}</span>
                    <span class="badge bg-dark ms-2">Meja {{ $pesanan->meja->nomor }}</span>
                </div>
                <small class="text-muted">{{ $pesanan->created_at->format('d M Y, H:i') }}</small>
            </div>

            <div class="card-body">
                <ul class="list-unstyled mb-3">
                    @foreach ($pesanan->items as $item)
                        <li>{{ $item->jumlah }} x {{ $item->nama }}</li>
                    @endforeach
                </ul>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <span class="fw-bold text-danger">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</span>
                        <span class="badge bg-secondary ms-2">{{ $pesanan->label_status }}</span>
                    </div>

                    <form action="{{ route('admin.pesanan.status', $pesanan->id) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <select name="status" class="form-select form-select-sm">
                            @foreach ($pilihanStatus as $kode => $label)
                                <option value="{{ $kode }}" {{ $pesanan->status === $kode ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-sm btn-dark">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="card shadow-sm">
            <div class="card-body text-center text-muted">Belum ada pesanan di tab ini.</div>
        </div>
    @endforelse
@endsection