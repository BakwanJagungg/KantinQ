@extends('customer.customer-layout.layout-customer')
@section('title', 'Keranjang')

@section('styles')
<style>
    body { background: #f5f5f5; font-family: 'Poppins', sans-serif !important; }
    .title-banner { color: #590202; padding: 25px 30px; border-radius: 20px; text-align: center; box-shadow: 0 8px 20px rgba(89,2,2,0.2); }
    .title-banner p { color: #590202; }
    .cart-container { padding: 40px 0 60px 0; }
    .cart-card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 20px; transition: transform 0.3s; }
    .cart-card:hover { transform: translateY(-3px); }
    .cart-img { width: 90px; height: 90px; object-fit: cover; border-radius: 15px; }
    .quantity-box { display: flex; align-items: center; gap: 15px; }
    .qty-btn { width: 35px; height: 35px; border: none; border-radius: 10px; background: #ffbe33; color: #590202; font-weight: bold; transition: 0.3s; }
    .qty-btn:hover { background: #e9b200; }
    .delete-btn { border: none; background: #fff0f0; color: #dc3545; padding: 10px 14px; border-radius: 10px; transition: 0.3s; }
    .delete-btn:hover { background: #dc3545; color: white; }
    .summary-card { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); position: sticky; top: 20px; }
    .checkout-btn { width: 100%; background: #ffbe33; border: none; padding: 15px; border-radius: 15px; font-weight: 700; color: #590202; margin-top: 20px; transition: 0.3s; box-shadow: 0 8px 15px rgba(255,190,51,0.3); }
    .checkout-btn:hover { background: #e9b200; transform: translateY(-2px); }
</style>
@endsection

@section('content')
<div class="container cart-container mt-5">

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa fa-exclamation-circle me-3 fs-4"></i>
                <div><strong>Ups!</strong> {{ session('error') }}</div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    @if(session('success') || session('success_masuk'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa fa-check-circle me-3 fs-4"></i>
                <div><strong>Berhasil!</strong> {{ session('success_masuk') ?: session('success') }}</div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    <div class="mb-5 title-banner">
      <h2 class="fw-bold mb-1">Keranjang Saya</h2>
      <p class="mb-0">Daftar menu yang ingin kamu pesan</p>
    </div>

    @if($keranjang->count() > 0)
    <div class="row">
      <div class="col-lg-8">
        
        @php $subtotal = 0; @endphp
        @foreach($keranjang as $item)
        @php $subtotal += $item->produk->harga * $item->jumlah; @endphp
        <div class="cart-card">
          <div class="row align-items-center">
            <div class="col-md-2 text-center">
              @if($item->produk->foto_produk)
                  <img src="{{ asset($item->produk->foto_produk) }}" class="cart-img" alt="{{ $item->produk->nama_produk }}">
              @else
                  <img src="{{ asset('images/foto_produk/default.png') }}" class="cart-img" alt="Default">
              @endif
            </div>
            <div class="col-md-4 mt-3 mt-md-0">
              <h5 class="fw-bold mb-1">{{ $item->produk->nama_produk }}</h5>
              <p class="text-muted mb-0" style="font-size: 14px;">{{ $item->seller->nama_toko }}</p>
            </div>
            <div class="col-md-2 mt-3 mt-md-0">
              <h6 class="fw-bold mb-0" style="font-size: 14px;">Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</h6>
            </div>
            <div class="col-md-2 mt-3 mt-md-0">
              <div class="quantity-box">
                <button class="qty-btn btn-update-qty" data-id="{{ $item->id }}" data-action="decrease">-</button>
                <span class="fw-semibold" id="qty-{{ $item->id }}">{{ $item->jumlah }}</span>
                <button class="qty-btn btn-update-qty" data-id="{{ $item->id }}" data-action="increase">+</button>
              </div>
            </div>
            <div class="col-md-2 text-md-end mt-3 mt-md-0">
              <form action="{{ route('hapusKeranjang', $item->id) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="delete-btn" onclick="return confirm('Hapus item ini?')">
                    <i class="fa fa-trash"></i>
                  </button>
              </form>
            </div>
          </div>
        </div>
        @endforeach

      </div>

      <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="summary-card">
          <h4 class="fw-bold mb-4">Ringkasan Belanja</h4>
          <div class="d-flex justify-content-between mb-3 text-muted">
            <span>Subtotal</span>
            <span class="fw-semibold text-dark" id="total-price">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
          </div>
          <div class="d-flex justify-content-between mb-3 text-muted">
            <span>Biaya Layanan</span>
            <span class="fw-semibold text-success">Gratis</span>
          </div>
          <hr style="border-color: #eee; margin: 20px 0;">
          <div class="d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Total</h5>
            <h4 class="fw-bold mb-0" style="color: #ffbe33;">Rp {{ number_format($subtotal, 0, ',', '.') }}</h4>
          </div>
          <a href="{{ route('checkout.index') }}" class="text-decoration-none">
            <button class="checkout-btn">Checkout Sekarang</button>
          </a>
        </div>
        <a href="{{ route('customer.customer-menu.menu') }}" class="text-decoration-none d-inline-flex align-items-center mb-4 mt-3" style="color: #590202; font-weight: 600; font-size: 15px;">
          <i class="fa fa-arrow-left me-2"></i> Kembali ke Menu
        </a>
      </div>
    </div>
    @else
        <div class="text-center py-5">
            <i class="fa fa-shopping-cart fa-4x text-muted mb-3"></i>
            <h4 class="fw-bold text-muted">Keranjang masih kosong</h4>
            <p class="text-muted mb-4">Ayo tambahkan menu favoritmu sekarang!</p>
            <a href="{{ route('customer.customer-menu.menu') }}" class="btn btn-warning fw-bold px-4 py-2" style="border-radius: 10px;">
                Cari Makanan
            </a>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const updateQtyBtns = document.querySelectorAll('.btn-update-qty');

        updateQtyBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const action = this.dataset.action;

                fetch(`/keranjang/update-jumlah/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ action: action })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.error || 'Gagal mengubah jumlah.');
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    location.reload();
                });
            });
        });
    });
</script>
@endsection
