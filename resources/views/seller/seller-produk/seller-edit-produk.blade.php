@extends('seller.seller-layout.layout-seller')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header" style="background-color: #007bff; color: white;">
                <strong>Edit Produk: {{ $produk->nama_produk }}</strong>
            </div>
            <div class="card-body card-block">
                <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data" class="form-horizontal">
                    @csrf
                    @method('PUT') <div class="row form-group m-b-20">
                        <div class="col col-md-3"><label for="nama_produk" class="form-control-label">Nama Produk</label></div>
                        <div class="col-12 col-md-9">
                            <input type="text" id="nama_produk" name="nama_produk" value="{{ $produk->nama_produk }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="row form-group m-b-20">
                        <div class="col col-md-3"><label for="id_kategori" class="form-control-label">Kategori</label></div>
                        <div class="col-12 col-md-9">
                            <select name="id_kategori" id="id_kategori" class="form-control" required>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->id }}" {{ $produk->id_kategori == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row form-group m-b-20">
                        <div class="col col-md-3"><label for="deskripsi" class="form-control-label">Deskripsi</label></div>
                        <div class="col-12 col-md-9">
                            <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control" required>{{ $produk->deskripsi }}</textarea>
                        </div>
                    </div>

                    <div class="row form-group m-b-20">
                        <div class="col col-md-3"><label for="harga" class="form-control-label">Harga (Rp)</label></div>
                        <div class="col-12 col-md-9">
                            <input type="number" id="harga" name="harga" value="{{ $produk->harga }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="row form-group m-b-20">
                        <div class="col col-md-3"><label for="status" class="form-control-label">Status Produk</label></div>
                        <div class="col-12 col-md-9">
                            <select name="status" id="status" class="form-control" required>
                                <option value="available" {{ $produk->status == 'available' ? 'selected' : '' }}>Tersedia</option>
                                <option value="unavailable" {{ $produk->status == 'unavailable' ? 'selected' : '' }}>Habis (Unavailable)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row form-group m-b-20">
                        <div class="col col-md-3"><label for="stok" class="form-control-label">Stok Saat Ini</label></div>
                        <div class="col-12 col-md-9">
                            <input type="number" id="stok" name="stok" value="{{ $produk->stok }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="row form-group m-b-20">
                        <div class="col col-md-3"><label for="foto_produk" class="form-control-label">Ganti Foto (Opsional)</label></div>
                        <div class="col-12 col-md-9">
                            @if($produk->foto_produk)
                                <div class="m-b-10">
                                    <img src="{{ asset($produk->foto_produk) }}" width="80" style="border-radius: 5px;">
                                </div>
                            @endif
                            <input type="file" id="foto_produk" name="foto_produk" class="form-control-file">
                            <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                        </div>
                    </div>

                    <div class="m-t-30">
                        <button type="submit" class="btn btn-primary btn-sm me-2">
                            <i class="fa-solid fa-save me-1"></i> Update Produk
                        </button>
                        <a href="{{ route('produk.index') ?? url('/seller-produk') }}" class="btn btn-secondary btn-sm">
                            <i class="fa-solid fa-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection