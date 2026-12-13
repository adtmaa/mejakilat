@extends('layouts.app')

@section('title', 'Pilih Meja - MejaKilat')

@section('content')
    <h4 class="mb-1">Selamat datang di MejaKilat</h4>
    <p class="text-muted">Simulasi scan QR code: pilih nomor meja kamu.</p>

    <div class="row g-3">
        @foreach ($mejas as $meja)
            <div class="col-4 col-md-2">
                <a href="{{ route('menu', $meja->nomor) }}" class="btn btn-outline-danger w-100 py-3 fs-5">
                    {{ $meja->nomor }}
                </a>
            </div>
        @endforeach
    </div>
@endsection