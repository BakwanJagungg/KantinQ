@extends('customer.customer-rating.layout-rating')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center bg-white">
                    <h4 class="mb-0">Beri Rating Produk</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('ratings.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">

                        <div class="form-group">
                            <label>Penilaian</label>
                            <!-- Hanya menggunakan w-100 agar nice-select otomatis full width dan tidak bentrok -->
                            <select name="rating" class="w-100" required>
                                <option value="">-- Pilih Penilaian --</option>
                                <option value="5">5 - Sangat Baik</option>
                                <option value="4">4 - Baik</option>
                                <option value="3">3 - Cukup</option>
                                <option value="2">2 - Buruk</option>
                                <option value="1">1 - Sangat Buruk</option>
                            </select>
                        </div>

                        <div class="form-group mt-4" style="clear: both;">
                            <label>Ulasan</label>
                            <textarea name="ulasan" class="form-control" rows="4" placeholder="Tulis ulasan Anda.."></textarea>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-warning text-white px-5">Kirim Rating</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection