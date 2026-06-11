<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan KantinQ</title>
    <style>
        body { font-family: sans-serif; color: #333; line-height: 1.4; font-size: 13px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; text-transform: uppercase; }
        .info-toko { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th, table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        table th { background-color: #f5f5f5; font-weight: bold; }
        .text-right { text-align: right; }
        .total-section { margin-top: 20px; font-size: 15px; font-weight: bold; text-align: right; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Rekapitulasi Penjualan</h2>
        <h3 style="margin: 5px 0 0 0; color: #555;">Platform KantinQ</h3>
    </div>

    <div class="info-toko">
        <p><strong>Nama Toko:</strong> {{ $seller->nama_toko }}<br>
        <strong>Email Penjual:</strong> {{ $seller->email }}<br>
        <strong>Tanggal Cetak:</strong> {{ date('d M Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Tanggal Transaksi</th>
                <th>Kode Pesanan</th>
                <th>Pelanggan</th>
                <th class="text-right">Total Amount</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @forelse($transaksi as $key => $t)
                @php $grandTotal += $t->total_amount; @endphp
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $t->created_at->format('d M Y, H:i') }}</td>
                    <td><strong>{{ $t->kode_pesanan }}</strong></td>
                    <td>{{ $t->profilCustomer->nama ?? 'Pelanggan KantinQ' }}</td>
                    <td class="text-right">Rp{{ number_format($t->total_amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #888;">Belum ada riwayat transaksi penjualan yang selesai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-section">
        Grand Total Pendapatan Toko: Rp{{ number_format($grandTotal, 0, ',', '.') }}
    </div>

</body>
</html>