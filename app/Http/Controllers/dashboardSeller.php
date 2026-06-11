<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\AkunSellerModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\produk;
use Barryvdh\DomPDF\Facade\Pdf; // Import library PDF

class dashboardSeller extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $sellerId = Auth::guard('seller')->id();
        
        // Ambil data seller terbaru langsung dari DB
        $seller = AkunSellerModel::findOrFail($sellerId);
        $isTokoBuka = $seller->is_open; 

        $riwayatPesanan = Order::with('profilCustomer')
            ->where('id_seller', $sellerId)
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung Pendapatan Keseluruhan (All-Time Selesai)
        $totalPendapatan = Order::where('id_seller', $sellerId)
            ->where('status', 'selesai')
            ->sum('total_amount');

        // Hitung Pesanan Keseluruhan (All-Time Selesai)
        $pesananSelesai = Order::where('id_seller', $sellerId)
            ->where('status', 'selesai')
            ->count();

        // =====================================================================
        // TAMBAHAN: HITUNG REKAPAN BULANAN (KHUSUS BULAN BERJALAN)
        // =====================================================================
        $pendapatanBulanIni = Order::where('id_seller', $sellerId)
            ->where('status', 'selesai')
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->sum('total_amount');

        $pesananBulanIni = Order::where('id_seller', $sellerId)
            ->where('status', 'selesai')
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->count();
        // =====================================================================

        // Ambal Top 3 Menu (Hitung dari order_items)
        $topMenus = DB::table('order_items')
            ->join('produks', 'order_items.id_produk', '=', 'produks.id')
            ->select('produks.nama_produk as name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->where('produks.id_seller', $sellerId)
            ->groupBy('produks.id', 'produks.nama_produk')
            ->orderBy('total_sold', 'desc')
            ->limit(3)
            ->get();

        // Ambil Top 3 Menu Favorit (Hitung dari tabel favorites)
        $topFavoriteMenus = DB::table('favorites')
            ->join('produks', 'favorites.id_produk', '=', 'produks.id')
            ->select('produks.nama_produk as name', DB::raw('COUNT(favorites.id) as total_favorites'))
            ->where('produks.id_seller', $sellerId)
            ->groupBy('produks.id', 'produks.nama_produk')
            ->orderBy('total_favorites', 'desc')
            ->limit(3)
            ->get();

        // Hitung pesanan berdasarkan status statis
        $pesananBaru = Order::where('id_seller', $sellerId)->where('status', 'baru')->count();
        $pesananDiproses = Order::where('id_seller', $sellerId)->where('status', 'diproses')->count();
        $pesananSiap = Order::where('id_seller', $sellerId)->where('status', 'siap_diambil')->count();

        return view('seller.seller-dashboard.dashboard', compact(
            'totalPendapatan', 'pesananSelesai', 'pendapatanBulanIni', 'pesananBulanIni', 
            'pesananBaru', 'pesananDiproses', 'pesananSiap', 'isTokoBuka',
            'topMenus', 'topFavoriteMenus', 'seller', 'riwayatPesanan'
        ));
    }

    // Fungsi Switch Buka/Tutup Toko
    public function toggleStatus(Request $request)
    {
        $sellerId = Auth::guard('seller')->id();
        $seller = AkunSellerModel::findOrFail($sellerId);
        $statusBaru = ($seller->is_open == 1) ? 0 : 1;
        
        $seller->update(['is_open' => $statusBaru]);

        return back()->with('success', 'Status operasional berhasil diperbarui!');
    }
        
    // Polling Daftar Order Real-time
    public function getOrderData(Request $request)
    {
        $sellerId = Auth::guard('seller')->id();
        $statusFilter = $request->query('status');

        $query = Order::with('orderItems.produk') 
            ->where('id_seller', $sellerId)
            ->whereIn('status', ['baru', 'lunas', 'diproses', 'siap_diambil']);

        if ($statusFilter && $statusFilter !== 'semua') {
            $query->where('status', $statusFilter);
        }

        $orders = $query->orderBy('created_at', 'asc')->get();

        $queueCount = 0;
        $orders->transform(function ($order) use (&$queueCount) {
            if (in_array($order->status, ['baru', 'diproses'])) {
                $queueCount++;
                $order->eta = $queueCount * 5; 
            } else {
                $order->eta = 0;
            }
            $order->time_formatted = $order->created_at->format('H:i');
            return $order;
        });

        return response()->json([
            'orders' => $orders,
            'baru_count' => $orders->where('status', 'baru')->count()
        ]);
    }

    // Update Status 
    public function searchPesanan(Request $request)
{
    $sellerId = Auth::guard('seller')->id();
    $seller = AkunSellerModel::findOrFail($sellerId);
    $isTokoBuka = $seller->is_open;
    $search = $request->input('search');

    $riwayatPesanan = Order::with('profilCustomer')
        ->where('id_seller', $sellerId)
        ->when($search, function ($query) use ($search) {
            $query->whereHas('profilCustomer', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        })
        ->orderBy('created_at', 'desc')
        ->get();

    $totalPendapatan = Order::where('id_seller', $sellerId)
        ->where('status', 'selesai')
        ->sum('total_amount');

    $pesananSelesai = Order::where('id_seller', $sellerId)
        ->where('status', 'selesai')
        ->count();

    $pendapatanBulanIni = Order::where('id_seller', $sellerId)
        ->where('status', 'selesai')
        ->whereMonth('created_at', date('m'))
        ->whereYear('created_at', date('Y'))
        ->sum('total_amount');

    $pesananBulanIni = Order::where('id_seller', $sellerId)
        ->where('status', 'selesai')
        ->whereMonth('created_at', date('m'))
        ->whereYear('created_at', date('Y'))
        ->count();

    $topMenus = DB::table('order_items')
        ->join('produks', 'order_items.id_produk', '=', 'produks.id')
        ->select('produks.nama_produk as name', DB::raw('SUM(order_items.quantity) as total_sold'))
        ->where('produks.id_seller', $sellerId)
        ->groupBy('produks.id', 'produks.nama_produk')
        ->orderBy('total_sold', 'desc')
        ->limit(3)
        ->get();

    $topFavoriteMenus = DB::table('favorites')
        ->join('produks', 'favorites.id_produk', '=', 'produks.id')
        ->select('produks.nama_produk as name', DB::raw('COUNT(favorites.id) as total_favorites'))
        ->where('produks.id_seller', $sellerId)
        ->groupBy('produks.id', 'produks.nama_produk')
        ->orderBy('total_favorites', 'desc')
        ->limit(3)
        ->get();

    $pesananBaru = Order::where('id_seller', $sellerId)->where('status', 'baru')->count();
    $pesananDiproses = Order::where('id_seller', $sellerId)->where('status', 'diproses')->count();
    $pesananSiap = Order::where('id_seller', $sellerId)->where('status', 'siap_diambil')->count();

    return view('seller.seller-dashboard.dashboard', compact(
        'totalPendapatan', 'pesananSelesai', 'pendapatanBulanIni', 'pesananBulanIni', 'pesananBaru',
        'pesananDiproses', 'pesananSiap', 'isTokoBuka',
        'topMenus', 'topFavoriteMenus', 'seller', 'riwayatPesanan', 'search'
    ));
}
    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::where('id_seller', Auth::guard('seller')->id())->findOrFail($id);
        
        if ($request->status == 'siap_diambil' && $order->status != 'siap_diambil') {
            $order->kode_unik = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
        }

        if ($request->status == 'selesai') {
            if ($request->has('pin') && $request->pin !== $order->kode_unik) {
                return response()->json(['success' => false, 'message' => 'Kode Autentikasi (PIN) salah!']);
            }
            $order->waktu_pengambilan = now();
        }

        $order->status = $request->status;
        $order->save();

        return response()->json(['success' => true]);
    }

    public function checkIncomingOrders()
    {
        $sellerId = auth('seller')->id();
        
        $orders = Order::where('id_seller', $sellerId)
                    ->whereIn('status', ['baru', 'lunas'])
                    ->with('profilCustomer')
                    ->latest()
                    ->get();

        return response()->json([
            'count' => $orders->count(),
            'orders' => $orders
        ]);
    }

    // =====================================================================
    // TAMBAHAN: FUNGSI UNTUK UNDUH REKAPAN PDF LANGSUNG DARI DASHBOARD
    // =====================================================================
    public function unduhLaporanPDF()
    {
        $sellerId = Auth::guard('seller')->id();
        $seller = AkunSellerModel::findOrFail($sellerId);
        
        // Ambil semua riwayat transaksi lunas/selesai toko ini
        $transaksi = Order::with('profilCustomer')
            ->where('id_seller', $sellerId)
            ->where('status', 'selesai')
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = Pdf::loadView('seller.seller-dashboard.cetak-pdf', compact('transaksi', 'seller'));
        return $pdf->download('Laporan-Penjualan-' . str_replace(' ', '-', $seller->nama_toko) . '.pdf');
    }
}