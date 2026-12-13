<?php

namespace Database\Seeders;

use App\Models\Meja;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin / dapur
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@mejakilat.test'],
            [
                'name' => 'Admin Dapur',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Meja nomor 1 sampai 10
        for ($i = 1; $i <= 10; $i++) {
            Meja::firstOrCreate(['nomor' => $i]);
        }

        // Menu contoh
        $menus = [
            ['Mie Pedas Level 1', 'Mie pedas level ringan', 15000],
            ['Mie Pedas Level 3', 'Mie pedas level sedang', 17000],
            ['Mie Pedas Level 5', 'Mie pedas level extra', 19000],
            ['Udang Keju', 'Udang goreng isi keju', 10000],
            ['Pangsit Goreng', 'Pangsit goreng renyah', 8000],
            ['Es Teh Manis', 'Teh manis dingin', 5000],
            ['Es Jeruk', 'Jeruk peras segar', 7000],
        ];

        foreach ($menus as [$nama, $deskripsi, $harga]) {
            Menu::firstOrCreate(
                ['nama' => $nama],
                ['deskripsi' => $deskripsi, 'harga' => $harga, 'tersedia' => true]
            );
        }
    }
}