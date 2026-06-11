@extends('seller.seller-layout.layout-seller')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Dashboard</h1>
        <p class="subtitle">Halo, {{ $seller->nama_toko ?? $seller->username }}! Status Toko: {{ $isTokoBuka ? 'BUKA' : 'TUTUP' }}</p>
    </div>
    <a href="{{ route('seller.seller-dashboard.cetak-pdf') }}" class="btn btn-danger" style="border-radius: 6px; font-weight: 600; padding: 10px 20px;">
        <i class="fa-solid fa-file-pdf me-2"></i> Unduh Laporan PDF
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show m-b-20" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show m-b-20" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<h4 class="m-b-15" style="font-weight: 600; color: #333; font-size: 16px;">Performa Penjualan Bulan Ini</h4>
<div class="row row-tight m-b-25">
    <div class="col-sm-6 col-lg-3">
        <article class="stat-card" style="border-left: 4px solid #28a745;">
            <div class="stat-card__head">
                <p class="stat-card__label">Pendapatan Bulan Ini</p>
                <span class="stat-card__icon" style="background-color: #d4edda; color: #28a745;"><i class="fa-solid fa-wallet"></i></span>
            </div>
            <p class="stat-card__value" style="color: #28a745;">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</p>
        </article>
    </div>
    <div class="col-sm-6 col-lg-3">
        <article class="stat-card" style="border-left: 4px solid #007bff;">
            <div class="stat-card__head">
                <p class="stat-card__label">Pesanan Bulan Ini</p>
                <span class="stat-card__icon" style="background-color: #cce5ff; color: #007bff;"><i class="fa-solid fa-bag-shopping"></i></span>
            </div>
            <p class="stat-card__value" style="color: #007bff;">{{ $pesananBulanIni }} Transaksi</p>
        </article>
    </div>
</div>

<h4 class="m-b-15" style="font-weight: 600; color: #333; font-size: 16px;">Total Akumulasi Toko</h4>
<div class="row row-tight">
    <div class="col-sm-6 col-lg-3">
        <article class="stat-card">
            <div class="stat-card__head">
                <p class="stat-card__label">Total Pendapatan</p>
                <span class="stat-card__icon stat-card__icon--c1"><i class="fa-solid fa-dollar-sign"></i></span>
            </div>
            <p class="stat-card__value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </article>
    </div>
    <div class="col-sm-6 col-lg-3">
        <article class="stat-card">
            <div class="stat-card__head">
                <p class="stat-card__label">Pesanan Selesai</p>
                <span class="stat-card__icon stat-card__icon--c2"><i class="fa-solid fa-cart-shopping"></i></span>
            </div>
            <p class="stat-card__value">{{ $pesananSelesai }}</p>
        </article>
    </div>
</div>

<h4 class="m-b-15" style="font-weight: 600; color: #333; font-size: 16px; margin-top: 25px;">Top 3 Menu</h4>
<div class="row row-tight">
    <!-- Top 3 Terlaris -->
    <div class="col-sm-6 col-lg-6">
        <section class="m-card shadow-sm" style="border-radius: 8px;">
            <header class="m-card__header d-flex justify-content-between align-items-center" style="padding-bottom: 10px; border-bottom: 1px solid #f2f2f2; margin-bottom: 15px;">
                <h2 class="m-card__title" style="font-size: 15px;"><i class="fa-solid fa-fire text-danger me-2"></i> Paling Banyak Dipesan</h2>
            </header>
            <ul class="list-group list-group-flush">
                @forelse($topMenus as $index => $menu)
                    <li class="list-group-item d-flex justify-content-between align-items-center" style="border: none; padding: 10px 0;">
                        <span><strong style="color: #495057;">#{{ $index + 1 }}</strong> {{ $menu->name }}</span>
                        <span class="badge bg-danger rounded-pill">{{ $menu->total_sold }} Terjual</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted text-center" style="border: none;">Belum ada data penjualan.</li>
                @endforelse
            </ul>
        </section>
    </div>
    <!-- Top 3 Favorit -->
    <div class="col-sm-6 col-lg-6">
        <section class="m-card shadow-sm" style="border-radius: 8px;">
            <header class="m-card__header d-flex justify-content-between align-items-center" style="padding-bottom: 10px; border-bottom: 1px solid #f2f2f2; margin-bottom: 15px;">
                <h2 class="m-card__title" style="font-size: 15px;"><i class="fa-solid fa-heart text-danger me-2"></i> Menu Favorit Pelanggan</h2>
            </header>
            <ul class="list-group list-group-flush">
                @forelse($topFavoriteMenus as $index => $fav)
                    <li class="list-group-item d-flex justify-content-between align-items-center" style="border: none; padding: 10px 0;">
                        <span><strong style="color: #495057;">#{{ $index + 1 }}</strong> {{ $fav->name }}</span>
                        <span class="badge bg-danger rounded-pill"><i class="fa-solid fa-heart"></i> {{ $fav->total_favorites }} Favorit</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted text-center" style="border: none;">Belum ada data favorit.</li>
                @endforelse
            </ul>
        </section>
    </div>
</div>

