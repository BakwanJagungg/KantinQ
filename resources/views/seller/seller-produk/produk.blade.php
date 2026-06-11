@extends('seller.seller-layout.layout-seller')

@section('content')

<style>
    .pagination {
        gap: 6px;
    }
    .pagination .page-link {
        color: #495057;
        border: 1px solid #e5e5e5;
        background-color: #ffffff;
        border-radius: 8px !important;
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        transition: all 0.2s ease-in-out;
    }
    .pagination .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
        color: #ffffff;
        box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
    }
    .pagination .page-link:hover:not(.disabled) {
        background-color: #f1f5f9;
        color: #007bff;
        border-color: #007bff;
        transform: translateY(-2px);
    }
    .pagination .page-item.disabled .page-link {
        color: #adb5bd;
        background-color: #f8f9fa;
        border-color: #e5e5e5;
    }
    
    /* Menyelaraskan teks 'Showing x to y' */
    nav .d-sm-flex {
        flex-direction: column !important;
        align-items: flex-end !important;
        justify-content: center !important;
        gap: 10px;
    }
    nav p.text-muted {
        margin-bottom: 0;
        font-size: 14px;
        font-weight: 500;
        color: #6c757d !important;
    }
</style>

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
                                
                                <button type="button" class="item" data-bs-toggle="modal" data-bs-target="#modalUlasan{{ $p->id }}" data-bs-toggle="tooltip" data-bs-placement="top" title="Lihat Ulasan">
                                    <i class="fa-solid fa-star text-warning"></i>
                                </button>
                                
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
            @if($produk->hasPages())
                {{ $produk->links('pagination::bootstrap-5') }}
            @elseif($produk->total() > 0)
                <nav class="d-flex justify-items-center justify-content-between">
                    <div class="d-none flex-sm-fill d-sm-flex align-items-sm-center justify-content-sm-between">
                        <div>
                            <p class="small text-muted">
                                Showing {!! $produk->firstItem() !!} to {!! $produk->lastItem() !!} of {!! $produk->total() !!} results
                            </p>
                        </div>
                        <div>
                            <ul class="pagination">
                                <li class="page-item disabled" aria-disabled="true">
                                    <span class="page-link" aria-hidden="true">&lsaquo;</span>
                                </li>
                                <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                                <li class="page-item disabled" aria-disabled="true">
                                    <span class="page-link" aria-hidden="true">&rsaquo;</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            @endif
        </div>
    </div>
</div>

@push('modals')
@foreach($produk as $p)
<div class="modal fade text-start" id="modalUlasan{{ $p->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <div class="modal-header" style="background: linear-gradient(135deg, #f59e0b, #d97706); border-bottom: none;">
                <h5 class="modal-title font-weight-bold text-white" style="color: #ffffff !important; margin: 0;">
                    <i class="fa-solid fa-star me-2"></i>Ulasan Produk: {{ $p->nama_produk }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
            </div>
            <div class="modal-body p-4 bg-light" style="max-height: 60vh; overflow-y: auto;">
                @if($p->ratings && $p->ratings->count() > 0)
                    <div class="row">
                        @foreach($p->ratings as $rating)
                        <div class="col-12 mb-3">
                            <div class="card shadow-sm border-0" style="border-radius: 8px;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0 font-weight-bold">
                                            <i class="fa-solid fa-user-circle text-muted me-2"></i>{{ $rating->user->name ?? 'User (Anonim)' }}
                                        </h6>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($rating->created_at)->translatedFormat('d M Y, H:i') }}</small>
                                    </div>
                                    <div class="mb-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $rating->rating)
                                                <i class="fa-solid fa-star text-warning"></i>
                                            @else
                                                <i class="fa-regular fa-star text-warning"></i>
                                            @endif
                                        @endfor
                                        <span class="ms-2 badge bg-warning text-dark" style="border-radius: 12px;">{{ $rating->rating }} / 5</span>
                                    </div>
                                    <p class="mb-0 text-dark" style="font-style: italic;">
                                        "{{ $rating->ulasan ?? 'Tidak ada teks ulasan.' }}"
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fa-solid fa-comment-slash text-muted" style="font-size: 40px;"></i>
                        <h5 class="mt-3 text-muted">Belum ada ulasan untuk produk ini.</h5>
                    </div>
                @endif
            </div>
            <div class="modal-footer bg-white border-top-0 pt-0 pb-4 px-4 d-flex justify-content-end">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal" style="border-radius: 8px;">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endpush

@endsection