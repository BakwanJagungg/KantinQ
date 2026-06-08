<aside class="menu-sidebar d-none d-lg-block">
    <div class="logo">
        <h3 class="logo-text">KantinQ Seller</h3>
    </div>
    <div class="menu-sidebar__content">
        <nav class="navbar-sidebar">
            <ul class="list-unstyled navbar__list">
                <li>
                    <a href="{{ route('master') }}"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('produk.index') }}"><i class="fas fa-utensils"></i>Data Produk</a>
                </li>
                <li>
                    <a href="{{ route('profil-seller.index') }}"><i class="fas fa-user"></i>Profil Toko</a>
                </li>
                <li>
                    <a href="{{ route('seller.invoice') }}"><i class="fas fa-file-invoice"></i>Riwayat Invoice</a>
                </li>
            </ul>
        </nav>
    </div>
</aside>