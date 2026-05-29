@extends('layouts.app')

@section('title', 'Reset Password - Golqi Chicken')

@push('styles')
    @vite('resources/css/auth/reset_password.css')
@endpush

@section('content')

<div class="page-wrapper">

    <div class="card">

        <!-- KIRI -->
        <div class="card-left">

            <div class="back-link">
                <a href="{{ route('password.verifikasi') }}">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="icon-top">
                <i class="fa fa-lock"></i>
            </div>

            <h2 class="form-title">RESET PASSWORD</h2>

            <p class="form-desc">
                Buat password baru untuk akun kamu.
            </p>

            <!-- ALERT -->
            @if(session('error'))
                <div class="alert error">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="alert error"   id="alertError"></div>
            <div class="alert success" id="alertSuccess"></div>

            <!-- PASSWORD BARU -->
            <div class="input-group">

                <i class="fa fa-lock input-icon"></i>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Password Baru"
                       autocomplete="new-password">

                <i class="fa fa-eye toggle-pw"
                   id="togglePw1"></i>

            </div>

            <!-- KONFIRMASI PASSWORD -->
            <div class="input-group">

                <i class="fa fa-lock input-icon"></i>

                <input type="password"
                       id="konfirmasi"
                       name="konfirmasi"
                       placeholder="Konfirmasi Password"
                       autocomplete="new-password">

                <i class="fa fa-eye toggle-pw"
                   id="togglePw2"></i>

            </div>

            <!-- STRENGTH BAR -->
            <div class="strength-wrapper">

                <div class="strength-bar">
                    <div class="strength-fill" id="strengthFill"></div>
                </div>

                <span class="strength-label" id="strengthLabel"></span>

            </div>

            <!-- BUTTON -->
            <button class="btn-main"
                    id="btnReset"
                    type="button">

                <span id="btnText">
                    Simpan Password
                </span>

                <div class="spinner"
                     id="spinner"></div>

            </button>

        </div>

        <!-- KANAN -->
        <div class="card-right">

            <div class="logo-circle">

                <img src="{{ Vite::asset('resources/images/logo.jpg') }}"
                     alt="Golqi Chicken Logo">

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    const ROUTE_RESET_SIMPAN = "{{ route('password.reset.simpan') }}";
    const ROUTE_LOGIN        = "{{ route('login') }}";
    const CSRF_TOKEN         = "{{ csrf_token() }}";
</script>
@vite('resources/js/auth/reset_password.js')
@endpush