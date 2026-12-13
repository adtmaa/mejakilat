<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class AdminPesananController extends Controller
{
    // Tampilkan daftar pesanan
    public function index(Request $request)
    {
        $tampil = $request->query('tampil', 'aktif');

        $query = Pesanan::with('items', 'meja')
            ->where('status', '!=', 'menunggu_pembayaran');

        if ($tampil === 'aktif') {
            $query->whereIn('status', ['dibayar', 'diproses', 'siap']);
        } elseif ($tampil === 'selesai') {
            $query->where('status', 'diantar');
        }

        $pesanans = $query->oldest()->get();

        $jumlah = [
            'aktif'   => Pesanan::whereIn('status', ['dibayar', 'diproses', 'siap'])->count(),
            'selesai' => Pesanan::where('status', 'diantar')->count(),
        ];

        // Status yang boleh dipilih admin (tanpa "menunggu pembayaran")
        $pilihanStatus = collect(Pesanan::STATUS)->except('menunggu_pembayaran');

        return view('admin.dashboard', compact('pesanans', 'tampil', 'jumlah', 'pilihanStatus'));
    }

    // Ubah status pesanan (dengan validasi "Data valid?")
    public function ubahStatus(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'status' => 'required|in:dibayar,diproses,siap,diantar',
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status yang dipilih tidak valid.',
        ]);

        if ($pesanan->status === 'menunggu_pembayaran') {
            return back()->with('gagal', 'Pesanan #' . $pesanan->id . ' belum dibayar, statusnya belum bisa diubah.');
        }

        $pesanan->update(['status' => $request->status]);

        return back()->with('sukses', 'Status pesanan #' . $pesanan->id . ' diubah menjadi "' . $pesanan->label_status . '".');
    }
}