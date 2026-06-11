<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\AkunSellerModel;

class DummyOrderSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();
        // Matikan proteksi database agar penyuntikan data dummy lancar
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // TARGET KHUSUS: Akun KantinQ (ID 14)
        $sellerId = 14; 

        // ── 0. PASTIKAN AKUN SELLER ID 14 SUDAH TERDAFTAR ─────────────────
        AkunSellerModel::updateOrCreate(
            ['id' => $sellerId],
            [
                'username' => 'kantinq_utama',
                'email' => 'kantinq@email.com',
                'password' => Hash::make('seller123'),
                'nama_toko' => 'KantinQ Utama',
                'deskripsi_toko' => 'Kantin utama penyedia makanan dan camilan mahasiswa.',
                'nomor_hp' => '081234567890',
                'is_open' => 1, 
                'created_at' => $now,
                'updated_at' => $now
            ]
        );

        // ── 1. SIAPKAN KATEGORI ──────────────────────────────────────────
        DB::table('kategoris')->updateOrInsert(['id' => 1], ['nama_kategori' => 'Makanan Berat', 'created_at' => $now]);
        DB::table('kategoris')->updateOrInsert(['id' => 2], ['nama_kategori' => 'Camilan', 'created_at' => $now]);
        DB::table('kategoris')->updateOrInsert(['id' => 3], ['nama_kategori' => 'Minuman', 'created_at' => $now]);

        // ── 2. MENU YANG SUPER BERVARIASI ────────────────────────────────
        $menuData = [
            ['kategori' => 1, 'nama' => 'Ayam Geprek Mahasiswa', 'harga' => 15000],
            ['kategori' => 1, 'nama' => 'Nasi Padang Rendang', 'harga' => 22000],
            ['kategori' => 1, 'nama' => 'Indomie Goreng Telur', 'harga' => 10000],
            ['kategori' => 2, 'nama' => 'Seblak Kuah Pedas', 'harga' => 12000],
            ['kategori' => 2, 'nama' => 'Pisang Coklat Lumer', 'harga' => 8000],
            ['kategori' => 2, 'nama' => 'Tempe Mendoan (Isi 3)', 'harga' => 5000],
            ['kategori' => 3, 'nama' => 'Es Teh Kampul', 'harga' => 5000],
            ['kategori' => 3, 'nama' => 'Kopi Susu Aren', 'harga' => 13000],
            ['kategori' => 3, 'nama' => 'Es Jeruk Peras', 'harga' => 6000],
        ];

        $produkIds = [];
        foreach ($menuData as $menu) {
            $existing = DB::table('produks')->where('id_seller', $sellerId)->where('nama_produk', $menu['nama'])->first();
            if ($existing) {
                $produkIds[] = $existing->id;
            } else {
                $produkIds[] = DB::table('produks')->insertGetId([
                    'id_seller' => $sellerId,
                    'id_kategori' => $menu['kategori'],
                    'nama_produk' => $menu['nama'],
                    'deskripsi' => 'Menu andalan KantinQ, rasanya juara!',
                    'harga' => $menu['harga'],
                    'stok' => rand(20, 100),
                    'status' => 'available',
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }
        }

        // ── 3. SIAPKAN CUSTOMER ──────────────────────────────────────────
        DB::table('profil_customers')->updateOrInsert(
            ['id' => 999],
            ['user_id' => 1, 'name' => 'Mahasiswa Lapar', 'phone' => '0812345678', 'created_at' => $now]
        );

        // Bersihkan data order lama khusus seller 14 agar tidak menumpuk kotor saat di-seed ulang
        DB::table('orders')->where('id_seller', $sellerId)->delete();

        // ── 4. SUNTIK DATA HISTORIS (BULAN LALU) ──────────────────────────
        for ($i = 0; $i < 15; $i++) {
            $bulanLalu = Carbon::now()->subMonth()->subDays(rand(1, 20));
            $this->buatOrderPalsu($sellerId, $produkIds, $menuData, 'selesai', $bulanLalu);
        }

        // ── 5. SUNTIK DATA BULAN INI (BERJALAN) ──────────────────────────
        for ($i = 0; $i < 8; $i++) {
            $bulanIni = Carbon::now()->subDays(rand(1, 10));
            $this->buatOrderPalsu($sellerId, $produkIds, $menuData, 'selesai', $bulanIni);
        }

        // Antrean Aktif Dashboard Hari Ini
        for ($i = 0; $i < 3; $i++) {
            $this->buatOrderPalsu($sellerId, $produkIds, $menuData, 'baru', Carbon::now()->subMinutes(rand(5, 60)));
        }
        for ($i = 0; $i < 2; $i++) {
            $this->buatOrderPalsu($sellerId, $produkIds, $menuData, 'diproses', Carbon::now()->subMinutes(rand(10, 45)));
        }
        for ($i = 0; $i < 1; $i++) {
            $this->buatOrderPalsu($sellerId, $produkIds, $menuData, 'siap_diambil', Carbon::now()->subMinutes(rand(5, 15)));
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $this->command->info('SUKSES! Data dummy terstruktur berhasil disuntikkan ke Database.');
    }

    /**
     * Helper otomatis pembuat data order & item belanjaan
     */
    private function buatOrderPalsu($sellerId, $produkIds, $menuData, $status, $date)
    {
        $kodeOrder = 'KQ-' . strtoupper(uniqid()) . rand(10, 99);

        $orderId = DB::table('orders')->insertGetId([
            'kode_pesanan' => $kodeOrder,
            'id_profil_customer' => 999, // <--- PERBAIKAN: ID Pembeli dummy sudah dimasukkan!
            'id_seller' => $sellerId,
            'total_amount' => 0, 
            'status' => $status,
            'created_at' => $date,
            'updated_at' => $date
        ]);

        $macamMenu = rand(1, 3);
        $totalHargaPesanan = 0;

        $keysMenuPilihan = array_rand($produkIds, $macamMenu);
        if (!is_array($keysMenuPilihan)) {
            $keysMenuPilihan = [$keysMenuPilihan]; 
        }

        foreach ($keysMenuPilihan as $pIndex) {
            $qty = rand(1, 2); 
            $hargaSatuan = $menuData[$pIndex]['harga'];
            $subTotal = $hargaSatuan * $qty;
            $totalHargaPesanan += $subTotal;

            DB::table('order_items')->insert([
                'order_id' => $orderId,
                'id_produk' => $produkIds[$pIndex],
                'id_profil_customer' => 999,
                'quantity' => $qty,
                'price' => $hargaSatuan,
                'created_at' => $date,
                'updated_at' => $date
            ]);
        }

        DB::table('orders')->where('id', $orderId)->update([
            'total_amount' => $totalHargaPesanan
        ]);
    }
}