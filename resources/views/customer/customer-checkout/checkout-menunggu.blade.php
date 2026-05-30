@extends('customer.customer-layout.layout-customer')
@section('title', 'Menunggu Pembayaran')

@section('content')
<div class="container py-5 mt-5 text-center" style="max-width:500px;">
    <div class="card border-0 shadow-sm rounded-4 p-5">

        <div class="mb-4">
            <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3"
                style="width:80px;height:80px;">
                <i class="fa fa-clock-o text-warning fa-3x"></i>
            </div>
            <h4 class="fw-bold mb-1">Menunggu Pembayaran</h4>
            <p class="text-muted small">Selesaikan pembayaran untuk kode pesanan:<br>
                <span class="fw-bold">{{ $pesanan->kode_pesanan }}</span>
            </p>
        </div>

        <div class="rounded-3 bg-light p-3 mb-4 text-start">
            <div class="d-flex justify-content-between small">
                <span class="text-muted">Total Bayar</span>
                <span class="fw-bold text-warning">Rp {{ number_format($pesanan->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="alert alert-info rounded-3 small text-start mb-4">
            <i class="fa fa-info-circle me-2"></i>
            Silakan selesaikan pembayaran sesuai metode yang kamu pilih di Midtrans. Klik tombol <strong>Bayar Sekarang</strong> di bawah.
        </div>

        <button id="pay-button" class="btn btn-warning text-white fw-bold py-3 w-100 rounded-3 mb-2">
            <i class="fa fa-credit-card me-2"></i>Bayar Sekarang
        </button>
        <a href="{{ route('customer.customer-menu.menu') }}" class="btn btn-outline-secondary w-100 rounded-3">
            Kembali ke Menu
        </a>

    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    document.getElementById('pay-button').onclick = function(){
        snap.pay('{{ $pesanan->snap_token }}', {
            onSuccess: function(result){
                window.location.href = "{{ route('checkout.sukses', ['order_id' => $pesanan->kode_pesanan]) }}";
            },
            onPending: function(result){
                alert("Menunggu pembayaran!");
            },
            onError: function(result){
                window.location.href = "{{ route('checkout.gagal', ['order_id' => $pesanan->kode_pesanan]) }}";
            },
            onClose: function(){
                console.log('Customer menutup pop-up tanpa menyelesaikan pembayaran.');
            }
        });
    };
</script>
@endsection
