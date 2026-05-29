@extends('layouts.app')

@section('title', 'Lupa Password - Golqi Chicken')

@push('styles')
    @vite('resources/css/auth/forget_password.css')
@endpush

@section('content')

<div class="page-wrapper">

    <div class="card">

        <!-- KIRI -->
        <div class="card-left">

            <div class="back-link">
                <a href="{{ route('login') }}">
                    <i class="fa fa-arrow-left"></i> Kembali ke Login
                </a>
            </div>

            <div class="icon-top">
                <i class="fa fa-envelope-open-text"></i>
            </div>

            <h2 class="form-title">LUPA PASSWORD</h2>

            <p class="form-desc">
                Masukkan email yang terdaftar. Kami akan mengirimkan kode verifikasi.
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

            <!-- EMAIL -->
            <div class="input-group">

                <i class="fa fa-envelope input-icon"></i>

                <input type="email"
                       id="email"
                       name="email"
                       placeholder="Email"
                       value="{{ old('email') }}"
                       autocomplete="email">

            </div>

            <!-- BUTTON -->
            <button class="btn-main"
                    id="btnKirim"
                    type="button">

                <span id="btnText">
                    Kirim Kode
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
    const ROUTE_KIRIM       = "{{ route('password.kirim') }}";
    const ROUTE_VERIFIKASI  = "{{ route('password.verifikasi') }}";
    const CSRF_TOKEN        = "{{ csrf_token() }}";
</script>
@vite('resources/js/auth/lupa_password.js')
@endpush