<div class="row row-tight" style="margin-top: 25px;">
    <div class="col-md-12">
        <section class="m-card shadow-sm" style="border-radius: 8px;">
            <header class="m-card__header">
                <h2 class="m-card__title">Riwayat Pesanan Terbaru</h2>
            </header>
            <div class="table-responsive">
                <table class="m-table table table-borderless table-hover">
                    <thead style="background-color: #f8f9fa;">
                        <tr>
                            <th>Pelanggan</th>
                            <th>Produk</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatPesanan as $order)
                        <tr style="border-bottom: 1px solid #f2f2f2;">
                            <td class="align-middle"><strong>{{ $order->profilCustomer->name ?? 'User' }}</strong></td>
                            <td class="align-middle">
                                @foreach($order->orderItems as $item)
                                    <div>{{ $item->produk->nama_produk ?? $item->nama_produk ?? '-' }} 
                                        <span class="text-muted">x{{ $item->quantity }}</span>
                                    </div>
                                @endforeach
                            </td>
                            <td class="align-middle text-danger font-weight-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>

                            
                            <td class="align-middle">
                                @if($order->status == 'baru' || $order->status == 'lunas')
                                    <span class="badge bg-warning text-dark px-3 py-2" style="border-radius: 20px;">Pesanan Baru</span>
                                @elseif($order->status == 'diproses')
                                    <span class="badge bg-primary px-3 py-2" style="border-radius: 20px;">Sedang Dimasak</span>
                                @elseif($order->status == 'siap_diambil')
                                    <span class="badge bg-success px-3 py-2" style="border-radius: 20px;">Siap Diambil</span>
                                @elseif($order->status == 'selesai')
                                    <span class="badge bg-secondary px-3 py-2" style="border-radius: 20px;">Selesai</span>
                                @else
                                    <span class="badge bg-light text-dark px-3 py-2" style="border-radius: 20px;">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>
                            
                            <td class="align-middle text-center">
                                @if($order->status == 'siap_diambil')
                                    <button type="button" class="btn btn-sm btn-dark" style="border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#modalPickup{{ $order->id }}">
                                        <i class="fa-solid fa-check-double me-1"></i> Selesaikan
                                    </button>
                                @else
                                    <form action="{{ route('seller.pesanan.update_status', $order->id) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        
                                        @if($order->status == 'baru' || $order->status == 'lunas')
                                            <input type="hidden" name="status" value="diproses">
                                            <button type="submit" class="btn btn-sm btn-success" style="border-radius: 6px;">
                                                <i class="fa-solid fa-fire-burner me-1"></i> Proses Masak
                                            </button>
                                        @elseif($order->status == 'diproses')
                                            <input type="hidden" name="status" value="siap_diambil">
                                            <button type="submit" class="btn btn-sm btn-primary" style="border-radius: 6px;">
                                                <i class="fa-solid fa-bell me-1"></i> Siap Diambil
                                            </button>
                                        @elseif($order->status == 'selesai')
                                            <a href="{{ route('seller.invoice') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 6px;">
                                                <i class="fa-solid fa-file-invoice me-1"></i> Invoice
                                            </a>
                                        @endif
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada pesanan masuk hari ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

@push('modals')
@foreach($riwayatPesanan as $order)
    @if($order->status == 'siap_diambil')
        <div class="modal fade text-start" id="modalPickup{{ $order->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <form action="{{ route('seller.pesanan.update_status', $order->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="selesai">
                        <div class="modal-header" style="background: linear-gradient(135deg, #1e293b, #0f172a); border-bottom: none;">
                            <h5 class="modal-title font-weight-bold text-white" style="color: #ffffff !important; margin: 0;"><i class="fa-solid fa-shield-halved me-2"></i>Autentikasi Pickup #{{ $order->kode_pesanan ?? $order->id }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
                        </div>
                        <div class="modal-body p-4 bg-light">
                            <div class="text-center mb-4">
                                <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm mb-3" style="width: 70px; height: 70px;">
                                    <i class="fa-solid fa-user-check" style="font-size: 30px; color: #3b82f6;"></i>
                                </div>
                                <h6 class="mb-0 text-muted">Pesanan atas nama</h6>
                                <h4 class="font-weight-bold text-dark mt-1">{{ $order->profilCustomer->name ?? 'User' }}</h4>
                            </div>
                            <div class="form-group mb-3 text-center">
                                <label for="pin" class="form-label font-weight-bold text-dark">Masukkan 6-Digit PIN Pelanggan</label>
                                <input type="text" name="pin" class="form-control form-control-lg text-center mx-auto shadow-sm" style="letter-spacing: 12px; font-size: 28px; font-weight: 800; color: #0f172a; max-width: 250px; border: 2px dashed #cbd5e1;" maxlength="6" placeholder="••••••" required autocomplete="off">
                                <div class="mt-3 p-3 bg-white rounded shadow-sm border-start border-warning border-4 text-start">
                                    <small class="text-muted"><i class="fa-solid fa-circle-info text-warning me-2"></i>Minta pelanggan untuk menunjukkan kode PIN dari riwayat pesanan mereka sebelum menyerahkan makanan.</small>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-white border-top-0 pt-0 pb-4 px-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal" style="border-radius: 8px;">Batal</button>
                            <button type="submit" class="btn btn-success px-4" style="border-radius: 8px;"><i class="fa-solid fa-check-circle me-1"></i> Verifikasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endpush
@endsection