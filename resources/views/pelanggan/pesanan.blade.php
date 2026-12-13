@extends('layouts.app')

@section('title', 'Pesanan Saya - MejaKilat')

@section('content')
    <h4 class="mb-3">Pesanan Meja {{ session('meja_nomor') }}</h4>

    @forelse ($pesanans as $pesanan)
        <div class="card shadow-sm mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold">Pesanan #{{ $pesanan->id }}</div>
                    <small class="text-muted">
                        {{ $pesanan->items->sum('jumlah') }} item &middot;
                        Rp {{ number_format($pesanan->total, 0, ',', '.') }}
                    </small>
                </div>
                <div class="text-end">
                    <span class="badge bg-danger mb-2">{{ $pesanan->label_status }}</span><br>
                    @if ($pesanan->status === 'menunggu_pembayaran')
                        <a href="{{ route('pesanan.bayar', $pesanan->id) }}" class="btn btn-sm btn-danger">Bayar</a>
                    @else
                        <a href="{{ route('pesanan.status', $pesanan->id) }}" class="btn btn-sm btn-outline-danger">Lihat Status</a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="card shadow-sm">
            <div class="card-body text-center text-muted">Belum ada pesanan.</div>
        </div>
    @endforelse

    <a href="{{ route('menu', session('meja_nomor')) }}" class="btn btn-outline-danger">&larr; Kembali ke Menu</a>
@endsection