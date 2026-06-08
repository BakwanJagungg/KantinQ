@extends('seller.seller-layout.layout-seller')

@section('content')
<div class="page-header invoice-actions d-flex justify-content-between align-items-center m-b-30">
    <div>
        <h2 class="title-5">Invoice INV-2026-05</h2>
        <p class="text-muted">Tanggal Pesanan: 8 Juni 2026</p>
    </div>
    <div class="page-header__actions d-flex gap-2">
        <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
            <i class="fa-solid fa-print me-1"></i> Print
        </button>
        <button type="button" class="btn btn-primary" style="background-color: #DC3545; border: none;">
            <i class="fa-regular fa-paper-plane me-1"></i> Kirim ke Customer
        </button>
    </div>
</div>

<article class="invoice-doc card shadow-sm p-5" style="border-radius: 8px; border: none;">
    <header class="invoice-doc__head d-flex justify-content-between m-b-40">
        <div class="invoice-doc__brand">
            <h2 style="color: #DC3545; font-weight: bold;">
                <i class="fa-solid fa-store me-2"></i> {{ auth('seller')->user()->nama_toko ?? 'KantinQ Seller' }}
            </h2>
        </div>
        <div class="invoice-doc__title-wrap text-end">
            <h1 style="color: #333;">INVOICE</h1>
            <p>#INV-2026-05</p>
        </div>
    </header>

    <div class="invoice-doc__parties row m-b-40">
        <div class="invoice-doc__party col-sm-4">
            <h6 class="text-muted m-b-10">Dari:</h6>
            <p>
                <strong>{{ auth('seller')->user()->nama_toko ?? 'Toko Saya' }}</strong><br>
                Kantin Universitas<br>
                {{ auth('seller')->user()->email }}
            </p>
        </div>
        <div class="invoice-doc__party col-sm-4">
            <h6 class="text-muted m-b-10">Ditagihkan Kepada (Customer):</h6>
            <p>
                <strong>Nama Customer</strong><br>
                Fakultas / Jurusan<br>
                No. HP: 08123456789
            </p>
        </div>
        <div class="invoice-doc__party col-sm-4 text-end">
            <h6 class="text-muted m-b-10">Detail Pembayaran:</h6>
            <p>
                <strong>Status: <span class="text-success">Lunas / Qris</span></strong><br>
                Tanggal: 8 Juni 2026<br>
            </p>
        </div>
    </div>

    <table class="table table-borderless m-b-30">
        <thead style="border-bottom: 2px solid #eee;">
            <tr>
                <th>Menu / Produk</th>
                <th class="text-center" style="width: 100px;">Qty</th>
                <th class="text-end" style="width: 150px;">Harga</th>
                <th class="text-end" style="width: 150px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr style="border-bottom: 1px solid #f9f9f9;">
                <td>
                    <strong>Ayam Geprek Nasi</strong>
                </td>
                <td class="text-center">2</td>
                <td class="text-end">Rp 15.000</td>
                <td class="text-end">Rp 30.000</td>
            </tr>
            <tr style="border-bottom: 1px solid #f9f9f9;">
                <td>
                    <strong>Es Teh Manis</strong>
                </td>
                <td class="text-center">2</td>
                <td class="text-end">Rp 5.000</td>
                <td class="text-end">Rp 10.000</td>
            </tr>
        </tbody>
    </table>

    <div class="row">
        <div class="col-sm-6 offset-sm-6">
            <table class="table table-borderless">
                <tr>
                    <td>Subtotal</td>
                    <td class="text-end">Rp 40.000</td>
                </tr>
                <tr>
                    <td>Biaya Layanan</td>
                    <td class="text-end">Rp 2.000</td>
                </tr>
                <tr style="border-top: 2px solid #eee; font-weight: bold; font-size: 1.1em;">
                    <td>Total Pembayaran</td>
                    <td class="text-end text-danger">Rp 42.000</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="invoice-doc__notes m-t-40 text-center text-muted">
        <p>Terima kasih telah memesan di {{ auth('seller')->user()->nama_toko ?? 'toko kami' }} via KantinQ!</p>
    </div>
</article>

<style>
    @media print {
        body * { visibility: hidden; }
        .invoice-doc, .invoice-doc * { visibility: visible; }
        .invoice-doc { position: absolute; left: 0; top: 0; width: 100%; border: none !important; box-shadow: none !important; }
        .invoice-actions, .header-desktop, .menu-sidebar { display: none !important; }
    }
</style>
@endsection