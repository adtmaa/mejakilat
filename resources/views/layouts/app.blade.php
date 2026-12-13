<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MejaKilat')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-danger mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('beranda') }}">MejaKilat</a>

        @if (session('meja_nomor'))
            <div class="d-flex align-items-center gap-3">
                                <span class="navbar-text text-white">Meja {{ session('meja_nomor') }}</span>
                <a href="{{ route('pesanan.daftar') }}" class="btn btn-outline-light btn-sm">Pesanan Saya</a>
                <a href="{{ route('keranjang') }}" class="btn btn-light btn-sm">
                    Keranjang
                    <span class="badge bg-danger">{{ collect(session('keranjang', []))->sum() }}</span>
                </a>
            </div>
        @endif
    </div>
</nav>

<div class="container pb-5">
    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    @if (session('gagal'))
        <div class="alert alert-danger">{{ session('gagal') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')
</div>

</body>
</html>