@extends('customer.customer-layout.layout-customer')
@section('title', 'Beranda')

@section('hero')
<!-- slider section -->
<section class="slider_section ">
  <div id="customCarousel1" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="container ">
          <div class="row">
            <div class="col-md-7 col-lg-6 ">
              <div class="detail-box text-white">
                <h1 style="color: white; font-weight: bold; margin-bottom: 20px;">
                  Selamat Datang di KantinQ
                </h1>
                <p style="color: white; margin-bottom: 30px;">
                  Kantin digital Universitas Pendidikan Indonesia Kampus Purwakarta yang memudahkan mahasiswa untuk memesan makanan dan minuman tanpa harus antre. Nikmati kemudahan memesan makanan secara online dengan cepat dan aman.
                </p>
                <div class="btn-box">
                  <a href="{{ route('customer.customer-menu.menu') }}" class="btn btn-warning text-white font-weight-bold px-4 py-2" style="border-radius: 45px;">
                    Pesan Sekarang
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end slider section -->
@endsection

@section('content')
    <!-- offer section -->
    <section class="offer_section layout_padding-bottom mt-5">
      <div class="offer_container">
        <div class="container">
          <div class="row">
            <div class="col-md-6">
              <div class="box">
                <div class="img-box">
                  <img src="{{ asset('assets-customer/images/o1.jpg') }}" alt="" />
                </div>
                <div class="detail-box">
                  <h5>Tasty Thursdays</h5>
                  <h6><span>20%</span> Off</h6>
                  <a href="{{ route('customer.customer-menu.menu') }}">
                    Order Now
                    <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 456.029 456.029" style="enable-background: new 0 0 456.029 456.029" xml:space="preserve">
                      <g><g><path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z"/></g></g>
                      <g><g><path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4C457.728,97.71,450.56,86.958,439.296,84.91z"/></g></g>
                      <g><g><path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z"/></g></g>
                    </svg>
                  </a>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="box">
                <div class="img-box">
                  <img src="{{ asset('assets-customer/images/o2.jpg') }}" alt="" />
                </div>
                <div class="detail-box">
                  <h5>Pizza Days</h5>
                  <h6><span>15%</span> Off</h6>
                  <a href="{{ route('customer.customer-menu.menu') }}">
                    Order Now
                    <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 456.029 456.029" style="enable-background: new 0 0 456.029 456.029" xml:space="preserve">
                      <g><g><path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z"/></g></g>
                      <g><g><path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4C457.728,97.71,450.56,86.958,439.296,84.91z"/></g></g>
                      <g><g><path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z"/></g></g>
                    </svg>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end offer section -->

    <!-- food section (Menu preview) -->
    <section class="food_section layout_padding-bottom">
      <div class="container">
        <div class="heading_container heading_center">
          <h2>Our Menu</h2>
        </div>
        
        <div class="filters-content mt-4">
          <div class="row grid">
              @foreach ($products as $product)
                  @php $habis = $product->stok <= 0 || $product->status == 'unavailable'; @endphp
                  <div class="col-sm-6 col-lg-4 all">
                      <div class="box">
                          <div>
                              <div class="img-box position-relative">
                                  @if($product->foto_produk)
                                      <img src="{{ asset($product->foto_produk) }}" alt="{{ $product->nama_produk }}" style="object-fit: cover;">
                                  @else
                                      <img src="{{ asset('images/foto_produk/default.png') }}" alt="Default" style="object-fit: cover;">
                                  @endif
  
                                  @if($habis)
                                      <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
                                          style="background: rgba(0,0,0,0.5); border-radius: 10px 10px 0 0;">
                                          <span class="badge badge-danger px-3 py-2">HABIS / TUTUP</span>
                                      </div>
                                  @endif
                              </div>
                              <div class="detail-box">
                                  <h5 style="display: flex; justify-content: space-between; align-items: center; font-size: 1.1rem; margin-bottom: 5px;">
                                      {{ $product->nama_produk }}
                                  </h5>
                                  <p style="font-size: 14px; margin-bottom: 5px;">
                                      <i class="fa fa-store text-warning mr-1"></i>
                                      {{ $product->seller->nama_toko ?? 'Kantin' }}
                                  </p>
                                  <div class="options">
                                      <h6>
                                          Rp {{ number_format($product->harga, 0, ',', '.') }}
                                      </h6>
                                      <a href="{{ route('customer.customer-menu.menu') }}" style="background: #ffbe33; color: #ffffff; border-radius: 100%; width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; text-decoration: none;">
                                        <i class="fa fa-shopping-cart"></i>
                                      </a>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              @endforeach
          </div>
        </div>
        
        <div class="text-center mt-5">
            <a href="{{ route('customer.customer-menu.menu') }}" class="btn btn-warning text-white font-weight-bold px-4 py-2" style="border-radius: 45px;">
                Lihat Semua Menu
            </a>
        </div>
      </div>
    </section>
    <!-- end food section -->

    <!-- about section -->
    <section class="about_section layout_padding">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="img-box">
              <img src="{{ asset('assets-customer/images/about-img.png') }}" alt="" />
            </div>
          </div>
          <div class="col-md-6">
            <div class="detail-box">
              <div class="heading_container">
                <h2>We Are KantinQ</h2>
              </div>
              <p>
                Kantin digital Universitas Pendidikan Indonesia Kampus Purwakarta yang memudahkan mahasiswa untuk memesan makanan dan minuman tanpa harus antre. Nikmati kemudahan memesan makanan secara online dengan cepat dan aman.
              </p>
              <a href=""> Read More </a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end about section -->
@endsection