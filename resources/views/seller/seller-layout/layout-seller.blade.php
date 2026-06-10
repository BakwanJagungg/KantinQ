<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <title>Dashboard Seller KantinQ</title>
    <link href="{{ asset('assets-seller/css/font-face.css') }}" rel="stylesheet" media="all"/>
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css"/>
    <link href="{{ asset('assets-seller/vendor/fontawesome-7.2.0/css/all.min.css') }}" rel="stylesheet" media="all"/>
    <link href="{{ asset('assets-seller/vendor/bootstrap-5.3.8.min.css') }}" rel="stylesheet" media="all"/>
    <link href="{{ asset('assets-seller/vendor/css-hamburgers/hamburgers.min.css') }}" rel="stylesheet" media="all"/>
    <link href="{{ asset('assets-seller/css/theme.css') }}" rel="stylesheet" media="all"/>
    <link href="{{ asset('assets-seller/css/app.css') }}" rel="stylesheet" media="all"/>
</head>

<body class="app">
    <div class="page-wrapper">
        @include('seller.seller-layout.sidebar')
        <div class="page-container">
            @include('seller.seller-layout.header')
            <main class="main-content" id="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <audio id="notifAudio" src="{{ asset('audio/ting.mp3') }}" preload="auto"></audio>

    <script>
        // ==========================================
        // FITUR 1: POP-UP KETIKA PESANAN DI-ACC (DIPROSES)
        // ==========================================
        function accPesanan(idPesanan) {
            Swal.fire({
                title: 'Terima Pesanan?',
                text: "Pesanan ini akan mulai diproses.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#DC3545',
                confirmButtonText: 'Ya, Proses!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    try {
                        document.getElementById('notifAudio').play();
                    } catch (e) {
                        console.log('File audio belum siap.');
                    }
                    
                    Swal.fire(
                        'Diproses!',
                        'Pesanan telah di-ACC and masuk antrean.',
                        'success'
                    );
                }
            })
        }

        // ==========================================
        // FITUR 2: CEK PESANAN BARU OTOMATIS (POLLING)
        // ==========================================
        setInterval(function() {
            fetch("{{ route('seller.orders.checkNew') }}")
                .then(response => {
                    if (!response.ok) throw new Error('Route tidak ditemukan');
                    return response.json();
                })
                .then(data => {
                    if(data.ada_pesanan_baru) {
                        try {
                            document.getElementById('notifAudio').play();
                        } catch (e) {
                            console.log('Gagal memutar audio notifikasi.');
                        }
                        
                        const Toast = Swal.mixin({
                            toast: true, position: 'top-end', showConfirmButton: false, timer: 4000
                        });
                        Toast.fire({ icon: 'info', title: 'Ada pesanan masuk baru!' });
                    }
                })
                .catch(error => {
                    console.log('Polling normal: ', error.message);
                });
        }, 10000); 

        // ==========================================
        // FITUR 3: SNIPER OTOMATIS PENGHANCUR IKON PALET THEME
        // ==========================================
        function hancurkanIkonThemeBandel() {
            // Taktik A: Cari berdasarkan nama-nama class/id customizer bawaan template umum
            const selectors Umum = [
                '.theme-config', '.color-switcher', '.customizer', '#customizer', 
                '.style-customizer', '.theme-setting', '.btn-theme', '.setting-btn'
            ];
            selectorsUmum.forEach(s => {
                const el = document.querySelector(s);
                if (el) el.remove();
            });

            // Taktik B: Cari tombol melayang yang menampung ikon palet/kuas fontawesome
            const ikonBandel = document.querySelectorAll('.fa-palette, .fa-paint-brush, .fa-brush, .fa-paint-roller');
            ikonBandel.forEach(icon => {
                let pembungkus = icon.parentElement;
                // Lacak ke atas sampai 5 tingkat untuk menemukan div pembungkus yang melayang (fixed position)
                for (let i = 0; i < 5; i++) {
                    if (pembungkus) {
                        const style = window.getComputedStyle(pembungkus);
                        if (style.position === 'fixed' || style.position === 'absolute' || pembungkus.className.includes('theme')) {
                            pembungkus.remove(); // Hapus total dari halaman
                            break;
                        }
                        pembungkus = pembungkus.parentElement;
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', hancurkanIkonThemeBandel);
        setTimeout(hancurkanIkonThemeBandel, 500);
        setTimeout(hancurkanIkonThemeBandel, 1500);
        setTimeout(hancurkanIkonThemeBandel, 3000);
        
    </script>
    
    @stack('modals')
    @stack('scripts')

    <script src="{{ asset('assets-seller/js/vanilla-utils.js') }}"></script>
    <script src="{{ asset('assets-seller/vendor/bootstrap-5.3.8.bundle.min.js') }}"></script>
    <script src="{{ asset('assets-seller/vendor/chartjs/chart.umd.js-4.5.1.min.js') }}"></script>
    <script src="{{ asset('assets-seller/js/bootstrap5-init.js') }}"></script>
    <script src="{{ asset('assets-seller/js/main-vanilla.js') }}"></script>
    <script src="{{ asset('assets-seller/js/modern-plugins.js') }}"></script>
</body>
</html>