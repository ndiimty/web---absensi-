{{--
  ══════════════════════════════════════════════
  VIEW: absensi/dashboard.blade.php
  Deskripsi : Halaman utama Dashboard Absensi
  Extends   : layouts.app
  Controller: App\Http\Controllers\AbsensiController@index
  Route     : Route::get('/absensi', ...)->name('absensi.dashboard');
  ══════════════════════════════════════════════
--}}

@extends('layouts.app')

@section('title', 'Dashboard Absensi — Golqi Chicken')

@section('content')

  {{-- ── Section: Dashboard (default visible) ── --}}
  @include('components.sections.dashboard-section')

  {{-- ── Section: Surat Peringatan (hidden by default, JS toggle) ── --}}
  @include('components.sections.sp-section')

  {{-- ── Section: Reward Karyawan (hidden by default, JS toggle) ── --}}
  @include('components.sections.reward-section')

@endsection

@push('modals')
  {{-- ── Modal: Surat Peringatan ── --}}
  @include('components.modals.sp')

  {{-- ── Modal: Reward ── --}}
  @include('components.modals.reward')
@endpush