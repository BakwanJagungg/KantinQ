@extends('customer.customer-layout.layout-customer')
@section('title', 'Riwayat Pesanan')

@section('styles')
<style>
    .page-title { color: #590202; padding: 25px 30px; border-radius: 20px; text-align: center; box-shadow: 0 8px 20px rgba(89,2,2,0.2); }
    .page-title h2 { font-weight: 700; color: #bf1d1d; }
    .page-title p { color: #777; }
    .history-section { padding: 60px 0; }
    .history-card { background: #fff; border-radius: 20px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); margin-bottom: 25px; transition: 0.3s; }
    .history-card:hover { transform: translateY(-3px); }
    .order-id { font-size: 18px; font-weight: 700; color: #222; }
    .order-date { font-size: 14px; color: #888; }
    .status-badge { padding: 8px 18px; border-radius: 30px; font-size: 13px; font-weight: 600; display: inline-block; }
    .status-success { background: #d1f7df; color: #0f8b4c; }
    .status-process { background: #fff3cd; color: #856404; }
    .status-cancel { background: #ffd6d6; color: #c0392b; }
    .status-pickup { background: #e8f5e9; color: #2e7d32; }
    .order-item-img { width: 60px; height: 60px; object-fit: cover; border-radius: 12px; }
    .total-price { font-size: 18px; font-weight: 700; color: #590202; }
    .detail-btn { background: #ffc107; color: #590202; border: none; padding: 8px 20px; border-radius: 10px; font-weight: 600; text-decoration: none; transition: 0.3s; display: inline-block; font-size: 14px; }
    .detail-btn:hover { background: #e9b200; color: #590202; }

    /* Pickup PIN Section */
    .pickup-banner {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border: 2px solid #66bb6a;
        border-radius: 16px;
        padding: 20px;
        margin-top: 15px;
        position: relative;
        overflow: hidden;
    }
    .pickup-banner::before {
        content: '';
        position: absolute;
        top: -30px;
        right: -30px;
        width: 100px;
        height: 100px;
        background: rgba(102, 187, 106, 0.15);
        border-radius: 50%;
    }
    .pickup-banner .pickup-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #43a047, #66bb6a);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 22px;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(67, 160, 71, 0.3);
    }
    .pickup-banner .pickup-label {
        font-size: 13px;
        color: #2e7d32;
        font-weight: 600;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .pickup-banner .pickup-sublabel {
        font-size: 12px;
        color: #558b2f;
        margin-bottom: 0;
    }
    .pickup-pin-code {
        font-family: 'Courier New', Courier, monospace;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: 8px;
        color: #2e7d32;
        background: white;
        border: 2px dashed #81c784;
        border-radius: 12px;
        padding: 10px 20px;
        text-align: center;
        display: inline-block;
        min-width: 180px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        user-select: all;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .pickup-pin-code:hover {
        border-color: #43a047;
        box-shadow: 0 4px 16px rgba(67, 160, 71, 0.2);
        transform: scale(1.03);
    }
    .pickup-pin-hidden {
        font-family: 'Courier New', Courier, monospace;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: 8px;
        color: #bbb;
        background: #f5f5f5;
        border: 2px dashed #ddd;
        border-radius: 12px;
        padding: 10px 20px;
        text-align: center;
        display: inline-block;
        min-width: 180px;
    }
    .btn-show-pin {
        background: linear-gradient(135deg, #43a047, #66bb6a);
        color: white;
        border: none;
        padding: 10px 22px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(67, 160, 71, 0.3);
    }
    .btn-show-pin:hover {
        background: linear-gradient(135deg, #388e3c, #43a047);
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(67, 160, 71, 0.4);
        color: white;
    }
    .btn-show-pin i {
        margin-right: 6px;
    }
    @keyframes pulseGlow {
        0%, 100% { box-shadow: 0 0 0 0 rgba(67, 160, 71, 0.4); }
        50% { box-shadow: 0 0 0 10px rgba(67, 160, 71, 0); }
    }
    .pickup-banner.pulse-active {
        animation: pulseGlow 2s infinite;
    }

    /* Modal pickup section */
    .modal-pickup-section {
        background: linear-gradient(135deg, #e8f5e9, #f1f8e9);
        border-radius: 12px;
        padding: 16px;
        margin-top: 10px;
        border: 1px solid #a5d6a7;
    }
    .modal-pickup-section .pin-display {
        font-family: 'Courier New', monospace;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: 6px;
        color: #2e7d32;
    }
</style>
@endsection

@section('content')
<section class="history-section mt-5">
    <div class="container" style="max-width: 900px;">
      
      <div class="page-title mb-5">
        <h2 class="mb-2">Riwayat Pesanan</h2>
        <p class="mb-0">Daftar transaksi dan pesanan kamu di KantinQ</p>
      </div>

      @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
              <div class="d-flex align-items-center">
                  <i class="fa fa-check-circle mr-3" style="font-size: 1.5rem;"></i>
                  <div><strong>Berhasil!</strong> {{ session('success') }}</div>
              </div>
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
      @endif

      @forelse($orders as $order)
      <div class="history-card">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
          <div>
            <div class="order-id"><i class="fa fa-receipt text-warning mr-2"></i>Order #{{ $order->kode_pesanan ?? $order->id }}</div>
            <div class="order-date mt-1"><i class="fa fa-calendar-alt mr-1"></i>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, H:i') }}</div>
          </div>
          <div class="text-right">
             @if($order->status == 'selesai' || $order->status == 'lunas')
                <span class="status-badge status-success mb-2">Selesai</span>
             @elseif($order->status == 'batal' || $order->status == 'dibatalkan')
                <span class="status-badge status-cancel mb-2">Dibatalkan</span>
             @elseif($order->status == 'siap_diambil')
                <span class="status-badge status-pickup mb-2"><i class="fa fa-box mr-1"></i>Siap Diambil</span>
             @else
                <span class="status-badge status-process mb-2">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
             @endif
             
             @if($order->status == 'selesai' || $order->status == 'lunas')
                <div class="mt-2">
                    <a href="{{ route('customer.invoice', $order->id) }}" class="btn btn-sm btn-outline-danger d-inline-block mr-2" target="_blank" style="padding: 6px 12px; border-radius: 8px;">
                        Struk
                    </a>
                    <form action="{{ route('customer.pesan-lagi', $order->id) }}" method="POST" class="d-inline-block m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-success" style="padding: 6px 12px; border-radius: 8px;">
                            <i class="fa fa-shopping-cart"></i> Pesan Lagi
                        </button>
                    </form>
                </div>
             @endif
          </div>
        </div>

        <div class="row align-items-center">
          <div class="col-md-8">
            @foreach($order->orderItems as $index => $item)
            <div class="d-flex align-items-center mb-2 {{ $index > 0 ? 'mt-3' : '' }}">
              <img src="{{ asset($item->produk->foto_produk ?? 'images/foto_produk/default.png') }}" class="order-item-img mr-3" alt="">
              <div class="flex-grow-1">
                <h6 class="font-weight-bold mb-1">{{ $item->produk->nama_produk ?? 'Produk Dihapus' }}</h6>
                <div class="text-muted small">{{ $item->quantity ?? $item->jumlah }} x Rp {{ number_format($item->price ?? $item->harga ?? 0, 0, ',', '.') }}</div>
              </div>
              @if(($order->status == 'selesai' || $order->status == 'lunas') && $item->produk)
                  <div class="d-flex align-items-center mt-2">
                      @if(!in_array($item->id_produk, $ratedProductIds ?? []))
                          <a href="{{ route('rating.create', $item->id_produk) }}" class="btn btn-sm btn-warning text-white font-weight-bold mr-2" style="border-radius: 8px;">
                              <i class="fa fa-star mr-1"></i> Ulasan
                          </a>
                      @endif
                      <form action="{{ route('favorites.toggle', $item->id_produk) }}" method="POST" class="m-0">
                          @csrf
                          <input type="hidden" name="id_order" value="{{ $order->id }}">
                          <button type="submit" class="btn btn-sm btn-outline-danger font-weight-bold" style="border-radius: 8px;" title="Tambah ke Favorit">
                              <i class="fa fa-heart mr-1"></i> Favorit
                          </button>
                      </form>
                  </div>
              @endif
            </div>
            @endforeach
          </div>

          <div class="col-md-4 text-md-right mt-4 mt-md-0 border-left pl-md-4">
            <div class="text-muted small mb-1">Total Belanja</div>
            <div class="total-price mb-2">Rp {{ number_format($order->total_amount ?? $order->total_harga, 0, ',', '.') }}</div>
            <a href="#" class="detail-btn" data-toggle="modal" data-target="#modalDetail{{ $order->id }}">
                <i class="fa fa-eye mr-1"></i> Lihat Detail
            </a>
          </div>
        </div>

        {{-- Pickup Authentication PIN Section --}}
        @if($order->status == 'siap_diambil' && $order->kode_unik)
        <div class="pickup-banner pulse-active mt-3">
            <div class="d-flex align-items-center">
                <div class="pickup-icon mr-3">
                    <i class="fa fa-key"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="pickup-label">Kode Pickup Autentikasi</div>
                    <p class="pickup-sublabel">Tunjukkan kode ini ke penjual saat mengambil pesanan</p>
                </div>
            </div>
            <div class="text-center mt-3">
                <div id="pin-hidden-{{ $order->id }}">
                    <div class="pickup-pin-hidden">••••••</div>
                    <div class="mt-2">
                        <button class="btn-show-pin" onclick="togglePin({{ $order->id }}, '{{ $order->kode_unik }}')">
                            <i class="fa fa-eye"></i> Tampilkan Kode PIN
                        </button>
                    </div>
                </div>
                <div id="pin-visible-{{ $order->id }}" style="display: none;">
                    <div class="pickup-pin-code" title="Klik untuk menyalin" onclick="copyPin('{{ $order->kode_unik }}')">{{ $order->kode_unik }}</div>
                    <div class="mt-2">
                        <button class="btn-show-pin" onclick="togglePin({{ $order->id }}, '{{ $order->kode_unik }}')" style="background: linear-gradient(135deg, #757575, #9e9e9e);">
                            <i class="fa fa-eye-slash"></i> Sembunyikan
                        </button>
                    </div>
                    <p class="text-muted small mt-2 mb-0"><i class="fa fa-info-circle mr-1"></i>Klik kode untuk menyalin</p>
                </div>
            </div>
        </div>
        @endif

      </div>

      {{-- Modal Detail --}}
      <div class="modal fade" id="modalDetail{{ $order->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header bg-warning text-white" style="border-radius: 15px 15px 0 0;">
                    <h5 class="modal-title font-weight-bold">Detail Order #{{ $order->kode_pesanan ?? $order->id }}</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <p><strong>Waktu Pesanan:</strong> <br> {{ \Carbon\Carbon::parse($order->created_at)->format('d F Y H:i') }}</p>
                    <p><strong>Status:</strong> <br>
                        <span class="badge {{ in_array($order->status, ['selesai', 'lunas']) ? 'badge-success' : (in_array($order->status, ['batal', 'dibatalkan']) ? 'badge-danger' : 'badge-warning text-dark') }} px-3 py-2" style="border-radius: 10px;">
                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>
                    </p>
                    @if($order->catatan)
                        <p><strong>Catatan:</strong> <br> <span class="text-muted">{{ $order->catatan }}</span></p>
                    @endif
                    <hr>
                    <h6 class="font-weight-bold mb-3">Item yang Dipesan:</h6>
                    <ul class="list-group list-group-flush mb-3">
                        @foreach($order->orderItems as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 border-0">
                            <div>
                                <span class="font-weight-bold">{{ $item->produk->nama_produk ?? 'Produk Dihapus' }}</span> <br>
                                <small class="text-muted">{{ $item->quantity ?? $item->jumlah }} x Rp {{ number_format($item->price ?? $item->harga ?? 0, 0, ',', '.') }}</small>
                            </div>
                            <span class="font-weight-bold">Rp {{ number_format(($item->quantity ?? $item->jumlah) * ($item->price ?? $item->harga ?? 0), 0, ',', '.') }}</span>
                        </li>
                        @endforeach
                    </ul>
                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <span class="font-weight-bold">Total Pembayaran:</span>
                        <span class="font-weight-bold" style="font-size: 18px; color: #dc3545;">Rp {{ number_format($order->total_amount ?? $order->total_harga, 0, ',', '.') }}</span>
                    </div>

                    {{-- Pickup PIN in Modal --}}
                    @if($order->status == 'siap_diambil' && $order->kode_unik)
                    <div class="modal-pickup-section mt-3">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-key mr-2" style="color: #2e7d32; font-size: 18px;"></i>
                            <span class="font-weight-bold" style="color: #2e7d32;">Kode Pickup:</span>
                            <span class="pin-display ml-auto">{{ $order->kode_unik }}</span>
                        </div>
                        <small class="text-muted d-block mt-2"><i class="fa fa-info-circle mr-1"></i>Tunjukkan kode ini saat mengambil pesanan</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
      </div>
      @empty
      <div class="text-center py-5">
        <i class="fa fa-receipt fa-4x text-muted mb-3"></i>
        <h4 class="font-weight-bold text-muted">Belum ada riwayat pesanan</h4>
        <p class="text-muted mb-4">Ayo mulai pesan makanan favoritmu di KantinQ!</p>
        <a href="{{ route('customer.customer-menu.menu') }}" class="btn btn-warning text-white font-weight-bold px-4 py-2" style="border-radius: 10px;">Cari Makanan</a>
      </div>
      @endforelse

    </div>
</section>
@endsection

@section('scripts')
<script>
    function togglePin(orderId, pin) {
        const hiddenEl = document.getElementById('pin-hidden-' + orderId);
        const visibleEl = document.getElementById('pin-visible-' + orderId);

        if (hiddenEl.style.display === 'none') {
            hiddenEl.style.display = 'block';
            visibleEl.style.display = 'none';
        } else {
            hiddenEl.style.display = 'none';
            visibleEl.style.display = 'block';
        }
    }

    function copyPin(pin) {
        navigator.clipboard.writeText(pin).then(function() {
            // Show toast notification
            let toast = document.createElement('div');
            toast.innerHTML = '<i class="fa fa-check-circle mr-2"></i>Kode PIN berhasil disalin!';
            toast.style.cssText = 'position:fixed;bottom:30px;left:50%;transform:translateX(-50%);background:linear-gradient(135deg,#43a047,#66bb6a);color:white;padding:14px 28px;border-radius:12px;font-weight:600;font-size:14px;z-index:9999;box-shadow:0 8px 24px rgba(67,160,71,0.4);animation:fadeInUp 0.4s ease;';
            document.body.appendChild(toast);

            setTimeout(function() {
                toast.style.transition = 'opacity 0.4s ease';
                toast.style.opacity = '0';
                setTimeout(function() { toast.remove(); }, 400);
            }, 2000);
        }).catch(function() {
            // Fallback for older browsers
            let textArea = document.createElement('textarea');
            textArea.value = pin;
            textArea.style.position = 'fixed';
            textArea.style.opacity = '0';
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            alert('Kode PIN berhasil disalin: ' + pin);
        });
    }
</script>

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateX(-50%) translateY(20px); }
        to { opacity: 1; transform: translateX(-50%) translateY(0); }
    }
</style>
@endsection
