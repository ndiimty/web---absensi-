<aside class="sidebar" id="sidebar">

    {{-- Menu Utama --}}
    <section class="sidebar-section">

        <h2 class="sidebar-label">Menu Utama</h2>

        <button
            class="nav-item active"
            id="nav-dashboard"
            type="button"
            onclick="showPage('dashboard')"
        >
            <svg viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7"/>
                <rect x="14" y="3" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/>
                <rect x="3" y="14" width="7" height="7"/>
            </svg>

            <span>Dashboard</span>
        </button>


        <button
            class="nav-item"
            id="nav-sp"
            type="button"
            onclick="showPage('sp')"
        >
            <svg viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14,2 14,8 20,8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
            </svg>

            <span>Surat Peringatan</span>
        </button>


        <button
            class="nav-item"
            id="nav-reward"
            type="button"
            onclick="showPage('reward')"
        >
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="8" r="6"/>
                <path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/>
            </svg>

            <span>Reward Karyawan</span>
        </button>


        <button
            class="nav-item"
            id="nav-laporan"
            type="button"
            onclick="showPage('laporan')"
        >
            <svg viewBox="0 0 24 24">
                <line x1="18" y1="20" x2="18" y2="10"/>
                <line x1="12" y1="20" x2="12" y2="4"/>
                <line x1="6" y1="20" x2="6" y2="14"/>
            </svg>

            <span>Laporan</span>
        </button>


        <button
            class="nav-item"
            id="nav-jadwal"
            type="button"
            onclick="showPage('jadwal')"
        >
            <svg viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>

            <span>Jadwal</span>
        </button>


        <button
            class="nav-item"
            id="nav-statistik"
            type="button"
            onclick="showPage('statistik')"
        >
            <svg viewBox="0 0 24 24">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
            </svg>

            <span>Karyawan</span>
        </button>

    </section>


    {{-- Outlet --}}
    <section class="sidebar-section">

        <h2 class="sidebar-label">Outlet</h2>

        <button
            class="outlet-item active"
            type="button"
            onclick="setOutlet(this,'all')"
            data-outlet="all"
        >
            <span
                class="outlet-dot"
                style="background:#E31E24;"
            ></span>

            <span>Semua Outlet</span>
        </button>


        <button
            class="outlet-item"
            type="button"
            onclick="setOutlet(this,'A')"
            data-outlet="A"
        >
            <span class="outlet-dot" style="background:#FF6B6B;"></span>
            <span>Makassar Pusat</span>
        </button>


        <button
            class="outlet-item"
            type="button"
            onclick="setOutlet(this,'B')"
            data-outlet="B"
        >
            <span class="outlet-dot" style="background:#FFB347;"></span>
            <span>Panakkukang</span>
        </button>


        <button
            class="outlet-item"
            type="button"
            onclick="setOutlet(this,'C')"
            data-outlet="C"
        >
            <span class="outlet-dot" style="background:#FF8C69;"></span>
            <span>Gowa</span>
        </button>


        <button
            class="outlet-item"
            type="button"
            onclick="setOutlet(this,'D')"
            data-outlet="D"
        >
            <span class="outlet-dot" style="background:#FF6EB4;"></span>
            <span>Maros</span>
        </button>


        <button
            class="outlet-item"
            type="button"
            onclick="setOutlet(this,'E')"
            data-outlet="E"
        >
            <span class="outlet-dot" style="background:#FFA07A;"></span>
            <span>Sungguminasa</span>
        </button>

    </section>


    {{-- Footer --}}
    <div class="sidebar-footer">

        <button
            class="nav-item"
            type="button"
            style="color:#7a3535;"
        >
            <svg viewBox="0 0 24 24">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16,17 21,12 16,7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>

            <span>Keluar</span>
        </button>

    </div>

</aside>