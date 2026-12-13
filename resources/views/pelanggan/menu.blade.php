@extends('layouts.app')

@section('title', 'Menu - Meja ' . $meja->nomor)

@section('content')
    <h4 class="mb-3">Menu untuk Meja {{ $meja->nomor }}</h4>

    <div class="row g-3">
        @forelse ($menus as $menu)
            <div class="col-12 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-1">{{ $menu->nama }}</h5>
                        <p class="card-text text-muted mb-2">{{ $menu->deskripsi }}</p>
                        <div class="fw-bold text-danger mb-3">
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </div>

                        <form action="{{ route('keranjang.tambah', $menu->id) }}" method="POST" class="d-flex gap-2">
                            @csrf
                            <input type="number" name="jumlah" value="1" min="1" max="20"
                                   class="form-control" style="max-width: 90px;">
                            <button type="submit" class="btn btn-danger">+ Keranjang</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada menu yang tersedia.</p>
        @endforelse
    </div>

    <div class="mt-4">
        <a href="{{ route('keranjang') }}" class="btn btn-outline-danger">Lihat Keranjang</a>
    </div>
@endsection