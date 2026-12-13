@extends('layouts.app')

@section('title', 'Bayar Pesanan - MejaKilat')

@section('content')
    <h4 class="mb-3">Bayar Pesanan #{{ $pesanan->id }}</h4>

    <div class="card shadow-sm mb-3">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesanan->items as $item)
                        <tr>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td class="text-end">Rp {{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2" class="text-end">Total Bayar</th>
                        <th class="text-end text-danger">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="alert alert-info">
        Ini pembayaran simulasi untuk demo, tidak ada uang sungguhan.
    </div>

    <div class="d-flex gap-2">
        <form action="{{ route('pesanan.prosesBayar', $pesanan->id) }}" method="POST">
            @csrf
            <input type="hidden" name="hasil" value="berhasil">
            <button type="submit" class="btn btn-danger">Bayar Sekarang</button>
        </form>

        <form action="{{ route('pesanan.prosesBayar', $pesanan->id) }}" method="POST">
            @csrf
            <input type="hidden" name="hasil" value="gagal">
            <button type="submit" class="btn btn-outline-secondary">Simulasi Gagal</button>
        </form>
    </div>
@endsection