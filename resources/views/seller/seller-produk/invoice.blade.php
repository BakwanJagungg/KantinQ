@extends('seller.seller-layout.layout-seller')

@section('content')
<div class="row m-b-35">
    <div class="col-md-12">
        <h3 class="title-5">Daftar Invoice Pelanggan</h3>
        <p class="text-muted">Kirimkan nota digital pesanan resmi langsung ke alamat email para pembeli KantinQ.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show m-b-20" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show m-b-20" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row row-tight">
    <div class="col-md-12">
        <div class="card shadow-sm p-4" style="border: none; border-radius: 8px; background: #fff;">
            <div class="table-responsive">
                <table class="table table-borderless table-striped table-hover">
                    <thead style="background-color: #f8f9fa;">
                        <tr>
                            <th class="p-3">Tanggal Nota</th>
                            <th class="p-3">Kode Invoice</th>
                            <th class="p-3">Nama Pelanggan</th>
                            <th class="p-3">Email Pelanggan</th>
                            <th class="p-3">Total Transaksi</th>
                            <th class="p-3 text-center">Aksi Pengiriman</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $inv)
                        <tr style="border-bottom: 1px solid #f2f2f2;">
                            <td class="align-middle p-3">{{ $inv->created_at->format('d M Y, H:i') }} WIB</td>
                            <td class="align-middle p-3"><strong>{{ $inv->kode_pesanan }}</strong></td>
                            <td class="align-middle p-3">{{ $inv->profilCustomer->name ?? 'Pelanggan KantinQ' }}</td>
                            <td class="align-middle p-3 text-muted" style="font-size: 13px;">{{ $inv->profilCustomer->user->email ?? '-' }}</td>
                            <td class="align-middle p-3 text-danger font-weight-bold">Rp {{ number_format($inv->total_amount, 0, ',', '.') }}</td>
                            
                            <td class="align-middle text-center p-3">
                                <form action="{{ route('seller.invoice.kirim', $inv->id) }}" method="POST" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary shadow-sm" style="background-color: #0d6efd; border-color: #0d6efd; border-radius: 6px; font-weight: 600; padding: 6px 15px;">
                                        <i class="fa-solid fa-paper-plane me-2"></i> Kirim Invoice
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fa-solid fa-file-circle-xmark d-block mb-3" style="font-size: 40px; color: #ccc;"></i>
                                Belum ada data transaksi lunas yang siap dikirimkan invoicenya.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection