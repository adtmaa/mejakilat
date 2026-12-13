@extends('layouts.admin')

@section('title', 'Kelola Menu - MejaKilat')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Kelola Menu</h4>
        <a href="{{ route('admin.menu.create') }}" class="btn btn-dark">+ Tambah Menu</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menus as $menu)
                        <tr>
                            <td class="fw-bold">{{ $menu->nama }}</td>
                            <td class="text-muted">{{ $menu->deskripsi }}</td>
                            <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                            <td>
                                @if ($menu->tersedia)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-secondary">Habis</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.menu.edit', $menu->id) }}"
                                       class="btn btn-sm btn-outline-dark">Edit</a>

                                    <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin hapus menu {{ $menu->nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada menu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection