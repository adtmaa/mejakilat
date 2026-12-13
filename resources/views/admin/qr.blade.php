@extends('layouts.admin')

@section('title', 'QR Meja - MejaKilat')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">QR Code Meja</h4>
        <button onclick="window.print()" class="btn btn-dark">Cetak</button>
    </div>

    <p class="text-muted">
        Setiap QR mengarah ke <code>{{ url('/meja/nomor') }}</code>.
        Tempel di meja masing-masing.
    </p>

    <div class="row g-3">
        @foreach ($mejas as $meja)
            <div class="col-6 col-md-3">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <div class="fw-bold mb-2">Meja {{ $meja->nomor }}</div>
                        <div class="d-flex justify-content-center">
                            <div class="qr" data-url="{{ url('/meja/' . $meja->nomor) }}"></div>
                        </div>
                        <small class="text-muted d-block mt-2">Scan untuk pesan</small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        document.querySelectorAll('.qr').forEach(function (el) {
            new QRCode(el, { text: el.dataset.url, width: 140, height: 140 });
        });
    </script>
@endsection