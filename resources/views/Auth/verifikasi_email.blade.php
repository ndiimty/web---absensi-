@extends('layouts.app')

@section('title', 'Verifikasi Email - Golqi Chicken')

@push('styles')
    @vite('resources/css/auth/verifikasi_email.css')
@endpush

@section('content')

<div class="page-wrapper">

    <div class="card">

        <!-- KIRI -->
        <div class="card-left">

            <div class="back-link">
                <a href="{{ route('password.lupa') }}">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="icon-top">
                <i class="fa fa-shield-halved"></i>
            </div>

            <h2 class="form-title">VERIFIKASI EMAIL</h2>

            <p class="form-desc">
                Masukkan 6 digit kode yang dikirim ke email kamu.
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

            <!-- OTP INPUT -->
            <div class="otp-wrapper">
                <input class="otp-box" type="text" maxlength="1" id="o1" inputmode="numeric">
                <input class="otp-box" type="text" maxlength="1" id="o2" inputmode="numeric">
                <input class="otp-box" type="text" maxlength="1" id="o3" inputmode="numeric">
                <input class="otp-box" type="text" maxlength="1" id="o4" inputmode="numeric">
                <input class="otp-box" type="text" maxlength="1" id="o5" inputmode="numeric">
                <input class="otp-box" type="text" maxlength="1" id="o6" inputmode="numeric">
            </div>

            <!-- BUTTON -->
            <button class="btn-main"
                    id="btnVerif"
                    type="button">

                <span id="btnText">
                    Verifikasi
                </span>

                <div class="spinner"
                     id="spinner"></div>

            </button>

            <div class="resend-row">
                <span id="timerText">Kirim ulang dalam <b id="countdown">60</b>s</span>
                <button id="btnResend"
                        class="link-resend hidden"
                        type="button">
                    Kirim Ulang Kode
                </button>
            </div>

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
    const ROUTE_VERIFIKASI_KIRIM = "{{ route('password.verifikasi.kirim') }}";
    const ROUTE_KIRIM            = "{{ route('password.kirim') }}";
    const ROUTE_RESET            = "{{ route('password.reset') }}";
    const CSRF_TOKEN             = "{{ csrf_token() }}";
</script>
@vite('resources/js/auth/verifikasi_email.js')
@endpush