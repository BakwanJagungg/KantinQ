@php
    $seller = auth('seller')->user();
    
    $dbStatus = $seller->status ?? $seller->status_toko ?? $seller->is_open ?? 'tutup';
    $isTokoBuka = in_array(strtolower((string)$dbStatus), ['buka', '1', 'aktif', 'open']);
@endphp

<header class="header-desktop">
  <div class="section__content section__content--p30">
    <div class="container-fluid">
      <div class="header-wrap" style="display: flex; justify-content: space-between; align-items: center;">
        
        <button class="sidebar-toggle js-sidebar-toggle" type="button" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>
        
        <form method="GET" action="{{ route('seller.search.pesanan') }}" class="d-flex align-items-center mb-0">
    <input
        type="text"
        name="search"
        id="liveSearchInput"
        placeholder="Cari Nama Pembeli"
        value="{{ request('search') }}"
        style="
            padding: 8px 18px;
            border-radius: 25px;
            border: none;
            outline: none;
            width: 160px;
            font-size: 14px;
            color: #590202;
            font-weight: 500;
            box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.1);
        "
    />
    <button
        type="button"
        class="btn my-2 my-sm-0 nav_search-btn"
        id="resetSearchBtn"
    >
        <i class="fa fa-times" aria-hidden="true"></i>
    </button>
</form>
        
        <div class="header-button">
          
          <div class="noti-wrap" style="margin-right: 15px;">
              <form action="{{ route('seller.toggle-status') }}" method="POST" style="margin: 0;">
                  @csrf
                  <button type="submit" class="btn btn-sm {{ $isTokoBuka ? 'btn-success' : 'btn-danger' }}" style="border-radius: 4px; padding: 6px 12px; font-weight: bold; color: white !important;">
                      {{ $isTokoBuka ? 'Toko Buka' : 'Toko Tutup' }}
                  </button>
              </form>
          </div>

          <div class="noti-wrap">
            <div class="noti__item js-item-menu" role="button" tabindex="0">
                <i class="fa-solid fa-bell"></i><span class="quantity">3</span>
                <div class="notifi-dropdown js-dropdown">
                    <div class="notifi__title"><p>You have 3 Notifications</p></div>
                    <div class="notifi__footer"><a href="#">All notifications</a></div>
                </div>
            </div>
          </div>
          
          <div class="account-wrap">
            <div class="account-item clearfix js-item-menu" role="button" tabindex="0">
              <div class="content"><a class="js-acc-btn" href="#">{{ $seller->nama_toko ?? 'Toko Saya' }}</a></div>
              <div class="account-dropdown js-dropdown">
                <div class="info clearfix">
                  <div class="content">
                    <h5 class="name"><a href="#">{{ $seller->nama_toko ?? 'Toko Saya' }}</a></h5>
                  </div>
                </div>
                <div class="account-dropdown__body">
                  <div class="account-dropdown__item">
                      <a href="{{ route('profil-seller.index') }}"><i class="fa-solid fa-user"></i>Profil Toko</a>
                  </div>
                </div>
                <div class="account-dropdown__footer">
                  <form id="logout-form" action="{{ route('seller.logout') }}" method="POST">
                      @csrf
                      <button type="submit" style="background: none; border: none; width: 100%; text-align: left; padding: 15px 25px; cursor: pointer;">
                          <i class="fa-solid fa-power-off" style="margin-right: 10px;"></i>Logout
                      </button>
                  </form>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
  <script>
document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById("liveSearchInput");
    const resetBtn = document.getElementById("resetSearchBtn");
    if (!input || !resetBtn) return;

    resetBtn.addEventListener("click", function () {
        input.value = "";
        input.focus();
        window.location.href = "/seller";  // ← pakai URL langsung
    });
});
</script>
</header>