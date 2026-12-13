# MejaKilat

Website pemesanan makanan lewat QR code di meja. Dibuat pakai Laravel 10 untuk tugas sekolah.

## Cara kerja

Pelanggan:
- Scan QR di meja, lalu menu muncul sesuai nomor meja
- Pilih menu dan jumlahnya, masukkan ke keranjang
- Kirim pesanan lalu bayar (pembayaran masih simulasi)
- Bisa lihat status pesanan sampai diantar ke meja

Admin / dapur:
- Login untuk melihat pesanan yang masuk
- Mengubah status pesanan (masuk dapur, sedang dibuat, siap, diantar)
- Tambah, edit, dan hapus menu
- Cetak QR code untuk tiap meja

## Yang dibutuhkan

- PHP 8.1 ke atas
- MySQL
- Composer

## Cara menjalankan

1. Jalankan perintah ini:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

2. Buat database kosong dengan nama `mejakilat`, lalu cek `DB_USERNAME` dan `DB_PASSWORD` di file `.env`.

3. Jalankan:

```bash
php artisan migrate --seed
php artisan serve
```

4. Buka `http://127.0.0.1:8000`

## Login admin

Buka `/login`, lalu masuk dengan:

- Email: admin@mejakilat.test
- Password: password123

## Catatan

- Pembayaran hanya simulasi, belum