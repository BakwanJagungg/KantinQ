public function cekPesananBaru()
    {
        // Pastikan seller sudah login
        if (!auth('seller')->check()) {
            return response()->json(['ada_pesanan_baru' => false]);
        }

        $sellerId = auth('seller')->user()->id;

        // Logika: Cari pesanan yang statusnya 'pending' dan dibuat dalam 10 detik terakhir
        // Pastikan model Pesanan disesuaikan dengan nama model aslimu (misal: pesanan atau Transaksi)
        $adaPesanan = \App\Models\Pesanan::where('id_seller', $sellerId)
                        ->where('status', 'pending')
                        ->where('created_at', '>=', now()->subSeconds(10))
                        ->exists();

        return response()->json(['ada_pesanan_baru' => $adaPesanan]);
    }