@extends('seller.seller-layout.layout-seller')

@section('content')
<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p class="subtitle">Halo, {{ $seller->nama_toko ?? $seller->username }}! Status Toko: {{ $isTokoBuka ? 'BUKA' : 'TUTUP' }}</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show m-b-20" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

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

<div class="row row-tight" style="margin-top: 16px;">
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
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatPesanan as $order)
                        <tr style="border-bottom: 1px solid #f2f2f2;">
                            <td class="align-middle"><strong>{{ $order->profilCustomer->name ?? 'User' }}</strong></td>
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

                                    @elseif($order->status == 'siap_diambil')
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="btn btn-sm btn-dark" style="border-radius: 6px;">
                                            <i class="fa-solid fa-check-double me-1"></i> Selesaikan
                                        </button>
                                        
                                    @elseif($order->status == 'selesai')
                                        <a href="{{ route('seller.invoice') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 6px;">
                                            <i class="fa-solid fa-file-invoice me-1"></i> Invoice
                                        </a>
                                    @endif
                                </form>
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
@endsection