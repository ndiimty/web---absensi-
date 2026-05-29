<header class="main-header">

    {{-- Logo --}}
    <div class="header-logo">
        <img
            src="{{ asset('assets/logo.jpg') }}"
            alt="Golqi Chicken Logo"
        >

        <div class="logo-text-wrap">
            <h1 class="logo-text">Golqi Chicken</h1>
            <p class="logo-sub">Sistem Absensi Karyawan</p>
        </div>
    </div>


    {{-- Header Content --}}
    <div class="header-bar">

        <div
            class="header-title"
            id="header-title"
        >
            @yield('header-title', 'Dashboard · Semua Outlet')
        </div>


        <div class="header-right">

            {{-- Tanggal --}}
            <time
                class="header-date"
                id="header-date"
                datetime="{{ now()->format('Y-m-d') }}"
            >
                {{ now()->translatedFormat('l, d F Y') }}
            </time>


            {{-- Notifikasi --}}
            <button
                type="button"
                class="notif-btn"
                aria-label="Notifikasi"
            >
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>

                <span class="notif-dot"></span>
            </button>


            {{-- User --}}
            <div class="header-user">

                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
                </div>

                <div class="user-name">
                    {{ Auth::user()->name ?? 'Admin HRD' }}
                </div>

            </div>

        </div>

    </div>

</header>