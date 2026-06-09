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
                    
                    document.getElementById('notifAudio').play();
                    
                    Swal.fire(
                        'Diproses!',
                        'Pesanan telah di-ACC dan masuk antrean.',
                        'success'
                    );
                }
            })
        }

        // ==========================================
        // FITUR 2: CEK PESANAN BARU OTOMATIS + SUARA (POLLING)
        // ==========================================
    
        setInterval(function() {
            fetch('/seller/api/cek-pesanan-baru')
                .then(response => response.json())
                .then(data => {
                    if(data.ada_pesanan_baru) {
                        document.getElementById('notifAudio').play();
                        const Toast = Swal.mixin({
                            toast: true, position: 'top-end', showConfirmButton: false, timer: 4000
                        });
                        Toast.fire({ icon: 'info', title: 'Ada pesanan masuk baru!' });
                    }
                });
        }, 10000); 
        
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