@extends('customer.customer-layout.layout-customer')
@section('title', 'Menu')

@section('styles')
<style>
    .pagination {
        gap: 5px;
    }
    .pagination .page-link {
        color: #222831;
        border: none;
        background-color: #f1f2f6;
        border-radius: 50% !important;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .pagination .page-item.active .page-link {
        background-color: #ffbe33;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(255, 190, 51, 0.4);
    }
    .pagination .page-link:hover:not(.disabled) {
        background-color: #ffbe33;
        color: #ffffff;
        transform: translateY(-2px);
    }
    .pagination .page-item.disabled .page-link {
        color: #a0a0a0;
        background-color: #f8f9fa;
    }
    /* Menyelaraskan teks 'Showing x to y' */
    nav .d-sm-flex {
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 12px;
    }
    nav p.text-muted {
        margin-bottom: 0;
        margin-right: 0;
        font-weight: 500;
        color: #6c757d !important;
    }
</style>
@endsection

@section('content')

{{-- Flash Messages --}}
<div class="container mt-4">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert" style="margin-top: 5px;">
            <div class="d-flex align-items-center">
                <i class="fa fa-exclamation-circle me-3 fs-4"></i>
                <div><strong>Ups!</strong> {{ session('error') }}</div>
            </div>
            <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button" data-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('success_masuk') || session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert" style="margin-top: 5px;">
            <div class="d-flex align-items-center">
                <i class="fa fa-check-circle me-3 fs-4"></i>
                <div><strong>Berhasil!</strong> {{ session('success_masuk') ?: session('success') }}</div>
            </div>
            <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button" data-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>

<section class="food_section layout_padding">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          Daftar Menu
        </h2>
      </div>

      <ul class="filters_menu">
        <li class="{{ request('kategori') == '' ? 'active' : '' }}">
            <a href="{{ route('customer.customer-menu.menu') }}" style="color: inherit;">Semua</a>
        </li>
        @foreach ($categories as $category)
            <li class="{{ request('kategori') == $category->id ? 'active' : '' }}">
                <a href="{{ route('customer.customer-menu.menu', ['kategori' => $category->id]) }}" style="color: inherit;">{{ $category->nama_kategori }}</a>
            </li>
        @endforeach
      </ul>

      <div class="filters-content">
        <div class="row grid">
            @forelse ($products as $product)
                @php $habis = $product->stok <= 0 || $product->status == 'unavailable'; @endphp
                <div class="col-sm-6 col-lg-4 all">
                    <div class="box">
                        <div>
                            <div class="img-box" style="overflow:hidden; height:200px; padding:0;">
                                @if($product->foto_produk)
                                    <img src="{{ asset($product->foto_produk) }}" alt="{{ $product->nama_produk }}" style="width:100%; height:200px; object-fit:cover; display:block;">
                                @else
                                    <img src="{{ asset('images/foto_produk/default.png') }}" alt="Default" style="width:100%; height:200px; object-fit:cover; display:block;">
                                @endif

                                @if($habis)
                                    <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); display:flex; align-items:center; justify-content:center; border-radius:0;">
                                        <span class="badge badge-danger px-3 py-2" style="font-size:13px;">HABIS / TUTUP</span>
                                    </div>
                                @endif
                            </div>
                            <div class="detail-box">
                                <h5 style="display: flex; justify-content: space-between; align-items: center; font-size: 1.1rem; margin-bottom: 5px;">
                                    {{ $product->nama_produk }}
                                    
                                    {{-- Tombol Favorit --}}
                                    @php
                                        $isFavorite = Auth::check() 
                                            ? \App\Models\Favorite::where('id_user', Auth::id())->where('id_produk', $product->id)->first() 
                                            : null;

                                        $hasPurchased = false;
                                        if(Auth::check()){
                                            $profilCust = Auth::user()->profilCustomer;
                                            if($profilCust) {
                                                $hasPurchased = \App\Models\Order::where('id_profil_customer', $profilCust->id)
                                                    ->whereHas('orderItems', function ($query) use ($product) {
                                                        $query->where('id_produk', $product->id);
                                                    })
                                                    ->where(function($q){
                                                        $q->where('status','selesai')->orWhere('status','lunas');
                                                    })
                                                    ->exists();
                                            }
                                        }
                                    @endphp
                                    <div class="favorite-action">
                                        @if($isFavorite)
                                            <form action="{{ route('favorites.destroy', $isFavorite->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background: none; border: none; padding: 0;" title="Hapus dari Favorit">
                                                    <i class="fa fa-heart" style="font-size: 20px; color: red;"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('favorites.toggle', $product->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" style="background: none; border: none; padding: 0; color: {{ $hasPurchased ? '#6c757d' : '#dee2e6' }};"
                                                    @if(!$hasPurchased && Auth::check()) 
                                                        onclick="alert('Pesan menu ini terlebih dahulu untuk menjadikannya favorit!'); return false;" 
                                                    @endif
                                                    title="{{ $hasPurchased ? 'Tambah ke favorit' : 'Pesan dulu untuk favorit' }}">
                                                    <i class="fa fa-heart-o" style="font-size: 20px;"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </h5>

                                <p style="font-size: 14px; margin-bottom: 5px;">
                                    <i class="fa fa-store text-warning me-1"></i>
                                    {{ $product->seller->nama_toko ?? 'Kantin' }}
                                </p>
                                <p class="mb-2 small fw-bold" style="font-size: 13px;">
                                    @if(!$habis)
                                        <span class="text-success"><i class="fa fa-check-circle me-1"></i> Stok: {{ $product->stok }}</span>
                                    @else
                                        <span class="text-danger"><i class="fa fa-times-circle me-1"></i> Tidak Tersedia</span>
                                    @endif
                                </p>

                                <div class="options">
                                    <h6>
                                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                                    </h6>
                                    
                                    <div style="font-size: 14px; color: #ffc107;">
                                        ⭐ {{ $product->ratings_avg_rating ? number_format($product->ratings_avg_rating, 1) : '0.0' }}
                                        <span style="color: #6c757d; font-size: 12px;">({{ $product->ratings->count() }})</span>
                                    </div>

                                    @if(!$habis)
                                        <form action="{{ route('tambahKeKeranjang', $product->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" style="background: #ffbe33; color: #ffffff; border-radius: 100%; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; border: none;">
                                                <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 456.029 456.029" style="enable-background: new 0 0 456.029 456.029; width: 15px; fill: white;" xml:space="preserve">
                                                <g><g><path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z"/></g></g>
                                                <g><g><path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4C457.728,97.71,450.56,86.958,439.296,84.91z"/></g></g>
                                                <g><g><path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z"/></g></g>
                                                </svg>
                                            </button>
                                        </form>
                                    @else
                                        <button disabled style="background: #e9ecef; color: #6c757d; border-radius: 100%; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; border: none;">
                                            <i class="fa fa-ban"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fa fa-cutlery fa-3x text-light mb-3"></i>
                    <p class="text-muted">Yah, belum ada menu yang tersedia di kategori ini.</p>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5 mb-4">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
      </div>
    </div>
</section>

@endsection

