@extends('seller.seller-layout.layout-seller')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header" style="background-color: #DC3545; color: white;">
                <strong>Tambah Produk Baru</strong>
            </div>
            <div class="card-body card-block">
                <form action="{{ route('produk.simpan') ?? url('/seller-produk/simpan') }}" method="POST" enctype="multipart/form-data" class="form-horizontal">
                    @csrf
                    
                    <div class="row form-group m-b-20">
                        <div class="col col-md-3"><label for="nama_produk" class="form-control-label">Nama Produk</label></div>
                        <div class="col-12 col-md-9">
                            <input type="text" id="nama_produk" name="nama_produk" placeholder="Masukkan nama produk..." class="form-control" required>
                        </div>
                    </div>

                    <div class="row form-group m-b-20">
                        <div class="col col-md-3"><label for="id_kategori" class="form-control-label">Kategori</label></div>
                        <div class="col-12 col-md-9">
                            <select name="id_kategori" id="id_kategori" class="form-control" required>
                                <option value="">Pilih Kategori...</option>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row form-group m-b-20">
                        <div class="col col-md-3"><label for="deskripsi" class="form-control-label">Deskripsi</label></div>
                        <div class="col-12 col-md-9">
                            <textarea name="deskripsi" id="deskripsi" rows="4" placeholder="Deskripsi produk..." class="form-control" required></textarea>
                        </div>
                    </div>

                    <div class="row form-group m-b-20">
                        <div class="col col-md-3"><label for="harga" class="form-control-label">Harga (Rp)</label></div>
                        <div class="col-12 col-md-9">
                            <input type="number" id="harga" name="harga" placeholder="Contoh: 15000" class="form-control" required>
                        </div>
                    </div>

                    <div class="row form-group m-b-20">
                        <div class="col col-md-3"><label for="stok" class="form-control-label">Stok Awal</label></div>
                        <div class="col-12 col-md-9">
                            <input type="number" id="stok" name="stok" placeholder="Jumlah stok..." class="form-control" required>
                        </div>
                    </div>

                    <div class="row form-group m-b-20">
                        <div class="col col-md-3"><label for="foto_produk" class="form-control-label">Foto Produk</label></div>
                        <div class="col-12 col-md-9">
                            <input type="file" id="foto_produk" name="foto_produk" class="form-control-file">
                            <small class="form-text text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB.</small>
                        </div>
                    </div>

                    <div class="m-t-30">
                        <button type="submit" class="btn btn-success btn-sm me-2">
                            <i class="fa-solid fa-save me-1"></i> Simpan Produk
                        </button>
                        <a href="{{ route('produk.index') ?? url('/seller-produk') }}" class="btn btn-secondary btn-sm">
                            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection