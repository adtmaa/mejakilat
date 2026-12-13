<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    // Pastikan pesanan ini milik pelanggan yang sedang membuka web
    private function cekPemilik(Pesanan $pesanan): void
    {
        abort_unless(in_array($pesanan->id, session('pesanan_ids', [])), 403);
    }

    // Kirim pesanan: keranjang jadi pesanan di database
    public function kirim()
    {
        $mejaId = session('meja_id');
        $keranjang = session('keranjang', []);

        if (! $mejaId) {
            return redirect()->route('beranda');
        }

        if (empty($keranjang)) {
            return redirect()->route('keranjang')->with('gagal', 'Keranjang masih kosong.');
        }

        $menus = Menu::whereIn('id', array_keys($keranjang))
            ->where('tersedia', true)
            ->get();

        if ($menus->isEmpty()) {
            session()->forget('keranjang');

            return redirect()->route('menu', session('meja_nomor'))
                ->with('gagal', 'Menu di keranjang sudah tidak tersedia.');
        }

        $pesanan = DB::transaction(function () use ($mejaId, $menus, $keranjang) {
            $pesanan = Pesanan::create([
                'meja_id' => $mejaId,
                'total'   => 0,
                'status'  => 'menunggu_pembayaran',
            ]);

            $total = 0;

            foreach ($menus as $menu) {
                $jumlah = $keranjang[$menu->id];

                $pesanan->items()->create([
                    'menu_id' => $menu->id,
                    'nama'    => $menu->nama,
                    'harga'   => $menu->harga,
                    'jumlah'  => $jumlah,
                ]);

                $total += $menu->harga * $jumlah;
            }

            $pesanan->update(['total' => $total]);

            return $pesanan;
        });

        // Kosongkan keranjang, ingat pesanan ini di session
        session()->forget('keranjang');
        $ids = session('pesanan_ids', []);
        $ids[] = $pesanan->id;
        session(['pesanan_ids' => $ids]);

        return redirect()->route('pesanan.bayar', $pesanan->id);
    }

    // Daftar pesanan milik meja ini
    public function daftar()
    {
        if (! session('meja_id')) {
            return redirect()->route('beranda');
        }

        $pesanans = Pesanan::with('items')
            ->whereIn('id', session('pesanan_ids', []))
            ->where('meja_id', session('meja_id'))
            ->latest()
            ->get();

        return view('pelanggan.pesanan', compact('pesanans'));
    }

    // Halaman bayar
    public function bayar(Pesanan $pesanan)
    {
        $this->cekPemilik($pesanan);

        if ($pesanan->status !== 'menunggu_pembayaran') {
            return redirect()->route('pesanan.status', $pesanan->id);
        }

        $pesanan->load('items');

        return view('pelanggan.bayar', compact('pesanan'));
    }

    // Proses bayar (simulasi)
    public function prosesBayar(Request $request, Pesanan $pesanan)
    {
        $this->cekPemilik($pesanan);

        if ($pesanan->status !== 'menunggu_pembayaran') {
            return redirect()->route('pesanan.status', $pesanan->id);
        }

        $request->validate([
            'hasil' => 'required|in:berhasil,gagal',
        ]);

        // Bayar berhasil? Tidak -> ulangi bayar
        if ($request->hasil === 'gagal') {
            return redirect()->route('pesanan.bayar', $pesanan->id)
                ->with('gagal', 'Pembayaran gagal. Silakan coba bayar lagi.');
        }

        // Bayar berhasil? Ya -> pesanan masuk ke dapur
        $pesanan->update(['status' => 'dibayar']);

        return redirect()->route('pesanan.status', $pesanan->id)
            ->with('sukses', 'Pembayaran berhasil! Pesanan masuk ke dapur.');
    }

    // Lihat status pesanan
    public function status(Pesanan $pesanan)
    {
        $this->cekPemilik($pesanan);

        $pesanan->load('items', 'meja');

        $urutan = array_keys(Pesanan::STATUS);
        $langkah = array_search($pesanan->status, $urutan);

        return view('pelanggan.status', compact('pesanan', 'urutan', 'langkah'));
    }
}