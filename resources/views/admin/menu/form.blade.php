@extends('layouts.admin')

@section('title', ($menu->exists ? 'Edit' : 'Tambah') . ' Menu - MejaKilat')

@section('content')
    <h4 class="mb-3">{{ $menu->exists ? 'Edit Menu' : 'Tambah Menu' }}</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ $menu->exists ? route('admin.menu.update', $menu->id) : route('admin.menu.store') }}"
                  method="POST">
                @csrf
                @if ($menu->exists)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label">Nama menu</label>
                    <input type="text" name="nama" value="{{ old('nama', $menu->nama) }}"
                           class="form-control @error('nama') is-invalid @enderror" required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi (opsional)</label>
                    <input type="text" name="deskripsi" value="{{ old('deskripsi', $menu->deskripsi) }}"
                           class="form-control @error('deskripsi') is-invalid @enderror">
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga', $menu->harga) }}"
                           class="form-control @error('harga') is-invalid @enderror" required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input type="hidden" name="tersedia" value="0">
                    <input type="checkbox" name="tersedia" value="1" id="tersedia" class="form-check-input"
                           {{ old('tersedia', $menu->exists ? $menu->tersedia : true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="tersedia">Tersedia (tampil di menu pelanggan)</label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark">Simpan</button>
                    <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection