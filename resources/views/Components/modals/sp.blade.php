{{--
  ══════════════════════════════════════════════
  COMPONENT: components/modals/sp.blade.php
  Deskripsi : Modal Terbitkan Surat Peringatan
  ══════════════════════════════════════════════
--}}

<div class="modal-overlay" id="modal-sp">
  <div class="modal-box">

    {{-- ── Modal Header ── --}}
    <div class="modal-header">
      <div class="modal-title">
        <span style="font-size:18px;">📋</span> Terbitkan Surat Peringatan
      </div>
      <button class="modal-close" onclick="closeModalSP()">✕</button>
    </div>

    {{-- ── Modal Body ── --}}
    <div class="modal-body">

      {{-- Hidden: ID Karyawan --}}
      <input type="hidden" id="sp-karyawan-id">

      {{-- SP Level Header --}}
      <div class="sp-level-header">
        <span class="sp-level-badge-lg" id="sp-level-badge">SP1</span>
        <div>
          <div style="font-size:12px;font-weight:600;color:var(--text-primary);" id="sp-nama">—</div>
          <div style="font-size:11px;color:var(--text-muted);" id="sp-outlet">—</div>
        </div>
      </div>

      {{-- Info Grid --}}
      <div class="modal-info-grid">
        <div class="modal-info-item">
          <div class="lbl">Jabatan</div>
          <div class="val" id="sp-jabatan">—</div>
        </div>
        <div class="modal-info-item">
          <div class="lbl">Total Hadir</div>
          <div class="val" id="sp-hadir">—</div>
        </div>
        <div class="modal-info-item">
          <div class="lbl">Alpha</div>
          <div class="val" style="color:#B71C1C;" id="sp-alpha">0</div>
        </div>
        <div class="modal-info-item">
          <div class="lbl">Terlambat</div>
          <div class="val" style="color:#6A1B9A;" id="sp-terlambat">0</div>
        </div>
      </div>

      {{-- Form: Tipe SP --}}
      <div class="form-group">
        <label class="form-label">Tipe Surat Peringatan</label>
        <select class="form-control" id="sp-tipe">
          <option value="SP1">SP 1 — Peringatan Pertama</option>
          <option value="SP2">SP 2 — Peringatan Kedua</option>
          <option value="SP3">SP 3 — Peringatan Terakhir / PHK</option>
        </select>
      </div>

      {{-- Form: Tanggal --}}
      <div class="form-group">
        <label class="form-label">Tanggal Penerbitan</label>
        <input type="date" class="form-control" id="sp-tanggal">
      </div>

      {{-- Form: Alasan --}}
      <div class="form-group">
        <label class="form-label">Alasan Penerbitan</label>
        <textarea class="form-control" id="sp-alasan" rows="3"></textarea>
      </div>

      {{-- Form: Catatan --}}
      <div class="form-group">
        <label class="form-label">Catatan Tambahan (opsional)</label>
        <textarea class="form-control" id="sp-catatan" rows="2" placeholder="Catatan dari HRD..."></textarea>
      </div>

    </div>{{-- /modal-body --}}

    {{-- ── Modal Footer ── --}}
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModalSP()">Batal</button>
      <button class="btn btn-outline" onclick="cetakSP()" style="border-color:#666;color:#333;">🖨️ Cetak Saja</button>
      <button class="btn btn-primary" onclick="terbitkanSP()">✅ Terbitkan SP</button>
    </div>

  </div>{{-- /modal-box --}}
</div>{{-- /modal-overlay --}}