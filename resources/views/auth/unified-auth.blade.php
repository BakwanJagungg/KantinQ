<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Customer & Seller Login - KantinQ</title>

    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,800" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('assets-auth/style.css') }}">
</head>

<body>

    @php
        // Deteksi Register
        $isRegister = request()->is('register') || old('role') || session('showRegister') || $errors->has('username') || $errors->has('nama_toko') || $errors->has('nomor_hp');

        // Deteksi Seller (Sekarang membaca old('login_type') juga dari form login!)
        $isSeller = request()->is('seller-login') || old('role') == 'seller' || old('login_type') == 'seller';
    @endphp

    <div class="container {{ $isRegister ? 'right-panel-active' : '' }}" id="container">

        <div class="role-switch">
            <button class="role-btn {{ !$isSeller ? 'active' : '' }}" id="customerBtn">Customer</button>
            <button class="role-btn {{ $isSeller ? 'active' : '' }}" id="sellerBtn">Seller</button>
        </div>

        <div class="form-container sign-up-container">
            <form action="{{ route('register') }}" method="POST" id="registerForm" novalidate>
                @csrf
                <input type="hidden" name="role" id="registerRole"
                    value="{{ old('role', $isSeller ? 'seller' : 'customer') }}">

                <h1 id="signupTitle">{{ $isSeller ? 'Create Seller Account' : 'Create Customer Account' }}</h1>
                <span>Use your email for registration</span>

                <input type="text" name="nama_toko" id="storeName" placeholder="Nama Toko"
                    value="{{ old('nama_toko') }}" class="@error('nama_toko') is-invalid @enderror"
                    style="display: {{ $isSeller ? 'block' : 'none' }};" />

                <input type="text" name="username" placeholder="Nama Lengkap" value="{{ old('username') }}"
                    class="@error('username') is-invalid @enderror" required />

                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
                    class="@error('email') is-invalid @enderror" required />

                <input type="number" name="nomor_hp" id="sellerPhone" placeholder="Nomor HP"
                    value="{{ old('nomor_hp') }}" class="@error('nomor_hp') is-invalid @enderror"
                    style="display: {{ $isSeller ? 'block' : 'none' }};" />

                <input type="password" name="password" placeholder="Password"
                    class="@error('password') is-invalid @enderror" required />

                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required />

                <button type="submit">REGISTER</button>
            </form>
        </div>

        <div class="form-container sign-in-container">
            <form action="{{ $isSeller ? '/seller-login' : '/login' }}" method="POST" id="loginForm" novalidate>
                @csrf

                <input type="hidden" name="login_type" id="loginType"
                    value="{{ old('login_type', $isSeller ? 'seller' : 'customer') }}">

                <h1 id="signinTitle">{{ $isSeller ? 'Seller Login' : 'Customer Login' }}</h1>
                <span>Use your account</span>

                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
                    class="@error('email') is-invalid @enderror" required />

                <input type="password" name="password" placeholder="Password"
                    class="@error('password') is-invalid @enderror" required />

                <button type="submit">SIGN IN</button>
            </form>
        </div>

        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Welcome Back!</h1>
                    <p>To keep connected with us please login with your personal info</p>
                    <button class="ghost" id="signIn">SIGN IN</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Hello, Friend!</h1>
                    <p>Enter your personal details and start your journey with us</p>
                    <button class="ghost" id="signUp">REGISTER</button>
                </div>
            </div>
        </div>

    </div>

    <script src="{{ asset('assets-auth/script.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#FF4B2B'
                });
            @endif

            // Popup Error Login
            @if(!$isRegister && $errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal!',
                    text: '{{ $errors->first() }}',
                    confirmButtonColor: '#bf0404'
                });
            @endif

            // Popup Error Register
            @if($isRegister && $errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Registrasi Gagal!',
                    text: '{{ $errors->first() }}',
                    confirmButtonColor: '#bf0404'
                });
            @endif
    });
    </script>

</body>

</html>