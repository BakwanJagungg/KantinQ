@extends('customer.customer-layout.layout-customer')
@section('title', 'Review Pesanan & Checkout')

@section('styles')
<style>
    .payment-section { padding: 60px 0; }
    .payment-card { background: white; border-radius: 25px; padding: 35px; box-shadow: 0 5px 25px rgba(0,0,0,0.08); }
    .section-title { font-weight: 700; color: #bf0404; }
    .summary-box { background: #fff8df; border-radius: 15px; padding: 20px; }
    .pay-btn { width: 100%; border: none; background: #ffbe33; color: #590202; padding: 15px; border-radius: 15px; font-weight: 700; transition: .3s; margin-top: 15px; }
    .pay-btn:hover { background: #e9b200; }
</style>
@endsection

@section('content')
<div class="container py-5 mt-5 payment-section" style="max-width:900px;">

    {{-- Breadcrumb --}}
    <div class="d-flex align-items-center gap-2 mb-4 text-muted small">
        <a href="{{ route('keranjang') }}" class="text-decoration-none text-muted">
            <i class="fa fa-shopping-cart me-1"></i>Keranjang
        </a>
        <i class="fa fa-chevron-right" style="font-size:10px;"></i>
        <span class="text-warning fw-semibold"><i class="fa fa-receipt me-1"></i>Review Pesanan & Checkout</span>
    </div>

    <h3 class="section-title mb-4">Review & Pembayaran</h3>

    @if(session('error'))
        <div class="alert alert-danger rounded-3 mb-4">
            <i class="fa fa-exclamation-triangle me-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="row g-4">

        {{-- Kiri: Detail Item --}}
        <div class="col-lg-7">

            <div class="payment-card mb-4">
                <h5 class="fw-bold mb-3"><i class="fa fa-store text-warning me-2"></i>Info Pickup</h5>
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-3 p-2 text-warning" style="background: #fff8df;">
                        <i class="fa fa-map-marker fa-lg"></i>
                    </div>
                    <div>
                        <p class="fw-semibold mb-0" style="color: #590202;">Ambil di Tempat (Pickup)</p>
                        <p class="text-muted small mb-0">Silakan ambil pesananmu langsung di warung/toko setelah pembayaran berhasil.</p>
                    </div>
                </div>
            </div>

            <div class="payment-card">
                <h5 class="fw-bold mb-4"><i class="fa fa-cutlery text-warning me-2"></i>Item Pesanan</h5>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        @foreach($keranjang as $item)
                        <tr>
                            <td class="ps-0 py-3" style="width:60%; border-top: none;">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ asset($item->produk->foto_produk ? $item->produk->foto_produk : 'images/foto_produk/default.png') }}"
                                        class="rounded-3" style="width:60px;height:60px; object-fit:cover;"
                                        alt="{{ $item->produk->nama_produk }}">
                                    <div>
                                        <p class="fw-bold mb-0 small" style="color: #590202;">{{ $item->produk->nama_produk }}</p>
                                        <p class="text-muted mb-0" style="font-size:12px;">{{ $item->seller->nama_toko }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center py-3 text-muted small" style="border-top: none;">{{ $item->jumlah }}x</td>
                            <td class="text-end pe-0 py-3 fw-bold small" style="color: #590202; border-top: none;">
                                Rp {{ number_format($item->produk->harga * $item->jumlah, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>

                <div class="mt-4 pt-3" style="border-top: 1px dashed #ddd;">
                    <label class="fw-semibold small mb-2" style="color: #590202;">
                        <i class="fa fa-sticky-note text-warning me-2"></i>Catatan untuk Warung
                    </label>
                    <textarea class="form-control" rows="2" id="catatanInput"
                        placeholder="Contoh: Sambal dipisah, tidak pakai bawang..." style="border-radius: 10px; background: #f9f9f9;">{{ old('catatan') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Kanan: Ringkasan --}}
        <div class="col-lg-5">
            <div class="payment-card sticky-top" style="top:20px;">
                <h5 class="fw-bold mb-4" style="color: #590202;">Ringkasan Pembayaran</h5>

                <div class="summary-box mb-4">
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Subtotal ({{ $keranjang->count() }} item)</span>
                        <span class="fw-bold" style="color: #590202;">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Biaya Layanan</span>
                        <span class="fw-bold text-success">Gratis</span>
                    </div>
                    <hr style="border-color: #ddd;">
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span class="fw-bold" style="color: #590202;">Total Bayar</span>
                        <span class="fw-bold fs-5 text-warning">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div class="mb-4 small">
                    <p class="fw-semibold mb-1" style="color: #bf0404;"><i class="fa fa-credit-card me-2"></i>Metode Pembayaran</p>
                    <p class="text-muted mb-0">Pilih metode di halaman berikutnya setelah menekan tombol Bayar Sekarang.</p>
                </div>

                <form id="form-checkout" action="{{ route('checkout.proses') }}" method="POST">
                    @csrf
                    <input type="hidden" name="catatan" id="catatanHidden">
                    <button type="submit" id="btnBayar" class="pay-btn">
                        <i class="fa fa-lock me-2"></i>Bayar Sekarang
                    </button>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ route('keranjang') }}" class="text-muted small text-decoration-none">
                        <i class="fa fa-arrow-left me-1"></i>Kembali ke Keranjang
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
{{-- 1. MEMANGGIL LIBRARY JAVASCRIPT MIDTRANS SNAP (SANDBOX MODE) --}}
<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script>
    // Script bawaan kamu untuk handle submit form catatan & tombol loading
    document.getElementById('form-checkout').addEventListener('submit', function (e) {
        document.getElementById('catatanHidden').value = document.getElementById('catatanInput').value;
        const btn = document.getElementById('btnBayar');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
    });

    // 2. TRIGGER POP-UP MIDTRANS DI HALAMAN INI JIKA TOKEN BERHASIL DIDAPATKAN
    document.addEventListener("DOMContentLoaded", function() {
        @if(session('snap_token'))
            snap.pay('{{ session('snap_token') }}', {
                onSuccess: function(result) {
                    /* Redirect ke halaman sukses bawaan kodinganmu */
                    window.location.href = "{{ route('checkout.sukses') }}?order_id={{ session('kode_order') }}";
                },
                onPending: function(result) {
                    /* Redirect ke halaman menunggu bawaan kodinganmu */
                    window.location.href = "{{ route('checkout.menunggu') }}?order_id={{ session('kode_order') }}";
                },
                onError: function(result) {
                    alert("Pembayaran gagal, silakan coba lagi.");
                    location.reload();
                },
                onClose: function() {
                    alert('Kamu menutup halaman pembayaran sebelum transaksi selesai.');
                    location.reload();
                }
            });
        @endif
    });
</script>
@endsection