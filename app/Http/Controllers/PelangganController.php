<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Menu;

class PelangganController extends Controller
{
    // Simulasi "Scan QR": pilih nomor meja
    public function beranda()
    {
        $mejas = Meja::orderBy('nomor')->get();

        return view('pelanggan.beranda', compact('mejas'));
    }

    // Tampilkan menu sesuai nomor meja
    public function menu($nomor)
    {
        $meja = Meja::where('nomor', $nomor)->firstOrFail();

        // Simpan meja di session supaya diingat di halaman berikutnya
        session([
            'meja_id'    => $meja->id,
            'meja_nomor' => $meja->nomor,
        ]);

        $menus = Menu::where('tersedia', true)->orderBy('nama')->get();

        return view('pelanggan.menu', compact('meja', 'menus'));
    }
}