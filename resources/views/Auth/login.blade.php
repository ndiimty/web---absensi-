@extends('layouts.app')

@section('title', 'Login - Golqi Chicken')

@push('styles')
    @vite('resources/css/auth/login.css')
@endpush

@section('content')

<div class="page-wrapper">

    <div class="card">

        <!-- KIRI -->
        <div class="card-left">

            <h2 class="login-title">LOGIN</h2>

            <!-- ALERT -->
            @if(session('error'))
                <div class="alert error" style="display:block;">
                    {{ session('error') }}
                </div>
            @elseif(session('success'))
                <div class="alert success" style="display:block;">
                    {{ session('success') }}
                </div>
            @else
                <div class="alert error"   id="alertError"></div>
                <div class="alert success" id="alertSuccess"></div>
            @endif

            <!-- FORM -->
            <form action="{{ route('login.proses') }}"
                  method="POST"
                  style="width:100%; display:flex; flex-direction:column; gap:14px;">

                @csrf

                <!-- EMAIL -->
                <div class="input-group">

                    <i class="fa fa-envelope input-icon"></i>

                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="Email"
                           value="{{ old('email') }}"
                           required>

                </div>

                <!-- PASSWORD -->
                <div class="input-group">

                    <i class="fa fa-lock input-icon"></i>

                    <input type="password"
                           name="password"
                           id="password"
                           placeholder="Password"
                           required>

                    <i class="fa fa-eye toggle-pw"
                       id="togglePw"></i>

                </div>

                <!-- BUTTON -->
                <button type="button"
                        id="btnLogin"
                        class="btn-login">

                    <span id="btnText">
                        Login
                    </span>

                    <div class="spinner"
                         id="spinner"></div>

                </button>

            </form>

            <!-- FORGOT -->
            <a href="{{ route('password.lupa') }}"
               class="link-forgot">

                Lupa Password?

            </a>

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
    const ROUTE_LOGIN_PROSES = "{{ route('login.proses') }}";
    const ROUTE_DASHBOARD    = "{{ url('/dashboard') }}";
    const CSRF_TOKEN         = "{{ csrf_token() }}";
</script>
@vite('resources/js/auth/login.js')
@endpush