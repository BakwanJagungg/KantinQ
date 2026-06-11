@section('scripts')
{{-- 1. Panggil SDK Library Midtrans Sandbox --}}
<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        // 2. Jika data pesanan membawa snap_token, otomatis tembak pop-up pembayarannya keluar
        @if(isset($pesanan) && $pesanan->snap_token)
            snap.pay('{{ $pesanan->snap_token }}', {
                onSuccess: function(result) {
                    window.location.href = "{{ route('checkout.sukses') }}?order_id={{ $pesanan->kode_pesanan }}";
                },
                onPending: function(result) {
                    window.location.href = "{{ route('checkout.menunggu') }}?order_id={{ $pesanan->kode_pesanan }}";
                },
                onError: function(result) {
                    alert("Pembayaran gagal, silakan coba lagi.");
                },
                onClose: function() {
                    alert('Kamu menutup halaman pembayaran sebelum transaksi selesai.');
                }
            });
        @endif
    });
</script>
@endsection