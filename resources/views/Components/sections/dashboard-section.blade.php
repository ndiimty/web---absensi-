{{--
  ══════════════════════════════════════════════
  COMPONENT: components/sections/dashboard-section.blade.php
  Deskripsi : Section utama rekap absensi
  ══════════════════════════════════════════════
--}}

<div id="sec-dashboard" class="page-section">

  {{-- ── Page Header ── --}}
  <div class="page-header">
    <div>
      <div class="page-title" id="page-title">Rekap Absensi — Semua Outlet</div>
      <div class="page-sub" id="page-sub">April 2025 · 22 hari kerja · Diperbarui 08:00 hari ini</div>
    </div>
    <div class="page-actions">
      <select class="filter-select">
        <option>April 2025</option>
        <option>Maret 2025</option>
        <option>Februari 2025</option>
      </select>
      <button class="btn btn-outline">
        <svg viewBox="0 0 24 24">
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
          <polyline points="7,10 12,15 17,10"/>
          <line x1="12" y1="15" x2="12" y2="3"/>
        </svg>
        Export
      </button>
      <button class="btn btn-primary">
        <svg viewBox="0 0 24 24">
          <line x1="12" y1="5" x2="12" y2="19"/>
          <line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Input Absensi
      </button>
    </div>
  </div>

  {{-- ── Outlet Tabs ── --}}
  <div class="outlet-tabs">
    <button class="outlet-tab active" onclick="setTab(this,'all')" data-outlet="all">
      <span class="tab-dot" style="background:#E31E24;"></span>Semua Outlet
    </button>
    <button class="outlet-tab" onclick="setTab(this,'A')" data-outlet="A">
      <span class="tab-dot" style="background:#FF6B6B;"></span>Makassar Pusat
    </button>
    <button class="outlet-tab" onclick="setTab(this,'B')" data-outlet="B">
      <span class="tab-dot" style="background:#FFB347;"></span>Panakkukang
    </button>
    <button class="outlet-tab" onclick="setTab(this,'C')" data-outlet="C">
      <span class="tab-dot" style="background:#FF8C69;"></span>Gowa
    </button>
    <button class="outlet-tab" onclick="setTab(this,'D')" data-outlet="D">
      <span class="tab-dot" style="background:#FF6EB4;"></span>Maros
    </button>
    <button class="outlet-tab" onclick="setTab(this,'E')" data-outlet="E">
      <span class="tab-dot" style="background:#FFA07A;"></span>Sungguminasa
    </button>
  </div>

  {{-- ── Metrics Grid (diisi JS) ── --}}
  <div class="metrics-grid" id="metrics"></div>

  {{-- ── Charts Row ── --}}
  <div class="charts-row">

    {{-- Chart: Bar (Kehadiran per Minggu) --}}
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Kehadiran per Minggu</div>
          <div class="card-sub" id="chart-bar-sub">Semua outlet · April 2025</div>
        </div>
      </div>
      <div class="chart-legend">
        <div class="legend-item"><div class="legend-box" style="background:#E31E24;"></div>Hadir</div>
        <div class="legend-item"><div class="legend-box" style="background:#FFB347;"></div>Izin</div>
        <div class="legend-item"><div class="legend-box" style="background:#5B8DEF;"></div>Sakit</div>
        <div class="legend-item"><div class="legend-box" style="background:#333;"></div>Alpha</div>
      </div>
      <div class="chart-wrap-bar">
        <canvas id="barChart" role="img" aria-label="Grafik kehadiran per minggu"></canvas>
      </div>
    </div>

    {{-- Chart: Donut (Komposisi Status) --}}
    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title">Komposisi Status</div>
          <div class="card-sub" id="chart-donut-sub">Bulan ini</div>
        </div>
      </div>
      <div class="chart-wrap-donut">
        <canvas id="donutChart" role="img" aria-label="Komposisi status absensi"></canvas>
      </div>
      <div class="chart-legend" style="margin-top:10px;justify-content:center;">
        <div class="legend-item"><div class="legend-box" style="background:#E31E24;"></div>Hadir</div>
        <div class="legend-item"><div class="legend-box" style="background:#FFB347;"></div>Izin</div>
        <div class="legend-item"><div class="legend-box" style="background:#5B8DEF;"></div>Sakit</div>
        <div class="legend-item"><div class="legend-box" style="background:#333;"></div>Alpha</div>
      </div>
    </div>

  </div>{{-- /charts-row --}}

  {{-- ── Tabel Karyawan ── --}}
  <div class="table-card">
    <div class="table-top">
      <div class="table-top-left">
        <div class="table-title" id="table-title">Daftar Karyawan</div>
        <div class="table-sub" id="table-sub">Menampilkan semua karyawan</div>
      </div>
      <div class="table-top-right">
        <div class="search-box">
          <svg viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          <input type="text" id="search-input" placeholder="Cari nama karyawan..." oninput="renderTable()">
        </div>
        <select class="filter-select" id="status-filter" onchange="renderTable()">
          <option value="">Semua Status</option>
          <option value="hadir">Hadir</option>
          <option value="izin">Izin</option>
          <option value="sakit">Sakit</option>
          <option value="alpha">Alpha</option>
          <option value="terlambat">Terlambat</option>
        </select>
      </div>
    </div>
    <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th>Karyawan</th>
            <th>Outlet</th>
            <th>Jabatan</th>
            <th>Hadir</th>
            <th>Izin</th>
            <th>Sakit</th>
            <th>Alpha</th>
            <th>Terlambat</th>
            <th>% Hadir</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody id="tbody"></tbody>
      </table>
    </div>
    <div class="table-footer">
      <div id="table-info">Menampilkan 0 karyawan</div>
      <div class="pagination" id="pagination"></div>
    </div>
  </div>{{-- /table-card --}}

</div>{{-- /sec-dashboard --}}