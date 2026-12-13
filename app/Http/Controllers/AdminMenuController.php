<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminMenuController extends Controller
{
    // Daftar menu
    public function index()
    {
        $menus = Menu::orderBy('nama')->get();

        return view('admin.menu.index', compact('menus'));
    }

    // Form tambah menu
    public function create()
    {
        return view('admin.menu.form', ['menu' => new Menu()]);
    }

    // Simpan menu baru (setelah lolos "Data valid?")
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        Menu::create($data);

        return redirect()->route('admin.menu.index')->with('sukses', 'Menu "' . $data['nama'] . '" berhasil ditambahkan.');
    }

    // Form edit menu
    public function edit(Menu $menu)
    {
        return view('admin.menu.form', compact('menu'));
    }

    // Simpan perubahan menu
    public function update(Request $request, Menu $menu)
    {
        $data = $this->validasi($request, $menu);

        $menu->update($data);

        return redirect()->route('admin.menu.index')->with('sukses', 'Menu "' . $menu->nama . '" berhasil diperbarui.');
    }

    // Hapus menu
    public function destroy(Menu $menu)
    {
        $nama = $menu->nama;
        $menu->delete();

        return redirect()->route('admin.menu.index')->with('sukses', 'Menu "' . $nama . '" berhasil dihapus.');
    }

    // Aturan validasi untuk tambah dan edit
    private function validasi(Request $request, ?Menu $menu = null): array
    {
        $data = $request->validate([
            'nama'      => ['required', 'string', 'max:100', Rule::unique('menu', 'nama')->ignore($menu?->id)],
            'deskripsi' => 'nullable|string|max:255',
            'harga'     => 'required|integer|min:1000|max:1000000',
        ], [
            'nama.required'  => 'Nama menu wajib diisi.',
            'nama.unique'    => 'Nama menu ini sudah ada.',
            'nama.max'       => 'Nama menu maksimal 100 karakter.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer'  => 'Harga harus berupa angka bulat.',
            'harga.min'      => 'Harga minimal Rp 1.000.',
            'harga.max'      => 'Harga maksimal Rp 1.000.000.',
        ]);

        $data['tersedia'] = $request->boolean('tersedia');

        return $data;
    }
}