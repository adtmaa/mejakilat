@extends('layouts.app')

@section('title', 'Keranjang - MejaKilat')

@section('content')
    <h4 class="mb-3">Keranjang Meja {{ session('meja_nomor') }}</h4>

    @if ($items->isEmpty())
        <div class="card shadow-sm">
            <div class="card-body text-center text-muted">
                Keranjang masih kosong.
            </div>
        </div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Menu</th>
                            <th>Harga</th>
                            <th style="width: 200px;">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item['menu']->nama }}</td>
                                <td>Rp {{ number_format($item['menu']->harga, 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('keranjang.ubah', $item['menu']->id) }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        <input type="number" name="jumlah" value="{{ $item['jumlah'] }}"
                                               min="1" max="20" class="form-control form-control-sm" style="max-width: 80px;">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Ubah</button>
                                    </form>
                                </td>
                                <td class="text-end">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                <td class="text-end">
                                    <form action="{{ route('keranjang.hapus', $item['menu']->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th class="text-end">Rp {{ number_format($total, 0, ',', '.') }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @endif

    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('menu', session('meja_nomor')) }}" class="btn btn-outline-danger">
            &larr; Tambah Menu Lagi
        </a>

        @if (! $items->isEmpty())
                        <form action="{{ route('pesanan.kirim') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger">Kirim Pesanan</button>
            </form>
        @endif
    </div>
@endsection