@extends('session-customer.landing-layout')

@section('content')
<div class="container text-center py-5">
    <div class="card p-4 shadow-sm">
        <h2 class="text-warning">Menunggu Pembayaran</h2>
        <p>Pesanan kamu <strong>{{ $pesanan->kode_pesanan }}</strong> telah dibuat.</p>
        
        <div class="alert alert-info">
            Silakan selesaikan pembayaran sesuai dengan metode yang kamu pilih di Midtrans.
        </div>

        <p>Total Bayar: <strong>Rp {{ number_format($pesanan->total_amount, 0, ',', '.') }}</strong></p>

        <button id="pay-button" class="btn btn-warning">Bayar Sekarang</button>
        <a href="/" class="btn btn-secondary">Kembali ke Beranda</a>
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
                alert("Pembayaran gagal!");
            },
            onClose: function(){
                // UBAH BAGIAN INI: Jangan redirect ke mana-mana, cukup beri notifikasi atau diamkan
                console.log('Customer menutup pop-up tanpa menyelesaikan pembayaran.');
            }
        });
    };
</script>
@endsection
