@extends('customer.customer-layout.layout-customer')
@section('title', 'Menunggu Pembayaran')

@section('content')
<div class="container py-5 mt-5 text-center" style="max-width:500px;">
    <div class="card border-0 shadow-sm rounded-4 p-5">
        <div class="mb-4">
            <div class="spinner-border text-warning" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <h4 class="fw-bold mt-4 mb-1">Menunggu Pembayaran</h4>
            <p class="text-muted small">Selesaikan pembayaran pada pop-up yang muncul. Jangan tutup halaman ini sebelum pembayaran selesai.</p>
        </div>
        
        <button id="btn-pay-again" class="btn btn-warning text-white fw-bold py-3 w-100 rounded-3 mb-2">
            <i class="fa fa-credit-card me-2"></i>Buka Kembali Pop-up Pembayaran
        </button>
        <a href="{{ route('keranjang') }}" class="btn btn-outline-secondary w-100 rounded-3">
            <i class="fa fa-arrow-left me-2"></i>Kembali ke Keranjang
        </a>
    </div>
</div>
@endsection

@section('scripts')
{{-- 1. Panggil SDK Library Midtrans Sandbox --}}
<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        @if(isset($pesanan) && $pesanan->snap_token)
            function showSnap() {
                snap.pay('{{ $pesanan->snap_token }}', {
                    onSuccess: function(result) {
                        window.location.href = "{{ route('checkout.sukses') }}?order_id={{ $pesanan->kode_pesanan }}";
                    },
                    onPending: function(result) {
                        window.location.href = "{{ route('checkout.menunggu', ['order_id' => $pesanan->kode_pesanan]) }}";
                    },
                    onError: function(result) {
                        alert("Pembayaran gagal, silakan coba lagi.");
                    },
                    onClose: function() {
                        alert('Kamu menutup halaman pembayaran sebelum transaksi selesai.');
                    }
                });
            }

            // Tampilkan otomatis saat load
            showSnap();

            // Pasang event listener di tombol
            document.getElementById('btn-pay-again').addEventListener('click', showSnap);
        @endif
    });
</script>
@endsection