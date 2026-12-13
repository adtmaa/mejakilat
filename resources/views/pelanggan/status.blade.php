@extends('layouts.app')

@section('title', 'Status Pesanan - MejaKilat')

@php
    $pesan = [
        'menunggu_pembayaran' => 'Pesanan belum dibayar.',
        'dibayar'             => 'Pembayaran berhasil. Pesanan sudah masuk ke dapur.',
        'diproses'            => 'Pesanan kamu sedang dibuat oleh dapur.',
        'siap'                => 'Pesanan sudah siap dan segera diantar ke meja kamu.',
        'diantar'             => 'Pesanan sudah diantar ke meja. Selamat menikmati!',
    ];

    $persen = $langkah === false ? 0 : (($langkah + 1) / count($urutan)) * 100;
@endphp

@section('content')
    <h4 class="mb-1">Pesanan #{{ $pesanan->id }}</h4>
    <p class="text-muted">Meja {{ $pesanan->meja->nomor }}</p>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold">Status</span>
                <span class="badge bg-danger fs-6">{{ $pesanan->label_status }}</span>
            </div>

            <div class="progress mb-3" style="height: 12px;">
                <div class="progress-bar bg-danger" style="width: {{ $persen }}%"></div>
            </div>

            <p class="mb-0">{{ $pesan[$pesanan->status] ?? '' }}</p>

            @if ($pesanan->status === 'menunggu_pembayaran')
                <a href="{{ route('pesanan.bayar', $pesanan->id) }}" class="btn btn-danger mt-3">Bayar Sekarang</a>
            @elseif ($pesanan->status !== 'diantar')
                <small class="text-muted d-block mt-3">Halaman ini diperbarui otomatis setiap 10 detik.</small>
            @endif
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-header bg-white fw-bold">Isi pesanan</div>
        <ul class="list-group list-group-flush">
            @foreach ($pesanan->items as $item)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $item->jumlah }} x {{ $item->nama }}</span>
                    <span>Rp {{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}</span>
                </li>
            @endforeach
            <li class="list-group-item d-flex justify-content-between fw-bold">
                <span>Total</span>
                <span class="text-danger">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</span>
            </li>
        </ul>
    </div>

    <a href="{{ route('menu', $pesanan->meja->nomor) }}" class="btn btn-outline-danger">&larr; Kembali ke Menu</a>

    @if (! in_array($pesanan->status, ['menunggu_pembayaran', 'diantar']))
        <script>
            setTimeout(function () { location.reload(); }, 10000);
        </script>
    @endif
@endsection