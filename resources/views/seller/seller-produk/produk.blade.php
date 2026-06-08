@extends('seller.seller-layout.layout-seller')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center m-b-30">
            <h3 class="title-5">Data Produk</h3>
            <a href="{{ route('produk.create') }}" class="btn btn-success" style="border-radius: 4px; padding: 8px 15px;">
                <i class="fa-solid fa-plus me-2"></i> Tambah Produk
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive table-responsive-data2">
            <table class="table table-data2">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produk as $p)
                    <tr class="tr-shadow">
                        <td>
                            @if($p->foto_produk)
                                <img src="{{ asset($p->foto_produk) }}" alt="Foto" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                            @else
                                <span class="badge bg-secondary">No Image</span>
                            @endif
                        </td>
                        <td><strong>{{ $p->nama_produk }}</strong></td>
                        <td class="desc">{{ $p->kategori->nama_kategori ?? 'Tanpa Kategori' }}</td>
                        <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td>{{ $p->stok }}</td>
                        <td>
                            @if($p->status == 'available')
                                <span class="status--process" style="color: #28a745;">Tersedia</span>
                            @else
                                <span class="status--denied" style="color: #DC3545;">Habis</span>
                            @endif
                        </td>
                        <td>
                            <div class="table-data-feature d-flex justify-content-center gap-2">
                                <a href="{{ route('produk.edit', $p->id) }}" class="item" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                                    <i class="fa-solid fa-pen text-primary"></i>
                                </a>
                                
                                <form action="{{ route('produk.destroy', $p->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin mau hapus produk {{ $p->nama_produk }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="item" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <tr class="spacer"></tr> @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">Belum ada produk. Silakan klik "Tambah Produk" di atas!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="m-t-30 d-flex justify-content-end">
            {{ $produk->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection