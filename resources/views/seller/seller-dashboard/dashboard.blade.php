@extends('seller.seller-layout.layout-seller')

@section('content')
<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p class="subtitle">Halo, {{ $seller->nama_toko }}! Status Toko: {{ $isTokoBuka ? 'BUKA' : 'TUTUP' }}</p>
    </div>
</div>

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
        <section class="m-card">
            <header class="m-card__header">
                <h2 class="m-card__title">Riwayat Pesanan Terbaru</h2>
            </header>
            <table class="m-table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayatPesanan as $order)
                    <tr>
                        <td>{{ $order->profilCustomer->name ?? 'User' }}</td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
</div>
@endsection