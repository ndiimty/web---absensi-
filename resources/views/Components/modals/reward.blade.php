{{--
  ══════════════════════════════════════════════
  COMPONENT: components/sections/reward-section.blade.php
  Deskripsi : Section Reward Karyawan Disiplin
  ══════════════════════════════════════════════
--}}

<div id="sec-reward" class="page-section" style="display:none;">

  {{-- ── Section Header ── --}}
  <div class="sec-header">
    <div>
      <div class="sec-title">⭐ Reward Karyawan Disiplin</div>
      <div class="sec-sub">Apresiasi karyawan yang taat SOP dan hadir penuh · April 2025</div>
    </div>
  </div>

  {{-- ── Kriteria Reward ── --}}
  <div class="kriteria-box" style="border-left-color:#F57F17;border-color:#FFE082;background:#FFFDF0;">
    <strong style="color:#F57F17;">Kriteria Reward "Karyawan Terbaik":</strong>
    &nbsp; Hadir penuh <strong>22 hari</strong>, Alpha <strong>0 hari</strong>, Terlambat <strong>0 kali</strong> dalam bulan berjalan.
    Mendapatkan penghargaan + bonus <strong>Rp 250.000</strong>.
  </div>

  {{-- ── Statistik Reward ── --}}
  <div class="rwd-stats">
    <div class="stat-mini" style="border-top-color:#F57F17;">
      <div class="val" style="color:#F57F17;" id="rwd-stat-eligible">0</div>
      <div class="lbl">Layak Reward</div>
    </div>
    <div class="stat-mini" style="border-top-color:#E31E24;">
      <div class="val" id="rwd-stat-total">0</div>
      <div class="lbl">Reward Terbit</div>
    </div>
    <div class="stat-mini" style="border-top-color:#888;">
      <div class="val" style="color:#888;" id="rwd-stat-belum">0</div>
      <div class="lbl">Belum Diterima</div>
    </div>
  </div>

  {{-- ── Kandidat Reward ── --}}
  <div class="kandidat-box" style="border-color:#FFE082;">
    <div class="kandidat-box-title">
      <span style="font-size:14px;">⭐</span>
      Kandidat Reward — Belum Mendapat Penghargaan
    </div>
    <div id="rwd-kandidat"></div>
  </div>

  {{-- ── Riwayat Reward ── --}}
  <div class="table-card">
    <div class="table-top">
      <div class="table-top-left">
        <div class="table-title">Riwayat Reward</div>
        <div class="table-sub" id="rwd-list-info">Menampilkan 0 reward</div>
      </div>
      <div class="table-top-right">
        <div class="search-box">
          <svg viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          <input type="text" id="rwd-search" placeholder="Cari nama karyawan..." oninput="renderRewardPage()">
        </div>
      </div>
    </div>
    <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th>No. Reward</th>
            <th>Karyawan</th>
            <th>Outlet</th>
            <th>Tipe</th>
            <th>Nilai</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody id="reward-list"></tbody>
      </table>
    </div>
    <div class="table-footer">
      <div id="rwd-list-info2">Menampilkan data reward</div>
      <div class="pagination" id="rwd-pagination"></div>
    </div>
  </div>{{-- /table-card --}}

</div>{{-- /sec-reward --}}