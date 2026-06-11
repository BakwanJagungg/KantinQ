<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AkunSellerModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\OrderSuccessMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AkunSellerController extends Controller
{
    // Untuk Menampilkan Tampilan Dashboard Seller
    public function sellerMain()
    {
        // Memanggil file view seller-main.blade.php yang ada di dalam folder resources/views/session-seller/
        return view('seller.seller-dashboard.seller-main');
    }

    // Untuk Menampilkan Tampilan Login Seller
    public function sellerLogin()
    {
        return view('seller.seller-auth.seller-login');
    }

    // Fungsi untuk proses login seller
public function sellerLogins(Request $request) 
{
    $credentials = $request->only('email', 'password');

    if (Auth::guard('seller')->attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->route('master'); 
    }

    return back()->withErrors(['email' => 'Login gagal!']);
}

    // Fungsi untuk proses logout seller
    public function sellerLogout(Request $request)
    {
        Auth::guard('seller')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // --- Tambahan Fungsi Profil ---

    // Tampil Profil
    public function indexProfil()
    {
        $seller = Auth::guard('seller')->user();
        return view('seller.seller-profile.index', compact('seller'));
    }

    // Edit Profil
    public function editProfil()
    {
        $user = Auth::guard('seller')->user();
        return view('seller.seller-profile.edit', compact('user'));
    }
    // Fungsi untuk mengubah status Buka / Tutup dari tombol header
    public function toggleStatus()
{
    $seller = \App\Models\seller::findOrFail(auth('seller')->user()->id);

    $kolom = 'status'; 
    
    if (array_key_exists('status_toko', $seller->getAttributes())) {
        $kolom = 'status_toko';
    } elseif (array_key_exists('is_open', $seller->getAttributes())) {
        $kolom = 'is_open';
    }

    $currentValue = strtolower((string)$seller->$kolom);

    if ($currentValue == 'buka' || $currentValue == '1' || $currentValue == 'open') {
        $seller->$kolom = (is_numeric($seller->$kolom) || $kolom == 'is_open') ? 0 : 'tutup';
    } else {
        $seller->$kolom = (is_numeric($seller->$kolom) || $kolom == 'is_open') ? 1 : 'buka';
    }

    $seller->save();

    return redirect()->back()->with('success', 'Status toko berhasil diperbarui!');
}


// Update Profil
    public function updateProfil(Request $request)
    {
        $user = Auth::guard('seller')->user();
        $akun = AkunSellerModel::find($user->id);

        // Validasi input form dari view index
        $request->validate([
            'nama_toko'      => 'required|string|max:255',
            'nomor_hp'       => 'required|string|max:20', // Tambah validasi nomor HP
            'deskripsi_toko' => 'nullable|string',
            'foto_toko'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $akun->nama_toko = $request->nama_toko;
        $akun->nomor_hp = $request->nomor_hp; // Menyimpan nomor HP baru ke database
        $akun->deskripsi_toko = $request->deskripsi_toko;
        
        if ($request->hasFile('foto_toko')) {
            // Hapus foto lama jika ada
            if ($akun->foto_profil && Storage::disk('public')->exists($akun->foto_profil)) {
                Storage::disk('public')->delete($akun->foto_profil);
            }
            
            $path = $request->file('foto_toko')->store('profil-seller', 'public');
            $akun->foto_profil = $path;
        }

        $akun->save();

        return redirect()->route('profil-seller.index')->with('success', 'Profil berhasil diperbarui!');
    }
  
   public function invoice()
{
    $sellerId = Auth::guard('seller')->id();

    // Mengambil data pesanan lunas/selesai milik seller ini, sekaligus menarik data email customernya
    $invoices = Order::with(['profilCustomer.user'])
                    ->where('id_seller', $sellerId)
                    ->whereIn('status', ['lunas', 'selesai'])
                    ->orderBy('created_at', 'desc')
                    ->get();

    // Sesuaikan dengan nama foldermu (bisa 'seller.invoice.index' atau 'seller.seller-invoice.index')
    return view('seller.seller-produk.invoice', compact('invoices'));
}

/**
 * FUNGSI EKSEKUSI TOMBOL KIRIM INVOICE PER PELANGGAN
 */
public function kirimInvoice($id)
{
    // Cari data pesanan beserta item belanjaan dan email akun user pembeli
    $order = Order::with(['profilCustomer.user', 'orderItems.produk'])->findOrFail($id);

    // Validasi pencegahan jika email pembeli kosong atau tidak terdaftar
    if (!$order->profilCustomer || !$order->profilCustomer->user || !$order->profilCustomer->user->email) {
        return back()->with('error', 'Gagal mengirim! Alamat email pelanggan tidak ditemukan.');
    }

    try {
        $emailTujuan = $order->profilCustomer->user->email;
        
        // Menembak mailable Laravel otomatis menggunakan template email sukses yang kamu punya
        Mail::to($emailTujuan)->send(new OrderSuccessMail($order));

        return back()->with('success', 'Invoice #' . $order->kode_pesanan . ' berhasil dikirim ke email (' . $emailTujuan . ')!');
    } catch (\Exception $e) {
        Log::error('Gagal kirim invoice: ' . $e->getMessage());
        return back()->with('error', 'Terjadi gangguan sistem pengiriman: ' . $e->getMessage());
    }
}
public function laporanPenjualan()
{
    $seller = Auth::guard('seller')->user();

    // 1. Ambil data rekapan bulanan (Agregasi Database)
    $rekapanBulanan = Order::select(
            DB::raw('MONTH(created_at) as bulan'),
            DB::raw('COUNT(id) as total_pesanan'),
            DB::raw('SUM(total_amount) as total_pendapatan')
        )
        ->where('id_seller', $seller->id)
        ->where('status', 'lunas')
        ->whereYear('created_at', date('Y'))
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->get();

    // 2. Ambil semua list transaksi lunas untuk kebutuhan preview tabel & export
    $semuaTransaksi = Order::with('profilCustomer')
                        ->where('id_seller', $seller->id)
                        ->where('status', 'lunas')
                        ->orderBy('created_at', 'desc')
                        ->get();

    return view('seller.laporan.index', compact('rekapanBulanan', 'semuaTransaksi', 'seller'));
}

/**
 * Fitur Download PDF
 */
public function unduhPDF()
{
    $seller = Auth::guard('seller')->user();
    $transaksi = Order::with('profilCustomer')->where('id_seller', $seller->id)->where('status', 'lunas')->get();

    // Mengarahkan ke file blade cetak khusus PDF
    $pdf = Pdf::loadView('seller.laporan.cetak-pdf', compact('transaksi', 'seller'));
    
    return $pdf->download('Laporan-Penjualan-KantinQ.pdf');
}

}