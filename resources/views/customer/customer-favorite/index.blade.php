@extends('customer.customer-layout.layout-customer')
@section('title', 'Menu Favorit')

@section('styles')
<style>
    .fav-section { padding: 60px 0; }
    .fav-title { color: #590202; padding: 25px 30px; border-radius: 20px; text-align: center; box-shadow: 0 8px 20px rgba(89,2,2,0.2); margin-bottom: 40px; }
    .fav-title h2 { font-weight: 700; color: #bf1d1d; }
    .fav-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.08); transition: 0.3s; height: 100%; }
    .fav-card:hover { transform: translateY(-4px); }
    .fav-img { width: 100%; height: 180px; object-fit: cover; }
    .fav-body { padding: 20px; }
    .fav-name { font-weight: 700; font-size: 16px; color: #222; margin-bottom: 4px; }
    .fav-price { color: #ffc107; font-weight: 700; font-size: 15px; margin-bottom: 12px; }
    .btn-pesan { width: 100%; background: #ffbe33; border: none; color: #590202; font-weight: 700; padding: 10px; border-radius: 10px; transition: 0.3s; }
    .btn-pesan:hover { background: #e9b200; }
    .btn-hapus { width: 100%; background: none; border: none; color: #dc3545; font-size: 13px; padding: 8px; border-radius: 10px; transition: 0.3s; margin-top: 6px; }
    .btn-hapus:hover { background: #fff0f0; }
</style>
@endsection

@section('content')
<section class="fav-section mt-5">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fa fa-check-circle me-3 fs-4"></i>
                    <div><strong>Berhasil!</strong> {{ session('success') }}</div>
                </div>
                <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button" data-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fa fa-exclamation-circle me-3 fs-4"></i>
                    <div><strong>Ups!</strong> {{ session('error') }}</div>
                </div>
                <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button" data-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="fav-title">
            <h2 class="mb-1"><i class="fa fa-heart text-danger me-2"></i>Menu Favorit Saya</h2>
            <p class="text-muted mb-0">Daftar menu yang sering kamu pesan di KantinQ</p>
        </div>

        <div class="row g-4">
            @forelse($favorites as $fav)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="fav-card">
                    <img src="{{ $fav->produk && $fav->produk->foto_produk ? asset($fav->produk->foto_produk) : asset('images/foto_produk/default.png') }}"
                         class="fav-img" alt="{{ $fav->produk->nama_produk ?? 'Menu' }}">
                    <div class="fav-body">
                        <div class="fav-name">{{ $fav->produk->nama_produk ?? 'Produk Dihapus' }}</div>
                        <div class="fav-price">Rp {{ number_format($fav->produk->harga ?? 0, 0, ',', '.') }}</div>

                        <form action="{{ route('tambahKeKeranjang', $fav->produk->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-pesan">
                                <i class="fa fa-shopping-cart me-1"></i> Pesan Lagi
                            </button>
                        </form>

                        <form action="{{ route('favorites.destroy', $fav->id) }}" method="POST" onsubmit="return confirm('Hapus dari favorit?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus">
                                <i class="fa fa-trash me-1"></i> Hapus dari Favorit
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fa fa-heart fa-4x text-muted mb-3 opacity-50"></i>
                <h5 class="text-muted">Belum ada menu favorit.</h5>
                <p class="text-muted small">Pesan menu terlebih dahulu, lalu kamu bisa menambahkannya ke favorit.</p>
                <a href="{{ route('customer.customer-menu.menu') }}" class="btn btn-warning fw-bold px-4 py-2" style="border-radius: 10px;">
                    Lihat Menu
                </a>
            </div>
            @endforelse
        </div>

    </div>
</section>
@endsection
