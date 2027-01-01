# KantinQ

Prototipe pemesanan kantin digital untuk Universitas Pendidikan Indonesia Kampus Purwakarta. Pembeli memesan makanan dan minuman secara online lalu mengambilnya di kantin, tanpa antre.

[Prototipe Figma](https://www.figma.com/proto/7Z3UJT9w8nUHJwkzh5s4z3/KantinQ?node-id=952-6567&starting-point-node-id=952%3A6567)

![Halaman utama KantinQ](docs/landing.jpg)

| Login pembeli dan penjual | Dashboard penjual |
|---|---|
| ![Halaman login](docs/login.jpg) | ![Dashboard penjual](docs/seller.jpg) |

## Fitur

**Pembeli**
- Daftar dan masuk, kelola profil
- Cari menu dan saring per kategori
- Keranjang, checkout, dan pembayaran lewat Midtrans (sandbox)
- Favorit, riwayat pesanan, pesan lagi, unduh invoice, beri rating

**Penjual**
- Dashboard penjualan dan laporan PDF
- Kelola produk dan profil toko
- Buka/tutup toko, ubah status pesanan, kirim invoice

## Teknologi

Laravel 12, Blade, MySQL, Midtrans, DomPDF

## Peran saya

Proyek tim 5 orang (April – Juni 2026). Bagian saya (Dava Algafiri Sidiq):
- Login dan registrasi
- Landing page
- Alur pickup dan pembayaran

Anggota tim lain: Nandini Ananda Syifa, Siti Shofa, Zaskia Alya Fadilah, dan Octavian.

## Menjalankan di lokal

Butuh PHP 8.2+, Composer, dan MySQL/MariaDB.

```bash
git clone https://github.com/BakwanJagungg/KantinQ.git
cd KantinQ
composer install
cp .env.example .env
php artisan key:generate
```

Buat database bernama `kantinq`, sesuaikan `DB_*` di `.env`, lalu:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://127.0.0.1:8000.

Akun penjual contoh: `seller1@email.com` / `seller123`. Akun pembeli dibuat lewat halaman registrasi.

Untuk mencoba pembayaran, isi `MIDTRANS_SERVER_KEY` dan `MIDTRANS_CLIENT_KEY` di `.env` dengan key sandbox Anda.
