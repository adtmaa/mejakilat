<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    // Tampilkan isi keranjang
    public function index()
    {
        if (! session('meja_id')) {
            return redirect()->route('beranda');
        }

        $keranjang = session('keranjang', []);

        $items = Menu::whereIn('id', array_keys($keranjang))
            ->get()
            ->map(function ($menu) use ($keranjang) {
                $jumlah = $keranjang[$menu->id];

                return [
                    'menu'     => $menu,
                    'jumlah'   => $jumlah,
                    'subtotal' => $menu->harga * $jumlah,
                ];
            });

        $total = $items->sum('subtotal');

        return view('pelanggan.keranjang', compact('items', 'total'));
    }

    // Masukkan menu ke keranjang
    public function tambah(Request $request, Menu $menu)
    {
        if (! session('meja_id')) {
            return redirect()->route('beranda');
        }

        $request->validate([
            'jumlah' => 'required|integer|min:1|max:20',
        ]);

        if (! $menu->tersedia) {
            return back()->with('gagal', 'Menu ini sedang tidak tersedia.');
        }

        $keranjang = session('keranjang', []);
        $keranjang[$menu->id] = ($keranjang[$menu->id] ?? 0) + (int) $request->jumlah;
        session(['keranjang' => $keranjang]);

        return back()->with('sukses', $menu->nama . ' dimasukkan ke keranjang.');
    }

    // Ubah jumlah menu di keranjang
    public function ubah(Request $request, Menu $menu)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1|max:20',
        ]);

        $keranjang = session('keranjang', []);

        if (isset($keranjang[$menu->id])) {
            $keranjang[$menu->id] = (int) $request->jumlah;
            session(['keranjang' => $keranjang]);
        }

        return back()->with('sukses', 'Jumlah diperbarui.');
    }

    // Hapus menu dari keranjang
    public function hapus(Menu $menu)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$menu->id]);
        session(['keranjang' => $keranjang]);

        return back()->with('sukses', $menu->nama . ' dihapus dari keranjang.');
    }
}