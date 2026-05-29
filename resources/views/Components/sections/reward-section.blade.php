{{--
  ══════════════════════════════════════════════
  COMPONENT: components/sections/sp-section.blade.php
  Deskripsi : Section Surat Peringatan Karyawan
  ══════════════════════════════════════════════
--}}

<div id="sec-sp" class="page-section" style="display:none;">

  {{-- ── Section Header ── --}}
  <div class="sec-header">
    <div>
      <div class="sec-title">Surat Peringatan Karyawan</div>
      <div class="sec-sub">Kelola SP berdasarkan data kehadiran · April 2025</div>
    </div>
  </div>

  {{-- ── Kriteria Otomatis ── --}}
  <div class="kriteria-box">
    <strong>Kriteria Otomatis:</strong>
    &nbsp;|&nbsp; <strong>SP 1</strong>: Alpha ≥3 hari atau terlambat ≥5 kali
    &nbsp;|&nbsp; <strong>SP 2</strong>: Alpha ≥5 hari atau terlambat ≥8 kali
    &nbsp;|&nbsp; <strong>SP 3</strong>: Alpha ≥7 hari atau terlambat ≥12 kali
  </div>

  {{-- ── Statistik SP ── --}}
  <div class="sp-stats">
    <div class="stat-mini">
      <div class="val" id="sp-stat-total">0</div>
      <div class="lbl">Total SP Terbit</div>
    </div>
    <div class="stat-mini" style="border-top-color:#F57F17;">
      <div class="val" style="color:#F57F17;" id="sp-stat-sp1">0</div>
      <div class="lbl">SP 1</div>
    </div>
    <div class="stat-mini" style="border-top-color:#E65100;">
      <div class="val" style="color:#E65100;" id="sp-stat-sp2">0</div>
      <div class="lbl">SP 2</div>
    </div>
    <div class="stat-mini" style="border-top-color:#B71C1C;">
      <div class="val" style="color:#B71C1C;" id="sp-stat-sp3">0</div>
      <div class="lbl">SP 3</div>
    </div>
  </div>

  {{-- ── Kandidat SP ── --}}
  <div class="kandidat-box">
    <div class="kandidat-box-title">
      <span style="width:8px;height:8px;border-radius:50%;background:#E31E24;display:inline-block;"></span>
      Kandidat SP — Belum Mendapat Surat Peringatan
    </div>
    <div id="sp-kandidat"></div>
  </div>

  {{-- ── Riwayat SP ── --}}
  <div class="table-card">
    <div class="table-top">
      <div class="table-top-left">
        <div class="table-title">Riwayat Surat Peringatan</div>
        <div class="table-sub" id="sp-list-info">Menampilkan 0 surat</div>
      </div>
      <div class="table-top-right">
        <div class="search-box">
          <svg viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          <input type="text" id="sp-search" placeholder="Cari nama karyawan..." oninput="renderSPPage()">
        </div>
        <select class="filter-select" id="sp-filter-tipe" onchange="renderSPPage()">
          <option value="">Semua Tipe</option>
          <option value="SP1">SP 1</option>
          <option value="SP2">SP 2</option>
          <option value="SP3">SP 3</option>
        </select>
      </div>
    </div>
    <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th>No. SP</th>
            <th>Karyawan</th>
            <th>Outlet</th>
            <th>Tipe</th>
            <th>Tanggal</th>
            <th>Alasan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody id="sp-list"></tbody>
      </table>
    </div>
    <div class="table-footer">
      <div id="sp-info">Menampilkan data SP</div>
      <div class="pagination" id="sp-pagination"></div>
    </div>
  </div>{{-- /table-card --}}

</div>{{-- /sec-sp --}}